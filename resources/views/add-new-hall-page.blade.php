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
        .login-container {
            max-width: 400px;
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
        .custom-file-label::after {
            content: "Tanlash";
        }
    </style>
</head>
<body>

  <div class="row">
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <div class="col-md-6 offset-md-3 login-container">
        <h2 class="text-center mb-4" style="color: #006400;">Yangi yotoqxona qo‘shish</h2>
        <form class="login-form" action="{{ route('add-new-hall') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
              <label for="hall_name" class="form-label">Yotoqxona nomi</label>
              <select class="form-control" id="hall_name" name="hall_name" required>
                  <option value="" disabled selected>Yotoqxona nomini tanlang</option>
                  <option value="Fazlul Haque Hall">ISFT yotoqxonasi</option>
                  <!-- <option value="Lalan Shah Hall">Lalon Shah yotoqxonasi</option>
                  <option value="Khan Jahan Ali Hall">Xon Jaxon Ali yotoqxonasi</option>
                  <option value="Dr. M.A Rashid Hall">Dr. M.A Rashid yotoqxonasi</option>
                  <option value="Rokya Hall">Rokya ayollar yotoqxonasi</option>
                  <option value="Amar Ekushey Hall">Amar Ekushey yotoqxonasi</option>
                  <option value="Bangabandu Sheikh Mujibur Rahman Hall">Bangabandhu Sheikh Mujibur Rahman yotoqxonasi</option> -->
              </select>
          </div>

          <div class="mb-3">
              <label for="image" class="form-label">Rasm yuklash</label>
              <input type="file" class="form-control" id="image" name="image_path" required>
          </div>
          
          <div class="mb-3">
              <label for="provost_roll" class="form-label">Prorektor lavozimi</label>
              <input type="number" class="form-control" id="provost_roll" name="provost_roll" required>
          </div>

          <div class="mb-3">
              <label for="assistant_provost_roll" class="form-label">Yordamchi prorektor lavozimi</label>
              <input type="number" class="form-control" id="assistant_provost_roll" name="assistant_provost_roll" required>
          </div>

          <div class="mb-3">
              <label for="assistant_provost_roll_2" class="form-label">2-yordamchi prorektor lavozimi</label>
              <input type="number" class="form-control" id="assistant_provost_roll_2" name="assistant_provost_roll_2" required>
          </div>

          <button type="submit" class="btn btn-outline-success">Yotoqxonani yaratish</button>
        </form>
    </div>
</div>

</body>
</html>
