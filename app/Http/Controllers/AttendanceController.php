<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\RouteAssignment;
use App\Models\SchoolRoute;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $routeQuery = SchoolRoute::query()->orderBy('name');

        if ($user->role === 'monitor') {
            $routeQuery->where('monitor_id', $user->id);
        }

        $routes = $routeQuery->get();
        $routeIds = $routes->pluck('id');

        return view('attendance.index', [
            'routes' => $routes,
            'students' => User::with('assignments')->where('role', 'student')->whereHas('assignments', fn ($query) => $query->whereIn('school_route_id', $routeIds))->orderBy('name')->get(),
            'attendances' => Attendance::with(['schoolRoute', 'student', 'recorder'])->whereIn('school_route_id', $routeIds)->latest('attendance_date')->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'school_route_id' => ['required', 'exists:school_routes,id'],
            'student_id' => ['required', 'exists:users,id'],
            'attendance_date' => ['required', 'date'],
            'status' => ['required', 'in:present,absent,justified'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();
        $route = SchoolRoute::findOrFail($data['school_route_id']);

        if ($user->role === 'monitor' && (int) $route->monitor_id !== (int) $user->id) {
            abort(403);
        }

        $assigned = RouteAssignment::where('school_route_id', $route->id)->where('student_id', $data['student_id'])->exists();
        if (! $assigned) {
            throw ValidationException::withMessages(['student_id' => 'El estudiante no está asignado a esta ruta.']);
        }

        Attendance::updateOrCreate(
            ['school_route_id' => $route->id, 'student_id' => $data['student_id'], 'attendance_date' => $data['attendance_date']],
            ['status' => $data['status'], 'notes' => $data['notes'] ?? null, 'recorded_by' => $user->id]
        );

        return back()->with('success', 'Asistencia guardada correctamente.');
    }
}
