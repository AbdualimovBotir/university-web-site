<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tadbirlar | ISFT Samarqand filiali</title>

    <link rel="stylesheet" href="{{ asset('./css/footer.css') }}">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        body {
            background-color: #f8f9fa;
            font-family: "Poppins", sans-serif;
        }

        h1 {
            color: #006400;
            font-weight: 700;
        }

        .event-card {
            background: #ffffff;
            border: 2px solid #198754;
            border-radius: 15px;
            padding: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 100, 0, 0.1);
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 100, 0, 0.2);
        }

        .event-card h5 {
            color: #006400;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .event-card p {
            margin: 0.3rem 0;
            font-size: 15px;
        }

        .event-card strong {
            color: #333;
        }

        .no-events {
            color: #777;
            font-style: italic;
            text-align: center;
            margin-top: 2rem;
        }

        .section-title {
            border-bottom: 3px solid #006400;
            display: inline-block;
            padding-bottom: 6px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    <header>
        @include("navbar")
    </header>

    {{-- Tadbirlar bo‘limi --}}
    <div class="container my-5" id="Event">
        <h1 class="text-center section-title">Barcha tadbirlar</h1>
  
        <div class="row mt-4">
          @forelse($events as $event)
              <div class="col-md-4 mb-4">
                  <div class="event-card">
                      <h5 class="card-title">{{ $event->title }}</h5>
                      <p><strong>Sana:</strong> {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}</p>
                      <p><strong>Joy:</strong> {{ $event->location }}</p>
                      <p>{{ Str::limit($event->description, 120) }}</p>
                  </div>
              </div>
          @empty
              <p class="no-events">Hozircha tadbirlar mavjud emas.</p>
          @endforelse
        </div>
    </div>

    {{-- Footer --}}
    @include('footer')

</body>
</html>
