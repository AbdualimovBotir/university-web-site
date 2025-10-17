@extends('layouts.app')

@section('title', 'Admin — E\'lonlar')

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
            <i class="bi bi-megaphone me-2"></i>Barcha E'lonlar
        </h1>
        <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Yangi e'lon
        </a>
    </div>

    @if($announcements->count())
        <div class="row g-3">
            @foreach($announcements as $announcement)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card glass-card h-100 border-light shadow-sm">
                        <!-- Header -->
                        <div class="card-header bg-light border-bottom">
                            <h5 class="card-title mb-0 text-truncate" title="{{ $announcement->title }}">
                                {{ $announcement->title }}
                            </h5>
                            <small class="text-muted d-block mt-1">
                                <i class="bi bi-calendar-event me-1"></i>
                                {{ $announcement->created_at->format('d.m.Y H:i') }}
                            </small>
                        </div>

                        <!-- Body -->
                        <div class="card-body flex-grow-1">
                            @if($announcement->description)
                                <p class="card-text text-muted small mb-3">
                                    {{ Str::limit($announcement->description, 120) }}
                                </p>
                            @else
                                <p class="card-text text-muted small fst-italic mb-3">
                                    Tavsif mavjud emas
                                </p>
                            @endif

                            <!-- Rasmlar -->
                            @if($announcement->images->count())
                                <div class="mb-2">
                                    <small class="text-muted d-block mb-1">
                                        <i class="bi bi-images me-1"></i>Rasmlar: {{ $announcement->images->count() }}
                                    </small>
                                    <div class="d-flex gap-1 flex-wrap">
                                        @foreach($announcement->images->take(3) as $img)
                                            <img src="{{ asset('storage/'.$img->path) }}"
                                                 alt="rasm"
                                                 class="rounded"
                                                 style="width:40px;height:40px;object-fit:cover;">
                                        @endforeach
                                        @if($announcement->images->count() > 3)
                                            <span class="badge bg-secondary align-self-center">
                                                +{{ $announcement->images->count()-3 }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Fayllar -->
                            @if($announcement->files->count())
                                <small class="text-muted d-block">
                                    <i class="bi bi-file-earmark me-1"></i>Fayllar: {{ $announcement->files->count() }}
                                </small>
                            @endif
                        </div>

                        <!-- Footer with Actions -->
                        <div class="card-footer bg-light border-top">
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.announcements.edit', $announcement) }}" 
                                   class="btn btn-sm btn-info flex-grow-1"
                                   title="E'lonni tahrirlash">
                                    <i class="bi bi-pencil-square me-1"></i>Tahrirlash
                                </a>
                                <form action="{{ route('admin.announcements.destroy', $announcement) }}" 
                                      method="POST" 
                                      class="flex-grow-1"
                                      onsubmit="return confirm('Bu e'lonni o\'chirishni tasdiqlaysizmi?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger w-100"
                                            title="E'lonni o'chirish">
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
            {{ $announcements->links('pagination::bootstrap-5') }}
        </div>

    @else
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Hozircha e'lon qo'shilmagan.</strong>
            <a href="{{ route('admin.announcements.create') }}" class="alert-link">
                Birinchi e'lonni qo'shing
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

</div>
@endsection