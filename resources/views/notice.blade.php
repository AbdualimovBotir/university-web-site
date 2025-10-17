<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>ISFT Samarqand — E’lonlar</title>

  <link rel="stylesheet" href="./css/general.css">
  <link rel="stylesheet" href="./css/footer.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  @vite(['resources/sass/app.scss', 'resources/js/app.js'])

  <style>
    :root {
      --green: #006400;
      --light-green: #e8f5e9;
    }

    body {
      font-family: "Poppins", sans-serif;
      background-color: #f9f9f9;
      color: #222;
    }

    h1 {
      color: var(--green);
      font-weight: 700;
      margin-bottom: 2rem;
    }

    .notice-card {
      background: #fff;
      border-left: 5px solid var(--green);
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 100, 0, 0.08);
      transition: all 0.3s ease;
      padding: 1.2rem 1.5rem;
      margin-bottom: 1rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    .notice-card:hover {
      background: var(--light-green);
      transform: translateY(-3px);
      box-shadow: 0 6px 15px rgba(0, 100, 0, 0.15);
    }

    .notice-date {
      font-weight: 600;
      color: var(--green);
      font-size: 15px;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .notice-title {
      font-size: 17px;
      font-weight: 500;
      flex: 1;
      margin: 0 1rem;
      color: #222;
    }

    .notice-download {
      text-decoration: none;
      border: 1px solid var(--green);
      color: var(--green);
      padding: 6px 14px;
      border-radius: 8px;
      font-weight: 500;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .notice-download:hover {
      background: var(--green);
      color: #fff;
    }

    .new-badge {
      background: var(--green);
      color: #fff;
      font-size: 12px;
      border-radius: 5px;
      padding: 2px 6px;
      margin-left: 8px;
    }

    @media (max-width: 768px) {
      .notice-card {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }
      .notice-title {
        margin: 0;
      }
      .notice-download {
        align-self: flex-end;
      }
    }
  </style>
</head>

<body>
  {{-- === Navbar === --}}
  <header>
    @include('navbar')
  </header>

  {{-- === E’lonlar bo‘limi === --}}
  <div class="container my-5">
    <h1 class="text-center display-6">📢 ISFT Samarqand — Barcha e’lonlar</h1>

    <div class="row justify-content-center">
      <div class="col-lg-10 col-md-12">

        @foreach($notices as $notice)
          <div class="notice-card">
            <div class="notice-date">
              <i class="bi bi-calendar-event"></i> {{ $notice->created_at->format('d M Y') }}
              @if($notice->created_at->gt(now()->subDays(7)))
                <span class="new-badge">Yangi</span>
              @endif
            </div>

            <div class="notice-title">
              {{ $notice->title }}
            </div>

            <a href="{{ asset('assets/pdf/notice/' . $notice->file_path) }}" 
               target="_blank"
               class="notice-download">
              <i class="bi bi-download"></i> Yuklab olish
            </a>
          </div>
        @endforeach

      </div>
    </div>
  </div>

  {{-- === Footer === --}}
  @include('footer')

</body>
</html>
