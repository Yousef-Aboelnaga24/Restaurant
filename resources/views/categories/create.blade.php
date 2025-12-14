@extends('layouts.admin-layout')
@section('title', 'Create Category')
@section('content')

    <h2>Add Category</h2>
    <form action="{{ route('categories.store') }}" method="post">
        @csrf

        @error('name')
            <div class="alert alert-danger" role="alert">
                {{ $message }}
            </div>
        @enderror
        <div class="mb-3">
            <label for="" class="form-label">Name</label>
            <input type="text" name="name" id="" class="form-control @error('title') is-invalid @enderror"
                placeholder="Enter Name Category" />
        </div>
        <button class="btn btn-success" type="submit">Add</button>
    </form>
@endsection
