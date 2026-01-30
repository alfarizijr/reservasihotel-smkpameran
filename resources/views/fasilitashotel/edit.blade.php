@extends('layouts.app')
@section('title', 'Edit Fasilitas Hotel')
@section('content')

<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h3>Edit Fasilitas Hotel</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('fasilitashotel.update', $fasilitashotel->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')


            <div class="form-group mb-3">
                <label for="nama_fasilitas_hotel">Nama Fasilitas Hotel</label>
                <input type="text" name="nama_fasilitas_hotel" class="form-control" value="{{ $fasilitashotel->nama_fasilitas_hotel }}" required> 

                @error('nama_fasilitas_hotel')
                    <div class="mt-1">
                        <span class="text-danger">{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="foto" class="form-label">Foto</label>
                <input class="form-control" type="file" name="foto" id="foto">
                <img src="/foto/{{ $fasilitashotel->foto }}" width="300px">
              </div>

              <div class="form-group mb-3">
                <label for="keterangan">Keterangan</label>
                <input type="text" name="keterangan" class="form-control" value="{{  $fasilitashotel->keterangan }}" required> 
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