{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="admin-dashboard">

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success glass-card" id="successMessage" role="alert">
            ✓ {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger glass-card">
            <ul class="m-0">
                @foreach ($errors->all() as $error)
                    <li class="small">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Ichki navigatsiya (legacy seksiyalar uchun) --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="#dashboard" class="btn btn-sm btn-secondary" data-target="dashboard">Dashboard</a>
        <a href="#Notice" class="btn btn-sm btn-outline-light" data-target="Notice">{{ __('E’lonlar (legacy)') }}</a>
        <a href="#Event" class="btn btn-sm btn-outline-light" data-target="Event">{{ __('Tadbirlar (legacy)') }}</a>
        <a href="#Registration" class="btn btn-sm btn-outline-light" data-target="Registration">{{ __('Ro‘yxat') }}</a>
        <a href="#CourseReg" class="btn btn-sm btn-outline-light" data-target="CourseReg">{{ __('Fan qo‘shish') }}</a>
        <a href="#Teacher" class="btn btn-sm btn-outline-light" data-target="Teacher">{{ __('O‘qituvchilar') }}</a>
        <a href="#Hall" class="btn btn-sm btn-outline-light" data-target="Hall">{{ __('Zallar') }}</a>

        {{-- Yangi resource sahifalariga tezkor linklar --}}
        <a href="{{ route('admin.announcements.index') }}" class="btn btn-sm btn-outline-info">Announcements</a>
        <a href="{{ route('admin.daily-news.index') }}" class="btn btn-sm btn-outline-info">Daily News</a>
        <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-outline-info">Admin Events</a>
    </div>

    {{-- ===== DASHBOARD OVERVIEW ===== --}}
    <section class="section" id="dashboard" tabindex="-1">
        @includeWhen(view()->exists('dashboard.index'), 'dashboard.index')
        {{-- Quick Actions --}}
        <div class="glass-card mt-3">
            <div class="section-header">
                <h2 class="section-title">⚡ {{ __('Tezkor amallar') }}</h2>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-sm btn-primary" href="{{ route('admin.announcements.index') }}">
                    <i class="bi bi-megaphone me-1"></i> {{ __('Announcements') }}
                </a>
                <a class="btn btn-sm btn-primary" href="{{ route('admin.daily-news.index') }}">
                    <i class="bi bi-newspaper me-1"></i> {{ __('Daily News') }}
                </a>
                <a class="btn btn-sm btn-primary" href="{{ route('admin.events.index') }}">
                    <i class="bi bi-images me-1"></i> {{ __('Admin Events') }}
                </a>

                <a class="btn btn-sm btn-outline-light" href="{{ route('admin.announcements.create') }}">
                    <i class="bi bi-plus-circle me-1"></i> {{ __('E’lon qo‘shish') }}
                </a>
                <a class="btn btn-sm btn-outline-light" href="{{ route('admin.daily-news.create') }}">
                    <i class="bi bi-plus-circle me-1"></i> {{ __('Yangilik qo‘shish') }}
                </a>
                <a class="btn btn-sm btn-outline-light" href="{{ route('admin.events.create') }}">
                    <i class="bi bi-plus-circle me-1"></i> {{ __('Event qo‘shish') }}
                </a>
            </div>
        </div>
    </section>

    {{-- ===== NOTICE (legacy) ===== --}}
    @isset($notices)
    <section class="section d-none" id="Notice" tabindex="-1">
        <div class="glass-card">
            <div class="section-header">
                <h1 class="section-title">📢 {{ __('Barcha e’lonlar') }}</h1>
                <a class="btn btn-primary" href="{{ route('add-new-notice-page') }}">+ {{ __('Yangi e’lon qo‘shish') }}</a>
            </div>
            <div class="notices-grid">
                @forelse($notices as $notice)
                    <article class="notice-item glass-card-inner">
                        <div class="notice-date">
                            <span class="date-badge">{{ $notice->created_at?->format('d M Y') }}</span>
                        </div>
                        <div class="notice-content">
                            <h3 class="h6 m-0">{{ $notice->title }}</h3>
                        </div>
                        <div class="notice-actions">
                            <a href="{{ route('delete-notice', ['notice' => $notice->id]) }}" class="btn btn-danger btn-sm">{{ __('O‘chirish') }}</a>
                        </div>
                    </article>
                @empty
                    <div class="glass-card-inner">{{ __('Hozircha e’lon yo‘q') }}</div>
                @endforelse
            </div>
        </div>
    </section>
    @endisset

    {{-- ===== EVENT (legacy) ===== --}}
    @isset($events)
    <section class="section d-none" id="Event" tabindex="-1">
        <div class="glass-card">
            <div class="section-header">
                <h1 class="section-title">🎉 {{ __('Barcha tadbirlar') }}</h1>
                <a class="btn btn-primary" href="{{ route('add-new-event-page') }}">+ {{ __('Yangi tadbir qo‘shish') }}</a>
            </div>
            <div class="event-grid">
                @forelse($events as $event)
                    <article class="event-card glass-card-inner">
                        <div class="event-header d-flex justify-content-between align-items-center">
                            <h3 class="h6 m-0">{{ $event->title }}</h3>
                            <span class="event-date">{{ \Illuminate\Support\Carbon::parse($event->date)->format('d M Y') }}</span>
                        </div>
                        <div class="event-body">
                            <p class="mb-1"><strong>📍</strong> {{ $event->location }}</p>
                            <p class="event-description m-0">{{ \Illuminate\Support\Str::limit($event->description, 100) }}</p>
                        </div>
                        <div class="event-actions d-flex gap-2">
                            <a href="{{ route('update-event-page', ['event' => $event->id]) }}" class="btn btn-secondary btn-sm">{{ __('Tahrirlash') }}</a>
                            <a href="{{ route('delete-event', ['event' => $event->id]) }}" class="btn btn-danger btn-sm">{{ __('O‘chirish') }}</a>
                        </div>
                    </article>
                @empty
                    <div class="glass-card-inner">{{ __('Hozircha tadbir yo‘q') }}</div>
                @endforelse
            </div>
        </div>
    </section>
    @endisset

    {{-- ===== REGISTRATION ===== --}}
    <section class="section d-none" id="Registration" tabindex="-1">
        <div class="glass-card form-card">
            <h2 class="form-title">👤 {{ __('Ro‘yxatdan o‘tish shakli') }}</h2>
            <form action="{{ route('user-register') }}" method="POST" enctype="multipart/form-data" class="premium-form" novalidate>
                @csrf
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label for="roll" class="form-label">{{ __('Raqam') }} <span class="req">*</span></label>
                        <input type="number" class="form-control" id="roll" name="roll" required />
                    </div>
                    <div class="col-sm-6">
                        <label for="password" class="form-label">{{ __('Parol') }} <span class="req">*</span></label>
                        <input type="password" class="form-control" id="password" name="password" required />
                    </div>

                    <div class="col-sm-6">
                        <label for="email" class="form-label">{{ __('Email') }} <span class="req">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required />
                    </div>
                    <div class="col-sm-6">
                        <label for="is_admin" class="form-label">{{ __('Administrator') }}</label>
                        <select class="form-select" id="is_admin" name="is_admin" required>
                            <option value="1">{{ __('Ha') }}</option>
                            <option value="0">{{ __('Yo‘q') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-6">
                        <label for="name" class="form-label">{{ __('Ism') }} <span class="req">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required />
                    </div>
                    <div class="col-sm-6">
                        <label for="image" class="form-label">{{ __('Rasm') }}</label>
                        <input type="file" class="form-control" id="image" name="image_path" />
                    </div>

                    <div class="col-sm-6">
                        <label for="father" class="form-label">{{ __('Otasi ismi') }}</label>
                        <input type="text" class="form-control" id="father" name="father_name" required />
                    </div>
                    <div class="col-sm-6">
                        <label for="mother" class="form-label">{{ __('Onasi ismi') }}</label>
                        <input type="text" class="form-control" id="mother" name="mother_name" required />
                    </div>

                    <div class="col-sm-6">
                        <label for="mobile" class="form-label">{{ __('Telefon') }}</label>
                        <input type="number" class="form-control" id="mobile" name="mobile_no" required />
                    </div>
                    <div class="col-sm-6">
                        <label for="hall" class="form-label">{{ __('Yotoqxona') }}</label>
                        <select class="form-select" id="hall" name="hall_name" required>
                            <option value="">{{ __('Tanlang...') }}</option>
                            <option value="Fazlul Haq Hall">Fazlul Haq</option>
                            <option value="Khan jahan ali hall">Khan Jahan Ali</option>
                            <option value="Dr. MA Rashid Hall">Dr. MA Rashid</option>
                            <option value="Bongobondo Hall">Bongobondo</option>
                            <option value="Amar Ekose Hall">Amar Ekose</option>
                            <option value="Lalon Shah Hall">Lalon Shah</option>
                            <option value="Begom Rokeya Hall">Begom Rokeya</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label">{{ __('Manzil') }}</label>
                        <textarea class="form-control" id="address" name="address" rows="2" required></textarea>
                    </div>

                    <div class="col-sm-6">
                        <label for="blood-group" class="form-label">{{ __('Qon guruhi') }}</label>
                        <select class="form-select" id="blood-group" name="blood_group" required>
                            <option value="">{{ __('Tanlang...') }}</option>
                            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                                <option value="{{ $bg }}">{{ $bg }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label d-block">{{ __('Jinsi') }}</label>
                        <div class="d-flex gap-3">
                            <label class="form-check-label">
                                <input class="form-check-input me-1" type="radio" name="gender" value="male" required />{{ __('Erkak') }}
                            </label>
                            <label class="form-check-label">
                                <input class="form-check-input me-1" type="radio" name="gender" value="female" required />{{ __('Ayol') }}
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mt-3 d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-light">{{ __('Bekor qilish') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('Yuborish') }}</button>
                </div>
            </form>
        </div>
    </section>

    {{-- ===== COURSE REG ===== --}}
    <section class="section d-none" id="CourseReg" tabindex="-1">
        <div class="glass-card form-card">
            <h2 class="form-title">📚 {{ __('Fan qo‘shish') }}</h2>
            <form action="{{ route('course-register') }}" method="POST" class="premium-form" novalidate>
                @csrf
                <input type="hidden" name="selected_section" value="CourseReg">

                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label" for="course_dept">{{ __('Fakultet') }}</label>
                        <select class="form-select" id="course_dept" name="course_dept" required>
                            <option value="">{{ __('Tanlang...') }}</option>
                            <option value="chem">chem</option>
                            <option value="math">math</option>
                            <option value="eee">eee</option>
                            <option value="cse">cse</option>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="course_code">{{ __('Fan kodi (4 xonali)') }}</label>
                        <input class="form-control" id="course_code" type="number" name="course_code" required />
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="course_name">{{ __('Fan nomi') }}</label>
                        <input class="form-control" id="course_name" type="text" name="course_name" required />
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="course_score">{{ __('Fan balli (decimal)') }}</label>
                        <input class="form-control" id="course_score" type="number" step="0.01" name="course_score" required />
                    </div>
                </div>

                <div class="mt-3 d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-light">{{ __('Bekor qilish') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('Qo‘shish') }}</button>
                </div>
            </form>
        </div>
    </section>

    {{-- ===== TEACHER ===== --}}
    @isset($teachers)
    <section class="section d-none" id="Teacher" tabindex="-1">
        <div class="glass-card">
            <div class="section-header">
                <h2 class="section-title">👨‍🏫 {{ __('Barcha o‘qituvchilar') }}</h2>
                <a class="btn btn-primary" href="{{ route('add-new-teacher-page') }}">+ {{ __('Yangi o‘qituvchi') }}</a>
            </div>

            <form action="{{ route('admin-dashboard') }}" method="GET" class="filter-form d-flex align-items-end gap-2 mb-3">
                <input type="hidden" name="selected_section" value="Teacher">
                <div>
                    <label for="role" class="form-label">{{ __('Lavozim bo‘yicha filtrlash') }}</label>
                    <select name="role" id="role" class="form-select form-select-sm">
                        <option value="">{{ __('Barchasi') }}</option>
                        <option value="deans" @if(request('role') == 'deans') selected @endif>{{ __('Dekanlar') }}</option>
                        <option value="heads" @if(request('role') == 'heads') selected @endif>{{ __('Bo‘lim boshliqlari') }}</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary btn-sm">{{ __('Qo‘llash') }}</button>
            </form>

            <div class="teacher-grid">
                @forelse($teachers as $teacher)
                    <article class="teacher-card glass-card-inner">
                        <div class="teacher-image">
                            <img src="{{ asset('assets/images/teachers/' . $teacher->image_path) }}" alt="O‘qituvchi" />
                            @if($teacher->is_dean == 1)
                                <span class="badge badge-gold">{{ __('Dekan') }}</span>
                            @elseif($teacher->is_head == 1)
                                <span class="badge badge-gold">{{ __('Kafedra mudiri') }}</span>
                            @endif
                        </div>
                        <div class="teacher-info">
                            <h3 class="h6 m-0">{{ $teacher->name }}</h3>
                            <p class="m-0"><strong>{{ __('Fakultet:') }}</strong> {{ $teacher->dept }}</p>
                            <p class="m-0"><strong>{{ __('Raqam:') }}</strong> {{ $teacher->teacher_roll }}</p>
                            <p class="m-0"><strong>{{ __('Telefon:') }}</strong> {{ $teacher->phone }}</p>
                            <p class="m-0"><strong>{{ __('Email:') }}</strong> {{ $teacher->email }}</p>
                            <p class="m-0"><strong>{{ __('Faks:') }}</strong> {{ $teacher->fax }}</p>
                        </div>
                        <div class="teacher-actions d-flex gap-2">
                            <a href="{{ route('update-teacher-page', ['teacher' => $teacher->id]) }}" class="btn btn-secondary btn-sm">{{ __('Tahrirlash') }}</a>
                            <a href="{{ route('delete-teacher', ['teacher' => $teacher->id]) }}" class="btn btn-danger btn-sm @if($teacher->is_dean == 1 || $teacher->is_head == 1) d-none @endif">{{ __('O‘chirish') }}</a>
                        </div>
                    </article>
                @empty
                    <div class="glass-card-inner">{{ __('Hozircha o‘qituvchi yo‘q') }}</div>
                @endforelse
            </div>
        </div>
    </section>
    @endisset

    {{-- ===== HALL ===== --}}
    @isset($halls)
    <section class="section d-none" id="Hall" tabindex="-1">
        <div class="glass-card">
            <div class="section-header">
                <h2 class="section-title">🏛️ {{ __('Barcha zallar') }}</h2>
                <a class="btn btn-primary" href="{{ route('add-new-hall-page') }}">+ {{ __('Yangi zal') }}</a>
            </div>

            <div class="hall-grid">
                @forelse($halls as $hall)
                    <article class="hall-card glass-card-inner">
                        <div class="hall-image">
                            <img src="{{ asset('assets/images/halls/' . $hall->image_path) }}" alt="Zal" />
                        </div>
                        <div class="hall-info">
                            <h3 class="h6 m-0">{{ $hall->hall_name }}</h3>
                            <p class="m-0"><strong>{{ __('Provost:') }}</strong> {{ $hall->provost->name ?? __("Noma'lum") }}</p>
                            <p class="m-0"><strong>{{ __('Yordamchi 1:') }}</strong> {{ $hall->assistantProvost1->name ?? __("Noma'lum") }}</p>
                            <p class="m-0"><strong>{{ __('Yordamchi 2:') }}</strong> {{ $hall->assistantProvost2->name ?? __("Noma'lum") }}</p>
                        </div>
                        <div class="hall-actions">
                            <a href="{{ route('update-hall-page', ['hall' => $hall->id]) }}" class="btn btn-secondary btn-sm">{{ __('Tahrirlash') }}</a>
                        </div>
                    </article>
                @empty
                    <div class="glass-card-inner">{{ __('Hozircha zal yo‘q') }}</div>
                @endforelse
            </div>
        </div>
    </section>
    @endisset

    {{-- ===== PLACEHOLDERS ===== --}}
    <section class="section d-none" id="Analytics" tabindex="-1">
        <div class="glass-card"><h5 class="m-0">{{ __('Analytics (tez orada)') }}</h5></div>
    </section>

    <section class="section d-none" id="Settings" tabindex="-1">
        <div class="glass-card">
            <h5 class="mb-3">{{ __('Sozlamalar') }}</h5>
            <div class="glass-card-inner">
                <p class="m-0">{{ __('Bu bo‘lim tez orada to‘ldiriladi.') }}</p>
            </div>
        </div>
    </section>

</div>
@endsection
