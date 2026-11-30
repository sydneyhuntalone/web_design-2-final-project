<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/config.php';

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');

    if (!verify_csrf()) {
        $error = 'Your form session expired. Refresh the page and try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address and password.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT id, full_name, email, password_hash, role
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            unset($_SESSION['csrf_token']);

            header('Location: dashboard.php');
            exit;
        }

        $error = 'The email or password is incorrect.';
    }
}
?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <script>
        document.documentElement.classList.add('has-loader');
        window.addEventListener('load', () => {
            window.setTimeout(() => document.documentElement.classList.remove('has-loader'), 700);
        });
    </script>

    <title>
        Plan International Sierra Leone | Learn, Build, Belong
    </title>

    <link rel="stylesheet" href="style.css?v=20261129-box-contrast">

</head>

<body class="landing-page">

<div class="landing-loader" aria-hidden="true">
    <span></span>
</div>

<header class="site-header">

    <a class="brand" href="landing-page.php" aria-label="Plan International Sierra Leone home">
        <img
            class="brand-logo"
            src="images/Plan_Logo.jpeg"
            alt="Plan International Sierra Leone logo"
        >
    </a>

    <nav aria-label="Main navigation">

        <a href="landing-page.php">Home</a>
        <a href="login.php">Login</a>
        <a class="nav-button" href="signup.php">Create account</a>

    </nav>

</header>

<main>

    <section class="landing-hero">
        <div class="landing-visual">
            <div class="landing-left-intro">
                <div class="landing-brand-lockup">
                    <h2>Plan International Sierra Leone</h2>
                    <p>Until we are all equal.</p>
                </div>
                <p class="eyebrow">A SPACE FOR EVERY GIRL TO LEARN, DREAM, AND CREATE.</p>
            </div>
            <div class="landing-photo">
                <img class="slide active" src="images/With%20Minister%20all.jpeg" alt="Plan International Sierra Leone with the Minister">
            </div>
            <p class="landing-story">
                Meet the young leaders driving the Youth Climate Action Accelerator Project in collaboration with Plan International Sierra Leone. They recently met with Sierra Leone’s Honorable Minister of Youth Affairs, Mr. Ibrahim Sannoh, who was deeply impressed by their impact and commended them for their dedication.
            </p>
        </div>

        <div class="landing-panel">
            <h1>Stand up, and reimagine what’s possible.</h1>
            <p class="landing-copy">Sign in to continue your journey in technology with Plan International Sierra Leone.</p>
            <form class="landing-login" method="post" action="landing-page.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <?php if ($error !== ''): ?>
                    <div class="alert error" role="alert">
                        <?= e($error) ?>
                    </div>
                <?php endif; ?>
                <label for="landing-email">Email address</label>
                <input id="landing-email" name="email" type="email" maxlength="190" autocomplete="username" placeholder="you@example.com" value="<?= e($email) ?>" required>
                <label for="landing-password">Password</label>
                <input id="landing-password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required>
                <button class="button button-primary landing-submit" type="submit">Log in</button>
            </form>
            <p class="landing-signup">New to the community? <a href="signup.php">Create an account</a></p>
            <div class="landing-rule"><span>TECH SKILLS</span><i></i><span>COMMUNITY</span><i></i><span>OPPORTUNITY</span></div>
        </div>
    </section>

</main>

<footer class="site-footer">

    <div class="footer-details">
        <strong>Plan International Sierra Leone Portal</strong>
        <span class="footer-divider" aria-hidden="true">|</span>
        <p>Designed for learning and community connection.</p>
    </div>

    <div class="copyright">

        ©Group F BSEM,
        Semester 5, Year 3

    </div>

</footer>

</body>
</html>
