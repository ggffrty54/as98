<?php require __DIR__ . '/../../../include/header.php'; ?>
<?php
// Разбиваем сохраненное ФИО на Фамилию, Имя и Отчество с точными индексами
$nameParts = preg_split('/\s+/u', trim((string)($user['name'] ?? '')), 3);
$currentLastName = $_POST['last_name'] ?? ($nameParts[0] ?? '');
$currentFirstName = $_POST['first_name'] ?? ($nameParts[1] ?? '');
$currentMiddleName = $_POST['middle_name'] ?? ($nameParts[2] ?? '');
?>
<section class="auth-form">
    <h1 class="page__title">Личный кабинет</h1>
    <p class="page__lead">Вы вошли в систему.</p>

    <?php if (!empty($success)): ?>
        <p class="alert alert--success" style="color: #188038; margin-bottom: 16px;"><?= e($success) ?></p>
    <?php endif; ?>

    <?php foreach ($errors ?? [] as $error): ?>
        <p class="alert alert--error"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form id="profile-form" class="auth-form__form" action="index.php?action=profile" method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <label class="auth-form__field">
            <span class="auth-form__label">Фамилия</span>
            <input id="prof-last-name" class="auth-form__input" type="text" name="last_name" maxlength="50" value="<?= e($currentLastName) ?>" required>
            <span id="prof-last-error" class="auth-form__error" style="display: none; color: #d93025; font-size: 13px; margin-top: 4px;"></span>
        </label>

        <label class="auth-form__field">
            <span class="auth-form__label">Имя</span>
            <input id="prof-first-name" class="auth-form__input" type="text" name="first_name" maxlength="50" value="<?= e($currentFirstName) ?>" required>
            <span id="prof-first-error" class="auth-form__error" style="display: none; color: #d93025; font-size: 13px; margin-top: 4px;"></span>
        </label>

        <label class="auth-form__field">
            <span class="auth-form__label">Отчество (при наличии)</span>
            <input id="prof-middle-name" class="auth-form__input" type="text" name="middle_name" maxlength="50" value="<?= e($currentMiddleName) ?>">
            <span id="prof-middle-error" class="auth-form__error" style="display: none; color: #d93025; font-size: 13px; margin-top: 4px;"></span>
        </label>

        <dl class="user-profile__details" style="margin-top: 12px; margin-bottom: 20px;">
            <div class="user-profile__row">
                <dt class="user-profile__label">E-mail</dt>
                <dd class="user-profile__value"><?= e($user['email']) ?></dd>
            </div>
            <div class="user-profile__row">
                <dt class="user-profile__label">Дата регистрации</dt>
                <dd class="user-profile__value"><?= e($user['created_at']) ?></dd>
            </div>
        </dl>

        <button class="button button--primary" type="submit">Сохранить</button>
    </form>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const fields = [
        { input: document.getElementById('prof-last-name'), error: document.getElementById('prof-last-error'), label: 'Фамилия', required: true },
        { input: document.getElementById('prof-first-name'), error: document.getElementById('prof-first-error'), label: 'Имя', required: true },
        { input: document.getElementById('prof-middle-name'), error: document.getElementById('prof-middle-error'), label: 'Отчество', required: false }
    ];
    const form = document.getElementById('profile-form');
    const pattern = /^[А-Яа-яЁё-]+$/;

    function showError(input, errorEl, msg) {
        errorEl.textContent = msg;
        errorEl.style.display = 'block';
        input.style.borderColor = '#d93025';
    }

    function hideError(input, errorEl) {
        errorEl.style.display = 'none';
        input.style.borderColor = '';
    }

    function validateField(item) {
        const val = item.input.value;
        if (val === '') { hideError(item.input, item.error); return !item.required; }
        if (/\s/.test(val)) { showError(item.input, item.error, 'Пробелы запрещены'); return false; }
        if (!pattern.test(val)) { showError(item.input, item.error, `Поле «${item.label}» должно быть только на кириллице без пробелов`); return false; }
        hideError(item.input, item.error);
        return true;
    }

    fields.forEach(item => {
        if (!item.input || !item.error) return;
        item.input.addEventListener('keydown', (e) => {
            if (e.key === ' ') { e.preventDefault(); showError(item.input, item.error, 'Пробелы запрещены'); }
        });
        item.input.addEventListener('input', () => validateField(item));
        item.input.addEventListener('blur', () => validateField(item));
    });

    if (form) {
        form.addEventListener('submit', (e) => {
            for (const item of fields) {
                if (!validateField(item)) { e.preventDefault(); item.input.focus(); break; }
            }
        });
    }
});
</script>
<?php require __DIR__ . '/../../../include/footer.php'; ?>
