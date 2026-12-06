@extends('layouts.app')

@section('title', 'Edit Laporan - Temuin')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Edit Laporan: {{ $report->title }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('reports.update', $report) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('reports._form', ['submitLabel' => 'Perbarui Laporan'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection