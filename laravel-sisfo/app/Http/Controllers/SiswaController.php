<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:ADMIN,GURU')->except(['index', 'show']);
    }

    public function index()
    {
        $siswas = Siswa::all();
        return view('siswa.index', compact('siswas'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswas',
            'nama' => 'required',
            'kelas' => 'required',
            'jenis_kelamin' => 'required',
        ]);

        Siswa::create($request->all());
        return redirect()->route('siswa.index')->with('status', 'Siswa berhasil ditambahkan');
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $request->validate([
            'nis' => 'required|unique:siswas,nis,'.$id,
            'nama' => 'required',
            'kelas' => 'required',
            'jenis_kelamin' => 'required',
        ]);

        $siswa->update($request->all());
        return redirect()->route('siswa.index')->with('status', 'Siswa berhasil diupdate');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return redirect()->route('siswa.index')->with('status', 'Siswa berhasil dihapus');
    }
}