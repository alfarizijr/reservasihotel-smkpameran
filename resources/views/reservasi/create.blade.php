@extends('layouts.app')
@section('title', 'Reservasi')
@section('content')

<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h3>Reservasi</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('reservasi.store') }}" method="post">
            @csrf

            @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">


            <div class="form-group mb-3">
                <label for="nama_tamu">Nama Tamu</label>
                <input type="text" name="nama_tamu" id="nama_tamu" value="{{ old('nama_tamu') }}" class="form-control"  required> 

                
            </div>
            <div class="form-group mb-3">
                <label for="nama_pemesan">Nama Pemesan</label>
                <input type="text" name="nama_pemesan" id="nama_pemesan" class="form-control" value="{{ Auth::user()->name }}" required> 
            </div>
            <div class="form-group mb-3">
                <label for="kamar_id">Tipe Kamar</label>
                <select required="" name="kamar_id" id="kamar_id" class="form-control">
                    <option disabled="" selected="">- PILIH TIPE KAMAR -</option>
                    @foreach($tipekamar as $row)
                      <option value="{{ $row->id }}">{{ $row->nama_tipe }} </option>
                    @endforeach
                  </select>            
                </div>
           
            
            <div class="form-group mb-3">
                <label for="tgl_checkin">Tanggal Check In</label>
                <input type="date" name="tgl_checkin" value="{{ old('tgl_checkin') }}"  class="form-control"  required> 
            </div>

            <div class="form-group mb-3">
                <label for="tgl_checkout">Tanggal Check Out</label>
                <input type="date" name="tgl_checkout" class="form-control" value="{{ old('tgl_checkout') }}"  required> 
            </div>
            

            <div class="form-group mb-3">
                <label for="email">Email</label>
                <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}">
            </div>

            <div class="form-group mb-3">
                <label for="nomor_hp">Nomor Hp</label>
                <input type="text" name="nomor_hp" class="form-control" value="{{ old('nomor_hp') }}"  required> 
            </div>

            <div class="form-group mb-3">
                <label for="jml_kamar">Jumlah Kamar</label>
                <input type="text" name="jml_kamar" value="{{ old('jml_kamar') }}" class="form-control" required> 
            </div>
            
            <div class="form-group d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="{{ route('reservasi.index') }}" class="btn btn-secondary">Kembali</a>
            </div>

            </form>
        </div>
    </div>
</div>
    
@endsection