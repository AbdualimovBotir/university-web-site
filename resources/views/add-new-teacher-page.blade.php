@extends('layouts.app')

@section('title', 'Yangi o\'qituvchi qo\'shish')

@section('content')
<div class="container">
    @if ($errors->any())
    <div class="alert alert-danger glass-card">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="glass-card form-card">
        <h2 class="form-title">👨‍🏫 Yangi o'qituvchi qo'shish</h2>

        <form class="premium-form" action="{{ route('add-new-teacher') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="name">F.I.Sh:</label>
                    <input type="text" name="name" class="form-control" id="name" placeholder="O'qituvchi ismini kiriting" required>
                </div>

                <div class="form-group">
                    <label for="teacher_roll">Lavozim raqami:</label>
                    <input type="number" name="teacher_roll" class="form-control" id="teacher_roll" placeholder="Lavozim raqamini kiriting" required>
                </div>
            </div>

            <div class="form-group">
                <label for="image">Rasm yuklash:</label>
                <input type="file" class="form-control-file" id="image" name="image_path" required>
            </div>

            <div class="form-group">
                <label for="department">O'qituvchi kafedrasi:</label>
                <select name="dept" class="form-control" id="department" required>
                    <option value="">Kafedrani tanlang</option>
                    <optgroup label="Iqtisodiyot va Axborot Texnologiyalari Fakulteti">
                        <option value="Axborot tizimlari va texnologiyalari">Axborot tizimlari va texnologiyalari kafedrasi</option>
                        <option value="Raqamli iqtisodiyot">Raqamli iqtisodiyot kafedrasi</option>
                        <option value="Iqtisodiyot">Iqtisodiyot kafedrasi</option>
                        <option value="Axborot xavfsizligi">Axborot xavfsizligi kafedrasi</option>
                    </optgroup>
                    <optgroup label="Xalqaro Iqtisodiyot va Moliya Fakulteti">
                        <option value="Xalqaro iqtisodiyot va moliya">Xalqaro iqtisodiyot va moliya kafedrasi</option>
                        <option value="Bank ishi va audit">Bank ishi va audit kafedrasi</option>
                        <option value="Biznes va menejment">Biznes va menejment kafedrasi</option>
                        <option value="Buxgalteriya hisobi va moliya">Buxgalteriya hisobi va moliya kafedrasi</option>
                    </optgroup>
                </select>
            </div>

            <div class="form-group">
                <label for="role">Lavozimi:</label>
                <select name="role" class="form-control" id="role" required>
                    <option value="">Lavozimni tanlang</option>
                    <option value="Lektor">Lektor</option>
                    <option value="Dotsent">Dotsent</option>
                    <option value="Professor">Professor</option>
                </select>
            </div>

            <div class="form-group">
                <label for="is_dean">Dekanmi:</label>
                <select class="form-control" id="is_dean" name="is_dean" required>
                    <option value="" selected disabled>Tanlang</option>
                    <option value="1">Ha</option>
                    <option value="0">Yo'q</option>
                </select>
            </div>

            <div class="form-group" id="dean-options" style="display: none;">
                <label for="dean_faculty">Qaysi fakultet dekani:</label>
                <select name="dean_faculty" class="form-control" id="dean_faculty">
                    <option value="">Fakultetni tanlang</option>
                    <option value="Iqtisodiyot va Axborot Texnologiyalari Fakulteti">Iqtisodiyot va Axborot Texnologiyalari Fakulteti</option>
                    <option value="Xalqaro Iqtisodiyot va Moliya Fakulteti">Xalqaro Iqtisodiyot va Moliya Fakulteti</option>
                </select>
            </div>

            <div class="form-group">
                <label for="is_head">Kafedra mudirimi:</label>
                <select class="form-control" id="is_head" name="is_head" required>
                    <option value="" selected disabled>Tanlang</option>
                    <option value="1">Ha</option>
                    <option value="0">Yo'q</option>
                </select>
            </div>

            <div class="form-group" id="head-options" style="display: none;">
                <label for="head_department">Qaysi kafedra mudiri:</label>
                <select name="head_department" class="form-control" id="head_department">
                    <option value="">Kafedrani tanlang</option>
                    <option value="Axborot tizimlari va texnologiyalari">Axborot tizimlari va texnologiyalari</option>
                    <option value="Raqamli iqtisodiyot">Raqamli iqtisodiyot</option>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Elektron pochta:</label>
                    <input type="email" name="email" class="form-control" id="email" placeholder="Email manzilini kiriting" required>
                </div>

                <div class="form-group">
                    <label for="phone">Telefon raqami:</label>
                    <input type="number" name="phone" class="form-control" id="phone" placeholder="Telefon raqamini kiriting" required>
                </div>
            </div>

            <div class="form-group">
                <label for="fax">Faks:</label>
                <input type="number" name="fax" class="form-control" id="fax" placeholder="Faks raqamini kiriting" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Qo'shish</button>
        </form>
    </div>
</div>
@endsection