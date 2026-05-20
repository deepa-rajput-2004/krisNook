<!-- resources/views/admin/layout.blade.php-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex">
    <!-- sidebar -->
    @include('admin.sidebar')

    <div class="flex-1">
        <!--Header -->
        @include('admin.header')

        <!-- Main content -->
        <div class="p-6">
            @yield('content')
        </div>

    </div>

    
</body>
</html>