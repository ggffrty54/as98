<?php require __DIR__ . '/../../../include/header.php'; ?>
<section class="auth-form">
    <h1 class="page__title">Регистрация</h1>

    <?php foreach ($errors as $error): ?>
        <p class="alert alert--error"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form class="auth-form__form" action="index.php?action=register" method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <label class="auth-form__field">
            <span class="auth-form__label">Фамилия</span>
            <input id="reg-last-name" class="auth-form__input" type="text" name="last_name" maxlength="50" value="<?= e($_POST['last_name'] ?? '') ?>" required>
            <span id="last-name-error" class="auth-form__error" style="display: none; color: #d93025; font-size: 13px; margin-top: 4px;"></span>
        </label>

        <label class="auth-form__field">
            <span class="auth-form__label">Имя</span>
            <input id="reg-first-name" class="auth-form__input" type="text" name="first_name" maxlength="50" value="<?= e($_POST['first_name'] ?? '') ?>" required>
            <span id="first-name-error" class="auth-form__error" style="display: none; color: #d93025; font-size: 13px; margin-top: 4px;"></span>
        </label>

        <label class="auth-form__field">
            <span class="auth-form__label">Отчество (при наличии)</span>
            <input id="reg-middle-name" class="auth-form__input" type="text" name="middle_name" maxlength="50" value="<?= e($_POST['middle_name'] ?? '') ?>">
            <span id="middle-name-error" class="auth-form__error" style="display: none; color: #d93025; font-size: 13px; margin-top: 4px;"></span>
        </label>

        <label class="auth-form__field">
            <span class="auth-form__label">E-mail</span>
            <input id="reg-email" class="auth-form__input" type="email" name="email" maxlength="190" autocomplete="email" value="<?= e($email) ?>" required>
            <span id="email-error" class="auth-form__error" style="display: none; color: #d93025; font-size: 13px; margin-top: 4px;"></span>
        </label>

        <label class="auth-form__field">
            <span class="auth-form__label">Пароль (от 8 символов: заглавная, строчная, цифра и спецсимвол)</span>
            <input id="reg-password" class="auth-form__input" type="password" name="password" minlength="8" autocomplete="new-password" required>
            <span id="password-error" class="auth-form__error" style="display: none; color: #d93025; font-size: 13px; margin-top: 4px;"></span>
        </label>

        <label class="auth-form__field">
            <span class="auth-form__label">Повторите пароль</span>
            <input id="reg-password-confirm" class="auth-form__input" type="password" name="password_confirm" minlength="8" autocomplete="new-password" required>
            <span id="confirm-error" class="auth-form__error" style="display: none; color: #d93025; font-size: 13px; margin-top: 4px;"></span>
        </label>

        <button class="button button--primary" type="submit">Создать аккаунт</button>
    </form>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const lastNameInput = document.getElementById('reg-last-name');
    const lastNameError = document.getElementById('last-name-error');
    const firstNameInput = document.getElementById('reg-first-name');
    const firstNameError = document.getElementById('first-name-error');
    const middleNameInput = document.getElementById('reg-middle-name');
    const middleNameError = document.getElementById('middle-name-error');

    const emailInput = document.getElementById('reg-email');
    const emailError = document.getElementById('email-error');
    const passInput = document.getElementById('reg-password');
    const passError = document.getElementById('password-error');
    const confirmInput = document.getElementById('reg-password-confirm');
    const confirmError = document.getElementById('confirm-error');
    const form = document.querySelector('.auth-form__form');

    const cyrillicNoSpacesPattern = /^[А-Яа-яЁё-]+$/;
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    function setFieldError(input, errorEl, message) {
        if (!input || !errorEl) return;
        errorEl.textContent = message;
        errorEl.style.display = 'block';
        input.style.borderColor = '#d93025';
    }

    function clearFieldError(input, errorEl) {
        if (!input || !errorEl) return;
        errorEl.style.display = 'none';
        input.style.borderColor = '';
    }

    function validateCyrillicField(input, errorEl, label, isRequired) {
        const value = input.value;
        if (value === '') {
            clearFieldError(input, errorEl);
            return !isRequired;
        }
        if (/\s/.test(value)) {
            setFieldError(input, errorEl, 'Пробелы запрещены');
            return false;
        }
        if (!cyrillicNoSpacesPattern.test(value)) {
            setFieldError(input, errorEl, `Поле «${label}» должно быть только на кириллице без пробелов`);
            return false;
        }
        clearFieldError(input, errorEl);
        return true;
    }

    function validateEmail() {
        const value = emailInput.value.trim();
        if (value === '') { clearFieldError(emailInput, emailError); return false; }
        if (!emailPattern.test(value)) { setFieldError(emailInput, emailError, 'Введите корректный E-mail (например, name@mail.ru)'); return false; }
        clearFieldError(emailInput, emailError);
        return true;
    }

    function validatePassword() {
        const val = passInput.value;
        if (val === '') { clearFieldError(passInput, passError); return false; }
        if (val.length < 8) { setFieldError(passInput, passError, 'Минимум 8 символов'); return false; }
        if (!/[A-ZА-ЯЁ]/.test(val)) { setFieldError(passInput, passError, 'Добавьте хотя бы одну заглавную букву'); return false; }
        if (!/[a-zа-яё]/.test(val)) { setFieldError(passInput, passError, 'Добавьте хотя бы одну строчную букву'); return false; }
        if (!/\d/.test(val)) { setFieldError(passInput, passError, 'Добавьте хотя бы одну цифру'); return false; }
        if (!/[^A-Za-zА-Яа-яЁё0-9\s]/.test(val)) { setFieldError(passInput, passError, 'Добавьте хотя бы один спецсимвол (!@#$%^&* и др.)'); return false; }
        clearFieldError(passInput, passError);
        return true;
    }

    function validateConfirm() {
        if (confirmInput.value === '') { clearFieldError(confirmInput, confirmError); return false; }
        if (confirmInput.value !== passInput.value) { setFieldError(confirmInput, confirmError, 'Пароли не совпадают'); return false; }
        clearFieldError(confirmInput, confirmError);
        return true;
    }

    [
        { input: lastNameInput, error: lastNameError, label: 'Фамилия', req: true },
        { input: firstNameInput, error: firstNameError, label: 'Имя', req: true },
        { input: middleNameInput, error: middleNameError, label: 'Отчество', req: false }
    ].forEach(item => {
        item.input.addEventListener('keydown', (e) => {
            if (e.key === ' ') {
                e.preventDefault();
                setFieldError(item.input, item.error, 'Пробелы запрещены');
            }
        });
        item.input.addEventListener('blur', () => validateCyrillicField(item.input, item.error, item.label, item.req));
        item.input.addEventListener('input', () => validateCyrillicField(item.input, item.error, item.label, item.req));
    });

    emailInput.addEventListener('blur', validateEmail);
    emailInput.addEventListener('input', () => { if (emailError.style.display === 'block') validateEmail(); });

    passInput.addEventListener('input', () => {
        validatePassword();
        if (confirmInput.value !== '') validateConfirm();
    });
    passInput.addEventListener('blur', validatePassword);

    confirmInput.addEventListener('input', validateConfirm);
    confirmInput.addEventListener('blur', validateConfirm);

    if (form) {
        form.addEventListener('submit', (e) => {
            const okLast = validateCyrillicField(lastNameInput, lastNameError, 'Фамилия', true);
            const okFirst = validateCyrillicField(firstNameInput, firstNameError, 'Имя', true);
            const okMiddle = validateCyrillicField(middleNameInput, middleNameError, 'Отчество', false);
            const okEmail = validateEmail();
            const okPass = validatePassword();
            const okConfirm = validateConfirm();

            if (!okLast) { e.preventDefault(); lastNameInput.focus(); }
            else if (!okFirst) { e.preventDefault(); firstNameInput.focus(); }
            else if (!okMiddle) { e.preventDefault(); middleNameInput.focus(); }
            else if (!okEmail) { e.preventDefault(); emailInput.focus(); }
            else if (!okPass) { e.preventDefault(); passInput.focus(); }
            else if (!okConfirm) { e.preventDefault(); confirmInput.focus(); }
        });
    }
});
</script>
<?php require __DIR__ . '/../../../include/footer.php'; ?>
