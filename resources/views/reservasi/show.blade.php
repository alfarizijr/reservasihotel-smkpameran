@extends('layouts.app')
@section('title', 'Detail Reservasi')
@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Pengaduan') }}</div>
                <div class="card-body">
    


<div class="row">
        <div class="form-group">
            <strong>Nama Tamu :</strong>
            {{ $reservasi->nama_tamu }}
        </div>
        <div class="form-group">
            <strong>Nama Pemesan :</strong>
            {{ $reservasi->nama_pemesan }}
        </div>
        
        <div class="form-group">
            <strong>Tanggal Check In :</strong>
            {{ $reservasi->tgl_checkin }}
        </div>
        <div class="form-group">
            <strong>Tanggal Check Out :</strong>
            {{ $reservasi->tgl_checkout }}
        </div>
        <div class="form-group">
            <strong>Email :</strong>
            {{ $reservasi->email }}
        </div>
        <div class="form-group">
            <strong>Nomor Hp :</strong>
            {{ $reservasi->nomor_hp }}
        </div>

        <div class="form-group">
            <strong>Jumlah Kamar :</strong>
            {{ $reservasi->jml_kamar }}
        </div>

        <div class="form-group">
            <strong>Lama Menginap :</strong>
            {{ $reservasi->lama_menginap }} Hari
        </div>

        <div class="form-group">
            <strong>Total :</strong>
            Rp. {{ $reservasi->total }}
        </div>
    </div>
</div>
<a class="btn btn-primary" href="{{ route('reservasi.index') }}"> Back</a>

    </div>
</div>
    
</div>

</div>





</div>
@endsection