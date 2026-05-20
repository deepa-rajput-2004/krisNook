<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

    
     {{-- Sidebar Section --}}
    @include('site.sidebar')

     

    <!-- Main Content -->
    <main class=" mx-auto ">
        @yield('content')
    </main>

    
    {{-- footer section --}}
    @include('site.components.footer')


    
</body>
</html>