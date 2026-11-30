<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/config.php';

$errors = [];

$fullName = '';

$email = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullName = trim(
        (string)($_POST['full_name'] ?? '')
    );

    $email = strtolower(
        trim((string)($_POST['email'] ?? ''))
    );

    $password = (string)(
        $_POST['password'] ?? ''
    );

    $confirmPassword = (string)(
        $_POST['confirm_password'] ?? ''
    );


    if (!verify_csrf()) {

        $errors[] =
            'Your form session expired. Please try again.';
    }


    if (
        $fullName === '' ||
        mb_strlen($fullName) < 2 ||
        mb_strlen($fullName) > 100
    ) {

        $errors[] =
            'Enter your name (2–100 characters).';
    }


    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 190
    ) {

        $errors[] =
            'Enter a valid email address.';
    }


    if (strlen($password) < 8) {

        $errors[] =
            'Your password must contain at least 8 characters.';
    }


    if ($password !== $confirmPassword) {

        $errors[] =
            'The passwords do not match.';
    }


    if (!$errors) {

        $check = $pdo->prepare(
            'SELECT id FROM users
             WHERE email = :email
             LIMIT 1'
        );

        $check->execute([
            'email' => $email
        ]);


        if ($check->fetch()) {

            $errors[] =
                'An account with that email already exists. Please log in.';

        } else {

            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );


            $insert = $pdo->prepare(
                'INSERT INTO users
                 (full_name, email, password_hash)
                 VALUES
                 (:full_name, :email, :password_hash)'
            );


            $insert->execute([

                'full_name' => $fullName,

                'email' => $email,

                'password_hash' => $hash

            ]);


            session_regenerate_id(true);


            $_SESSION['user_id'] =
                (int)$pdo->lastInsertId();

            $_SESSION['full_name'] = $fullName;

            $_SESSION['email'] = $email;
            $_SESSION['role'] = 'member';


            unset($_SESSION['csrf_token']);


            header('Location: dashboard.php');

            exit;
        }
    }
}
?>


<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        Create account | Plan International Sierra Leone
    </title>

    <link rel="stylesheet" href="style.css?v=20261129-box-contrast">

</head>


<body class="auth-page">

<header class="site-header">

    <a class="text-brand" href="landing-page.php">

        Plan International
        <span>Sierra Leone</span>

    </a>

    <nav>

        <a href="landing-page.php">Home</a>

        <a href="login.php">Login</a>

    </nav>

</header>


<main class="auth-wrap">

    <section class="auth-intro">

        <p class="eyebrow">
            WELCOME TO THE COMMUNITY
        </p>

        <h1>Create your account.</h1>

        <p>
            Set up your learner profile to access
            your personal dashboard.
        </p>

        <div class="quote-card">

            “Every expert was once a beginner.”

        </div>

    </section>


    <section class="form-card">

        <h2>Sign up</h2>

        <p class="muted">
            Fields marked below are required.
        </p>


        <?php if ($errors): ?>

            <div class="alert error" role="alert">

                <ul>

                    <?php foreach ($errors as $error): ?>

                        <li><?= e($error) ?></li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>


        <form method="post" action="signup.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >


            <label for="full_name">
                Full name
            </label>

            <input
                id="full_name"
                name="full_name"
                type="text"
                maxlength="100"
                autocomplete="name"
                value="<?= e($fullName) ?>"
                required
            >


            <label for="email">
                Email address
            </label>

            <input
                id="email"
                name="email"
                type="email"
                maxlength="190"
                autocomplete="email"
                value="<?= e($email) ?>"
                required
            >


            <label for="password">
                Password
                <span class="label-hint">
                    (at least 8 characters)
                </span>
            </label>

            <input
                id="password"
                name="password"
                type="password"
                minlength="8"
                autocomplete="new-password"
                required
            >


            <label for="confirm_password">
                Confirm password
            </label>

            <input
                id="confirm_password"
                name="confirm_password"
                type="password"
                minlength="8"
                autocomplete="new-password"
                required
            >


            <button
                class="button button-primary full-width"
                type="submit"
            >
                Create account
            </button>

        </form>


        <p class="form-bottom">

            Already registered?

            <a href="login.php">
                Log in here
            </a>.

        </p>

    </section>

</main>


<footer class="simple-footer">

    © Sydney Renner-Thomas, BSEM,
    Semester 5, ID 905005591, Year 3

</footer>

</body>
</html>