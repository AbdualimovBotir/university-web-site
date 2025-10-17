@extends('layouts.app')

@section('title', 'Admin — E\'lonni tahrirlash')

@section('content')
<div class="container py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 m-0">
            <i class="bi bi-pencil-square me-2"></i>E'lonni tahrirlash
        </h1>
        <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Orqaga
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

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- UPDATE FORM -->
            <form action="{{ route('admin.announcements.update', $announcement) }}" 
                  method="POST" 
                  enctype="multipart/form-data" 
                  class="glass-card p-4 mb-4">
                @csrf
                @method('PUT')

                <!-- Sarlavha -->
                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">
                        E'lon sarlavhasi <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                           class="form-control @error('title') is-invalid @enderror" 
                           id="title"
                           name="title" 
                           value="{{ old('title', $announcement->title) }}"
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
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $announcement->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Mavjud Rasmlar -->
                <div class="mb-4">
                    <label class="form-label fw-semibold d-block mb-2">
                        <i class="bi bi-images me-1"></i>Mavjud rasmlar ({{ $announcement->images->count() }} ta)
                    </label>
                    @if($announcement->images->count())
                        <div class="row g-2">
                            @foreach($announcement->images as $img)
                                <div class="col-6 col-sm-4 col-md-3">
                                    <div class="card border-light">
                                        <img src="{{ asset('storage/'.$img->path) }}"
                                             alt="rasm"
                                             class="card-img-top"
                                             style="height:100px;object-fit:cover;">
                                        <div class="card-body p-2">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input"
                                                       type="checkbox"
                                                       name="keep_image_ids[]"
                                                       value="{{ $img->id }}"
                                                       id="img_{{ $img->id }}"
                                                       checked>
                                                <label class="form-check-label small" for="img_{{ $img->id }}">
                                                    Saqlash
                                                </label>
                                            </div>
                                            <form action="{{ route('admin.announcements.image.destroy', [$announcement, $img]) }}"
                                                  method="POST" 
                                                  style="display: inline;"
                                                  onsubmit="return confirm('Bu rasmni o\'chirasizmi?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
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
                            <i class="bi bi-info-circle me-1"></i>Rasmlar yo'q. Yangi rasmlar qo'shing.
                        </div>
                    @endif
                </div>

                <!-- Yangi Rasmlar (10 ta gacha) -->
                <div class="mb-4">
                    <label for="images" class="form-label fw-semibold">
                        <i class="bi bi-plus-circle me-1"></i>Yangi rasmlar qo'shish (maksimal 10 ta)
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

                <!-- Mavjud Fayllar -->
                <div class="mb-4">
                    <label class="form-label fw-semibold d-block mb-2">
                        <i class="bi bi-files me-1"></i>Mavjud fayllar ({{ $announcement->files->count() }} ta)
                    </label>
                    @if($announcement->files->count())
                        <div class="list-group">
                            @foreach($announcement->files as $file)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="form-check">
                                            <input class="form-check-input"
                                                   type="checkbox"
                                                   name="keep_file_ids[]"
                                                   value="{{ $file->id }}"
                                                   id="file_{{ $file->id }}"
                                                   checked>
                                            <label class="form-check-label" for="file_{{ $file->id }}">
                                                <i class="bi bi-file-earmark-pdf me-1"></i>
                                                {{ $file->original_name }}
                                            </label>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="{{ asset('storage/'.$file->path) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Faylni ko'rish">
                                            <i class="bi bi-download"></i>
                                        </a>
                                        <form action="{{ route('admin.announcements.file.destroy', [$announcement, $file]) }}"
                                              method="POST" 
                                              style="display: inline;"
                                              onsubmit="return confirm('Bu faylni o\'chirasizmi?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Faylni o'chirish">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle me-1"></i>Fayllar yo'q. Yangi fayllar qo'shing.
                        </div>
                    @endif
                </div>

                <!-- Yangi Fayllar (5 ta gacha) -->
                <div class="mb-4">
                    <label for="files" class="form-label fw-semibold">
                        <i class="bi bi-plus-circle me-1"></i>Yangi fayllar qo'shish (maksimal 5 ta)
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
                        <i class="bi bi-check-circle me-1"></i>Yangilash
                    </button>
                </div>

            </form>

            <!-- DELETE SECTION -->
            <div class="glass-card p-4 border-danger">
                <h5 class="mb-3 pb-2 border-bottom text-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>Xavfli zona
                </h5>
                <p class="text-muted mb-3">Bu e'lonni butunlay o'chirish - bu amalni qaytarib bo'lmaydi!</p>
                
                <button type="button"
                        class="btn btn-danger"
                        onclick="if(confirm('Bu e\'lonni o\'chirishni tasdiqlaysizmi? Bu amalni qaytarib bo\'lmaydi!')) { document.getElementById('form-delete-announcement').submit(); }">
                    <i class="bi bi-trash me-1"></i>E'lonni o'chirish
                </button>
                
                <form id="form-delete-announcement"
                      action="{{ route('admin.announcements.destroy', $announcement) }}" 
                      method="POST"
                      style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>

</div>

<script>
const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2 MB

// Rasm preview va validation
if (document.getElementById('images')) {
    document.getElementById('images').addEventListener('change', function(e) {
        const preview = document.getElementById('image-preview');
        preview.innerHTML = '';
        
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
}

// Fayl preview va validation
if (document.getElementById('files')) {
    document.getElementById('files').addEventListener('change', function(e) {
        const preview = document.getElementById('file-preview');
        preview.innerHTML = '';
        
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
            
            const div = document.createElement('div');
            div.className = 'badge bg-info me-2 mb-2 p-2';
            div.innerHTML = `<i class="bi bi-file-earmark-pdf me-1"></i>${file.name} (${(file.size / 1024).toFixed(0)} KB)`;
            preview.appendChild(div);
        });
    });
}
</script>

@endsection