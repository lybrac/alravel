@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
<h1>Detail Mahasiswa</h1>

<table class="table table-bordered">
    <tr>
        <th style="width: 150px;">NIM</th>
        <td>{{ $student->nim }}</td>
    </tr>
    <tr>
        <th>Nama</th>
        <td>{{ $student->nama }}</td>
    </tr>
    <tr>
        <th>Jurusan</th>
        <td>{{ $student->jurusan }}</td>
    </tr>
    <tr>
        <th>Email</th>
        <td>{{ $student->email }}</td>
    </tr>
    <tr>
        <th>No. HP</th>
        <td>{{ $student->no_hp ?? '-' }}</td>
    </tr>
    <tr>
        <th>Alamat</th>
        <td>{{ $student->alamat ?? '-' }}</td>
    </tr>
    <tr>
        <th>Dibuat</th>
        <td>{{ $student->created_at->format('d-m-Y H:i') }}</td>
    </tr>
    <tr>
        <th>Diupdate</th>
        <td>{{ $student->updated_at->format('d-m-Y H:i') }}</td>
    </tr>
</table>

<a href="{{ route('students.index') }}" class="btn btn-secondary">Kembali</a>
<a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Edit</a>
@endsection
