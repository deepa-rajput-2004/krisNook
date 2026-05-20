<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Ladoo Gopal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-black/5 overflow-hidden">
            <div class="p-10 border-b border-gray-100 bg-gray-50/50 text-center">
                <h1 class="text-3xl font-black text-gray-900 tracking-tight mb-2">Admin Panel</h1>
                <p class="text-sm text-gray-400 font-medium">Please enter your credentials to continue</p>
            </div>

            <form action="{{ route('admin.login.post') }}" method="POST" class="p-10 space-y-6">
                @csrf
                
                @if(session('error'))
                    <div class="bg-red-50 text-red-500 text-xs font-bold p-4 rounded-2xl border border-red-100">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Email Address</label>
                    <input type="email" name="email" required 
                        class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-yellow-400 font-bold text-sm" 
                        placeholder="admin@gmail.com">
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Password</label>
                    <input type="password" name="password" required 
                        class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-yellow-400 font-bold text-sm" 
                        placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between ml-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-yellow-400 focus:ring-yellow-400">
                        <span class="text-xs font-bold text-gray-400">Remember me</span>
                    </label>
                </div>

                <button type="submit" 
                    class="w-full bg-black hover:bg-yellow-400 hover:text-black text-white py-5 rounded-[1.5rem] font-black text-sm uppercase tracking-[0.2em] shadow-xl shadow-black/5 transition-all duration-300 mt-4">
                    Sign In
                </button>
            </form>
        </div>
        
        <p class="text-center mt-8 text-xs font-bold text-gray-400 uppercase tracking-widest">
            &copy; {{ date('Y') }} Ladoo Gopal Admin
        </p>
    </div>
</body>
</html>
