@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <h2>Edit Produk</h2>

    @if ($errors->any())
        <div style="color:red">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- Laravel butuh ini untuk method PUT/UPDATE --}}

        <div>
            <label>Nama Produk:</label><br>
            {{-- value diisi dengan data lama --}}
            <input type="text" name="name" value="{{ old('name', $product->name) }}">
        </div>
        <br>
        <div>
            <label>Harga:</label><br>
            <input type="number" name="price" value="{{ old('price', $product->price) }}">
        </div>
        <br>
        <div>
            <label>Deskripsi:</label><br>
            <textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea>
        </div>
        <br>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('products.index') }}" class="btn">Batal</a>
    </form>
@endsection