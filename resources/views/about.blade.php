@extends('layouts.app')
@section('title', 'About')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">{{ __('About') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif


                    <div class="header">
                    <h1 class="h3"><i>Tentang Kami</i></h1>
                </div>
                <p>Aplikasi ini dibuat oleh siswa SMKN 1 Pacitan</p>
            
                   {{-- row 1 --}}
                    


        
                

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

                   