@extends('layouts.app')

@section('title', 'Admin — Yangiliklar')

@section('content')
<div class="container py-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 m-0">
            <i class="bi bi-newspaper me-2"></i>Barcha Yangiliklar
        </h1>
        <a href="{{ route('admin.daily-news.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Yangi yangilik
        </a>
    </div>

    @if($news->count())
        <div class="row g-3">
            @foreach($news as $article)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card glass-card h-100 border-light shadow-sm">
                        <!-- Image -->
                        @if($article->image_path)
                            <img src="{{ asset('storage/'.$article->image_path) }}"
                                 alt="{{ $article->title }}"
                                 class="card-img-top"
                                 style="height:200px;object-fit:cover;">
                        @else
                            <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center"
                                 style="height:200px;">
                                <i class="bi bi-image text-light" style="font-size: 3rem;"></i>
                            </div>
                        @endif

                        <!-- Header -->
                        <div class="card-header bg-light border-bottom">
                            <h5 class="card-title mb-0 text-truncate" title="{{ $article->title }}">
                                {{ $article->title }}
                            </h5>
                            <small class="text-muted d-block mt-1">
                                <i class="bi bi-calendar-event me-1"></i>
                                {{ $article->published_at->format('d.m.Y H:i') }}
                            </small>
                        </div>

                        <!-- Body -->
                        <div class="card-body flex-grow-1">
                            <!-- Icon -->
                            @if($article->icon)
                                <div class="mb-2">
                                    <span class="badge bg-primary">{{ $article->icon }}</span>
                                </div>
                            @endif

                            <!-- Content -->
                            <p class="card-text text-muted small mb-3">
                                {{ Str::limit($article->content, 120) }}
                            </p>

                            <!-- Tags -->
                            @if($article->tags)
                                <div class="mb-2">
                                    @foreach(explode(',', $article->tags) as $tag)
                                        <span class="badge bg-info me-1">{{ trim($tag) }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- Footer with Actions -->
                        <div class="card-footer bg-light border-top">
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.daily-news.edit', $article) }}" 
                                   class="btn btn-sm btn-info flex-grow-1"
                                   title="Yangilikni tahrirlash">
                                    <i class="bi bi-pencil-square me-1"></i>Tahrirlash
                                </a>
                                <form action="{{ route('admin.daily-news.destroy', $article) }}" 
                                      method="POST" 
                                      class="flex-grow-1"
                                      onsubmit="return confirm('Bu yangilikni o\'chirishni tasdiqlaysizmi?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger w-100"
                                            title="Yangilikni o'chirish">
                                        <i class="bi bi-trash me-1"></i>O'chirish
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $news->links('pagination::bootstrap-5') }}
        </div>

    @else
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Hozircha yangilik qo'shilmagan.</strong>
            <a href="{{ route('admin.daily-news.create') }}" class="alert-link">
                Birinchi yangilikni qo'shing
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

</div>
@endsection