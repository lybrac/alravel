<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Student;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::withCount('students')->get();
        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('subjects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'sks' => 'required|integer',
            'day' => 'nullable',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
            'room' => 'nullable',
        ]);

        Subject::create($request->all());
        return redirect()->route('subjects.index')->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(Subject $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'name' => 'required',
            'sks' => 'required|integer',
            'day' => 'nullable',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
            'room' => 'nullable',
        ]);

        $subject->update($request->all());
        return redirect()->route('subjects.index')->with('success', 'Mata kuliah berhasil diupdate.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('subjects.index')->with('success', 'Mata kuliah dihapus.');
    }

    // Menampilkan daftar mahasiswa yang mengambil mata kuliah tertentu
    public function students(Subject $subject)
    {
        $students = $subject->students; // Relasi many-to-many
        return view('subjects.students', compact('subject', 'students'));
    }
}