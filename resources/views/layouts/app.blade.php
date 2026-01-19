<!DOCTYPE html>
<html>
<head>
    <title>Kasir Warung</title>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
</head>
<body>

@include('partials.navbar')

<div class="search-bar">
    <input type="text" placeholder="Cari sesuatu...">
</div>

<div class="page-content">
    @yield('content')
</div>

</body>
</html>
