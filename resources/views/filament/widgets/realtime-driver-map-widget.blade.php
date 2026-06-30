<x-filament-widgets::widget>
    <x-filament::card>
        <div class="mb-4">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                Lacak Armada Realtime
            </h2>
        </div>
        <div x-data="{
            map: null,
            markers: {},

            initMap: function() {
                if (this.map) return;

                const mapId = 'realtimemap-container-{{ $this->getId() }}';
                const kediriLat = -7.8202;
                const kediriLng = 112.0120;
                this.map = L.map(mapId).setView([kediriLat, kediriLng], 13);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href=&quot;https://www.openstreetmap.org/copyright&quot;>OpenStreetMap</a> contributors'
                }).addTo(this.map);

                this.$watch('$wire.markers', (newData) => {
                    this.updateMarkers(newData);
                });

                this.updateMarkers(this.$wire.markers);
            },

            updateMarkers: function(newMarkerData) {
                const busIcon = L.icon({
                    iconUrl: 'https://img.icons8.com/color/48/bus.png',
                    iconSize: [38, 38],
                });

                const updatedMarkerIds = new Set();

                if (Array.isArray(newMarkerData) && newMarkerData.length > 0) {
                    newMarkerData.forEach(data => {
                        if (data.lat && data.lng) {
                            const driverIdStr = String(data.driverId);
                            updatedMarkerIds.add(driverIdStr);

                            const latLng = [data.lat, data.lng];
                            const popupContent = data.popup;

                            if (this.markers[driverIdStr]) {
                                this.markers[driverIdStr].setLatLng(latLng);
                                this.markers[driverIdStr].setPopupContent(popupContent);
                            } else {
                                const marker = L.marker(latLng, { icon: busIcon })
                                    .addTo(this.map)
                                    .bindPopup(popupContent);
                                this.markers[driverIdStr] = marker;
                            }
                        }
                    });
                }

                for (const driverIdInMarkers in this.markers) {
                    if (!updatedMarkerIds.has(driverIdInMarkers)) {
                        this.markers[driverIdInMarkers].remove();
                        delete this.markers[driverIdInMarkers];
                    }
                }
            }
        }" x-init="initMap()" style="position: relative;">
            <div id="realtimemap-container-{{ $this->getId() }}" style="height: 500px; z-index: 1; border-radius: 0.5rem; background-color: #eee;"></div>
        </div>
    </x-filament::card>
</x-filament-widgets::widget>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIINfT/sYhRYsZTLsZ3tLL7qLz3kO5K5tK4=" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-200wB0iX/j8E5R8T/2eY+E+Y+Y+g+Y+g+K+G+Y+G+K=" crossorigin=""></script>
