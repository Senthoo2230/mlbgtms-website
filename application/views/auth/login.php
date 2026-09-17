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
                <span class="auth-eyebrow">School content management</span>
                <h1>Keep every story moving forward.</h1>
                <p>Sign in to manage teachers, events, and the school website content.</p>
            </div>
        </section>
        <section class="auth-panel auth-panel-form">
            <div class="auth-form-wrap">
                <span class="auth-eyebrow">Welcome back</span>
                <h2>Sign in</h2>
                <p class="auth-muted">Use your account to continue.</p>
                <?php if ($this->input->get('registered')): ?><div class="auth-alert auth-alert-success">Account created. You can sign in now.</div><?php endif; ?>
                <?php if (!empty($error)): ?><div class="auth-alert"><?= html_escape($error); ?></div><?php endif; ?>
                <form method="post" action="<?= site_url('login'); ?>">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" required autocomplete="email" value="<?= html_escape($this->input->post('email')); ?>">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password">
                    <button type="submit">Sign in</button>
                </form>
                <p class="auth-switch">New here? <a href="<?= site_url('register'); ?>">Create an account</a></p>
            </div>
        </section>
    </main>
</body>

</html>