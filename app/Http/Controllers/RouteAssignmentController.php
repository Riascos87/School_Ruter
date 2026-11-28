<?php

namespace App\Http\Controllers;

use App\Models\RouteAssignment;
use App\Models\SchoolRoute;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RouteAssignmentController extends Controller
{
    public function index(): View
    {
        return view('assignments.index', [
            'assignments' => RouteAssignment::with(['student.guardian', 'schoolRoute'])->latest()->paginate(15),
            'students' => User::where('role', 'student')->where('status', 'active')->orderBy('name')->get(),
            'routes' => SchoolRoute::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'school_route_id' => ['required', 'exists:school_routes,id'],
            'student_id' => ['required', 'exists:users,id'],
        ]);

        $student = User::whereKey($data['student_id'])->where('role', 'student')->where('status', 'active')->first();
        $route = SchoolRoute::findOrFail($data['school_route_id']);

        if (! $student) {
            throw ValidationException::withMessages(['student_id' => 'Selecciona un estudiante activo.']);
        }

        $sameDirection = RouteAssignment::where('student_id', $student->id)
            ->whereHas('schoolRoute', fn ($query) => $query->where('direction', $route->direction))
            ->exists();

        if ($sameDirection) {
            throw ValidationException::withMessages(['student_id' => 'El estudiante ya tiene una ruta en esa dirección.']);
        }

        RouteAssignment::firstOrCreate($data);

        return back()->with('success', 'Estudiante asignado a la ruta correctamente.');
    }

    public function destroy(RouteAssignment $assignment): RedirectResponse
    {
        $assignment->delete();

        return back()->with('success', 'Asignación eliminada correctamente.');
    }
}
