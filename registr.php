<?php
    include "header.php";
?>

<div class="card mt-5">
  <div class="card-header">
    Регистрация | Дорогой пользователь | Для работы с системой требуется пройти регистрацию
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
        
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">ФИО</label>
            <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        </div>
        
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Номер телефона</label>
            <input type="tel" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        </div>

        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Почта</label>
            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        </div>
    </form>
    <div class="mb-3">
        <a>
            <button type="submit" class="btn btn-primary" href="account.php">Зарегистрироваться</button>
            <button type="submit" class="btn btn-secondary" href="login.php">Отмена</button>
        </a>
    </div>
  </div>
</div>

<?php
    include "footer.php";
?>