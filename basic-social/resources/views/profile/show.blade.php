@extends('layouts.app')

@section('content')

{{-- Profil Kartı --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
    <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-xl font-bold">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div>
            <h1 class="text-lg font-bold text-gray-800">{{ $user->name }}</h1>
            <p class="text-gray-500 text-sm">@{{ $user->username }}</p>
        </div>
    </div>
    @if($user->bio)
    <p class="mt-4 text-gray-600 text-sm leading-relaxed">{{ $user->bio }}</p>
    @endif
    <p class="mt-3 text-xs text-gray-400">
        Katılım tarihi: {{ $user->created_at->format('d F Y') }}
        &nbsp;&middot;&nbsp;
        {{ $posts->count() }} gönderi
    </p>
</div>

{{-- Kullanıcının Gönderileri --}}
@forelse($posts as $post)
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-4">
    <div class="flex items-start justify-between">
        <span class="text-gray-400 text-xs">{{ $post->created_at->diffForHumans() }}</span>
        @if($post->user_id === auth()->id())
        <form method="POST" action="{{ route('posts.destroy', $post) }}"
              onsubmit="return confirm('Gönderiyi silmek istediğine emin misin?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-xs text-red-400 hover:text-red-600 font-medium">Sil</button>
        </form>
        @endif
    </div>
    <p class="mt-2 text-gray-700 text-sm leading-relaxed">{{ $post->content }}</p>
</div>
@empty
<div class="text-center text-gray-400 py-12 text-sm">
    Bu kullanıcının henüz gönderisi yok.
</div>
@endforelse

@endsection
