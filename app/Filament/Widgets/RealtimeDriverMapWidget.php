<?php
namespace App\Filament\Widgets;

use App\Models\Driver;
use App\Models\Fleet;
use Filament\Widgets\Widget;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;

class RealtimeDriverMapWidget extends Widget
{
    protected static string $view = 'filament.widgets.realtime-driver-map-widget';
    
    
    protected static ?string $pollingInterval = '5s';
    
    protected int | string | array $columnSpan = 'full';
    
    protected static ?string $heading = 'Posisi Real-time Sopir';
    
    public array $markers = [];
    
    public function mount(): void
    {
        $this->markers = $this->fetchMarkersData();
    }
    
    public function render(): View
    {
        $this->markers = $this->fetchMarkersData();
        return view(static::$view);
    }
    
    private function fetchMarkersData(): array
    {
        try {
            $database = app('firebase.database');
            $reference = $database->getReference('locations');
            $snapshot = $reference->getSnapshot();

            if (!$snapshot->hasChildren()) {
                return [];
            }

            $locations = $snapshot->getValue();

            // Now $locations keyed by fleet_id
            $latestLocationsByFleet = [];
            foreach ($locations as $fleetId => $location) {
                if (!isset($location['driver_id'], $location['timestamp'])) {
                    continue;
                }
                // If there are multiple updates per fleet, keep the latest
                if (!isset($latestLocationsByFleet[$fleetId]) || $location['timestamp'] > $latestLocationsByFleet[$fleetId]['timestamp']) {
                    $latestLocationsByFleet[$fleetId] = $location;
                }
            }

            if (empty($latestLocationsByFleet)) {
                return [];
            }

            $markers = [];
            $driverIds = array_column($latestLocationsByFleet, 'driver_id');
            $fleetIds = array_keys($latestLocationsByFleet);

            $drivers = Driver::with('user')->whereIn('id', $driverIds)->get()->keyBy('id');
            $fleets = Fleet::whereIn('id', $fleetIds)->get()->keyBy('id');

            foreach ($latestLocationsByFleet as $fleetId => $location) {
                if (!isset($location['lat'], $location['lng'])) {
                    continue;
                }

                $driverId = $location['driver_id'];
                $driver = $drivers->get($driverId);
                $fleet = $fleets->get($fleetId);

                $driverName = $driver ? ($driver->user->name ?? 'Sopir Tdk Dikenal') : 'Sopir Tdk Dikenal';
                $fleetName = $fleet ? "{$fleet->fleet_name} ({$fleet->plate_number})" : 'Armada Tdk Dikenal';

                $markers[] = [
                    'driverId' => $driverId,
                    'lat' => $location['lat'],
                    'lng' => $location['lng'],
                    'popup' => "<b>Sopir:</b> {$driverName}<br><b>Armada:</b> {$fleetName}"
                ];
            }

            return $markers;

        } catch (\Throwable $e) {
            Log::error('Firebase Realtime Map Error: ' . $e->getMessage());
            return [];
        }
    }
        
        
    }
