@extends('layouts.app')

@section('content')
    @include('public.home')
    @include('public.beasiswa')
    @include('mahasiswa.dashboard')
    @include('mahasiswa.pendaftaran')
    @include('mahasiswa.riwayat')
    @include('admin.dashboard')
    @include('admin.beasiswa')
    @include('admin.pengajuan')

    @include('auth.mahasiswa')
    @include('auth.admin')
    @include('public.detail')
    @include('admin.verif-modal')
    @include('admin.beasiswa-form-modal')
    @include('mahasiswa.revisi')
@endsection
