<?php

namespace App\Http\Controllers;

use App\Models\Development;
use App\Models\SchoolRoute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DevelopmentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $routes = SchoolRoute::query()->orderBy('name');
        $developments = Development::with(['schoolRoute', 'reporter'])->latest();

        if ($user->role === 'monitor') {
            $routes->where('monitor_id', $user->id);
            $developments->whereHas('schoolRoute', fn ($query) => $query->where('monitor_id', $user->id));
        }

        return view('developments.index', [
            'routes' => $routes->get(),
            'developments' => $developments->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'school_route_id' => ['required', 'exists:school_routes,id'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $user = $request->user();
        $route = SchoolRoute::findOrFail($data['school_route_id']);
        if ($user->role === 'monitor' && (int) $route->monitor_id !== (int) $user->id) {
            abort(403);
        }

        Development::create(['school_route_id' => $route->id, 'reported_by' => $user->id, 'message' => $data['message']]);
        return back()->with('success', 'Novedad enviada correctamente.');
    }
}
