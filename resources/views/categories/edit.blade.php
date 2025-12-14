@extends('layouts.admin-layout')
@section('title', 'Edit Category')
@section('content')
    <h2>Edit Category</h2>

    <form action="{{ route('categories.update', 'category') }}" method="post">
        @csrf
        @method('PUT')

        @error('name')
            <div class="alert alert-danger" role="alert">
                {{ $message }}
            </div>
        @enderror
        <div class="mb-3">
            <label for="" class="form-label">Name</label>
            <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" id=""
                class="form-control @error('title') is-invalid @enderror" placeholder="Enter Name Category" />
        </div>
        <button class="btn btn-success" type="submit">Update</button>
    </form>
@endsection
