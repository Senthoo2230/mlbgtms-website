<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= html_escape($title); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css'); ?>">
</head>

<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-panel auth-panel-brand">
            <a href="<?= site_url(); ?>" class="auth-brand">MLB GTMS</a>
            <div>
                <span class="auth-eyebrow">Start with one account</span>
                <h1>Build a better school story.</h1>
                <p>Create an account for secure access to website content management.</p>
            </div>
        </section>
        <section class="auth-panel auth-panel-form">
            <div class="auth-form-wrap">
                <span class="auth-eyebrow">Get started</span>
                <h2>Create account</h2>
                <p class="auth-muted">Set up your management account.</p>
                <?php if (!empty($error)): ?><div class="auth-alert"><?= html_escape($error); ?></div><?php endif; ?>
                <form method="post" action="<?= site_url('register'); ?>">
                    <label for="name">Full name</label>
                    <input id="name" name="name" type="text" required autocomplete="name" value="<?= html_escape($this->input->post('name')); ?>">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" required autocomplete="email" value="<?= html_escape($this->input->post('email')); ?>">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
                    <label for="confirm_password">Confirm password</label>
                    <input id="confirm_password" name="confirm_password" type="password" required minlength="8" autocomplete="new-password">
                    <button type="submit">Create account</button>
                </form>
                <p class="auth-switch">Already registered? <a href="<?= site_url('login'); ?>">Sign in</a></p>
            </div>
        </section>
    </main>
</body>

</html>