@extends('layouts.app')
@section('title', 'Edit Fasilitas')
@section('content')

<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h3>Edit Fasilitas</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('fasilitaskamar.update', $fasilitaskamar->id) }}" method="POST">
            @csrf
            @method('PUT')
            

            <div class="form-group mb-3">
                <label for="nama_fasilitas">Nama Fasilitas</label>
                <input type="text" name="nama_fasilitas" class="form-control" value="{{ old('nama_fasilitas', $fasilitaskamar->nama_fasilitas) }}" required> 
            </div>

            <div class="form-group d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="{{ route('fasilitaskamar.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            

            </form>
        </div>
    </div>
</div>
    
@endsection