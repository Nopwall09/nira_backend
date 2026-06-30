<?php

namespace App\Http\Controllers\Api\Ceria;

use App\Http\Controllers\Controller;
use App\Models\DailyScan;
use App\Models\Driver;
use App\Models\Route;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function assignedStudents(Request $request)
    {
        $driver = Driver::where('user_id', $request->user()->id)->firstOrFail();
        $routes = Route::with(['student.user'])->where('driver_id', $driver->id)->get();
        
        
        $students = $routes->map(function ($route) {
            return $route->student;
            });
            
            return response()->json($students);
        }
        
        public function recordScan(Request $request)
        {
            $request->validate(['student_id' => 'required|exists:students,id']);
            
            $driver = Driver::where('user_id', $request->user()->id)->firstOrFail();
            
            $scan = DailyScan::create([
            'student_id' => $request->student_id,
            'driver_id' => $driver->id,
            'scanned_at' => now(),
            ]);
            
            return response()->json($scan, 201);
        }
        
        public function updateLocation(Request $request)
        {
            $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            ]);
            
            $driver = Driver::where('user_id', $request->user()->id)->firstOrFail();
            $route = Route::where('driver_id', $driver->id)->first();
            $fleetId = $route ? $route->fleet_id : null;
            
            $database = app('firebase.database');
            $reference = $database->getReference('realtime_locations/' . $driver->id);
            
            $reference->set([
            'fleet_id' => $fleetId,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'updated_at' => now()->toIso8601String(),
            ]);
            
            return response()->json(['message' => 'Location updated successfully.']);
        }
        
        public function scannedStudentsToday(Request $request)
        {
            $driver = Driver::where('user_id', $request->user()->id)->firstOrFail();
            $today = now()->toDateString();

            $scans = DailyScan::with(['student.user'])
                ->where('driver_id', $driver->id)
                ->whereDate('scanned_at', $today)
                ->get()
                ->map(function ($scan) {
                    $student = $scan->student;
                    $student->scanned_at = $scan->scanned_at;
                    return $student;
                });

            return response()->json($scans);
        }
    }
