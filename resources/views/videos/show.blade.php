@extends('layouts.app')

@section('title', $video->title . ' - Uhondo')

@section('content')
    <div class="video-player-wrapper">
        <video controls poster="{{ $video->thumbnail_url }}">
            <source src="{{ $video->video_url }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>

    <div class="video-info">
        <h1>{{ $video->title }}</h1>
        <div class="meta">
            <span>{{ number_format($video->views) }} views</span>
            <span>{{ $video->duration }}</span>
            <a href="{{ route('category.show', $video->category->slug) }}" style="color: #e50914; text-decoration: none;">{{ $video->category->name }}</a>
        </div>
        @if($video->description)
            <div class="description">{{ $video->description }}</div>
        @endif
    </div>

    @if($related->count() > 0)
        <div class="section-title">Related Videos</div>
        <div class="video-grid">
            @foreach($related as $rel)
                <a href="{{ route('videos.show', $rel->slug) }}" class="video-card" style="text-decoration: none; color: inherit;">
                    <div class="thumb">
                        <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->title }}" loading="lazy">
                        <span class="duration">{{ $rel->duration }}</span>
                    </div>
                    <div class="card-body">
                        <h3>{{ $rel->title }}</h3>
                        <div class="meta">
                            <span>{{ number_format($rel->views) }} views</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
@endsection
