<?php

namespace App\Http\Controllers;

use App\Models\SchoolRoute;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SchoolRouteController extends Controller
{
    public function index(): View
    {
        $routes = SchoolRoute::with(['driver', 'monitor'])
            ->latest()
            ->paginate(10);

        return view('routes.index', compact('routes'));
    }

    public function create(): View
    {
        return view('routes.create', $this->routePeople());
    }

    public function store(Request $request): RedirectResponse
    {
        SchoolRoute::create($this->validatedData($request));

        return redirect()
            ->route('routes.index')
            ->with('success', 'La ruta fue creada correctamente.');
    }

    public function show(SchoolRoute $schoolRoute): View
    {
        $schoolRoute->load([
            'driver',
            'monitor',
            'students',
            'attendances',
        ]);

        return view('routes.show', compact('schoolRoute'));
    }

    public function edit(SchoolRoute $schoolRoute): View
    {
        return view(
            'routes.edit',
            array_merge(
                ['schoolRoute' => $schoolRoute],
                $this->routePeople()
            )
        );
    }

    public function update(
        Request $request,
        SchoolRoute $schoolRoute
    ): RedirectResponse {
        $schoolRoute->update(
            $this->validatedData($request, $schoolRoute)
        );

        return redirect()
            ->route('routes.index')
            ->with('success', 'La ruta fue actualizada correctamente.');
    }

    public function destroy(SchoolRoute $schoolRoute): RedirectResponse
    {
        $schoolRoute->delete();

        return redirect()
            ->route('routes.index')
            ->with('success', 'La ruta fue eliminada correctamente.');
    }

    private function routePeople(): array
    {
        $drivers = User::query()
            ->where('role', 'driver')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $monitors = User::query()
            ->where('role', 'monitor')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return compact('drivers', 'monitors');
    }

    private function validatedData(
        Request $request,
        ?SchoolRoute $schoolRoute = null
    ): array {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'direction' => ['required', Rule::in(['outbound', 'return'])],
            'institution' => ['required', 'string', 'max:120'],
            'destination' => ['required', 'string', 'max:200'],
            'itinerary' => ['required', 'string', 'max:2000'],
            'driver_id' => [
                'required',
                Rule::exists('users', 'id')
                    ->where('role', 'driver')
                    ->where('status', 'active'),
            ],
            'monitor_id' => [
                'nullable',
                Rule::exists('users', 'id')
                    ->where('role', 'monitor')
                    ->where('status', 'active'),
            ],
        ]);

        $query = SchoolRoute::query()
            ->where('driver_id', $data['driver_id'])
            ->where('direction', $data['direction']);

        if ($schoolRoute) {
            $query->whereKeyNot($schoolRoute->id);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'driver_id' => 'Este conductor ya tiene una ruta en esa dirección.',
            ]);
        }

        if ($data['monitor_id'] ?? null) {
            $query = SchoolRoute::query()
                ->where('monitor_id', $data['monitor_id'])
                ->where('direction', $data['direction']);

            if ($schoolRoute) {
                $query->whereKeyNot($schoolRoute->id);
            }

            if ($query->exists()) {
                throw ValidationException::withMessages([
                    'monitor_id' => 'Este monitor ya tiene una ruta en esa dirección.',
                ]);
            }
        }

        return $data;
    }
}