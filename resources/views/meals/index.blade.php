@extends('layouts.admin-layout')
@section('title', 'Meals')
@section('content')
    <h2>Meals</h2>
    <a href="{{ route('meals.create') }}" class="btn btn-primary mb-3">Add Meal</a>

    <div class="table-responsive">
        <table class="table table-light table-striped table-hover table-bordered">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($meals as $meal)
                    <tr class="">
                        <td scope="row">{{ $meal->name }}</td>
                        <td>{{ $meal->price }}</td>
                        <td>{{ $meal->category->name }}</td>
                        <td>
                            @if ($meal->image)
                                <img src="{{ asset('storage/' . $meal->image) }}" width="80">
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('meals.edit', $meal) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('meals.destroy', $meal) }}" class="d-inline" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection
