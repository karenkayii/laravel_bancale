<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="{{ asset('css/bootstrap.min.css')}}" rel="Stylesheet">

</head>
<body>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <nav class="navbar bg-info">
            <a href="{{ route('Home') }}">Home</a> |
            <a href="{{ route('Record') }}">Record Page</a> |
            <a href="{{ route('Load') }}">Load Page</a> 
    </nav>
    <h1>Welcome to the Record Page</h1>
    <p>This is how MVC works.
        M stands for Model, which is the data layer.
        V stands for View, which is the presentation layer.
        C stands for Controller, which is the business logic layer.
    </p>
</body>
</html>