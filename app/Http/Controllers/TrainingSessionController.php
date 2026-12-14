<?php

namespace App\Http\Controllers;

use App\Models\TrainingSession;
use Illuminate\Http\Request;

class TrainingSessionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sessions = TrainingSession::withCount('attendances')
            ->orderBy('session_date', 'desc')
            ->get();

        return view('coach.sessions', compact('sessions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'session_name' => ['required', 'string', 'max:100'],
            'session_date' => ['required', 'date'],
            'time'         => ['nullable'],
            'location'     => ['nullable', 'string', 'max:150'],
        ]);

        $session = TrainingSession::create([
            'session_name' => $validated['session_name'],
            'session_date' => $validated['session_date'],
            'time'         => $validated['time'] ?? '07:00:00',
            'location'     => $validated['location'] ?? 'Lapangan Randu, Rancamaya',
        ]);

        return redirect()
            ->route('coach.attendances.index', ['session_id' => $session->id])
            ->with('success', 'Sesi latihan baru berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $session = TrainingSession::findOrFail($id);

        $validated = $request->validate([
            'session_name' => ['required', 'string', 'max:100'],
            'session_date' => ['required', 'date'],
            'time'         => ['nullable'],
            'location'     => ['nullable', 'string', 'max:150'],
        ]);

        $session->update($validated);

        return back()->with('success', 'Sesi latihan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $session = TrainingSession::findOrFail($id);
        $session->delete();

        return redirect()
            ->route('coach.attendances.index')
            ->with('success', 'Sesi latihan berhasil dihapus!');
    }
}
