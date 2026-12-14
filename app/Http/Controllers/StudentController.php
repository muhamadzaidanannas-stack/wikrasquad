<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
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
        $request->validate([
            'nis'                 => 'required|unique:students,nis|unique:users,username',
            'name'                => 'required|string|max:100',
            'class_id'            => 'required|exists:classes,id',
            'student_category_id' => 'required|exists:student_categories,id',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'username' => $request->nis,
                'password' => Hash::make($request->nis),
                'role'     => 'player',
            ]);

            Student::create([
                'user_id'             => $user->id,
                'nis'                 => $request->nis,
                'name'                => $request->name,
                'class_id'            => $request->class_id,
                'student_category_id' => $request->student_category_id,
            ]);
        });

        return back()->with('success', 'Siswa berhasil ditambahkan! Login pakai NIS sebagai username & password.');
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
        $student = Student::findOrFail($id);

        $data = $request->validate([
            'nis'                 => 'required|unique:students,nis,' . $student->id . '|unique:users,username,' . $student->user_id,
            'name'                => 'required|string|max:100',
            'class_id'            => 'required|exists:classes,id',
            'student_category_id' => 'required|exists:student_categories,id',
        ]);

        $student->update($data);

        // Ikut perbarui username login jika NIS diubah
        $student->user?->update([
            'username' => $request->nis,
        ]);

        return back()->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->user?->delete();
        $student->delete();

        return back()->with('success', 'Siswa berhasil dihapus!');
    }
}
