@extends('layouts.app')
@section('title', 'Tambah Fasilitas Hotel')
@section('content')

<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h3>Tambah Fasilitas Hotel</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('fasilitashotel.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="form-group mb-3">
                <label for="nama_fasilitas_hotel">Nama Fasilitas Hotel</label>
                <input type="text" name="nama_fasilitas_hotel" class="@error('nama_fasilitas_hotel') is-invalid @enderror form-control" value="{{ old('nama_fasilitas_hotel') }}" required> 

                @error('nama_fasilitas_hotel')
                    <div class="mt-1">
                        <span class="text-danger">{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="foto" class="form-label">Foto</label>
                <input class="form-control" type="file" name="foto" id="foto">
              </div>

              <div class="form-group mb-3">
                <label for="keterangan">Keterangan</label>
                <input type="text" name="keterangan" class="@error('keterangan') is-invalid @enderror form-control" value="{{ old('keterangan') }}" required> 
            </div>

            <div class="form-group d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="{{ route('fasilitashotel.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            

            </form>
        </div>
    </div>
</div>
    
@endsection