@extends('layouts.app')

@section('content')
<main class="max-w-6xl mx-auto px-6 py-12">
    <article class="bg-white rounded-2xl shadow border border-gray-200 overflow-hidden">
        @if($post->thumbnail_url)
            <img src="{{ str_starts_with($post->thumbnail_url, 'http') ? $post->thumbnail_url : url('images/' . $post->thumbnail_url) }}" alt="{{ $post->title }}" class="w-full h-80 object-cover">
        @endif
        <div class="p-8 md:p-12">
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-[var(--text-primary)] mb-4 leading-tight">{{ $post->title }}</h1>
            <div class="text-sm text-gray-500 mb-8 flex items-center">
                <span class="material-icons mr-2 text-base">schedule</span>
                Published {{ optional($post->published_at)->format('F j, Y') }}
            </div>
            <div class="prose prose-lg max-w-none prose-headings:text-[var(--text-primary)] prose-a:text-[var(--primary-color)] prose-strong:text-[var(--text-primary)]">
                {!! $post->content !!}
            </div>
        </div>
    </article>

    <div class="mt-8">
        <a href="{{ url('news') }}" class="inline-flex items-center text-[var(--primary-color)] font-semibold hover:underline">
            <span class="material-icons mr-1">arrow_back</span>
            Back to News
        </a>
    </div>
</main>
@endsection
