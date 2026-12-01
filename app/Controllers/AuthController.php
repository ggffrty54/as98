<?php
require_once __DIR__ . '/../Models/User.php';

final class AuthController
{
    public function register(): void
    {
        if (!empty($_SESSION['user_id'])) {
            header('Location: index.php?action=profile');
            exit;
        }

        $errors = [];
        $name = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            $lastNameInput = $_POST['last_name'] ?? '';
            $firstNameInput = $_POST['first_name'] ?? '';
            $middleNameInput = $_POST['middle_name'] ?? '';
            $emailInput = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['password_confirm'] ?? '';

            $lastName = is_string($lastNameInput) ? trim($lastNameInput) : '';
            $firstName = is_string($firstNameInput) ? trim($firstNameInput) : '';
            $middleName = is_string($middleNameInput) ? trim($middleNameInput) : '';
            $email = is_string($emailInput) ? strtolower(trim($emailInput)) : '';
            $password = is_string($password) ? $password : '';
            $confirm = is_string($confirm) ? $confirm : '';

            if ($lastName === '' || mb_strlen($lastName, 'UTF-8') > 50 || !preg_match('/^[А-Яа-яЁё-]+$/u', $lastName)) {
                $errors[] = 'Укажите корректную фамилию на кириллице без пробелов.';
            }
            if ($firstName === '' || mb_strlen($firstName, 'UTF-8') > 50 || !preg_match('/^[А-Яа-яЁё-]+$/u', $firstName)) {
                $errors[] = 'Укажите корректное имя на кириллице без пробелов.';
            }
            if ($middleName !== '' && (mb_strlen($middleName, 'UTF-8') > 50 || !preg_match('/^[А-Яа-яЁё-]+$/u', $middleName))) {
                $errors[] = 'Отчество должно содержать только русские буквы без пробелов.';
            }

            $name = trim($lastName . ' ' . $firstName . ($middleName !== '' ? ' ' . $middleName : ''));

            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || !preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/', $email)) {
                $errors[] = 'Укажите корректный e-mail.';
            }

            if (mb_strlen($password, 'UTF-8') < 8) {
                $errors[] = 'Пароль должен содержать не менее 8 символов.';
            } elseif (
                !preg_match('/[A-ZА-ЯЁ]/u', $password) ||
                !preg_match('/[a-zа-яё]/u', $password) ||
                !preg_match('/\d/', $password) ||
                !preg_match('/[^A-Za-zА-Яа-яЁё0-9\s]/u', $password)
            ) {
                $errors[] = 'Пароль должен содержать заглавную и строчную буквы, цифру и спецсимвол.';
            }

            if (password_algorithm() === PASSWORD_DEFAULT && strlen($password) > 72) {
                $errors[] = 'Для текущего алгоритма пароль не должен превышать 72 байта.';
            }
            if ($password !== $confirm) {
                $errors[] = 'Пароли не совпадают.';
            }
            if (!$errors && User::findByEmail($email) !== null) {
                $errors[] = 'Пользователь с таким e-mail уже существует.';
            }

            if (!$errors) {
                $hash = password_hash(
                    $password,
                    password_algorithm(),
                    password_options()
                );

                try {
                    $userId = User::create($name, $email, $hash);
                } catch (PDOException $exception) {
                    if ($exception->getCode() === '23000') {
                        $errors[] = 'Пользователь с таким e-mail уже существует.';
                    } else {
                        throw $exception;
                    }
                }

                if (isset($userId)) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $userId;
                    $_SESSION['user_name'] = $name;
                    unset($_SESSION['csrf_token']);
                    header('Location: index.php?action=profile');
                    exit;
                }
            }
        }

        require __DIR__ . '/../Views/auth/register.php';
    }

    public function login(): void
    {
        if (!empty($_SESSION['user_id'])) {
            header('Location: index.php?action=profile');
            exit;
        }

        $errors = [];
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            $emailInput = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $email = is_string($emailInput) ? strtolower(trim($emailInput)) : '';
            $password = is_string($password) ? $password : '';

            $user = $email !== '' ? User::findByEmail($email) : null;

            if ($user !== null && password_verify($password, $user['password_hash'])) {
                if (password_needs_rehash($user['password_hash'], password_algorithm(), password_options())) {
                    User::updatePasswordHash(
                        (int) $user['id'],
                        password_hash($password, password_algorithm(), password_options())
                    );
                }

                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['user_name'] = $user['name'];
                unset($_SESSION['csrf_token']);
                header('Location: index.php?action=profile');
                exit;
            }

            $errors[] = 'Неверный e-mail или пароль.';
        }

        require __DIR__ . '/../Views/auth/login.php';
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        verify_csrf();

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();

        header('Location: index.php');
        exit;
    }

    public function profile(): void
    {
        require_login();

        $userId = (int) $_SESSION['user_id'];
        $user = User::findById($userId);
        if ($user === null) {
            $_SESSION = [];
            session_destroy();
            header('Location: index.php?action=login');
            exit;
        }

        $errors = [];
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            $lastName = is_string($_POST['last_name'] ?? null) ? trim($_POST['last_name']) : '';
            $firstName = is_string($_POST['first_name'] ?? null) ? trim($_POST['first_name']) : '';
            $middleName = is_string($_POST['middle_name'] ?? null) ? trim($_POST['middle_name']) : '';

            if ($lastName === '' || mb_strlen($lastName, 'UTF-8') > 50 || !preg_match('/^[А-Яа-яЁё-]+$/u', $lastName)) {
                $errors[] = 'Укажите корректную фамилию на кириллице без пробелов.';
            }
            if ($firstName === '' || mb_strlen($firstName, 'UTF-8') > 50 || !preg_match('/^[А-Яа-яЁё-]+$/u', $firstName)) {
                $errors[] = 'Укажите корректное имя на кириллице без пробелов.';
            }
            if ($middleName !== '' && (mb_strlen($middleName, 'UTF-8') > 50 || !preg_match('/^[А-Яа-яЁё-]+$/u', $middleName))) {
                $errors[] = 'Отчество должно содержать только русские буквы без пробелов.';
            }

            if (empty($errors)) {
                $newName = trim($lastName . ' ' . $firstName . ($middleName !== '' ? ' ' . $middleName : ''));
                User::updateName($userId, $newName);
                $user['name'] = $newName;
                $_SESSION['user_name'] = $newName;
                $success = 'Данные успешно обновлены.';
            }
        }

        require __DIR__ . '/../Views/auth/profile.php';
    }
}
