<html>

<head>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css">
  <title>Сотрудники с зарплатой выше средней</title>
  <meta charset="UTF-8">
</head>

<body>
  <header>
    <div class="logo">
      <a href="{{ route('index') }}"><img id="logo" src="{{ asset('images/logo.png') }}"></a>
      <h1>Сотрудники с зарплатой выше средней</h1>
    </div>
    <button class="openbtn" onclick="openNav()">МЕНЮ</button>
  </header>
  <main>
    <section class="block result-card">
      <div>
        <p>Средняя зарплата по компании: {{ number_format($avgSalary, 2) }}</p>
      </div>
    </section>
    <div class="employee-grid">
      @foreach($employees as $employee)
        <section class="block employee-card">
          <label>
            <span><b>ID:</b> {{ $employee->emp_id }}</span>
            <span><b>Имя:</b> {{ $employee->first_name }}</span>
            <span><b>Фамилия:</b> {{ $employee->last_name }}</span>
            <span><b>Зарплата:</b> {{ number_format($employee->salary, 2, '.', ' ') }}</span>
          </label>
        </section>
      @endforeach
    </div>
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