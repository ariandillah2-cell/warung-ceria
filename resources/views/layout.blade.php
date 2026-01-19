<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>Warung Ceria</title>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
</head>
<body>

@include('partials.navbar')


<div class="page-content" style="max-width: 100% !important; width: 100%; padding: 30px;">
    @yield('content')
</div>


</body>
</html>
