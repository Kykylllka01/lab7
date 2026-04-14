<html>

<head>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css">
  <title>Активные сотрудники IT отдела</title>
  <meta charset="UTF-8">
</head>

<body>
  <header>
    <div class="logo">
      <a href="{{ route('index') }}"><img id="logo" src="{{ asset('images/logo.png') }}"></a>
      <h1>Активные сотрудники IT отдела</h1>
    </div>
    <button class="openbtn" onclick="openNav()">МЕНЮ</button>
  </header>
  <main>
    @foreach($employees as $employee)
      <section class="block">
        <div>
          <b>ФИО: </b><span>{{ $employee->first_name }} {{ $employee->last_name }}</span><br>
          <b>Email: </b><span>{{ $employee->email }}</span><br>
          <b>Отдел: </b><span>{{ $employee->department->dept_name }}</span><br>
          <b>Позиция: </b><span>{{ $employee->position->pos_title }}</span><br>
          <b>Зарплата: </b><span>{{ number_format($employee->salary, 2, '.', ' ') }}</span><br>
          <a href="{{ url('/show/' . $employee->emp_id) }}">Подробнее</a>
        </div>
      </section>
    @endforeach
  </main>
  <footer>
    &copy; Copyright 2026
  </footer>

  <div id="mySidepanel" class="sidepanel">
    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
    <a href="{{ route('employees.active_it') }}">Активные IT</a>
    <a href="{{ route('employees.avg_salary_dept') }}">Средняя зарплата по отделам</a>
    <a href="{{ route('employees.increase_salary') }}">Повысить зарплату</a>
    <a href="{{ route('employees.total_fund') }}">Фонд оплаты труда</a>
    <a href="{{ route('employees.above_avg') }}">Зарплата выше средней</a>
    <a href="{{ route('employees.hired_range') }}">Принятые в диапазоне</a>
    <a href="{{ route('employees.total_salary_dept') }}">Суммарная зарплата по отделам</a>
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