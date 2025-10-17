<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Hujjat</title>

	<link rel="stylesheet" href="./css/general.css">
    <link rel="stylesheet" href="{{ asset('./css/footer.css') }}">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    
  <style>
        .profile-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 20px;
        }
        .profile-picture {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: block;
        }
        .info-item {
            margin-bottom: 20px;
        }
        .info-label {
            font-weight: bold;
            width: 150px;
            display: inline-block;
        }

.card {
  background-color: #fff;
  border-radius: 10px;
  box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
  padding: 30px;
}

.card-title {
  color: #006400;
  font-size: 1.5rem;
  margin-bottom: 20px;
}

.form-group {
  margin-bottom: 20px;
}

label {
  font-weight: bold;
}

select.form-control {
  border-radius: 0;
}
.university-logo {
  border-radius: 50%;                /* Logoni aylana shaklga keltiradi */
  border: 2px solid rgba(255, 255, 255, 0.9); /* Oq yumshoq chegara */
  box-shadow: 0 0 12px rgba(0, 100, 0, 0.25); /* Yengil yashil soyasi */
  background-color: #fff;            /* Orqa fon tiniq ko‘rinish beradi */
  object-fit: cover;                 /* Rasmdagi nisbatni saqlaydi */
  transition: all 0.3s ease;         /* Hoverda yumshoq animatsiya */
}

.university-logo:hover {
  transform: scale(1.08);            /* Hoverda biroz kattalashadi */
  box-shadow: 0 0 18px rgba(0, 128, 0, 0.45); /* Yashil porlash effekti */
}

  </style>
