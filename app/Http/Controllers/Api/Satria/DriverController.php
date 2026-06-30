<?php

namespace App\Http\Controllers\Api\Satria;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Fleet;
use App\Models\PassengerLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DriverController extends Controller
{
    public function availableFleets()
    {
        $fleets = Fleet::where('type', 'Satria')->get();
        return response()->json($fleets);
    }
    
    
    public function logPassenger(Request $request)
    {
        $request->validate([
        'fleet_id' => 'required|exists:fleets,id',
        'type' => 'required|in:student,general',
        'date' => 'required|date',
        'count' => 'required|integer',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
        'location_name' => 'nullable|string',
        ]);
        
        $driver = Driver::where('user_id', $request->user()->id)->firstOrFail();
        
        $log = PassengerLog::create([
        'driver_id' => $driver->id,
        'fleet_id' => $request->fleet_id,
        'date' => $request->date,
        'count' => $request->count,
        'type' => $request->type,
        'location_lat' => $request->latitude,
        'location_long' => $request->longitude,
        'location_name' => $request->location_name,
        'last_synced_at' => now(),
        ]);
        
        return response()->json($log, 201);
    }
    
    public function logSchoolPassenger(Request $request)
    {
        $request->validate([
        'school_id' => 'required|exists:schools,id',
        'fleet_id' => 'required|exists:fleets,id',
        'type' => 'required|in:student,general',
        'date' => 'required|date',
        'count' => 'required|integer',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
        'location_name' => 'nullable|string',
        ]);
        
        $driver = Driver::where('user_id', $request->user()->id)->firstOrFail();
        
        PassengerLog::create([
        'driver_id' => $driver->id,
        'fleet_id' => $request->fleet_id,
        'school_id' => $request->school_id,
        'date' => $request->date,
        'count' => $request->count,
        'type' => $request->type,
        'location_lat' => $request->latitude,
        'location_long' => $request->longitude,
        'location_name' => $request->location_name,
        'last_synced_at' => now(),
        ]);
        
        return response()->json(['message' => 'School passenger logged successfully'], 201);
    }
    
    public function getHistory(Request $request)
    {
        $request->validate([
        'start_date' => 'required|date_format:Y-m-d',
        'end_date' => 'required|date_format:Y-m-d|after_or_equal:start_date',
        ]);
        
        $driver = Driver::where('user_id', $request->user()->id)->firstOrFail();
        
        // Base query for the given date range and driver
        $query = PassengerLog::with(['school', 'fleet'])
        ->where('driver_id', $driver->id)
        ->whereBetween('date', [$request->start_date, $request->end_date]);
        
        // We get all relevant logs once to calculate summaries
        $allHistoryForPeriod = $query->get();
        
        // Calculate summaries by SUMMING the 'count' column
        $totalGeneral = $allHistoryForPeriod->where('type', 'general')->sum('count');
        $totalStudent = $allHistoryForPeriod->where('type', 'student')->sum('count');
        
        $perSchool = $allHistoryForPeriod->where('type', 'student')
            ->groupBy('school.name')
            ->map(function ($group) {
                if ($group->first()->school) {
                    $depart = $group->where('school_mode', 'depart')->sum('count');
                    $return = $group->where('school_mode', 'return')->sum('count');
                    return [
                        'school_name' => $group->first()->school->name,
                        'depart' => $depart,
                        'return' => $return,
                    ];
                }
                return null;
            })
            ->filter()
            ->values();

        $summary = [
            'total_general' => $totalGeneral,
            'total_student' => $totalStudent,
            'per_school' => $perSchool,
        ];
            
            // Get the detailed logs for the response, ordered by date
            // Note: we re-query to apply pagination if needed in the future,
            // or just use the already fetched collection. For simplicity, we use the collection.
            $logs = $allHistoryForPeriod->sortByDesc('date')->values()->all();
            
            return response()->json([
            'summary' => $summary,
            'logs' => $logs,
            ]);
        }
        
        // Endpoint untuk menerima data rekap dari aplikasi Android
        public function syncRekapFromFirebase(Request $request)
        {
            // Validasi data (pastikan format sesuai kebutuhan)
            $request->validate([
            'rekap' => 'required|array',
            ]);
            $rekapData = $request->input('rekap');
            // Contoh struktur rekapData: [ { 'date': '2025-08-01', 'driver_id': 1, 'type': 'general', 'count': 10, ... }, ... ]
            $inserted = [];
            foreach ($rekapData as $item) {
                try {
                    \App\Models\PassengerLog::updateOrCreate(
                    [
                    'date' => $item['date'],
                    'driver_id' => $item['driver_id'],
                    'type' => $item['type'],
                    'school_id' => $item['school_id'] ?? null,
                    'fleet_id' => $item['fleet_id'] ?? null,
                    ],
                    [
                    'count' => $item['count'],
                    'location_lat' => $item['location_lat'] ?? null,
                    'location_long' => $item['location_long'] ?? null,
                    'location_name' => $item['location_name'] ?? null,
                    'updated_at' => now(),
                    ]
                    );
                    $inserted[] = $item;
                    } catch (Exception $e) {
                        Log::error('Sync rekap error: ' . $e->getMessage(), $item);
                    }
                }
                return response()->json(['status' => 'ok', 'inserted' => $inserted], 200);
            }
            
            
        }
