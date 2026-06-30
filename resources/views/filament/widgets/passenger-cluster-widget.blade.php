<x-filament-widgets::widget>
    <x-filament::card>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                Cluster Penumpang Bus Satria
            </h2>
            <div class="w-1/2">
                {{ $this->form }}
            </div>
        </div>

        <div
            x-data="{
                map: null,
                markerClusterLayer: null,
                scriptsLoaded: false,

                init() {
                    this.loadScripts().then(() => {
                        this.scriptsLoaded = true;
                        this.$nextTick(() => {
                            // Diubah: Nama ID untuk div peta
                            this.initMap('passenger-cluster-map');
                            // Diubah: Variabel data dari backend
                            this.updateClusters(@js($clusterData));
                            // Tambahan: Refresh map saat tab/widget aktif
                            document.addEventListener('visibilitychange', () => {
                                if (document.visibilityState === 'visible' && this.map) {
                                    this.map.invalidateSize();
                                }
                            });
                        });

                        // Diubah: Variabel yang dipantau dari backend
                        this.$watch('$wire.clusterData', (newData) => {
                            this.updateClusters(newData);
                        });
                    });
                },

                loadScripts() {
                    return new Promise((resolve) => {
                        const loadScript = (src) => new Promise(res => { const script = document.createElement('script'); script.src = src; script.onload = res; document.head.appendChild(script); });
                        const loadCss = (href) => { const link = document.createElement('link'); link.rel = 'stylesheet'; link.href = href; document.head.appendChild(link); };
                        loadCss('https://unpkg.com/leaflet@1.9.4/dist/leaflet.css');
                        loadCss('https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css');
                        loadCss('https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css');
                        loadScript('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js')
                            .then(() => loadScript('https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js'))
                            .then(resolve);
                    });
                },

                initMap(mapId) {
                    if (this.map) return;
                    const kediriLat = -7.8256;
                    const kediriLng = 112.0120;
                    this.map = L.map(mapId).setView([kediriLat, kediriLng], 13);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(this.map);
                    setTimeout(() => this.map.invalidateSize(), 100);
                },
                
                updateClusters(points) {
                    if (!this.scriptsLoaded || !this.map) return;
                    if (!points || points.length === 0) {
                        if (this.markerClusterLayer) {
                            this.map.removeLayer(this.markerClusterLayer);
                            this.markerClusterLayer = null;
                        }
                        return;
                    }

                    // Simpan marker berdasarkan koordinat unik
                    if (!this._markerCache) this._markerCache = {};
                    // Buat cluster group jika belum ada
                    if (!this.markerClusterLayer) {
                        this.markerClusterLayer = L.markerClusterGroup({
                            maxClusterRadius: 10,
                            spiderfyOnMaxZoom: false,
                            iconCreateFunction: function(cluster) {
                                const childMarkers = cluster.getAllChildMarkers();
                                const totalPassengers = childMarkers.reduce((sum, marker) => sum + marker.options.passengerCount, 0);
                                let c = ' marker-cluster-';
                                if (totalPassengers < 10) { c += 'small'; }
                                else if (totalPassengers < 100) { c += 'medium'; }
                                else { c += 'large'; }
                                return new L.DivIcon({ html: '<div><span>' + totalPassengers + '</span></div>', className: 'marker-cluster' + c, iconSize: new L.Point(40, 40) });
                            }
                        });
                        this.markerClusterLayer.on('clusterclick', (e) => {
                            const cluster = e.layer;
                            const totalPassengers = cluster.getAllChildMarkers().reduce((sum, marker) => sum + marker.options.passengerCount, 0);
                            const latLng = cluster.getLatLng();
                            const gmapsUrl = `https://www.google.com/maps/search/?api=1&query=${latLng.lat},${latLng.lng}`;
                            const popupContent = `<div style='font-family: sans-serif; font-size: 14px;'><strong>Total Penumpang: ${totalPassengers}</strong><br><br><a href='${gmapsUrl}' target='_blank' rel='noopener noreferrer' style='color: #007bff; text-decoration: none; font-weight: bold;'>Lihat di Google Maps</a></div>`;
                            L.popup().setLatLng(latLng).setContent(popupContent).openOn(this.map);
                        });
                        this.map.addLayer(this.markerClusterLayer);
                    }

                    // Hapus marker lama yang tidak ada di data baru
                    const newKeys = points.map(p => `${p[0]},${p[1]}`);
                    Object.keys(this._markerCache).forEach(key => {
                        if (!newKeys.includes(key)) {
                            this.markerClusterLayer.removeLayer(this._markerCache[key]);
                            delete this._markerCache[key];
                        }
                    });

                    // Tambahkan marker baru
                    points.forEach(p => {
                        const lat = p[0], lng = p[1], count = p[2];
                        const key = `${lat},${lng}`;
                        if (!this._markerCache[key]) {
                            const gmapsUrl = `https://www.google.com/maps/search/?api=1&query=${lat},${lng}`;
                            const popupContent = `<div style='font-family: sans-serif; font-size: 14px;'><strong>Jumlah Penumpang: ${count}</strong><br><br><a href='${gmapsUrl}' target='_blank' rel='noopener noreferrer' style='color: #007bff; text-decoration: none; font-weight: bold;'>Buka di Google Maps</a></div>`;
                            const marker = L.marker([lat, lng], { passengerCount: count }).bindPopup(popupContent);
                            this._markerCache[key] = marker;
                            this.markerClusterLayer.addLayer(marker);
                        } else {
                            // Update passengerCount jika berubah
                            this._markerCache[key].options.passengerCount = count;
                        }
                    });
                }
            }"
            wire:ignore
        >
            <style>
                #passenger-cluster-map {
                    height: 500px;
                    background-color: #eee;
                    width: 100%;
                    min-width: 0;
                    z-index: 1;
                }
                .filament-main-content {
                    overflow: visible !important;
                }
            </style>
            <div id="passenger-cluster-map"></div>
        </div>
    </x-filament::card>
</x-filament-widgets::widget>