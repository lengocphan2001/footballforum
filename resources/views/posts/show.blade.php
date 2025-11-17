@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="w-full">
    <!-- Breadcrumb -->
    <nav class="mb-4" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 text-sm text-gray-600 dark:text-gray-400">
            <li>
                <a href="{{ route('posts.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400">
                    Diễn Đàn
                </a>
            </li>
            <li>
                <span class="mx-2">></span>
            </li>
            <li>
                <span class="text-gray-900 dark:text-white">Tin tức</span>
            </li>
            <li>
                <span class="mx-2">></span>
            </li>
            <li>
                <span class="text-gray-900 dark:text-white">{{ Str::limit($post->title, 30) }}</span>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-3">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6 mb-6">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">{{ $post->title }}</h1>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                            Đăng bởi <span class="font-semibold">{{ $post->user->name }}</span> 
                            • {{ $post->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    @auth
                        @if($post->user_id === Auth::id())
                            <div class="flex space-x-2">
                                <a href="{{ route('posts.edit', $post->slug) }}" class="px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700">
                                    Sửa
                                </a>
                                <form method="POST" action="{{ route('posts.destroy', $post->slug) }}" class="inline" onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                                        Xóa
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
                
                <div class="prose dark:prose-invert max-w-none mb-6">
                    <div class="text-gray-700 dark:text-gray-300">
                        {!! $post->content !!}
                    </div>
                </div>
                
                <div class="flex items-center space-x-4 border-t border-gray-200 dark:border-gray-700 pt-4">
                    <form method="POST" action="{{ route('likes.toggle', $post->slug) }}" class="inline">
                        @csrf
                        <button type="submit" class="flex items-center space-x-2 px-4 py-2 rounded-md {{ $isLiked ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                            <span>{{ $isLiked ? '❤️' : '🤍' }}</span>
                            <span>{{ $post->likes_count }} lượt thích</span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6 mb-6">
                <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">Bình luận ({{ $post->comments_count }})</h2>
                
                @auth
                    <form method="POST" action="{{ route('comments.store', $post->slug) }}" class="mb-6">
                        @csrf
                        <div class="mb-4">
                            <textarea 
                                name="content" 
                                rows="3" 
                                required
                                placeholder="Viết bình luận của bạn..."
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                            ></textarea>
                        </div>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Gửi bình luận
                        </button>
                    </form>
                @else
                    <p class="mb-4 text-gray-600 dark:text-gray-400">
                        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800">Đăng nhập</a> để bình luận
                    </p>
                @endauth

                <div class="space-y-4">
                    @forelse($post->comments as $comment)
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-4 last:border-0">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $comment->user->name }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">{{ $comment->created_at->format('d/m/Y H:i') }}</p>
                                    <p class="text-gray-700 dark:text-gray-300">{{ $comment->content }}</p>
                                </div>
                                @auth
                                    @if($comment->user_id === Auth::id())
                                        <form method="POST" action="{{ route('comments.destroy', $comment->id) }}" class="inline" onsubmit="return confirm('Bạn có chắc muốn xóa bình luận này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                                                Xóa
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600 dark:text-gray-400">Chưa có bình luận nào. Hãy là người đầu tiên bình luận!</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Sidebar - Recent Posts -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-4 sticky top-4">
                <h3 class="text-lg font-bold mb-3 text-gray-900 dark:text-white flex items-center">
                    <span class="mr-2 text-base">🏆</span>
                    Bài mới
                </h3>
                
                @if($recentPosts->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentPosts->take(5) as $recentPost)
                            <div class="border-b border-gray-200 dark:border-gray-700 pb-3 last:border-0 last:pb-0">
                                <div class="flex items-start space-x-2">
                                    <span class="text-yellow-500 text-sm flex-shrink-0">🏅</span>
                                    <div class="flex-1 min-w-0">
                                        <a href="{{ route('posts.show', $recentPost->slug) }}" class="block">
                                            <h4 class="text-xs font-semibold text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 mb-1 line-clamp-2 leading-tight">
                                                {{ $recentPost->title }}
                                            </h4>
                                        </a>
                                        <p class="text-xs text-gray-500 dark:text-gray-500 mb-0.5">
                                            {{ $recentPost->user->name }}
                                        </p>
                                        <div class="flex items-center space-x-2 text-xs text-gray-500 dark:text-gray-500">
                                            <span>💬 {{ $recentPost->comments_count }}</span>
                                            <span>❤️ {{ $recentPost->likes_count }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-gray-600 dark:text-gray-400">Chưa có bài viết nào khác.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
