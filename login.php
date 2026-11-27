<?php
    include "header.php";
?>

<div class="card mt-5">
  <div class="card-header">
    Авторизация | Дорогой пользователь | Для работы с системой требуется пройти авторизацию
  </div>
  <div class="card-body">
    <form method="post">
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Логин</label>
            <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        </div>

        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Пароль</label>
            <input type="password" class="form-control" id="exampleInputPassword1">
        </div>
    </form>
    <div class="mb-3">
        <a button type="submit" class="btn btn-primary" href="account.php">Войти</a>
        <a button type="submit" class="btn btn-secondary" href="index.php">Отмена</a>
    </div>
    <div class="mb-3">
        <a href="registr.php">Еще не зарегистрированы? Регистрация</a>
    </div>
  </div>
</div>

<?php
    include "footer.php";
?>