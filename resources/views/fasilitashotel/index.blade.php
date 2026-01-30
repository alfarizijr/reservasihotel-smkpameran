@extends('layouts.app')
@section('content')
@section('title', 'Fasilitas Hotel')


<div class="container mt-5">
    <div class="card-header">
        <h3>Data Fasilitas Hotel</h3>
    </div>

    <div class="card-body">
        @if (Auth::user()->level != 'Guest')

        <div class="form-group">
            <a href="{{ route('fasilitashotel.create') }}" class="btn btn-success">Tambah Fasilitas</a>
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
                <th>Nama Fasilitas Hotel</th>
                <th>Foto</th>
                <th>Keterangan</th>
                @if (Auth::user()->level != 'Guest')

                <th>Action</th>
                @endif
            </tr>
            
                @php
                    $increment = 1;
                @endphp
                @foreach ($fasilitashotel as $item)
                 <tr>
                  <td>{{ $increment++ }}</td>  
                  <td>{{ $item->nama_fasilitas_hotel }}</td>   
                  <td><img src="/foto/{{ $item->foto }}" class="img-thumbnail" style="width:390px" /></td>                   
                  <td>{{ $item->keterangan }}</td> 
                  @if (Auth::user()->level != 'Guest')
  
                  <td>
                    <a href="{{ route('fasilitashotel.edit',$item->id) }}" class="badge bg-info"><i class="bi bi-pencil-square"></i></a>
                      <form action="{{ route('fasilitashotel.destroy',$item->id) }}" method="POST" class="d-inline">
               
         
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