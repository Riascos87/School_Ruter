<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommunityController extends Controller
{
    public function index(): View
    {
        return view('community.index', [
            'users' => User::query()->orderBy('status')->orderBy('role')->orderBy('name')->paginate(25),
        ]);
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['active', 'rejected'])],
        ]);

        if ($user->role !== 'administrator' || $user->status !== 'pending') {
            return back()->with('error', 'Solo pueden aprobarse o rechazarse administradores pendientes.');
        }

        $user->update(['status' => $data['status']]);

        return back()->with('success', $data['status'] === 'active'
            ? 'Administrador aprobado correctamente.'
            : 'Solicitud de administrador rechazada.');
    }
}
