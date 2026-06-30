<?php

namespace App\Http\Controllers\Api\Satria;

use App\Http\Controllers\Controller;
use App\Models\PassengerLog;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Illuminate\Support\Facades\Log;

class SyncController extends Controller
{
    public function syncFirebaseToDatabase(Request $request)
    {
        $logs = $request->all();
        
        
        foreach ($logs as $log) {
            $this->saveLog($log);
        }
        
        return response()->json(['message' => 'Data synced successfully.']);
    }
    
    public function triggerSync(Request $request)
    {
        try {
            $serviceAccount = config('firebase.projects.app.credentials');
            $databaseUrl = config('firebase.projects.app.database.url');
            
            if (!$databaseUrl) {
                throw new Exception('FIREBASE_DATABASE_URL is not set in the .env file.');
            }
            
            $firebase = (new Factory)
            ->withServiceAccount($serviceAccount)
            ->withDatabaseUri($databaseUrl);
            
            $database = $firebase->createDatabase();
            $reference = $database->getReference('passenger_logs');
            $snapshot = $reference->getSnapshot();
            
            if (!$snapshot->hasChildren()) {
                return response()->json(['message' => 'No new logs in Firebase to sync.']);
            }
            
            $logs = $snapshot->getValue();
            $syncCount = 0;
            
            foreach ($logs as $log) {
                if ($this->saveLog($log)) {
                    $syncCount++;
                }
            }
            
            $reference->remove();
            
            return response()->json(['message' => "Successfully synced {$syncCount} logs from Firebase."]);
            
            } catch (Throwable $e) {
                Log::error('Firebase Sync Error on trigger: ' . $e->getMessage());
                return response()->json(['message' => 'An error occurred during Firebase sync.', 'error' => $e->getMessage()], 500);
            }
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