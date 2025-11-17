<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Football Forum')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 dark:bg-gray-900 flex flex-col min-h-screen">
    <nav class="bg-white dark:bg-gray-800 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('posts.index') }}" class="text-xl font-bold text-gray-900 dark:text-white">
                        ⚽ Football Forum
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('posts.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Đăng bài
                        </a>
                        <span class="text-gray-700 dark:text-gray-300">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                                Đăng xuất
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                            Đăng nhập
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Đăng ký
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-7xl mx-auto py-6 sm:px-6 lg:px-8 w-full">
        @yield('content')
    </main>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showToast({!! json_encode(session('success')) !!}, 'success');
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showToast({!! json_encode(session('error')) !!}, 'error');
            });
        </script>
    @endif

    <script>
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            
            const bgColor = type === 'success' 
                ? 'bg-green-500' 
                : 'bg-red-500';
            const icon = type === 'success' 
                ? '✓' 
                : '✕';
            
            toast.className = `${bgColor} text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3 min-w-[300px] max-w-md transform transition-all duration-300 ease-in-out translate-x-full opacity-0`;
            
            const iconSpan = document.createElement('span');
            iconSpan.className = 'text-xl font-bold';
            iconSpan.textContent = icon;
            
            const messageSpan = document.createElement('span');
            messageSpan.className = 'flex-1';
            messageSpan.textContent = message;
            
            const closeBtn = document.createElement('button');
            closeBtn.className = 'text-white hover:text-gray-200 font-bold text-lg cursor-pointer';
            closeBtn.textContent = '×';
            closeBtn.onclick = function() {
                toast.classList.add('translate-x-full', 'opacity-0');
                setTimeout(() => toast.remove(), 300);
            };
            
            toast.appendChild(iconSpan);
            toast.appendChild(messageSpan);
            toast.appendChild(closeBtn);
            
            container.appendChild(toast);
            
            // Trigger animation
            setTimeout(() => {
                toast.classList.remove('translate-x-full', 'opacity-0');
                toast.classList.add('translate-x-0', 'opacity-100');
            }, 10);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                toast.classList.add('translate-x-full', 'opacity-0');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 5000);
        }
    </script>

    <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- About Section -->
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">
                        ⚽ Football Forum
                    </h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">
                        Nơi gặp gỡ và chia sẻ đam mê bóng đá. Thảo luận về các trận đấu, đội bóng yêu thích và tin tức bóng đá mới nhất.
                    </p>
                </div>

                <!-- Quick Links -->
                
                <!-- Contact/Info -->
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">
                        Thông tin
                    </h3>
                    <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                        <li>📧 Email: info@footballforum.com</li>
                        <li>🌐 Website: www.footballforum.com</li>
                        <li>📱 Hotline: 1900-xxxx</li>
                    </ul>
                </div>
            </div>

            <!-- Copyright -->
            <div class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-700">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-600 dark:text-gray-400 text-sm">
                        © {{ date('Y') }} Football Forum. Tất cả quyền được bảo lưu.
                    </p>
                    <div class="mt-4 md:mt-0 flex space-x-4 text-sm text-gray-600 dark:text-gray-400">
                        <a href="#" class="hover:text-blue-600 dark:hover:text-blue-400">Điều khoản sử dụng</a>
                        <span>|</span>
                        <a href="#" class="hover:text-blue-600 dark:hover:text-blue-400">Chính sách bảo mật</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>

