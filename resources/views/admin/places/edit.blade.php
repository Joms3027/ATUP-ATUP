@extends('layouts.admin')
@section('page_title', 'Edit place')

@section('content')
    @include('admin.places._form', ['action' => route('admin.places.update', $place), 'method' => 'PUT', 'place' => $place])
@endsection
