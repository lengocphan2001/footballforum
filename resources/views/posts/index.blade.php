@extends('layouts.app')

@section('title', 'Danh sách bài viết')

@section('content')
<div class="px-4 sm:px-0">
    <h1 class="text-3xl font-bold mb-6 text-gray-900 dark:text-white">Danh sách bài viết</h1>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-3">
            @if($posts->count() > 0)
                <div class="space-y-3">
                    @foreach($posts as $post)
                        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-4">
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex-1">
                                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">
                                        <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-blue-600">
                                            {{ $post->title }}
                                        </a>
                                    </h2>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 mb-2">
                                        Đăng bởi <span class="font-semibold">{{ $post->user->name }}</span> 
                                        vào {{ $post->created_at->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                            </div>
                            
                            <p class="text-gray-700 dark:text-gray-300 mb-3 line-clamp-2 text-sm">
                                {{ Str::limit(strip_tags($post->content), 100) }}
                            </p>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4 text-xs text-gray-600 dark:text-gray-400">
                                    <span>💬 {{ $post->comments_count }}</span>
                                    <span>❤️ {{ $post->likes_count }}</span>
                                </div>
                                <a href="{{ route('posts.show', $post->slug) }}" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">
                                    Đọc thêm →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 flex justify-center">
                    {{ $posts->links('vendor.pagination.tailwind') }}
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-8 text-center">
                    <p class="text-gray-600 dark:text-gray-400 text-lg">Chưa có bài viết nào. Hãy là người đầu tiên đăng bài!</p>
                    @auth
                        <a href="{{ route('posts.create') }}" class="mt-4 inline-block px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Đăng bài ngay
                        </a>
                    @endauth
                </div>
            @endif
        </div>

        <!-- Right Sidebar - Statistics -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-4 sticky top-4">
                <h3 class="text-lg font-bold mb-4 text-blue-600 dark:text-blue-400 text-center">
                    Thống kê diễn đàn
                </h3>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-700 pb-2">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Chủ đề:</span>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ number_format($stats['total_posts']) }}</span>
                    </div>
                    
                    <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-700 pb-2">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Bài đăng:</span>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ number_format($stats['total_posts'] + $stats['total_comments']) }}</span>
                    </div>
                    
                    <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-700 pb-2">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Thành Viên:</span>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ number_format($stats['total_users']) }}</span>
                    </div>
                    
                    <div class="flex justify-between items-center pt-2">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Thành viên mới nhất:</span>
                        <span class="text-sm font-semibold text-blue-600 dark:text-blue-400">
                            @if($stats['latest_user'])
                                {{ $stats['latest_user']->name }}
                            @else
                                -
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
