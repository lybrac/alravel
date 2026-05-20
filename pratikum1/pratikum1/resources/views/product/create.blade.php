@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
    <h2>Tambah Produk Baru</h2>

    {{-- Tampilkan error validasi --}}
    @if ($errors->any())
        <div style="color:red">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf {{-- Token keamanan, wajib ada di setiap form --}}

        <div>
            <label>Nama Produk:</label><br>
            <input type="text" name="name" value="{{ old('name') }}"
                   placeholder="Masukkan nama produk">
        </div>
        <br>
        <div>
            <label>Harga:</label><br>
            <input type="number" name="price" value="{{ old('price') }}"
                   placeholder="Masukkan harga">
        </div>
        <br>
        <div>
            <label>Deskripsi:</label><br>
            <textarea name="description" rows="4"
                      placeholder="Masukkan deskripsi">{{ old('description') }}</textarea>
        </div>
        <br>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('products.index') }}" class="btn">Batal</a>
    </form>
@endsection