@extends('layouts.admin-layout')
@section('title', 'Create Meals')
@section('content')
    <h2>Add Meal</h2>
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('meals.store') }}" enctype="multipart/form-data" method="post">
        @csrf
        <div class="mb-3">
            <label for="" class="form-label">Name</label>
            <input type="text" name="name" class="form-control" placeholder="" />
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Description</label>
            <textarea type="text" name="description" class="form-control" placeholder=""></textarea>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Price</label>
            <input type="number" name="price" class="form-control" placeholder="" />
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Category</label>
            <select class="form-select" name="category_id" id="">
                <option selected>Select Category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Image</label>
            <input type="file" name="image" class="form-control" placeholder="" />
        </div>

        <button class="btn btn-success" type="submit">Submit</button>
    </form>
@endsection
