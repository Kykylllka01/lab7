<html>

<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css">
    <title>Детали сотрудника</title>
    <meta charset="UTF-8">
</head>

<body>
    <header>
        <div class="logo">
            <a href="{{ route('index') }}"><img id="logo" src="{{ asset('images/logo.png') }}"></a>
            <h1>Карточка сотрудника</h1>
        </div>
        <button class="openbtn" onclick="openNav()">МЕНЮ</button>
    </header>
    <main>
        <section class="person">
            <div class="avatar">
                <img src="{{ asset('images/' . $data['photo']) }}">
            </div>
            <div>
                <b>ФИО: </b><span>{{ $data['fullname'] }}</span><br>
                <b>Телефон: </b><span>{{ $data['phone'] }}</span><br>
                <b>Профессия: </b><span>{{ $data['profession'] }}</span><br>
                <b>Стаж: </b><span>{{ $data['experience'] }} лет</span><br>
                <b>Email: </b><span>{{ $data['email'] }}</span><br>
                <b>Дата приёма: </b><span>{{ $data['hire_date'] }}</span><br>
                <b>Отдел: </b><span>{{ $data['department'] }}</span><br>
                <b>Зарплата: </b><span>{{ $data['salary'] }}</span><br>
                <b>Грейд: </b><span>{{ $data['grade'] }}</span><br>
                <a href="{{ url('/') }}">Редактировать</a><br>
                <form>
                    <button class='but'>Удалить</button>
                </form>
            </div>
        </section>
    </main>
    <footer>
        &copy; Copyright 2026
    </footer>

    <div id="mySidepanel" class="sidepanel">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
        <a href="{{ route('index') }}">Главная</a>
        <a href="{{ route('employees.active_it') }}">Активные IT</a>
        <a href="{{ route('employees.avg_salary_dept') }}">Средняя зарплата по отделам</a>
        <a href="{{ route('employees.increase_salary') }}">Повысить зарплату</a>
        <a href="{{ route('employees.total_fund') }}">Фонд оплаты труда</a>
        <a href="{{ route('employees.above_avg') }}">Зарплата выше средней</a>
        <a href="{{ route('employees.hired_range') }}">Принятые в диапазоне</a>
        <a href="{{ route('employees.total_salary_dept') }}">Суммарная зарплата по отделам</a>
        <a href="#">Вакансии</a>
        <a href="#">Резюме по профессиям</a>
        <a href="#">Избранное резюме</a>
    </div>
</body>

</html>

<script>
    function openNav() {
        document.getElementById("mySidepanel").style.width = "250px";
    }

    function closeNav() {
        document.getElementById("mySidepanel").style.width = "0";
    }
</script>