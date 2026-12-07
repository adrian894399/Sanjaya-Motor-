@extends('layouts.admin')

@section('title', 'Tambah Mitra Leasing — Admin SANJAYA MOTOR')

@section('content')
    @include('admin.master-leasing._form', ['leasingRule' => $leasingRule])
@endsection
