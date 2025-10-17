@extends('layouts.app')

@section('title', 'Admin — Yangi Yangilik')

@section('content')
<div class="container py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 m-0">
            <i class="bi bi-plus-circle me-2"></i>Yangi yangilik qo'shish
        </h1>
        <a href="{{ route('admin.daily-news.index') }}" class="btn btn-outline-secondary">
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

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form action="{{ route('admin.daily-news.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data" 
                  class="glass-card p-4">
                @csrf

                <!-- Sarlavha -->
                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">
                        Yangilik sarlavhasi <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                           class="form-control @error('title') is-invalid @enderror" 
                           id="title"
                           name="title" 
                           value="{{ old('title') }}"
                           placeholder="Yangilik sarlavhasini kiriting"
                           required>
                    @error('title')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Content -->
                <div class="mb-3">
                    <label for="content" class="form-label fw-semibold">
                        Matn <span class="text-danger">*</span>
                    </label>
                    <textarea name="content" 
                              id="content"
                              rows="6" 
                              class="form-control @error('content') is-invalid @enderror"
                              placeholder="Yangilik matni yozing..."
                              required>{{ old('content') }}</textarea>
                    @error('content')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Icon -->
                <div class="mb-3">
                    <label for="icon" class="form-label fw-semibold">
                        <i class="bi bi-tag me-1"></i>Icon (ixtiyoriy)
                    </label>
                    <input type="text" 
                           class="form-control @error('icon') is-invalid @enderror" 
                           id="icon"
                           name="icon" 
                           value="{{ old('icon') }}"
                           placeholder="Masalan: YANGI, MUHIM, OGOHLANTIRISH">
                    @error('icon')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted d-block mt-1">
                        Yangilik uchun tag yoki belgisi (masalan: "YANGI", "MUHIM")
                    </small>
                </div>

                <!-- Tags -->
                <div class="mb-3">
                    <label for="tags" class="form-label fw-semibold">
                        <i class="bi bi-tags me-1"></i>Tegi (ixtiyoriy)
                    </label>
                    <input type="text" 
                           class="form-control @error('tags') is-invalid @enderror" 
                           id="tags"
                           name="tags" 
                           value="{{ old('tags') }}"
                           placeholder="Vergul bilan ajratilgan (masalan: talaba, dars, tadbirlar)">
                    @error('tags')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted d-block mt-1">
                        Vergul bilan ajratilgan tegi qo'shing
                    </small>
                </div>

                <!-- Image -->
                <div class="mb-3">
                    <label for="image_path" class="form-label fw-semibold">
                        <i class="bi bi-image me-1"></i>Rasm (ixtiyoriy)
                    </label>
                    <input type="file" 
                           name="image_path" 
                           id="image_path"
                           class="form-control @error('image_path') is-invalid @enderror"
                           accept="image/*">
                    @error('image_path')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted d-block mt-1">
                        <i class="bi bi-info-circle me-1"></i>
                        Formatlar: JPG, PNG, GIF | <strong>Maksimal: 2 MB</strong>
                    </small>
                    <div id="image-preview" class="mt-2"></div>
                </div>

                <!-- Tugmalar -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.daily-news.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i>Bekor qilish
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>Saqlash
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

<script>
// Rasm preview
document.getElementById('image_path').addEventListener('change', function(e) {
    const preview = document.getElementById('image-preview');
    preview.innerHTML = '';
    
    if (this.files && this.files[0]) {
        const file = this.files[0];
        
        if (file.size > 2 * 1024 * 1024) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'alert alert-warning';
            errorDiv.innerHTML = '<i class="bi bi-exclamation-circle me-1"></i>' + file.name + ' - 2 MB dan oshib ketdi!';
            preview.appendChild(errorDiv);
            this.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(event) {
            const img = document.createElement('img');
            img.src = event.target.result;
            img.style.maxWidth = '200px';
            img.style.height = 'auto';
            img.style.borderRadius = '8px';
            img.style.marginTop = '10px';
            preview.appendChild(img);
        };
        reader.readAsDataURL(file);
    }
});
</script>

@endsection