<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/configSessions.inc.php';
send_security_headers(true);
require_once __DIR__ . '/includes/signup_view.inc.php';
require_once __DIR__ . '/includes/signin_view.inc.php';

if (isset($_SESSION['user_id'])) {
    redirect_to('dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In &amp; Sign Up | Collaborator Users Portal</title>
    <link rel="stylesheet" href="<?= e(app_url('style.css')) ?>">
</head>
<body>
    <main>
        <section class="form-section">
            <div class="container">
                <div class="form-wrapper">
                    <h1 class="auth-heading">Collaborator Users Portal</h1>
                    <div class="forms">
                        <div class="login-form active-form" id="login-panel" role="tabpanel" aria-labelledby="login-tab-btn">
                            <form action="<?= e(app_url('includes/signin.inc.php')) ?>" method="post">
                                <?= csrf_field() ?>
                                <label for="login-username" class="sr-only">Username</label>
                                <input
                                    type="text"
                                    id="login-username"
                                    placeholder="Username"
                                    name="username"
                                    required
                                    maxlength="50"
                                    autocomplete="username"
                                >
                                <label for="login-password" class="sr-only">Password</label>
                                <input
                                    type="password"
                                    id="login-password"
                                    placeholder="Password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                >
                                <button type="submit">Sign In</button>
                            </form>
                        </div>
                        <div class="signup-form" id="signup-panel" role="tabpanel" aria-labelledby="signup-tab-btn" hidden>
                            <form action="<?= e(app_url('includes/signup.inc.php')) ?>" method="post">
                                <?= csrf_field() ?>
                                <label for="signup-username" class="sr-only">Username</label>
                                <input
                                    type="text"
                                    id="signup-username"
                                    placeholder="Username"
                                    name="username"
                                    required
                                    minlength="3"
                                    maxlength="20"
                                    pattern="[A-Za-z0-9_.]+"
                                    autocomplete="username"
                                >
                                <label for="signup-email" class="sr-only">Email</label>
                                <input
                                    type="email"
                                    id="signup-email"
                                    placeholder="Email"
                                    name="email"
                                    required
                                    maxlength="100"
                                    autocomplete="email"
                                >
                                <label for="signup-password" class="sr-only">Password</label>
                                <input
                                    type="password"
                                    id="signup-password"
                                    placeholder="Password (min. 8 characters)"
                                    name="password"
                                    required
                                    minlength="8"
                                    maxlength="72"
                                    autocomplete="new-password"
                                >
                                <button type="submit">Sign Up</button>
                            </form>
                        </div>
                    </div>
                    <div class="tabs" role="tablist" aria-label="Authentication mode">
                        <button
                            type="button"
                            id="login-tab-btn"
                            class="login-tab tab active-tab"
                            role="tab"
                            aria-selected="true"
                            aria-controls="login-panel"
                        >
                            Login
                        </button>
                        <button
                            type="button"
                            id="signup-tab-btn"
                            class="signup-tab tab"
                            role="tab"
                            aria-selected="false"
                            aria-controls="signup-panel"
                        >
                            Sign Up
                        </button>
                    </div>
                    <div class="auth-messages">
                        <?php
                        show_errors();
                        login_inputs_error();
                        ?>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <script src="<?= e(app_url('script.js')) ?>"></script>
</body>
</html>
