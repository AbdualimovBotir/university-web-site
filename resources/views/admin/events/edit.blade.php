@extends('layouts.app')

@section('title', 'Admin — Eventni tahrirlash')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 m-0">
            <i class="bi bi-pencil-square me-2"></i>Tadbirni tahrirlash
        </h1>
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Ro'yxatga qaytish
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="fw-semibold mb-2">
                <i class="bi bi-exclamation-triangle me-2"></i>Xatolar:
            </div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- UPDATE FORM -->
    <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data" class="glass-card p-4 mb-4">
        @csrf
        @method('PUT')

        <h5 class="mb-3 pb-2 border-bottom">Tadbir ma'lumotlari</h5>

        <div class="row g-3">
            <!-- Sarlavha -->
            <div class="col-md-6">
                <label for="title" class="form-label fw-semibold">
                    Sarlavha <span class="text-danger">*</span>
                </label>
                <input type="text" 
                       class="form-control @error('title') is-invalid @enderror" 
                       id="title"
                       name="title" 
                       value="{{ old('title', $event->title) }}"
                       required>
                @error('title')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Sana -->
            <div class="col-md-3">
                <label for="date" class="form-label fw-semibold">
                    Sana <span class="text-danger">*</span>
                </label>
                <input type="date" 
                       class="form-control @error('date') is-invalid @enderror" 
                       id="date"
                       name="date" 
                       value="{{ old('date', $event->date->format('Y-m-d')) }}"
                       required>
                @error('date')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Manzil -->
            <div class="col-md-3">
                <label for="location" class="form-label fw-semibold">
                    Manzil <span class="text-danger">*</span>
                </label>
                <input type="text" 
                       class="form-control @error('location') is-invalid @enderror" 
                       id="location"
                       name="location" 
                       value="{{ old('location', $event->location) }}"
                       required>
                @error('location')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tavsif -->
            <div class="col-12">
                <label for="description" class="form-label fw-semibold">
                    Tavsif <span class="text-danger">*</span>
                </label>
                <textarea name="description" 
                          id="description"
                          rows="5" 
                          class="form-control @error('description') is-invalid @enderror"
                          required>{{ old('description', $event->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Mavjud rasmlar -->
            <div class="col-12">
                <label class="form-label fw-semibold d-block mb-3">
                    <i class="bi bi-image me-1"></i>Mavjud rasmlar
                </label>

                @if($event->images->count())
                    <div class="row g-3">
                        @foreach($event->images as $img)
                            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                <div class="card border-light h-100">
                                    <img src="{{ asset('storage/'.$img->path) }}"
                                         alt="rasm"
                                         class="card-img-top"
                                         style="height:120px;object-fit:cover;">
                                    
                                    <div class="card-body p-2">
                                        <!-- Saqlab qolish checkbox -->
                                        <div class="form-check mb-2">
                                            <input class="form-check-input"
                                                   type="checkbox"
                                                   name="keep_image_ids[]"
                                                   value="{{ $img->id }}"
                                                   id="keep_{{ $img->id }}"
                                                   checked>
                                            <label class="form-check-label small" for="keep_{{ $img->id }}">
                                                Saqlab qol
                                            </label>
                                        </div>

                                        <!-- Rasmni o'chirish -->
                                        <form action="{{ route('admin.events.image.destroy', [$event, $img]) }}"
                                              method="POST"
                                              onsubmit="return confirm('Bu rasmni o\'chirasizmi?');"
                                              class="d-grid">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash me-1"></i>O'chirish
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle me-2"></i>Hozircha rasm yo'q. Yangi rasmlar qo'shing.
                    </div>
                @endif
            </div>

            <!-- Yangi rasmlar qo'shish -->
            <div class="col-12">
                <label for="images" class="form-label fw-semibold">
                    <i class="bi bi-plus-circle me-1"></i>Yangi rasmlar qo'shish
                </label>
                <input type="file" 
                       name="images[]" 
                       id="images"
                       class="form-control @error('images.*') is-invalid @enderror" 
                       accept="image/jpeg,image/png,image/webp,image/gif"
                       multiple>
                <div class="form-text mt-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Rasm formatlar: JPG, PNG, WEBP, GIF | Maksimal hajmi: 5 MB
                </div>
                @error('images.*')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
                
                <!-- Yangi rasmlar preview -->
                <div id="preview" class="mt-3"></div>
            </div>
        </div>

        <!-- Tugmalar -->
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i>Bekor qilish
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle me-1"></i>Yangilash
            </button>
        </div>
    </form>

    <!-- DELETE WHOLE EVENT -->
    <div class="glass-card p-4 border-danger">
        <h5 class="mb-3 pb-2 border-bottom text-danger">
            <i class="bi bi-exclamation-triangle me-2"></i>Xطer zone
        </h5>
        <p class="text-muted mb-3">Bu tadbirni butunlay o'chirish - bu amalni qaytarib bo'lmaydi!</p>
        
        <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
              onsubmit="return confirm('Butun tadbirni o\'chirishni tasdiqlaysizmi? Bu amalni qaytarib bo\'lmaydi!');"
              class="d-inline-block">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-1"></i>Tadbirni o'chirish
            </button>
        </form>
    </div>

</div>

<!-- Preview script -->
<script>
document.getElementById('images').addEventListener('change', function(e) {
    const preview = document.getElementById('preview');
    preview.innerHTML = '';
    
    if (this.files.length === 0) return;
    
    Array.from(this.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = function(event) {
            const img = document.createElement('img');
            img.src = event.target.result;
            img.style.width = '100px';
            img.style.height = '100px';
            img.style.objectFit = 'cover';
            img.style.borderRadius = '8px';
            img.style.marginRight = '10px';
            img.style.marginBottom = '10px';
            preview.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
});
</script>

@endsection