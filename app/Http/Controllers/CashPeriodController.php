<?php

namespace App\Http\Controllers;

use App\Models\CashPeriod;
use Illuminate\Http\Request;

class CashPeriodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
            'period_name'      => ['required', 'string', 'max:100'],
            'mandatory_amount' => ['required', 'integer', 'min:0'],
        ]);

        $period = CashPeriod::create([
            'period_name'      => $validated['period_name'],
            'month'            => now()->month,
            'year'             => now()->year,
            'mandatory_amount' => $validated['mandatory_amount'],
        ]);

        return redirect()
            ->route('cash.index', ['period_id' => $period->id])
            ->with('success', 'Periode kas baru berhasil ditambahkan!');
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $period = CashPeriod::findOrFail($id);
        $period->delete();

        return redirect()
            ->route('cash.index')
            ->with('success', 'Periode kas berhasil dihapus!');
    }
}
