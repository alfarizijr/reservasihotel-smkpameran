@extends('layouts.app')
@section('content')
@section('title', 'Fasilitas Kamar')


<div class="container mt-5">
    <div class="card-header">
        <h3>Data Fasilitas Kamar</h3>
    </div>

    <div class="card-body">

        <div class="form-group">
            <a href="{{ route('fasilitaskamar.create') }}" class="btn btn-success">Tambah Fasilitas</a>
        </div>
        
        <table class="table table-striped table-hover">
            @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif
            <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Nama Fasilitas</th>
                <th>Action</th>
            </tr>
            
                @php
                    $increment = 1;
                @endphp
                @foreach ($fasilitaskamar as $item)
                 <tr>
                  <td>{{ $increment++ }}</td>  
                  <td>{{ $item->nama_fasilitas }}</td> 
  
                  <td>
                    <a href="{{ route('fasilitaskamar.edit',$item->id) }}" class="badge bg-info"><i class="bi bi-pencil-square"></i></a>

                      <form action="{{ route('fasilitaskamar.destroy',$item->id) }}" method="POST" class="d-inline">
               
         
                        @method('delete')
                          @csrf
                        
                          <button type="submit" onclick="return confirm('Apakah anda yakin untuk menghapus data ini ?')" class="badge bg-danger border-0"><i class="bi bi-trash3"></i></button>
                        </form>
                  </tr>   
                    </td> 
                @endforeach
            </table>
    </div>
</div>

@endsection