<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/config.php';


$error = '';

$email = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = strtolower(
        trim((string)($_POST['email'] ?? ''))
    );

    $password = (string)(
        $_POST['password'] ?? ''
    );


    if (!verify_csrf()) {

        $error =
            'Your form session expired. Refresh the page and try again.';

    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {

        $error =
            'Enter a valid email address and password.';

    } else {

        $stmt = $pdo->prepare(
            'SELECT id, full_name, email, password_hash, role
             FROM users
             WHERE email = :email
             LIMIT 1'
        );


        $stmt->execute([
            'email' => $email
        ]);


        $user = $stmt->fetch();


        if (
            $user &&
            password_verify(
                $password,
                $user['password_hash']
            )
        ) {

            session_regenerate_id(true);


            $_SESSION['user_id'] =
                (int)$user['id'];

            $_SESSION['full_name'] =
                $user['full_name'];

            $_SESSION['email'] =
                $user['email'];

            $_SESSION['role'] =
                $user['role'];


            unset($_SESSION['csrf_token']);


            header('Location: dashboard.php');

            exit;

        } else {

            $error =
                'The email or password is incorrect.';
        }
    }

    if ($error !== '' && !empty($_SESSION['user_id'])) {
        unset(
            $_SESSION['user_id'],
            $_SESSION['full_name'],
            $_SESSION['email'],
            $_SESSION['csrf_token']
        );

        session_regenerate_id(true);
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
        Login | Plan International Sierra Leone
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

        <a href="signup.php">Create account</a>

    </nav>

</header>


<main class="auth-wrap login-wrap">

    <section class="auth-intro">

        <p class="eyebrow">
            GOOD TO SEE YOU AGAIN
        </p>

        <h1>
            Keep learning. Keep building.
        </h1>

        <p>
            Sign in to open your personalized
            learner dashboard.
        </p>

        <div class="quote-card">

            Your next idea could become your next project.

        </div>

    </section>


    <section class="form-card">

        <h2>Log in</h2>

        <p class="muted">
            Enter your email address and password to continue.
        </p>


        <?php if ($error !== ''): ?>

            <div class="alert error" role="alert">

                <?= e($error) ?>

            </div>

        <?php endif; ?>


        <form method="post" action="login.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >


            <label for="email">
                Email address
            </label>

            <input
                id="email"
                name="email"
                type="email"
                maxlength="190"
                autocomplete="username"
                value="<?= e($email) ?>"
                required
            >


            <label for="password">
                Password
            </label>

            <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                required
            >


            <button
                class="button button-primary full-width"
                type="submit"
            >
                Log in securely
            </button>

        </form>


        <p class="form-bottom">

            New here?

            <a href="signup.php">
                Create an account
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