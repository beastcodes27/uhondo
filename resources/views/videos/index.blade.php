@extends('layouts.app')

@section('title', isset($category) ? $category->name . ' - Uhondo' : (isset($query) ? 'Search: ' . $query . ' - Uhondo' : 'Uhondo - Video Platform'))

@section('content')
    @if(!isset($category) && !isset($query))
        <div class="page-title">Discover</div>
    @elseif(isset($category))
        <div class="page-title">{{ $category->name }} <small>videos</small></div>
    @elseif(isset($query))
        <div class="page-title">Search: "{{ $query }}" <small>{{ $videos->total() }} results</small></div>
    @endif

    <div class="categories-bar">
        <a href="{{ route('home') }}" class="{{ !isset($category) && !isset($query) ? 'active' : '' }}">All</a>
        @foreach(\App\Models\Category::all() as $cat)
            <a href="{{ route('category.show', $cat->slug) }}" class="{{ isset($category) && $category->id === $cat->id ? 'active' : '' }}">{{ $cat->name }}</a>
        @endforeach
    </div>

    @if($videos->count() > 0)
        <div class="video-grid">
            @foreach($videos as $video)
                <a href="{{ route('videos.show', $video->slug) }}" class="video-card" style="text-decoration: none; color: inherit;">
                    <div class="thumb">
                        <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" loading="lazy">
                        <span class="duration">{{ $video->duration }}</span>
                    </div>
                    <div class="card-body">
                        <h3>{{ $video->title }}</h3>
                        <div class="meta">
                            <span>{{ number_format($video->views) }} views</span>
                            <span>{{ $video->category->name }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="pagination">
            {{ $videos->links() }}
        </div>
    @else
        <div class="empty-state">
            <p>No videos found</p>
            <span>Try a different search term</span>
        </div>
    @endif
@endsection
