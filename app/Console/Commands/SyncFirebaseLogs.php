<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Kreait\Firebase\Factory;
use App\Models\PassengerLog;
use Illuminate\Support\Facades\Log;

class SyncFirebaseLogs extends Command
{
    protected $signature = 'firebase:sync-logs';
    protected $description = 'Sync passenger logs from Firebase to the local database';
    
    
    public function handle()
    {
        $this->info('Starting Firebase logs sync...');
        
        try {
            $serviceAccount = config('firebase.projects.app.credentials');
            $databaseUrl = config('firebase.projects.app.database.url');
            
            if (!$databaseUrl) {
                $this->error('FIREBASE_DATABASE_URL is not set in the .env file.');
                return 1; // Return error code
            }
            
            $firebase = (new Factory)
            ->withServiceAccount($serviceAccount)
            ->withDatabaseUri($databaseUrl);
            
            $database = $firebase->createDatabase();
            $reference = $database->getReference('passenger_logs');
            $snapshot = $reference->getSnapshot();
            
            if (!$snapshot->hasChildren()) {
                $this->info('No new logs in Firebase to sync.');
                return 0; // Return success code
            }
            
            $logs = $snapshot->getValue();
            $syncCount = 0;
            
            foreach ($logs as $log) {
                if ($this->saveLog($log)) {
                    $syncCount++;
                }
            }
            
            $reference->remove();
            
            $this->info("Successfully synced {$syncCount} logs from Firebase.");
            
            } catch (Throwable $e) {
                Log::error('Firebase Sync Error from Artisan Command: ' . $e->getMessage());
                $this->error('An error occurred during Firebase sync. Check the logs.');
                return 1; // Return error code
            }
            
            return 0; // Return success code
        }
        
        private function saveLog(?array $log): bool
        {
            if (!is_array($log) || !isset($log['log_id']) || !isset($log['driver_id'])) {
                return false;
            }
            
            PassengerLog::updateOrCreate(
                [
                    'log_id' => $log['log_id']
                ],
                [
                    'driver_id' => $log['driver_id'],
                    'fleet_id' => $log['fleet_id'],
                    'date' => $log['date'],
                    'type' => $log['type'],
                    'school_mode' => $log['school_mode'] ?? null,
                    'school_id' => $log['school_id'] ?? null,
                    'count' => $log['count'],
                    'location_lat' => $log['location_lat'],
                    'location_long' => $log['location_long'],
                    'location_name' => $log['location_name'],
                    'last_synced_at' => now(),
                ]
            );
            
            return true;
        }
        
        
    }