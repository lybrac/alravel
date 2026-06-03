@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Daftar Mata Kuliah</h2>
    <a href="{{ route('subjects.create') }}" class="btn btn-primary">Tambah Mata Kuliah</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Jadwal</th>
                        <th class="text-center">Jumlah Mahasiswa</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subjects as $index => $subject)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold">{{ $subject->name }}</td>
                        <td>{{ $subject->sks }}</td>
                        <td>
                            @if($subject->day && $subject->start_time)
                                <span class="badge bg-info text-dark">
                                    {{ $subject->day }}, {{ \Carbon\Carbon::parse($subject->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($subject->end_time)->format('H:i') }}
                                    @if($subject->room) ({{ $subject->room }}) @endif
                                </span>
                            @else
                                <span class="text-muted fst-italic">- belum diatur -</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge bg-secondary rounded-pill">{{ $subject->students_count ?? $subject->students->count() }}</span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('subjects.show', $subject->id) }}" class="btn btn-info btn-sm text-white">Detail</a>
                            <a href="{{ route('subjects.edit', $subject->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus mata kuliah ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data mata kuliah.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection