<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width" />
    <title>CineHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full display flex flex-col bg-black text-white">
<x-header />
    {{$slot}}
<x-footer />
</body>
</html>
