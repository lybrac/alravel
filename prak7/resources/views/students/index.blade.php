@extends('layouts.app') 
  
@section('content') 
<div class="d-flex justify-content-between align-items-center mb-4"> 
    <h2>Daftar Mahasiswa</h2> 
    <a href="{{ route('students.create') }}" class="btn btn-primary">Tambah Mahasiswa</a> 
</div> 
  
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive"> 
            <table class="table table-striped table-hover mb-0 align-middle"> 
                <thead class="table-light"> 
                    <tr> 
                        <th>NIM</th> 
                        <th>Nama</th> 
                        <th>Jurusan</th> 
                        <th>Mata Kuliah</th> 
                        <th class="text-center">Total SKS</th> 
                        <th class="text-center">Aksi</th> 
                    </tr> 
                </thead> 
                <tbody> 
                    @forelse($students as $student) 
                    <tr> 
                        <td>{{ $student->nim }}</td> 
                        <td>{{ $student->name }}</td> 
                        <td>{{ $student->major ? $student->major->name : '-' }}</td> 
                        <td> 
                            @foreach($student->subjects as $subject) 
                                <span class="badge bg-secondary me-1">{{ $subject->name }}</span> 
                            @endforeach 
                        </td> 
                        <td class="text-center">
                            <span class="badge bg-success">{{ $student->subjects->sum('sks') }}</span>
                        </td> 
                        <td class="text-center"> 
                            <a href="{{ route('students.show', $student->id) }}" class="btn btn-info btn-sm text-white">Detail</a> 
                            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm">Edit</a> 
                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline"> 
                                @csrf 
                                @method('DELETE') 
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button> 
                            </form> 
                        </td> 
                    </tr> 
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Belum ada data mahasiswa.</td>
                    </tr>
                    @endforelse 
                </tbody> 
            </table> 
        </div> 
    </div>
</div>
@endsection