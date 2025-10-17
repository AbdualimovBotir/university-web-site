<div class="row g-3 align-items-stretch">
    {{-- KPI Cards --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card glass-card h-100" role="article" aria-label="{{ __('Total Students') }}">
            <div class="kpi-title">{{ __('Talabalar') }}</div>
            <div class="kpi-value">
                {{ number_format(($totalStudents ?? 0)) }}
                <span class="kpi-delta up">▲ 3.4%</span>
            </div>
            <canvas class="kpi-spark" data-series="[120,140,160,155,170,180,195]" height="38"></canvas>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card glass-card h-100" role="article" aria-label="{{ __('Active Teachers') }}">
            <div class="kpi-title">{{ __('O\'qituvchilar') }}</div>
            <div class="kpi-value">
                {{ number_format(($activeTeachers ?? 0)) }}
                <span class="kpi-delta up">▲ 1.2%</span>
            </div>
            <canvas class="kpi-spark" data-series="[12,12,13,13,14,14,15]" height="38"></canvas>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card glass-card h-100" role="article" aria-label="{{ __('Today\'s Classes') }}">
            <div class="kpi-title">{{ __('Bugungi darslar') }}</div>
            <div class="kpi-value">
                {{ number_format(($todayClasses ?? 0)) }}
                <span class="kpi-delta down">▼ 0.8%</span>
            </div>
            <canvas class="kpi-spark" data-series="[50,48,49,51,52,50,49]" height="38"></canvas>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card glass-card h-100" role="article" aria-label="{{ __('Pending Requests') }}">
            <div class="kpi-title">{{ __('Kutilayotgan') }}</div>
            <div class="kpi-value">
                {{ number_format(($pendingRequests ?? 0)) }}
                <span class="kpi-delta up">▲ 0.4%</span>
            </div>
            <canvas class="kpi-spark" data-series="[8,10,7,9,11,10,12]" height="38"></canvas>
        </div>
    </div>
</div>

{{-- Range switch --}}
<div class="glass-card mt-3 p-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div class="fw-semibold">{{ __('Analitika davri') }}</div>
    <div class="btn-group" role="tablist" aria-label="{{ __('Analytics Range') }}">
        <button class="btn btn-outline-light btn-sm range-btn active" data-range="7d">7d</button>
        <button class="btn btn-outline-light btn-sm range-btn" data-range="30d">30d</button>
        <button class="btn btn-outline-light btn-sm range-btn" data-range="90d">90d</button>
    </div>
</div>

{{-- Charts Grid --}}
<div class="row g-3 mt-1">
    <div class="col-12 col-lg-6">
        <div class="glass-card chart-card">
            <div class="chart-card__header">
                <h5 class="m-0">{{ __('Haftalik tizimga kirishlar') }}</h5>
                <div class="chart-actions">
                    <button class="btn btn-sm btn-outline-light export-png" data-target="chartLogins"><i class="bi bi-download me-1"></i>{{ __('PNG') }}</button>
                    <button class="btn btn-sm btn-outline-light export-csv" data-target="chartLogins"><i class="bi bi-file-earmark-spreadsheet me-1"></i>{{ __('CSV') }}</button>
                </div>
            </div>
            <canvas id="chartLogins" height="140" aria-label="{{ __('Weekly logins chart') }}" role="img"></canvas>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="glass-card chart-card">
            <div class="chart-card__header">
                <h5 class="m-0">{{ __('Fakultetlar bo\'yicha ro\'yxat') }}</h5>
                <div class="chart-actions">
                    <button class="btn btn-sm btn-outline-light export-png" data-target="chartEnrollment"><i class="bi bi-download me-1"></i>{{ __('PNG') }}</button>
                    <button class="btn btn-sm btn-outline-light export-csv" data-target="chartEnrollment"><i class="bi bi-file-earmark-spreadsheet me-1"></i>{{ __('CSV') }}</button>
                </div>
            </div>
            <canvas id="chartEnrollment" height="140" aria-label="{{ __('Faculty-wise enrollment chart') }}" role="img"></canvas>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="glass-card chart-card">
            <div class="chart-card__header">
                <h5 class="m-0">{{ __('Davomat trendi') }}</h5>
                <div class="chart-actions">
                    <button class="btn btn-sm btn-outline-light export-png" data-target="chartAttendance"><i class="bi bi-download me-1"></i>{{ __('PNG') }}</button>
                    <button class="btn btn-sm btn-outline-light export-csv" data-target="chartAttendance"><i class="bi bi-file-earmark-spreadsheet me-1"></i>{{ __('CSV') }}</button>
                </div>
            </div>
            <canvas id="chartAttendance" height="140" aria-label="{{ __('Attendance trend chart') }}" role="img"></canvas>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="glass-card chart-card">
            <div class="chart-card__header">
                <h5 class="m-0">{{ __('Jins bo\'yicha taqsimot') }}</h5>
                <div class="chart-actions">
                    <button class="btn btn-sm btn-outline-light export-png" data-target="chartGender"><i class="bi bi-download me-1"></i>{{ __('PNG') }}</button>
                    <button class="btn btn-sm btn-outline-light export-csv" data-target="chartGender"><i class="bi bi-file-earmark-spreadsheet me-1"></i>{{ __('CSV') }}</button>
                </div>
            </div>
            <canvas id="chartGender" height="140" aria-label="{{ __('Gender distribution chart') }}" role="img"></canvas>
        </div>
    </div>
</div>

{{-- Recent Activity --}}
<div class="glass-card mt-3">
    <div class="chart-card__header">
        <h5 class="m-0"><i class="bi bi-clock-history me-2"></i>{{ __('Oxirgi faoliyat') }}</h5>
    </div>
    <ol class="timeline mt-3">
        @forelse(($activities ?? [
            ['time' => now()->subMinutes(5), 'text' => 'Yangi talaba qo\'shildi'],
            ['time' => now()->subMinutes(32), 'text' => 'E\'lon yangilandi'],
            ['time' => now()->subHour(1), 'text' => 'Tadbir yaratildi']
        ]) as $log)
            <li>
                <span class="time">{{ \Carbon\Carbon::parse($log['time'])->timezone('Asia/Tashkent')->format('d M Y H:i') }}</span>
                <span class="desc">{{ $log['text'] }}</span>
            </li>
        @empty
            <li><span class="desc text-muted">{{ __('Faoliyat mavjud emas') }}</span></li>
        @endforelse
    </ol>
</div>