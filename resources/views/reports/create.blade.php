@extends('layouts.app')

@section('title', 'Buat Laporan Baru - Temuin')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Buat Laporan Barang</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('reports._form', ['submitLabel' => 'Kirim Laporan'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection