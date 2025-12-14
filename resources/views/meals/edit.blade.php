@extends('layouts.admin-layout')
@section('title', 'Update Meal')
@section('content')
<h2>Edit Meal</h2>

<form action="{{ route('meals.update', $meal) }}" method="post" enctype="multipart/form-data">
        @csrf @method('PUT')

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-3">
            <label for="" class="form-label">Name</label>
            <input type="text" name="name" value="{{ $meal->name }}" class="form-control" placeholder="" />
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Description</label>
            <textarea type="text" name="description" class="form-control" placeholder="">{{ $meal->description }}</textarea>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Price</label>
            <input type="number" name="price" value="{{ $meal->price }}" class="form-control" placeholder="" />
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Category</label>
            <select class="form-select" name="category_id" id="">
                <option disabled hidden>Select Category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ $meal->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Image</label>
            <input type="file" name="image" class="form-control" placeholder="" />
            @if ($meal->image)
                <img src="{{ asset('storage/' . $meal->image) }}" width="100" class="mt-2" alt="">
            @endif
        </div>

        <button type="submit" class="btn btn-success">Update</button>
    </form>
@endsection
