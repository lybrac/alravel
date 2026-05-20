@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
    <h2>Daftar Produk</h2>

    {{-- Tombol tambah data --}}
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
    <br><br>

    {{-- Tabel data --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $index => $product)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $product->name }}</td>
                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td>{{ $product->description }}</td>
                <td>
                    {{-- Tombol Edit --}}
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Edit</a>

                    {{-- Tombol Hapus --}}
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                          style="display:inline"
                          onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection