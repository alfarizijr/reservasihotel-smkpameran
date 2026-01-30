@extends('layouts.app')
@section('title', 'Edit Tipe Kamar')
@section('content')

<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h3>Edit Tipe Kamar</h3>
        </div>

        @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oops</strong> Ada yang salah nih.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="card-body">
            <form action="{{ route('tipekamar.update', $tipekamar->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label for="nama_tipe">Nama Tipe Kamar</label>
                <input type="text" name="nama_tipe" class="@error('nama_tipe') is-invalid @enderror form-control" value="{{ $tipekamar->nama_tipe }}" required> 
  
            </div>

            

            <div class="form-group mb-3">
                      <label for="foto" class="form-label">Foto</label>
                      <input class="form-control" type="file" name="foto" value="{{ $tipekamar->foto }}" id="foto">
                      <img src="/foto/{{ $tipekamar->foto }}">
                    </div>

                    <div class="form-group mb-3">
                        <label for="harga">Harga per Malam</label>
                        <input type="text" name="harga" class="@error('harga') is-invalid @enderror form-control" value="{{ $tipekamar->harga }}" required> 
          
                    </div>

                    <div class="form-group mb-3">
                        <label for="fasilitas">Fasilitas</label>
                        <select class="selectpicker" value="{{ $tipekamar->fasilitas }}" multiple data-live-search="true" name="fasilitas[]" id="select2-multiple">
                            @foreach($fasilitas as $row)
                              <option value="{{ $row->nama_fasilitas }}">{{ $row->nama_fasilitas }}</option>
                            @endforeach
                          </select>            
                        </div>

             <div class="form-group mb-3">
                        <label for="jml_kamar">Jumlah</label>
                        <input type="numeric" name="jml_kamar" class="@error('jml_kamar') is-invalid @enderror form-control" value="{{ $tipekamar->jml_kamar }}" required> 
          
                    </div>

            <div class="form-group d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="{{ route('tipekamar.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            

            </form>
        </div>
    </div>
</div>
    
@endsection

@push('scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
<script>
  <script type="text/javascript">
    $(document).ready(function() {
        $('.selectpicker').selectpicker();
    });
</script>

</script>
@endpush