</head>
<body>
 
  <nav class="navbar navbar-expand-sm navbar-dark bg-dark">
    <div class="container-fluid">
      <!-- Logo -->
    <a class="navbar-brand d-flex flex-row align-items-center" href="{{route('home')}}">
      <img 
        src="{{asset('/assets/images/extras/logo.png')}}" 
        width="80" 
        height="80" 
        class="d-inline-block align-text-top university-logo"
        alt="ISFT Samarqand filiali logotipi">
      
      <div class="d-flex flex-column ms-2">
        <span class="text-wrap display-7">Samarqand Axborot Texnologiyalari Universiteti Filiali</span>
        <span class="d-none d-sm-inline-block display-7">ISFT Samarqand filiali</span>
      </div>
    </a>

      <!-- Toggler tugmasi -->
      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <!-- Offcanvas menyu -->
      <div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar" aria-labelledby="offcanvasDarkNavbarLabel">
        <div class="offcanvas-header">
          <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">Akademik tizim</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Yopish"></button>
        </div>
        <div class="offcanvas-body">
          <!-- Navbar havolalar -->
          <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
            <li class="nav-item">
              <a class="nav-link" aria-current="page" href="{{route('home')}}">Bosh sahifa</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" style="cursor: pointer" data-target="Profile">Profil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" style="cursor: pointer" data-target="Course Reg">Fan tanlash</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" style="cursor: pointer" data-target="Show Course">Tanlangan fanlar</a>
            </li>
            <li class="nav-item">
              <form action="/logout" method="POST">
                @csrf
                <button class="nav-link" type="submit">Chiqish</button>
              </form>
            </li>
        </div>
      </div>
    </div>
  </nav>

  <div class="container my-4">
    @if ($errors->any())
      <div class="alert alert-danger">
          <ul>
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
    @endif

    @if(session('success'))
      <div class="alert alert-success" id="successMessage" role="alert">
          {{ session('success') }}
      </div>
    @endif

    <div class="section" style="background:#f8f9fa;" id="Profile">
      <h1 class="display-4 text-center mb-4" style="color: #006400;">Shaxsiy ma’lumotlar</h1>
      <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="profile-card">
                <div class="text-center">
                    <img src="assets/images/users/{{$userDetails['image_path']}}" alt="Profil rasmi" class="profile-picture">
                </div>
                <h2 class="text-center mb-4">{{$userDetails['name']}}</h2>
                <div class="info-item">
                  <span class="info-label">Ro‘yxat raqami:</span> {{$user['roll']}}
              </div>
                <div class="info-item">
                    <span class="info-label">Telefon raqami:</span> {{$userDetails['mobile_no']}} 
                </div>
                <div class="info-item">
                    <span class="info-label">Otasi ismi:</span> {{$userDetails['father_name']}}
                </div>
                <div class="info-item">
                    <span class="info-label">Onasi ismi:</span> {{$userDetails['mother_name']}}
                </div>
                <div class="info-item">
                    <span class="info-label">Manzil:</span> {{$userDetails['address']}} 
                </div>
                <div class="info-item">
                    <span class="info-label">Yotoqxona nomi:</span> {{$userDetails['hall_name']}}
                </div>
                <div class="info-item">
                    <span class="info-label">Qon guruhi:</span> {{$userDetails['blood_group']}}
                </div>
                <div class="info-item">
                    <span class="info-label">Jinsi:</span> {{$userDetails['gender']}}
                </div>
                <div class="info-item">
                    <span class="info-label">Email:</span> {{$userDetails['email']}}
                </div>
                <div class="info-item">
                    <span class="info-label">Parol:</span> ********
                </div>
                <div class='d-flex justify-content-center'>
                  <a href="{{route('update-user-information-page',  ['user' => $user->id])}}" class="btn btn-outline-success">Ma’lumotlarni yangilash</a>
                </div>
            </div>
        </div>
      </div>
    </div>

    <div class="section d-none" id="Course Reg">
        <div class="row justify-content-center">
          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Fan qo‘shish</h5>
                <form method="POST" action="{{ route('add-user-course') }}">
                  @csrf
                  <input type="hidden" name="selected_section" value="Course Reg">
                  <div class="form-group">
                      <label for="selectDept">Fakultetni tanlang</label>
                      <select class="form-control" id="selectDept" name="department">
                          <option value="">Tanlang...</option>
                          @foreach($departments as $department)
                              <option value="{{ $department }}">{{ $department }}</option>
                          @endforeach
                      </select>
                  </div>
                  <div class="form-group">
                      <label for="selectCourse">Fan nomini tanlang</label>
                      <select class="form-control" id="selectCourse" name="course">
                          <option value="">Tanlang...</option>
                      </select>
                  </div>
                  <button type="submit" class="btn btn-outline-success">Yuborish</button>
              </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      
    </div> 

    <div class="section d-none" id="Show Course">
      <div class="container">
          <h5 class="display-4 text-center mb-4" style="color: #006400;">Tanlangan fanlar</h5>
          <div class="table-responsive">
              <table class="table table-bordered">
                  <thead class="table-success">
                      <tr>
                          <th>Fan nomi</th>
                          <th>Fan kodi</th>
                          <th>Fan bali</th>
                          <th>O‘chirish</th>
                      </tr>
                  </thead>
                  <tbody>
                      @php
                          $totalScore = 0;
                      @endphp
                      @foreach($submittedCourses as $course)
                          <tr>
                              <td>{{ $course->course_name }}</td>
                              <td class="text-uppercase">{{$course->course_dept}}-{{ $course->course_code }}</td>
                              <td>{{ $course->course_score }}</td>
                              <td>
                                  <form action="{{ route('delete-user-course', ['regCourse' => $course->id]) }}" method="POST">
                                      @csrf
                                      <input type="hidden" name="selected_section" value="Show Course">
                                      <button class="btn btn-outline-danger">O‘chirish</button>
                                  </form>
                              </td>
                          </tr>
                          @php
                              $totalScore += $course->course_score;
                          @endphp
                      @endforeach
                  </tbody>
                  <tfoot>
                      <tr>
                          <td colspan="1"></td>
                          <td class="fw-bold">Jami ball:</td>
                          <td class="fw-bold">{{ $totalScore }}</td>
                          <td class="fw-bold">Natija:</td>
                      </tr>
                  </tfoot>
              </table>
          </div>
      </div>
  </div>
  
  </div>

  <script>
    const navLinks = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('.section');

    navLinks.forEach(navLink => {
      navLink.addEventListener('click', function() {
        const targetSectionId = this.getAttribute('data-target');

        sections.forEach(section => {
          section.classList.add('d-none');
        });

        const targetSection = document.getElementById(targetSectionId);
        targetSection.classList.remove('d-none');
      });
    });
  </script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
      const selectDept = document.getElementById('selectDept');
      const selectCourse = document.getElementById('selectCourse');

      selectDept.addEventListener('change', function() {
          const selectedDept = this.value;
          const courses = @json($courses);
          selectCourse.innerHTML = '<option value="">Tanlang...</option>';

          const filteredCourses = Object.entries(courses).filter(([id, course]) => {
              return course.department === selectedDept;
          });

          filteredCourses.forEach(([id, course]) => {
              const option = document.createElement('option');
              option.value = id;
              option.textContent = course.name;
              selectCourse.appendChild(option);
          });
      });
  });
</script>

<script>
      setTimeout(function() {
        document.getElementById('successMessage').style.display = 'none';
    }, 5000);
</script>

</body>
</html>
