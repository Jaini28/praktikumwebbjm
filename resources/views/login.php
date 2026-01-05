<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Modern Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-indigo-50 via-white to-purple-50 min-h-screen flex items-center justify-center p-4">
    
    <div class="w-full max-w-6xl">
        <!-- Main Container -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="grid md:grid-cols-2 gap-0">
                
                <!-- Kolom Kiri - Gambar & Ilustrasi -->
                <div class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 p-12 flex flex-col justify-between min-h-[600px]">
                    <!-- Pattern Overlay -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
                    </div>
                    
                    <!-- Content -->
                    <div class="relative z-10">
                        <div class="flex items-center space-x-3 mb-8">
                            <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-rocket text-indigo-600 text-2xl"></i>
                            </div>
                            <h1 class="text-2xl font-bold text-white">YourBrand</h1>
                        </div>
                        
                        <div class="space-y-6">
                            <h2 class="text-4xl md:text-5xl font-bold text-white leading-tight">
                                Selamat Datang Kembali!
                            </h2>
                            <p class="text-indigo-100 text-lg leading-relaxed">
                                Kelola bisnis Anda dengan dashboard modern yang powerful dan mudah digunakan.
                            </p>
                        </div>
                    </div>
                    
                    <!-- Illustration -->
                    <div class="relative z-10">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-chart-line text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-white/80 text-xs">Revenue</p>
                                        <p class="text-white font-bold">+125%</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-users text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-white/80 text-xs">Users</p>
                                        <p class="text-white font-bold">10.5K</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Kolom Kanan - Form Login -->
                <div class="p-12 flex flex-col justify-center">
                    <div class="max-w-md mx-auto w-full">
                        
                        <!-- Header -->
                        <div class="mb-10">
                            <h3 class="text-3xl font-bold text-gray-900 mb-2">Masuk</h3>
                            <p class="text-gray-600">Masukkan kredensial Anda untuk mengakses dashboard</p>
                        </div>
                        
                        <!-- Form -->
                        <form action="{{ route('login') }}" method="POST" class="space-y-6">
                            @csrf
                            
                            <!-- Email Field -->
                            <div class="space-y-2">
                                <label for="email" class="block text-sm font-semibold text-gray-700">
                                    Email
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-gray-400"></i>
                                    </div>
                                    <input 
                                        type="email" 
                                        id="email" 
                                        name="email"
                                        class="w-full pl-12 pr-4 py-3.5 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all duration-200 text-gray-900 placeholder-gray-400"
                                        placeholder="nama@email.com"
                                        value="{{ old('email') }}"
                                    >
                                </div>
                            </div>
                            
                            <!-- Password Field -->
                            <div class="space-y-2">
                                <label for="password" class="block text-sm font-semibold text-gray-700">
                                    Password
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-lock text-gray-400"></i>
                                    </div>
                                    <input 
                                        type="password" 
                                        id="password" 
                                        name="password"
                                        class="w-full pl-12 pr-12 py-3.5 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all duration-200 text-gray-900 placeholder-gray-400"
                                        placeholder="••••••••"
                                    >
                                    <button 
                                        type="button" 
                                        onclick="togglePassword()"
                                        class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 transition-colors"
                                    >
                                        <i class="fas fa-eye" id="toggleIcon"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Remember & Forgot -->
                            <div class="flex items-center justify-between">
                                <label class="flex items-center cursor-pointer group">
                                    <input 
                                        type="checkbox" 
                                        name="remember" 
                                        class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 focus:ring-2 cursor-pointer"
                                    >
                                    <span class="ml-2 text-sm text-gray-700 group-hover:text-gray-900 transition-colors">
                                        Ingat saya
                                    </span>
                                </label>
                                <a href="{{ route('password.request') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 transition-colors">
                                    Lupa password?
                                </a>
                            </div>
                            
                            <!-- Submit Button -->
                            <button 
                                type="submit" 
                                class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-indigo-500/50 hover:shadow-xl hover:shadow-indigo-500/60 transition-all duration-200 transform hover:-translate-y-0.5"
                            >
                                <span class="flex items-center justify-center space-x-2">
                                    <span>Masuk</span>
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                            </button>
                            
                            <!-- Divider -->
                            <div class="relative my-8">
                                <div class="absolute inset-0 flex items-center">
                                    <div class="w-full border-t border-gray-200"></div>
                                </div>
                                <div class="relative flex justify-center text-sm">
                                    <span class="px-4 bg-white text-gray-500">Atau lanjutkan dengan</span>
                                </div>
                            </div>
                            
                            <!-- Social Login -->
                            <div class="grid grid-cols-2 gap-4">
                                <button 
                                    type="button"
                                    class="flex items-center justify-center space-x-2 px-4 py-3 border-2 border-gray-200 rounded-xl hover:border-gray-300 hover:bg-gray-50 transition-all duration-200 group"
                                >
                                    <i class="fab fa-google text-red-500 text-lg"></i>
                                    <span class="font-semibold text-gray-700 group-hover:text-gray-900">Google</span>
                                </button>
                                <button 
                                    type="button"
                                    class="flex items-center justify-center space-x-2 px-4 py-3 border-2 border-gray-200 rounded-xl hover:border-gray-300 hover:bg-gray-50 transition-all duration-200 group"
                                >
                                    <i class="fab fa-github text-gray-800 text-lg"></i>
                                    <span class="font-semibold text-gray-700 group-hover:text-gray-900">GitHub</span>
                                </button>
                            </div>
                        </form>
                        
                        <!-- Register Link -->
                        <p class="mt-8 text-center text-gray-600">
                            Belum punya akun? 
                            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-700 transition-colors">
                                Daftar sekarang
                            </a>
                        </p>
                    </div>
                </div>
                
            </div>
        </div>
        
        <!-- Footer -->
        <div class="text-center mt-8 text-gray-600 text-sm">
            <p>© 2024 YourBrand. All rights reserved.</p>
        </div>
    </div>
    
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>