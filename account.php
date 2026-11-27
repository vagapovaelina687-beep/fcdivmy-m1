<?php
    include "header.php";
?>

<p>Вы вошли как: Вагапова Элина Зуфаровна(user)</p>
<h1>Мои курсы</h1>
<table class="table">
  <thead>
    <tr>
      <th scope="col">id</th>
      <th scope="col">Помещение</th>
      <th scope="col">Дата начала банкета</th>
      <th scope="col">Способ оплаты</th>
      <th scope="col">Статус</th>
      <th scope="col">Отзыв</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">1</th>
      <td>Зал</td>
      <td>12.12.26</td>
      <td>Наличными</td>
      <td>Новая</td>
      <td>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Оставить отзыв
        </button>
      </td>
    </tr>
    <tr>
      <th scope="row">2</th>
      <td>Ресторан</td>
      <td>22.12.26</td>
      <td>Переводом по номеру телефона</td>
      <td>Банкет назначен</td>
      <td>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Оставить отзыв
        </button>
      </td>
    </tr>
    <tr>
      <th scope="row">3</th>
      <td>Закрытая веранда</td>
      <td>10.11.26</td>
      <td>Наличными</td>
      <td>Банкет завершен</td>
      <td>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Оставить отзыв
        </button>
      </td>
    </tr>
  </tbody>
</table>

<!-- Modal для отзыва -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Оставить отзыв</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="form-floating">
        <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea"></textarea>
        <label for="floatingTextarea">Отзыв</label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
        <button type="button" class="btn btn-primary">Сохранить</button>
      </div>
    </div>
  </div>
</div>

<!-- Кнопка для новой заявки -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal2">
            Забронировать помещение
        </button>

<!-- Modal для новой заявки -->
<div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Новая заявка</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Помещение</label>
            <select class="form-select" aria-label="Default select example">
                <option selected>-- Выберите помещение</option>
                <option value="1">Зал</option>
                <option value="2">Ресторан</option>
                <option value="3">Летняя веранда</option>
                <option value="3">Закрытая веранда</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Дата начала банкета</label>
            <input type="date" class="form-control" id="exampleInputPassword1">
        </div>
        
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Способ оплаты</label>
            <div class="form-check">
            <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
            <label class="form-check-label" for="flexRadioDefault1">
            Наличными
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2" checked>
            <label class="form-check-label" for="flexRadioDefault2">
            Переводом по номеру телефона
            </label>
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Статус</label>
            <input type="text" class="form-control" id="exampleInputPassword1" value="Новая" disabled>
        </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
        <button type="button" class="btn btn-primary">Создать новую заявку</button>
      </div>
    </div>
  </div>
</div>

    </div>
  </div>
</div>

<?php
    include "footer.php";
?>