{{-- resources/views/partials/sidebar.blade.php --}}
<aside id="sidebar" class="sidebar collapsed" aria-label="Primary">
    <div class="sidebar__brand">
        <div class="sidebar__logo">ISFT</div>
        <div class="sidebar__title">ISFT Samarqand Filiali</div>
        <button id="sidebarToggle" class="icon-btn" aria-label="Toggle sidebar" aria-expanded="false">
            <i class="bi bi-layout-sidebar-inset"></i>
        </button>
    </div>

    <nav class="sidebar__nav" role="navigation">
        <div class="sidebar__section-label">{{ __('Navigation') }}</div>

        <a href="{{ route('admin-dashboard') }}" class="sidebar__item {{ request()->routeIs('admin-dashboard') ? 'active' : '' }}"
           data-bs-toggle="tooltip" data-bs-placement="right" title="{{ __('Dashboard') }}">
            <i class="bi bi-speedometer2"></i> <span>{{ __('Dashboard') }}</span>
        </a>

        {{-- ===== Content management (yangi) ===== --}}
        <div class="sidebar__section-label">{{ __('Content') }}</div>

        <a href="{{ route('admin.announcements.index') }}" class="sidebar__item {{ request()->is('admin/announcements*') ? 'active' : '' }}"
           data-bs-toggle="tooltip" data-bs-placement="right" title="{{ __('E’lonlar (Announcements)') }}">
            <i class="bi bi-megaphone"></i> <span>{{ __('Announcements') }}</span>
        </a>

        <a href="{{ route('admin.daily-news.index') }}" class="sidebar__item {{ request()->is('admin/daily-news*') ? 'active' : '' }}"
           data-bs-toggle="tooltip" data-bs-placement="right" title="{{ __('Daily News') }}">
            <i class="bi bi-newspaper"></i> <span>{{ __('Daily News') }}</span>
        </a>

        <a href="{{ route('admin.events.index') }}" class="sidebar__item {{ request()->is('admin/events*') ? 'active' : '' }}"
           data-bs-toggle="tooltip" data-bs-placement="right" title="{{ __('Admin Events') }}">
            <i class="bi bi-images"></i> <span>{{ __('Admin Events') }}</span>
        </a>

        {{-- ===== Academic (mavjud) ===== --}}
        <div class="sidebar__section-label">{{ __('Academic') }}</div>

        <a href="#Notice" class="sidebar__item" data-target="Notice" data-bs-toggle="tooltip" data-bs-placement="right" title="{{ __('E’lonlar') }}">
            <i class="bi bi-megaphone"></i> <span>{{ __('E’lonlar (legacy)') }}</span>
        </a>

        <a href="#Event" class="sidebar__item" data-target="Event" data-bs-toggle="tooltip" data-bs-placement="right" title="{{ __('Tadbirlar') }}">
            <i class="bi bi-calendar2-event"></i> <span>{{ __('Tadbirlar (legacy)') }}</span>
        </a>

        <a href="#Registration" class="sidebar__item" data-target="Registration" data-bs-toggle="tooltip" data-bs-placement="right" title="{{ __('Ro‘yxatdan o‘tkazish') }}">
            <i class="bi bi-person-plus"></i> <span>{{ __('Ro‘yxatdan o‘tkazish') }}</span>
        </a>

        <a href="#CourseReg" class="sidebar__item" data-target="CourseReg" data-bs-toggle="tooltip" data-bs-placement="right" title="{{ __('Fanlar') }}">
            <i class="bi bi-journal-plus"></i> <span>{{ __('Fanlar') }}</span>
        </a>

        <a href="#Teacher" class="sidebar__item" data-target="Teacher" data-bs-toggle="tooltip" data-bs-placement="right" title="{{ __('O‘qituvchilar') }}">
            <i class="bi bi-people"></i> <span>{{ __('O‘qituvchilar') }}</span>
        </a>

        <a href="#Hall" class="sidebar__item" data-target="Hall" data-bs-toggle="tooltip" data-bs-placement="right" title="{{ __('Zallar') }}">
            <i class="bi bi-building"></i> <span>{{ __('Zallar') }}</span>
        </a>

        <div class="sidebar__section-label">{{ __('Analytics & Settings') }}</div>
        <a href="#Analytics" class="sidebar__item" data-target="Analytics" data-bs-toggle="tooltip" data-bs-placement="right" title="{{ __('Analitika') }}">
            <i class="bi bi-graph-up"></i> <span>{{ __('Analitika') }}</span>
        </a>
        <a href="#Settings" class="sidebar__item" data-target="Settings" data-bs-toggle="tooltip" data-bs-placement="right" title="{{ __('Sozlamalar') }}">
            <i class="bi bi-gear"></i> <span>{{ __('Sozlamalar') }}</span>
        </a>
    </nav>
</aside>
