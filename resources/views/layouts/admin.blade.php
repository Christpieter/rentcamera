<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}"><title>FrameRent — Admin</title>
@vite(['resources/css/app.css','resources/js/app.js'])
@include('partials.style')</head>
<body class="admin">@include('partials.topbar')
@isset($header)<div class="pagehead">{{ $header }}</div>@endisset
<main>{{ $slot }}</main></body></html>