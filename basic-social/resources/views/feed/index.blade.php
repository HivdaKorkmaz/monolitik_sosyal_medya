@extends('layouts.app')

@section('content')

{{-- Yeni Gönderi Formu --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">
    <h2 class="text-sm font-semibold text-gray-700 mb-3">Ne düşünüyorsun?</h2>
    <form method="POST" action="{{ route('posts.store') }}">
        @csrf
        <textarea name="content" maxlength="280" rows="3" required
            placeholder="En fazla 280 karakter..."
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('content') }}</textarea>
        @error('content')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
        <div class="flex justify-end mt-2">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-lg transition">
                Paylaş
            </button>
        </div>
    </form>
</div>

{{-- Gönderi Akışı --}}
@forelse($posts as $post)
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-4">
    <div class="flex items-start justify-between">
        <div>
            <a href="{{ route('profile.show', $post->user->username) }}"
               class="font-semibold text-gray-800 hover:text-blue-600 text-sm">
                {{ $post->user->name }}
            </a>
            <span class="text-gray-400 text-xs ml-1">@{{ $post->user->username }}</span>
        </div>
        <span class="text-gray-400 text-xs">{{ $post->created_at->diffForHumans() }}</span>
    </div>
    <p class="mt-2 text-gray-700 text-sm leading-relaxed">{{ $post->content }}</p>
    @if($post->user_id === auth()->id())
    <div class="mt-3 flex justify-end">
        <form method="POST" action="{{ route('posts.destroy', $post) }}"
              onsubmit="return confirm('Gönderiyi silmek istediğine emin misin?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-xs text-red-400 hover:text-red-600 font-medium">Sil</button>
        </form>
    </div>
    @endif
</div>
@empty
<div class="text-center text-gray-400 py-12 text-sm">
    Henüz hiç gönderi yok. İlk gönderiyi sen paylaş!
</div>
@endforelse

@endsection
