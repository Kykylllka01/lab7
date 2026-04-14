<html>

<head>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css">
  <title>Повышение зарплаты</title>
  <meta charset="UTF-8">
</head>

<body>
  <header>
    <div class="logo">
      <a href="{{ route('index') }}"><img id="logo" src="{{ asset('images/logo.png') }}"></a>
      <h1>Повышение зарплаты</h1>
    </div>
    <button class="openbtn" onclick="openNav()">МЕНЮ</button>
  </header>
  <main>
    <form method="POST" action="{{ route('employees.apply_increase') }}">
      @csrf
      <div class="checkbox-row">
        <label><input type="checkbox" id="check-all"> Выбрать все</label>
      </div>
      <div class="employee-grid">
        @foreach($employees as $employee)
          <section class="block employee-card">
            <label>
              <input type="checkbox" name="employee_ids[]" value="{{ $employee->emp_id }}">
              <span><b>ФИО:</b> {{ $employee->first_name }} {{ $employee->last_name }}</span>
              <span><b>Отдел:</b> {{ $employee->department->dept_name ?? 'Не указан' }}</span>
              <span><b>Позиция:</b> {{ $employee->position->pos_title ?? 'Не указана' }}</span>
              <span><b>Зарплата:</b> {{ number_format($employee->salary, 2, '.', ' ') }}</span>
              <span><b>Принят:</b> {{ $employee->hire_date }}</span>
            </label>
          </section>
        @endforeach
      </div>
      <div class="form-actions">
        <button type="submit" class="submit-button">Повысить зарплату на 5%</button>
      </div>
    </form>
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
  document.addEventListener('DOMContentLoaded', function () {
    const checkAll = document.getElementById('check-all');
    const checkboxes = document.querySelectorAll('input[name="employee_ids[]"]');

    checkAll.addEventListener('change', function () {
      checkboxes.forEach(function (checkbox) {
        checkbox.checked = checkAll.checked;
      });
    });
  });

  function openNav() {
    document.getElementById("mySidepanel").style.width = "250px";
  }

  function closeNav() {
    document.getElementById("mySidepanel").style.width = "0";
  }
</script>