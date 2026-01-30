@extends('layouts.app')
@section('content')
@section('title', 'Reservasi')


<div class="container mt-5">
    <div class="card-header">
        <h3>Data Reservasi</h3>
    </div>

    <div class="card-body">
        
        <table class="table table-striped table-hover">
            @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif
            <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Nama Tamu</th>
                <th>Nama Pemesan</th>
                <th>Tgl Check In</th>
                <th>Tgl Check Out</th>
                <th>Tipe Kamar</th>
                <th>Jumlah Kamar</th>
                <th>Action</th>
            </tr>
            
                @php
                    $increment = 1;
                @endphp
                @foreach ($reservasi as $item)
                 <tr>
                  <td>{{ $increment++ }}</td>  
                  <td>{{ $item->nama_tamu }}</td>  
                  <td>{{ $item->nama_pemesan }}</td>  
                  <td>{{ $item->tgl_checkin }}</td>  
                  <td>{{ $item->tgl_checkout }}</td>  
                  <td>{{ $item->kamar->nama_tipe }}</td>  
                  <td>{{ $item->jml_kamar }}</td>  
                  <td>
                    <a href="{{ route('reservasi.show',$item->id) }}" class="badge bg-primary border-0">Detail</i></a>
                    <form action="{{ route('reservasi.destroy',$item->id) }}" method="POST" class="d-inline">
               
         
                        @method('delete')
                          @csrf
                          @if (Auth::user()->level != 'Petugas')
                          <button type="submit" onclick="return confirm('Apakah anda yakin untuk membatalkan pesanan ini ?')" class="badge bg-danger border-0">Cancel</button>
                        @endif
         
                          
                        
                        </tr>   
                          </td> 
                      </form>
                @endforeach
            </table>
    </div>
</div>

@endsection