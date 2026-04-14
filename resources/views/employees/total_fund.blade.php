<html>

<head>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css">
  <title>Общий фонд оплаты труда</title>
  <meta charset="UTF-8">
</head>

<body>
  <header>
    <div class="logo">
      <a href="{{ route('index') }}"><img id="logo" src="{{ asset('images/logo.png') }}"></a>
      <h1>Общий фонд оплаты труда</h1>
    </div>
    <button class="openbtn" onclick="openNav()">МЕНЮ</button>
  </header>
  <main>
    <section class="block result-card">
      <div>
        <p>Общий фонд оплаты труда для активных сотрудников: {{ number_format($total, 2) }}</p>
      </div>
    </section>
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