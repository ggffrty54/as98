<?php require __DIR__ . '/../../../include/header.php'; ?>
<section class="user-profile">
    <h1 class="page__title">Личный кабинет</h1>
    <p class="page__lead">Вы вошли в систему.</p>

    <dl class="user-profile__details">
        <div class="user-profile__row">
            <dt class="user-profile__label">ID</dt>
            <dd class="user-profile__value"><?= (int) $user['id'] ?></dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">Имя</dt>
            <dd class="user-profile__value"><?= e($user['name']) ?></dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">E-mail</dt>
            <dd class="user-profile__value"><?= e($user['email']) ?></dd>
        </div>
        <div class="user-profile__row">
            <dt class="user-profile__label">Дата регистрации</dt>
            <dd class="user-profile__value"><?= e($user['created_at']) ?></dd>
        </div>
    </dl>
</section>
<?php require __DIR__ . '/../../../include/footer.php'; ?>
