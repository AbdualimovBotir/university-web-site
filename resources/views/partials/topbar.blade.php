<header class="topbar d-print-none" role="banner">
    <form class="topbar__search" action="#" method="GET" role="search" aria-label="{{ __('Global search') }}">
        <i class="bi bi-search"></i>
        <input type="search" name="q" placeholder="{{ __('Qidiruv...') }}" aria-label="{{ __('Qidiruv') }}" />
    </form>

    <div class="topbar__actions">
        {{-- Language --}}
        <div class="dropdown">
            <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ __('Language') }}">
                <i class="bi bi-translate"></i> {{ strtoupper(app()->getLocale() ?? 'uz') }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li><a class="dropdown-item" href="{{ route('lang.switch', ['locale' => 'uz']) }}">
                    <i class="bi bi-check me-2" style="{{ app()->getLocale() === 'uz' ? '' : 'visibility: hidden;' }}"></i>UZ
                </a></li>
                <li><a class="dropdown-item" href="{{ route('lang.switch', ['locale' => 'en']) }}">
                    <i class="bi bi-check me-2" style="{{ app()->getLocale() === 'en' ? '' : 'visibility: hidden;' }}"></i>EN
                </a></li>
            </ul>
        </div>

        {{-- Notifications --}}
        <button class="icon-btn" type="button" aria-label="{{ __('Notifications') }}" title="{{ __('Bildirishnomalar') }}">
            <i class="bi bi-bell"></i>
            <span class="badge-dot"></span>
        </button>

        {{-- User Dropdown --}}
        <div class="dropdown">
            <button class="btn btn-sm btn-outline-light d-flex align-items-center gap-2 dropdown-toggle" 
                    type="button" 
                    data-bs-toggle="dropdown" 
                    aria-expanded="false"
                    title="{{ auth()->user()->name ?? 'Admin' }}">
                @if(auth()->user()->image_path)
                    <img src="{{ asset('storage/' . auth()->user()->image_path) }}" 
                         alt="{{ auth()->user()->name }}"
                         class="rounded-circle"
                         style="width: 28px; height: 28px; object-fit: cover;">
                @else
                    <span class="avatar" style="width: 28px; height: 28px; font-size: 0.85rem;">
                        {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
                    </span>
                @endif
                <span class="d-none d-md-inline fw-semibold">{{ auth()->user()->name ?? 'Admin' }}</span>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                {{-- Profile Info --}}
                <li>
                    <a class="dropdown-item" href="{{ route('profile.show') }}" title="{{ __('Profileni ko\'rish') }}">
                        <i class="bi bi-person-circle me-2"></i>{{ __('Mening Profilem') }}
                    </a>
                </li>

                {{-- Edit Profile --}}
                <li>
                    <a class="dropdown-item" href="{{ route('profile.edit') }}" title="{{ __('Profileni tahrirlash') }}">
                        <i class="bi bi-pencil-square me-2"></i>{{ __('Profil Tahrirlash') }}
                    </a>
                </li>

                {{-- Change Password --}}
                <li>
                    <a class="dropdown-item" href="{{ route('profile.change-password') }}" title="{{ __('Parol o\'zgartirish') }}">
                        <i class="bi bi-key me-2"></i>{{ __('Parol O\'zgartirish') }}
                    </a>
                </li>

                {{-- Settings --}}
                <li>
                    <a class="dropdown-item" href="{{ route('settings.index') }}" title="{{ __('Sozlamalar') }}">
                        <i class="bi bi-gear me-2"></i>{{ __('Sozlamalar') }}
                    </a>
                </li>

                <li><hr class="dropdown-divider"></li>

                {{-- Account Status --}}
                <li class="dropdown-item-text px-3 py-2">
                    <small class="text-muted">
                        {{ __('Status:') }}
                        @if(auth()->user()->is_admin)
                            <span class="badge bg-danger">{{ __('Administrator') }}</span>
                        @else
                            <span class="badge bg-info">{{ __('Talaba') }}</span>
                        @endif
                    </small>
                </li>

                <li><hr class="dropdown-divider"></li>

                {{-- Logout --}}
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger" title="{{ __('Chiqish') }}">
                            <i class="bi bi-box-arrow-right me-2"></i>{{ __('Chiqish') }}
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>