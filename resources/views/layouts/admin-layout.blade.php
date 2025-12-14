<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <main class="container-fluid">
        <div class="row">
            <nav class="col-md-3 d-md-block bg-light sidebar vh-100 py-4">
                <h4 class="navbar-brand text-center">Restaurant Admin</h4>
                <ul class="nav flex-column px-3">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('dashboard') }}" aria-current="page">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('categories.index') }}">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('meals.index') }}">Meals</a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button class="btn btn-danger">Logout</button>
                        </form>
                    </li>
                </ul>
            </nav>

            <section class="col-md-9 py-4">
                @yield('content')
            </section>
        </div>
    </main>
</body>

</html>
