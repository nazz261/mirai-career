@extends('layouts.app')

@section('content')
<main class="flex-1" x-init="
    const sections = document.querySelectorAll('[data-animate]');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
            }
        });
    }, { threshold: 0.2 });
    sections.forEach(section => {
        observer.observe(section);
    });
">
    <!-- Hero Section with Background -->
    <section class="relative py-24 animate-fade-in is-visible overflow-hidden" data-animate="fade-in" style="background-image: linear-gradient(135deg, rgba(236, 72, 153, 0.85), rgba(219, 39, 119, 0.9)), url('https://images.unsplash.com/photo-1585829365295-ab7cd400c167?ixlib=rb-4.0.3&auto=format&fit=crop&w=2340&q=80'); background-size: cover; background-position: center; background-attachment: fixed;">
        <!-- Background overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-pink-400/80 to-rose-500/75"></div>
        
        <!-- Floating elements -->
        <div class="absolute top-20 left-10 w-20 h-20 bg-white/10 rounded-full animate-bounce" style="animation-delay: 0s;"></div>
        <div class="absolute top-40 right-20 w-16 h-16 bg-white/10 rounded-full animate-bounce" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-20 left-1/4 w-12 h-12 bg-white/10 rounded-full animate-bounce" style="animation-delay: 2s;"></div>
        
        <div class="relative container mx-auto px-4 text-center z-10">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-6 drop-shadow-lg">
                    Latest News & Updates
                </h1>
                <p class="text-xl md:text-2xl text-white/95 max-w-3xl mx-auto leading-relaxed drop-shadow-md">
                    Stay informed about career opportunities in Japan and our latest success stories.
                </p>
            </div>
        </div>
    </section>

    <!-- News Section (Featured + List + Sidebar) -->
    <section class="py-20 section-bg-white">
        <div class="container mx-auto px-4">
            @if(($news ?? null) && count($news) > 0)
                @php
                    $featured = $news->first();
                    $rest = $news->slice(1);
                @endphp
                
                @if($featured && $featured->slug)

                <!-- Featured -->
                <div class="grid lg:grid-cols-3 gap-8 mb-12">
                    <a href="{{ route('news.show', $featured->slug) }}" class="lg:col-span-2 group block bg-white rounded-2xl overflow-hidden shadow hover:shadow-xl transition">
                        <div class="relative">
                            @if($featured->thumbnail_url)
                                <img src="{{ str_starts_with($featured->thumbnail_url, 'http') ? $featured->thumbnail_url : url('images/' . $featured->thumbnail_url) }}" alt="{{ $featured->title }}" class="w-full h-80 object-cover">
                            @else
                                <div class="w-full h-80 bg-gray-100"></div>
                            @endif
                            <span class="absolute top-4 left-4 bg-[var(--primary-color)] text-white text-xs font-bold px-3 py-1 rounded-full">Featured</span>
                        </div>
                        <div class="p-6">
                            <div class="text-sm text-[var(--primary-color)]">{{ optional($featured->published_at)->format('F j, Y') }}</div>
                            <h2 class="text-2xl md:text-3xl font-extrabold text-[var(--text-primary)] mt-2 group-hover:underline">{{ $featured->title }}</h2>
                            <p class="text-[var(--text-secondary)] mt-3">{{ $featured->excerpt ?? Str::limit(strip_tags($featured->content), 180) }}</p>
                        </div>
                    </a>

                    <!-- Sidebar (Latest) -->
                    <div class="bg-white rounded-2xl shadow p-6">
                        <h3 class="text-xl font-bold text-[var(--text-primary)] mb-4">Latest</h3>
                        <div class="space-y-4">
                            @foreach($news->take(5) as $latest)
                                @if($latest->slug)
                                <a href="{{ route('news.show', $latest->slug) }}" class="flex gap-3 group">
                                    @if($latest->thumbnail_url)
                                        <img src="{{ str_starts_with($latest->thumbnail_url, 'http') ? $latest->thumbnail_url : url('images/' . $latest->thumbnail_url) }}" alt="{{ $latest->title }}" class="w-20 h-14 object-cover rounded">
                                    @else
                                        <div class="w-20 h-14 bg-gray-100 rounded"></div>
                                    @endif
                                    <div>
                                        <div class="text-xs text-gray-500">{{ optional($latest->published_at)->format('M j, Y') }}</div>
                                        <div class="text-sm font-semibold text-[var(--text-primary)] group-hover:underline line-clamp-2">{{ $latest->title }}</div>
                                    </div>
                                </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Main list -->
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse($rest as $post)
                        @if($post->slug)
                        <a href="{{ route('news.show', $post->slug) }}" class="bg-white rounded-xl shadow overflow-hidden hover:shadow-lg transition block">
                            @if($post->thumbnail_url)
                                <img src="{{ str_starts_with($post->thumbnail_url, 'http') ? $post->thumbnail_url : url('images/' . $post->thumbnail_url) }}" alt="{{ $post->title }}" class="w-full h-44 object-cover">
                            @endif
                            <div class="p-5">
                                <div class="text-xs text-[var(--primary-color)]">{{ optional($post->published_at)->format('M j, Y') }}</div>
                                <h3 class="text-lg font-bold text-[var(--text-primary)] mt-1 line-clamp-2">{{ $post->title }}</h3>
                                <p class="text-sm text-[var(--text-secondary)] mt-2 line-clamp-3">{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 120) }}</p>
                            </div>
                        </a>
                        @endif
                    @empty
                        <div class="text-gray-500">No more articles.</div>
                    @endforelse
                </div>

                <div class="mt-12 flex justify-center">{{ method_exists($news, 'links') ? $news->links() : '' }}</div>
                @else
                    <div class="text-center text-gray-500">No valid news articles found.</div>
                @endif
            @else
                <div class="text-center text-gray-500">No news has been published yet.</div>
            @endif
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-20 section-bg-gray" data-animate="slide-up">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl font-bold text-[var(--text-primary)] mb-6">Subscribe to Our Newsletter</h2>
                <p class="text-[var(--text-secondary)] mb-8">Stay updated with the latest news, job opportunities, and success stories.</p>
                <form class="flex flex-col sm:flex-row gap-4 justify-center">
                    <input type="email" placeholder="Enter your email" class="px-6 py-3 rounded-lg border border-gray-300 flex-1 max-w-md focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent">
                    <button type="submit" class="px-8 py-3 bg-[var(--primary-color)] text-white font-bold rounded-lg hover:bg-opacity-90 transition-all inline-flex items-center justify-center">
                        <span class="material-icons mr-2">mail</span>
                        Subscribe
                    </button>
                </form>
            </div>
        </div>
    </section>
</main>
@endsection