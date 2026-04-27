@extends('layouts.admin')
@section('page_title', 'Add place')

@section('content')
    @include('admin.places._form', ['action' => route('admin.places.store'), 'method' => 'POST', 'place' => null])
@endsection
