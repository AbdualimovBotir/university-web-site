@extends('layouts.app')

@section('title', 'Admin — Events')

@section('content')
<div class="container py-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 m-0">📸 Admin Events</h1>
        <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Yangi tadbir
        </a>
    </div>

    @if($events->count())
        <div class="table-responsive glass-card p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 25%">Sarlavha</th>
                        <th style="width: 12%">Sana</th>
                        <th style="width: 20%">Manzil</th>
                        <th style="width: 15%">Rasmlar</th>
                        <th style="width: 23%" class="text-end">Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $event)
                        <tr>
                            <td class="fw-bold">{{ $event->id }}</td>
                            <td class="fw-semibold">{{ $event->title }}</td>
                            <td>
                                <small class="badge bg-info">
                                    {{ \Illuminate\Support\Carbon::parse($event->date)->format('d.m.Y') }}
                                </small>
                            </td>
                            <td>{{ Str::limit($event->location, 25) }}</td>
                            <td>
                                @if($event->images->count())
                                    <div class="d-flex gap-1 flex-wrap">
                                        @foreach($event->images->take(3) as $img)
                                            <img src="{{ asset('storage/'.$img->path) }}"
                                                 alt="rasm"
                                                 class="rounded"
                                                 style="width:48px;height:48px;object-fit:cover;"
                                                 title="{{ $event->title }}">
                                        @endforeach
                                        @if($event->images->count() > 3)
                                            <span class="badge bg-secondary align-self-center">
                                                +{{ $event->images->count()-3 }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-info" 
                                   href="{{ route('admin.events.edit', $event) }}"
                                   title="Tahrirlash">
                                    <i class="bi bi-pencil-square me-1"></i>Tahrirlash
                                </a>
                                <form action="{{ route('admin.events.destroy', $event) }}"
                                      method="POST" 
                                      class="d-inline-block"
                                      onsubmit="return confirm('Bu tadbirni o\'chirishni tasdiqlaysizmi?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="O'chirish">
                                        <i class="bi bi-trash me-1"></i>O'chirish
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $events->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-info-circle me-2"></i>Hozircha tadbir qo'shilmagan.
            <a href="{{ route('admin.events.create') }}" class="alert-link">Birinchi tadbirni qo'shing</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

</div>
@endsection