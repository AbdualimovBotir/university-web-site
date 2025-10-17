@extends('layouts.app')

@section('title', 'Admin — Yangi E\'lon')

@section('content')
<div class="container py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 m-0">
            <i class="bi bi-plus-circle me-2"></i>Yangi e'lon qo'shish
        </h1>
        <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">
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
            <form action="{{ route('admin.announcements.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data" 
                  class="glass-card p-4">
                @csrf

                <!-- Sarlavha -->
                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">
                        E'lon sarlavhasi <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                           class="form-control @error('title') is-invalid @enderror" 
                           id="title"
                           name="title" 
                           value="{{ old('title') }}"
                           placeholder="E'lonning sarlavhasini kiriting"
                           required>
                    @error('title')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tavsif -->
                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">
                        Tavsif (ixtiyoriy)
                    </label>
                    <textarea name="description" 
                              id="description"
                              rows="4" 
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="E'lon haqida batafsil ma'lumot yozing...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Rasmlar (10 ta gacha) -->
                <div class="mb-3">
                    <label for="images" class="form-label fw-semibold">
                        <i class="bi bi-images me-1"></i>Rasmlar qo'shish (maksimal 10 ta)
                    </label>
                    <input type="file" 
                           name="images[]" 
                           id="images"
                           class="form-control @error('images.*') is-invalid @enderror"
                           accept="image/*"
                           multiple>
                    @error('images.*')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted d-block mt-1">
                        <i class="bi bi-info-circle me-1"></i>
                        Formatlar: JPG, PNG, GIF, WEBP | <strong>Maksimal: 2 MB</strong> (har biri) | Maksimal 10 ta rasm
                    </small>
                    <div id="image-preview" class="mt-2 d-flex flex-wrap gap-2"></div>
                </div>

                <!-- Fayllar (5 ta gacha) -->
                <div class="mb-3">
                    <label for="files" class="form-label fw-semibold">
                        <i class="bi bi-file-earmark me-1"></i>Fayllar qo'shish (maksimal 5 ta)
                    </label>
                    <input type="file" 
                           name="files[]" 
                           id="files"
                           class="form-control @error('files.*') is-invalid @enderror"
                           accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx"
                           multiple>
                    @error('files.*')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted d-block mt-1">
                        <i class="bi bi-info-circle me-1"></i>
                        Formatlar: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX | <strong>Maksimal: 2 MB</strong> (har biri) | Maksimal 5 ta fayl
                    </small>
                    <div id="file-preview" class="mt-2 d-flex flex-wrap gap-2"></div>
                </div>

                <!-- Tugmalar -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">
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
const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2 MB

// Rasm preview va validation
document.getElementById('images').addEventListener('change', function(e) {
    const preview = document.getElementById('image-preview');
    preview.innerHTML = '';
    
    let validCount = 0;
    
    Array.from(this.files).forEach((file, index) => {
        if (index >= 10) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'alert alert-warning mb-0';
            errorDiv.innerHTML = '<i class="bi bi-exclamation-circle me-1"></i>10 tadan ko\'proq rasm yuklash mumkin emas!';
            preview.appendChild(errorDiv);
            return;
        }
        
        if (file.size > MAX_FILE_SIZE) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'badge bg-danger me-2 mb-2 p-2';
            errorDiv.innerHTML = `<i class="bi bi-exclamation-triangle me-1"></i>${file.name} - ${(file.size / (1024*1024)).toFixed(2)} MB (2 MB dan oshib ketdi!)`;
            preview.appendChild(errorDiv);
            return;
        }
        
        validCount++;
        const reader = new FileReader();
        reader.onload = function(event) {
            const container = document.createElement('div');
            container.style.position = 'relative';
            
            const img = document.createElement('img');
            img.src = event.target.result;
            img.style.width = '80px';
            img.style.height = '80px';
            img.style.objectFit = 'cover';
            img.style.borderRadius = '8px';
            
            container.appendChild(img);
            preview.appendChild(container);
        };
        reader.readAsDataURL(file);
    });
});

// Fayl preview va validation
document.getElementById('files').addEventListener('change', function(e) {
    const preview = document.getElementById('file-preview');
    preview.innerHTML = '';
    
    let validCount = 0;
    
    Array.from(this.files).forEach((file, index) => {
        if (index >= 5) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'alert alert-warning mb-0';
            errorDiv.innerHTML = '<i class="bi bi-exclamation-circle me-1"></i>5 tadan ko\'proq fayl yuklash mumkin emas!';
            preview.appendChild(errorDiv);
            return;
        }
        
        if (file.size > MAX_FILE_SIZE) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'badge bg-danger me-2 mb-2 p-2';
            errorDiv.innerHTML = `<i class="bi bi-exclamation-triangle me-1"></i>${file.name} - ${(file.size / (1024*1024)).toFixed(2)} MB (2 MB dan oshib ketdi!)`;
            preview.appendChild(errorDiv);
            return;
        }
        
        validCount++;
        const div = document.createElement('div');
        div.className = 'badge bg-info me-2 mb-2 p-2';
        div.innerHTML = `<i class="bi bi-file-earmark-pdf me-1"></i>${file.name} (${(file.size / 1024).toFixed(0)} KB)`;
        preview.appendChild(div);
    });
});
</script>

@endsection