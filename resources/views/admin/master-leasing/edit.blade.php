@extends('layouts.admin')

@section('title', 'Edit Mitra Leasing: ' . $leasingRule->nama_leasing . ' — Admin SANJAYA MOTOR')

@section('content')
    @include('admin.master-leasing._form', ['leasingRule' => $leasingRule])
@endsection
