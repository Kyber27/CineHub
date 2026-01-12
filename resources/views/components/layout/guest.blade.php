<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width" />
    <title>CineHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<h1 class = "text-6xl  text-center mt-10 mx-auto text-pink-300 font-bold"> CineHub</h1>
<body class="h-full display flex flex-col bg-black text-white ">
{{$slot}}
<x-footer />
</body>
</html>
