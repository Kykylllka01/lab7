<html>

<head>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css">
  <title>Сотрудники, принятые в диапазоне дат</title>
  <meta charset="UTF-8">
</head>

<body>
  <header>
    <div class="logo">
      <a href="{{ route('index') }}"><img id="logo" src="{{ asset('images/logo.png') }}"></a>
      <h1>Сотрудники, принятые в диапазоне дат</h1>
    </div>
    <button class="openbtn" onclick="openNav()">МЕНЮ</button>
  </header>
  <main>
    <form method="GET" action="{{ route('employees.hired_range') }}">
      <label>Начальная дата: <input type="date" name="start" value="{{ $start }}"></label>
      <label>Конечная дата: <input type="date" name="end" value="{{ $end }}"></label>
      <button type="submit">Фильтровать</button>
    </form>
    @foreach($employees as $employee)
      <section class="block">
        <div>
          <b>ID:</b> {{ $employee->emp_id }}<br>
          <b>Имя:</b> {{ $employee->first_name }}<br>
          <b>Фамилия:</b> {{ $employee->last_name }}<br>
          <b>Дата приема:</b> {{ $employee->hire_date }}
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