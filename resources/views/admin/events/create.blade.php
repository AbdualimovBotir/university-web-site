@extends('layouts.app')

@section('title', 'Admin — Yangi Event')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 m-0">
            <i class="bi bi-plus-circle me-2"></i>Yangi tadbir qo'shish
        </h1>
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Orqaga
        </a>
    </div>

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

    <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="glass-card p-4">
        @csrf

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
                       value="{{ old('title') }}"
                       placeholder="Tadbir sarlavhasini kiriting"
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
                       value="{{ old('date') }}"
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
                       value="{{ old('location') }}"
                       placeholder="Tadbir manzilini kiriting"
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
                          placeholder="Tadbir haqida batafsil ma'lumot yozing"
                          required>{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Tadbir haqida to'liq ma'lumot kiriting</small>
            </div>

            <!-- Rasmlar -->
            <div class="col-12">
                <label for="images" class="form-label fw-semibold">
                    <i class="bi bi-images me-1"></i>Rasmlar qo'shish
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
                
                <!-- Rasmlar preview -->
                <div id="preview" class="mt-3"></div>
            </div>
        </div>

        <!-- Tugmalar -->
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i>Bekor qilish
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle me-1"></i>Saqlash
            </button>
        </div>
    </form>

</div>

<!-- Preview script -->
<script>
document.getElementById('images').addEventListener('change', function(e) {
    const preview = document.getElementById('preview');
    preview.innerHTML = '';
    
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