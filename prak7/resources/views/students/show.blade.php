@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Detail Mahasiswa</h2>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-bordered table-striped mb-0">
            <tr>
                <th style="width: 25%;" class="ps-4">NIM</th>
                <td>{{ $student->nim }}</td>
            </tr>
            <tr>
                <th class="ps-4">Nama Lengkap</th>
                <td>{{ $student->name }}</td>
            </tr>
            <tr>
                <th class="ps-4">Alamat</th>
                <td>{{ $student->address }}</td>
            </tr>
            <tr>
                <th class="ps-4">Jurusan (Major)</th>
                <td>{{ $student->major ? $student->major->name : '-' }}</td>
            </tr>
            <tr>
                <th class="ps-4">Mata Pelajaran (Subjects)</th>
                <td>
                    @if($student->subjects->count() > 0)
                        <ul class="mb-0 ps-3">
                            @foreach($student->subjects as $subject)
                                <li>{{ $subject->name }} <span class="text-muted">({{ $subject->sks }} SKS)</span></li>
                            @endforeach
                        </ul>
                    @else
                        <span class="text-muted fst-italic">Belum mengambil mata pelajaran</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th class="ps-4">Total SKS</th>
                <td><span class="badge bg-primary fs-6">{{ $student->subjects->sum('sks') }} SKS</span></td>
            </tr>
        </table>
    </div>
</div>
@endsection