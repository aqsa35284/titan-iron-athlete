@extends('layouts.app')

@section('title', 'Official Store — TITAN IRON')
@section('meta_description', 'Shop official Titan Iron apparel, gym equipment, lifting hardware, and performance nutrition in PKR.')

@section('content')
    @include('sections.store', ['storeRouteName' => 'store.index'])
@endsection
