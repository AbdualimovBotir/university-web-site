<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>O‘qituvchi ma’lumotlarini yangilash | ISFT Samarqand</title>

  <link rel="stylesheet" href="{{ asset('./css/footer.css') }}">
  @vite(['resources/sass/app.scss', 'resources/js/app.js'])

  <style>
    .login-container {
      max-width: 600px;
      margin: 100px auto;
      padding: 20px;
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0px 0px 10px 0px rgba(0,0,0,0.1);
    }
    .login-form {
      margin-bottom: 20px;
    }
    .login-btn {
      width: 100%;
    }
  </style>
</head>

<body>
  <div class="container">
    @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <div class="row">
      <div class="col-md-6 offset-md-3 login-container">
        <h2 class="text-center mb-4" style="color: #006400;">O‘qituvchi ma’lumotlarini yangilash</h2>

        <form class="login-form" action="{{ route('update-teacher', ['teacher' => $teacher->id]) }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div class="mb-3">
            <label for="name" class="form-label">F.I.Sh:</label>
            <input type="text" name="name" class="form-control" id="name" value="{{$teacher->name}}" placeholder="O‘qituvchi ismini kiriting" required>
          </div>

          <div class="mb-3">
            <label for="teacher_roll" class="form-label">Raqam (ID):</label>
            <input type="number" name="teacher_roll" class="form-control" id="teacher_roll" value="{{$teacher->teacher_roll}}" placeholder="Raqamni kiriting" required>
          </div>

          <div class="mb-3">
            <label for="image" class="form-label">Rasm yuklash:</label>
            <input type="file" class="form-control" id="image" name="image_path">
          </div>

          <div class="mb-3">
            <label for="department" class="form-label">Kafedra:</label>
            <select name="dept" class="form-control" id="department" required>
              <option value="">Kafedrani tanlang</option>
              <option value="Axborot texnologiyalari va dasturlash kafedrasi" {{ $teacher->dept === 'Axborot texnologiyalari va dasturlash kafedrasi' ? 'selected' : '' }}>Axborot texnologiyalari va dasturlash kafedrasi</option>
              <option value="Kompyuter injiniringi kafedrasi" {{ $teacher->dept === 'Kompyuter injiniringi kafedrasi' ? 'selected' : '' }}>Kompyuter injiniringi kafedrasi</option>
              <option value="Pedagogika va til ta’limi kafedrasi" {{ $teacher->dept === 'Pedagogika va til ta’limi kafedrasi' ? 'selected' : '' }}>Pedagogika va til ta’limi kafedrasi</option>
              <option value="Ingliz tili va tarjima kafedrasi" {{ $teacher->dept === 'Ingliz tili va tarjima kafedrasi' ? 'selected' : '' }}>Ingliz tili va tarjima kafedrasi</option>
              <option value="Iqtisod va menejment kafedrasi" {{ $teacher->dept === 'Iqtisod va menejment kafedrasi' ? 'selected' : '' }}>Iqtisod va menejment kafedrasi</option>
              <option value="Moliya va biznes boshqaruvi kafedrasi" {{ $teacher->dept === 'Moliya va biznes boshqaruvi kafedrasi' ? 'selected' : '' }}>Moliya va biznes boshqaruvi kafedrasi</option>
              <option value="Dizayn va arxitektura kafedrasi" {{ $teacher->dept === 'Dizayn va arxitektura kafedrasi' ? 'selected' : '' }}>Dizayn va arxitektura kafedrasi</option>
              <option value="Texnik fanlar kafedrasi" {{ $teacher->dept === 'Texnik fanlar kafedrasi' ? 'selected' : '' }}>Texnik fanlar kafedrasi</option>
              <option value="Matematika va fizika kafedrasi" {{ $teacher->dept === 'Matematika va fizika kafedrasi' ? 'selected' : '' }}>Matematika va fizika kafedrasi</option>
              <option value="Tillar va ijtimoiy fanlar kafedrasi" {{ $teacher->dept === 'Tillar va ijtimoiy fanlar kafedrasi' ? 'selected' : '' }}>Tillar va ijtimoiy fanlar kafedrasi</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="role" class="form-label">Lavozimi:</label>
            <select name="role" class="form-control" id="role" required>
              <option value="">Lavozimni tanlang</option>
              <option value="assistant" {{ $teacher->role === 'assistant' ? 'selected' : '' }}>Assistent</option>
              <option value="senior teacher" {{ $teacher->role === 'senior teacher' ? 'selected' : '' }}>Katta o‘qituvchi</option>
              <option value="docent" {{ $teacher->role === 'docent' ? 'selected' : '' }}>Dotsent</option>
              <option value="professor" {{ $teacher->role === 'professor' ? 'selected' : '' }}>Professor</option>
              <option value="head" {{ $teacher->role === 'head' ? 'selected' : '' }}>Kafedra mudiri</option>
            </select>
          </div>

          <div class="mb-3 {{ $teacher->is_dean === 1 ? 'd-none' : '' }}">
            <label for="is_dean">Dekanmi?</label>
            <select class="form-control" id="is_dean" name="is_dean">
              <option value="">Tanlang</option>
              <option value="1" {{ $teacher->is_dean === 1 ? 'selected' : '' }}>Ha</option>
              <option value="0" {{ $teacher->is_dean === 0 ? 'selected' : '' }}>Yo‘q</option>
            </select>
          </div>

          <div class="mb-3" id="dean-options" style="display: none;">
            <label for="dean_faculty" class="form-label">Fakultet dekani:</label>
            <select name="dean_faculty" class="form-control" id="dean_faculty">
              <option value="">Fakultetni tanlang</option>
              <option value="it" {{ $teacher->dean_faculty === 'it' ? 'selected' : '' }}>Axborot texnologiyalari fakulteti</option>
              <option value="edu" {{ $teacher->dean_faculty === 'edu' ? 'selected' : '' }}>Pedagogika va til ta’limi fakulteti</option>
              <option value="eco" {{ $teacher->dean_faculty === 'eco' ? 'selected' : '' }}>Iqtisod va menejment fakulteti</option>
              <option value="design" {{ $teacher->dean_faculty === 'design' ? 'selected' : '' }}>Dizayn va arxitektura fakulteti</option>
            </select>
          </div>

          <div class="mb-3 {{ $teacher->is_head === 1 ? 'd-none' : '' }}">
            <label for="is_head">Kafedra mudirimi?</label>
            <select class="form-control" id="is_head" name="is_head">
              <option value="">Tanlang</option>
              <option value="1" {{ $teacher->is_head == 1 ? 'selected' : '' }}>Ha</option>
              <option value="0" {{ $teacher->is_head == 0 ? 'selected' : '' }}>Yo‘q</option>
            </select>
          </div>

          <div class="mb-3" id="head-options" style="display: none;">
            <label for="head_department" class="form-label">Kafedra nomi:</label>
            <select name="head_department" class="form-control" id="head_department">
              <option value="">Kafedrani tanlang</option>
              <option value="Axborot texnologiyalari va dasturlash kafedrasi">Axborot texnologiyalari va dasturlash kafedrasi</option>
              <option value="Pedagogika va til ta’limi kafedrasi">Pedagogika va til ta’limi kafedrasi</option>
              <option value="Iqtisod va menejment kafedrasi">Iqtisod va menejment kafedrasi</option>
              <option value="Dizayn va arxitektura kafedrasi">Dizayn va arxitektura kafedrasi</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Elektron pochta:</label>
            <input type="email" name="email" class="form-control" id="email" value="{{$teacher->email}}" placeholder="Email manzilni kiriting" required>
          </div>

          <div class="mb-3">
            <label for="phone" class="form-label">Telefon raqami:</label>
            <input type="number" name="phone" class="form-control" id="phone" value="{{$teacher->phone}}" placeholder="Telefon raqamini kiriting" required>
          </div>

          <div class="mb-3">
            <label for="fax" class="form-label">Faks:</label>
            <input type="number" name="fax" class="form-control" value="{{$teacher->fax}}" id="fax" placeholder="Faks raqami (ixtiyoriy)">
          </div>

          <button type="submit" class="btn btn-outline-success login-btn">Saqlash</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    document.getElementById('is_head').addEventListener('change', function() {
      document.getElementById('head-options').style.display = this.value == '1' ? 'block' : 'none';
    });
    document.getElementById('is_dean').addEventListener('change', function() {
      document.getElementById('dean-options').style.display = this.value == '1' ? 'block' : 'none';
    });
  </script>
</body>
</html>
