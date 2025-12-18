@extends('layouts.app')

@section('title', 'Products')

@section('third_party_stylesheets')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
@endsection

@section('breadcrumb')
    <ol class="breadcrumb border-0 m-0">
        <li class="breadcrumb-item">
            <a href="{{ route('home') }}">Home</a>
        </li>
        <li class="breadcrumb-item active">Products</li>
    </ol>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    {{-- TOMBOL --}}
                    <button type="button"
    class="btn btn-primary"
    onclick="window.location='{{ route('products.create') }}'">
    Add Product <i class="bi bi-plus"></i>
</button>

<button type="button"
    class="btn btn-success ml-2"
    onclick="window.location='{{ route('scan') }}'">
    Scan Barcode <i class="bi bi-upc-scan"></i>
</button>


                    <hr>

                    {{-- TABLE --}}
                    <div class="table-responsive">
                        {!! $dataTable->table() !!}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('page_scripts')
    {!! $dataTable->scripts() !!}
@endpush
