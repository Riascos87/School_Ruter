<?php

namespace App\Http\Controllers;

use App\Models\TransportRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransportRequestController extends Controller
{
    private const TYPES = [
        'driver' => ['driver_route', 'driver_monitor'],
        'monitor' => ['monitor_route', 'monitor_driver'],
        'guardian' => ['student_route'],
    ];

    public function index(Request $request): View
    {
        $user = $request->user();
        $query = TransportRequest::with(['requester', 'reviewer'])->latest();
        if ($user->role !== 'administrator') {
            $query->where('requester_id', $user->id);
        }

        return view('requests.index', [
            'requests' => $query->paginate(20),
            'availableTypes' => self::TYPES[$user->role] ?? [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:driver_route,driver_monitor,monitor_route,monitor_driver,student_route'],
            'direction' => ['nullable', 'in:outbound,return'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $allowed = self::TYPES[$request->user()->role] ?? [];
        if (! in_array($data['type'], $allowed, true)) {
            throw ValidationException::withMessages(['type' => 'No puedes crear este tipo de solicitud.']);
        }

        TransportRequest::create([
            'requester_id' => $request->user()->id,
            'type' => $data['type'],
            'details' => ['direction' => $data['direction'] ?? null, 'note' => $data['note'] ?? null],
        ]);

        return back()->with('success', 'Solicitud enviada al administrador.');
    }

    public function review(Request $request, TransportRequest $transportRequest): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'review_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $transportRequest->update([
            'status' => $data['status'],
            'review_note' => $data['review_note'] ?? null,
            'reviewed_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Solicitud actualizada.');
    }
}
