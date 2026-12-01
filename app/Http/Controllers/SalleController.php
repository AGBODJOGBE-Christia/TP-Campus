<?php
namespace App\Http\Controllers;

use App\Models\Salle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SalleController extends Controller
{
    public function close(Request $request, Salle $salle): RedirectResponse
    {
        Gate::authorize('manage-salles');

        $validated = $request->validate([
            'motif' => ['required', 'string', 'max:255'],
        ]);

        $salle->update([
            'status' => 'fermee',
            'motif' => $validated['motif'],
        ]);

        return redirect('/');
    }

    public function open(Salle $salle): RedirectResponse
    {
        Gate::authorize('manage-salles');

        $salle->update([
            'status' => 'ouverte',
            'motif' => null,
        ]);

        return redirect('/');
    }
}



