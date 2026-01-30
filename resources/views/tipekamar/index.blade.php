@extends('layouts.app')
@section('content')
@section('title', 'Tipe dan Fasilitas Kamar')


<div class="container mt-5">
    <div class="card-header">
        <h3>Tipe dan Fasilitas Kamar</h3>
    </div>

    
    
    <div class="card-body">
        @if (Auth::user()->level != 'Guest')
        <div class="form-group">
            <a href="{{ route('tipekamar.create') }}" class="btn btn-success">Tambah Tipe Kamar</a>
        </div>
        @endif
        
        <table class="table table-striped table-hover">
            @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif
            <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Nama Tipe</th>
                <th>Foto</th>
                <th>Harga/Malam</th>
                <th>Fasilitas</th>
                <th>Jumlah</th>
                @if (Auth::user()->level != 'Guest')

                <th>Action</th>
                @endif
            </tr>
            
                @php
                    $increment = 1;
                @endphp
                @foreach ($tipekamar as $item)
                 <tr>
                  <td>{{ $increment++ }}</td>  
                  <td>{{ $item->nama_tipe }}</td>   
                  <td><img src="/foto/{{ $item->foto }}" class="img-thumbnail" style="width:400px" /></td>   
                  <td>Rp. {{ $item->harga }}</td>   
                  <td>{{ $item->fasilitas }}</td>   
                  <td>{{ $item->jml_kamar }}</td>   
                  @if (Auth::user()->level != 'Guest')

                  <td>
                    <a href="{{ route('tipekamar.edit',$item->id) }}" class="badge bg-info"><i class="bi bi-pencil-square"></i></a>

                      <form action="{{ route('tipekamar.destroy',$item->id) }}" method="POST" class="d-inline">
                        
                        @method('delete')
                        @csrf
                        
                        <button type="submit" onclick="return confirm('Apakah anda yakin untuk menghapus data ini ?')" class="badge bg-danger border-0"><i class="bi bi-trash3"></i></button>
                        @endif
                      </form>
                  </tr>   
                    </td> 
                @endforeach
            </table>
    </div>
</div>

@endsection