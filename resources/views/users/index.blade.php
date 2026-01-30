@extends('layouts.app')
@section('content')
@section('title', 'Pengguna')


<div class="container mt-5">
    <div class="card-header">
        <h3>Data Pengguna</h3>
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
                <th>Id</th>
                <th>Nama </th>
                <th>Email</th>
                <th>Password</th>
                <th>Level</th>
                <th>Action</th>
                
            </tr>
            
               
                @foreach ($user as $item)
                 <tr>
                  <td>{{ $item->id }}</td>  
                  <td>{{ $item->name }}</td>   
                  <td>{{ $item->email }}</td>   
                  <td>{{ $item->password }}</td>   
                  <td>{{ $item->level }}</td>   

                  <td>

                    
                      <form action="{{ route('users.destroy',$item->id) }}" method="POST" class="d-inline">
                        
                        @method('delete')
                        @csrf
                        
                        <button type="submit" onclick="return confirm('Apakah anda yakin untuk menghapus user ini ?')" class="badge bg-danger border-0"><i class="bi bi-trash3"></i></button>
                        
                      </form>
                  </tr>   
                    </td> 
                @endforeach
            </table>
    </div>
</div>

@endsection


