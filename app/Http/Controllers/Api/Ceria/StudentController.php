<?php

namespace App\Http\Controllers\Api\Ceria;

use App\Http\Controllers\Controller;
use App\Models\Route;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function profile(Request $request)
    {
        $student = Student::with('user')->where('user_id', $request->user()->id)->firstOrFail();
        
        
        return response()->json($student);
    }
    
    public function updateProfile(Request $request)
    {
        $request->validate([
        'name' => 'required|string|max:255',
        'nis' => 'required|string|max:255',
        'pickup_address' => 'nullable|string|max:255',
        'pickup_lat' => 'nullable|numeric',
        'pickup_lon' => 'nullable|numeric',
        ]);
        
        $user = $request->user();
        $student = Student::where('user_id', $user->id)->firstOrFail();
        
        $user->update(['name' => $request->name]);
        $student->update($request->only(['nis', 'pickup_address', 'pickup_lat', 'pickup_lon']));
        
        return response()->json($student->fresh('user'));
    }
    
    public function route(Request $request)
    {
        $student = Student::where('user_id', $request->user()->id)->firstOrFail();
        $route = Route::with(['driver.user', 'fleet'])->where('student_id', $student->id)->firstOrFail();
        
        return response()->json($route);
    }
    
    
}
