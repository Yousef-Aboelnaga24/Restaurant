<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Restaurant</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <section>
        <div class="container">
            <h2 class="text-center my-4">Our Menu</h2>
            <div class="text-center mb-4">
                @foreach ($categories as $category)
                    <a href="{{ route('category.filter', $category->id) }}" class="btn btn-outline-dark m-1">
                        {{ $category->name }}
                    </a>
                @endforeach
                <a href="{{ route('home') }}" class="btn btn-outline-secondary m-1">Show All</a>
            </div>
        </div>

        <div class="row">
            @forelse ($meals as $meal)
                <div class="col-md-4">
                    <div class="card h-100">
                        @if ($meal->image)
                            <img class="card-img-top" src="{{ asset('storage/') . $meal->image }}"
                                alt="{{ $meal->name }}" />
                        @endif
                        <div class="card-body">
                            <h4 class="card-title">{{ $meal->name }}</h4>
                            <p class="card-text">{{ Str::limit($meal->description, 100) }}</p>
                            <p class="fw-bold">{{ number_format($meal->price, 2) }}</p>
                            <p class="text-muted">{{ $meal->category->name }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">No meals available for this category.</p>
            @endforelse
        </div>
    </section>
</body>

</html>
