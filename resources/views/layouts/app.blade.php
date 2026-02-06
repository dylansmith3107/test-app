<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
    </head>
    <body>
        <header>
            <h1>Test app header</h1>
            <nav>
                <a href="/">Home</a>
                <a href="/form">Form</a>
                <a href="/comments">Comments</a>
                @foreach ($foodType as $type)
                    <a href="/food-type/{{ $type->id }}">{{ $type->food_type_name }}</a>
                @endforeach
            </nav>
        </header>
        <main>
            @yield('content')
        </main>
        <footer>
            <p>&copy;Copyright</p>
        </footer>
    </body>
</html>