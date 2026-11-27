<style>
    .auth-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.65);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 16px;
    }
    .auth-modal {
        background: #fff;
        color: #111;
        width: 100%;
        max-width: 440px;
        border-radius: 14px;
        padding: 24px 28px;
        position: relative;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        font-family: Arial, sans-serif;
    }
    .auth-modal__close {
        position: absolute;
        top: 14px;
        right: 18px;
        text-decoration: none;
        font-size: 26px;
        line-height: 1;
        color: #666;
    }
    .auth-modal__close:hover { color: #000; }
    .auth-modal__tabs {
        display: flex;
        gap: 14px;
        margin-bottom: 18px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e5e7eb;
    }
    .auth-modal__tab {
        text-decoration: none;
        color: #555;
        font-weight: bold;
        font-size: 14px;
    }
    .auth-modal__tab:hover { color: #000; }
    .page__title { margin: 0 0 14px; font-size: 22px; }
    .auth-form__field { display: block; margin-bottom: 14px; }
    .auth-form__label { display: block; margin-bottom: 6px; font-weight: bold; font-size: 14px; }
    .auth-form__input {
        width: 100%;
        box-sizing: border-box;
        padding: 10px 12px;
        border: 2px solid #cbd5e1;
        background: #f8fafc;
        border-radius: 8px;
        font-size: 15px;
    }
    .auth-form__input:focus {
        outline: none;
        border-color: #111;
        background: #fff;
    }
    .button--primary {
        width: 100%;
        padding: 12px;
        background: #111;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
    }
    .button--primary:hover { background: #333; }
    .alert--error {
        padding: 10px 12px;
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        border-radius: 8px;
        margin-bottom: 12px;
        font-size: 14px;
    }
    .user-profile__row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }
    .user-profile__label { font-weight: bold; color: #555; }
    .user-profile__value { margin: 0; }
</style>

<div class="auth-modal-overlay">
    <div class="auth-modal">
        <a class="auth-modal__close" href="index.php" title="Закрыть">&times;</a>

        <div class="auth-modal__tabs">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a class="auth-modal__tab" href="index.php?action=profile">Личный кабинет</a>
                <form action="index.php?action=logout" method="post" style="margin: 0 0 0 auto;">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button type="submit" style="background:none;border:none;color:#b91c1c;font-weight:bold;cursor:pointer;">Выйти</button>
                </form>
            <?php else: ?>
                <a class="auth-modal__tab" href="index.php?action=login">Вход</a>
                <a class="auth-modal__tab" href="index.php?action=register">Регистрация</a>
            <?php endif; ?>
        </div>
