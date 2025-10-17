@extends('layouts.app')

@section('title', 'Parol O\'zgartirish')

@section('content')
<div class="container py-5">
    {{-- Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('profile.show') }}" class="btn btn-sm btn-outline-light mb-3">
                <i class="bi bi-arrow-left me-1"></i>{{ __('Orqaga') }}
            </a>
            <h1 class="display-6">🔑 {{ __('Parol O\'zgartirish') }}</h1>
            <p class="text-muted">{{ __('Hisobingizni himoya qilish uchun parolingizni o\'zgartiring') }}</p>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show glass-card" role="alert">
            ✓ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show glass-card" role="alert">
            <strong>{{ __('Xatolik!') }}</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Form --}}
    <div class="row">
        <div class="col-12 col-lg-6">
            <div class="glass-card p-5">
                <form action="{{ route('profile.update-password') }}" method="POST" novalidate>
                    @csrf

                    {{-- Current Password --}}
                    <div class="mb-4">
                        <label for="current_password" class="form-label">
                            {{ __('Joriy Parol') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   class="form-control @error('current_password') is-invalid @enderror" 
                                   id="current_password" 
                                   name="current_password" 
                                   required
                                   placeholder="{{ __('Joriy parolingizni kiriting') }}">
                            <button class="btn btn-outline-light toggle-password" type="button" data-target="current_password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- New Password --}}
                    <div class="mb-4">
                        <label for="password" class="form-label">
                            {{ __('Yangi Parol') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   required
                                   placeholder="{{ __('Kamida 8 ta belgi') }}"
                                   minlength="8">
                            <button class="btn btn-outline-light toggle-password" type="button" data-target="password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>

                        {{-- Password Strength Meter --}}
                        <div class="mt-2">
                            <div class="password-strength" id="strengthMeter">
                                <div class="strength-bar" id="strengthBar"></div>
                            </div>
                            <small class="text-muted" id="strengthText">{{ __('Parol mustahkamligini tekshiring') }}</small>
                        </div>

                        {{-- Password Requirements --}}
                        <small class="d-block text-muted mt-2">
                            {{ __('Parol quyidagilarni o\'z ichiga olishi kerak:') }}
                            <ul class="list-unstyled mt-1 ps-3">
                                <li><i class="bi bi-circle-fill" style="font-size: 0.3rem;"></i> {{ __('Kamida 8 ta belgi') }}</li>
                                <li><i class="bi bi-circle-fill" style="font-size: 0.3rem;"></i> {{ __('Katta va kichik harflar') }}</li>
                                <li><i class="bi bi-circle-fill" style="font-size: 0.3rem;"></i> {{ __('Raqamlar') }}</li>
                                <li><i class="bi bi-circle-fill" style="font-size: 0.3rem;"></i> {{ __('Maxsus belgilar (!@#$%)') }}</li>
                            </ul>
                        </small>

                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">
                            {{ __('Parolni Tasdiqlang') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   class="form-control @error('password_confirmation') is-invalid @enderror" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   required
                                   placeholder="{{ __('Parolingizni qayta kiriting') }}"
                                   minlength="8">
                            <button class="btn btn-outline-light toggle-password" type="button" data-target="password_confirmation">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <small class="text-muted d-block mt-1" id="matchText"></small>
                        @error('password_confirmation')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Form Actions --}}
                    <div class="d-flex gap-2 mt-5 pt-3 border-top">
                        <a href="{{ route('profile.show') }}" class="btn btn-outline-light">
                            {{ __('Bekor qilish') }}
                        </a>
                        <button type="submit" class="btn btn-primary ms-auto">
                            <i class="bi bi-check-circle me-1"></i>{{ __('Parolni O\'zgartirish') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Info Card --}}
        <div class="col-12 col-lg-6">
            <div class="glass-card p-4">
                <h6 class="mb-3">🔒 {{ __('Xavfsizlik Maslahatlar') }}</h6>
                <ul class="list-unstyled small text-muted">
                    <li class="mb-2">
                        <strong>✓ Mustahkam parol:</strong> 
                        {{ __('Kamida 8 ta belgi, harflar, raqamlar va belgilar') }}
                    </li>
                    <li class="mb-2">
                        <strong>✓ Tartibni almashtirib chiqing:</strong> 
                        {{ __('Har 3-6 oy vaqti bilan parolingizni o\'zgartirib turing') }}
                    </li>
                    <li class="mb-2">
                        <strong>✓ Noyoblikni saqlab qoling:</strong> 
                        {{ __('Bir xil parolni bir nechta saytda ishlatmang') }}
                    </li>
                    <li class="mb-2">
                        <strong>✓ Hech kimga aytmang:</strong> 
                        {{ __('Parolingizni hech kimga bildirmang') }}
                    </li>
                    <li class="mb-2">
                        <strong>✓ Javon qurilmalarida chiqish:</strong> 
                        {{ __('Agar hisobingiz o\'z ixtiyoringizda bo\'lmasa') }}
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
.input-group .toggle-password {
    border-color: var(--border-color);
}

.password-strength {
    height: 8px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 4px;
    overflow: hidden;
    margin-bottom: 8px;
}

.strength-bar {
    height: 100%;
    width: 0;
    transition: all 0.3s ease;
    border-radius: 4px;
}

.strength-weak { background-color: #dc3545; width: 25%; }
.strength-fair { background-color: #ffc107; width: 50%; }
.strength-good { background-color: #17a2b8; width: 75%; }
.strength-strong { background-color: #28a745; width: 100%; }
</style>

<script>
// Toggle password visibility
document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const targetId = this.dataset.target;
        const input = document.getElementById(targetId);
        const icon = this.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    });
});

// Password strength checker
const passwordInput = document.getElementById('password');
const strengthBar = document.getElementById('strengthBar');
const strengthText = document.getElementById('strengthText');

if (passwordInput) {
    passwordInput.addEventListener('input', function() {
        const strength = checkPasswordStrength(this.value);
        updateStrengthBar(strength);
        checkPasswordMatch();
    });
}

function checkPasswordStrength(password) {
    let strength = 0;
    
    if (password.length >= 8) strength++;
    if (password.length >= 12) strength++;
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
    if (/\d/.test(password)) strength++;
    if (/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) strength++;
    
    return strength;
}

function updateStrengthBar(strength) {
    strengthBar.className = 'strength-bar';
    
    switch(strength) {
        case 0:
        case 1:
            strengthBar.classList.add('strength-weak');
            strengthText.textContent = '❌ {{ __("Parol juda zaif") }}';
            break;
        case 2:
            strengthBar.classList.add('strength-fair');
            strengthText.textContent = '⚠️ {{ __("Parol o\'rtacha") }}';
            break;
        case 3:
            strengthBar.classList.add('strength-good');
            strengthText.textContent = '✓ {{ __("Parol yaxshi") }}';
            break;
        case 4:
        case 5:
            strengthBar.classList.add('strength-strong');
            strengthText.textContent = '✓✓ {{ __("Parol juda mustahkam") }}';
            break;
    }
}

// Password match checker
function checkPasswordMatch() {
    const password = document.getElementById('password').value;
    const confirmation = document.getElementById('password_confirmation').value;
    const matchText = document.getElementById('matchText');
    
    if (confirmation.length === 0) {
        matchText.textContent = '';
    } else if (password === confirmation) {
        matchText.textContent = '✓ {{ __("Parollar mos keladi") }}';
        matchText.style.color = '#28a745';
    } else {
        matchText.textContent = '✗ {{ __("Parollar mos kelmadi") }}';
        matchText.style.color = '#dc3545';
    }
}

document.getElementById('password_confirmation')?.addEventListener('input', checkPasswordMatch);
</script>
@endsection