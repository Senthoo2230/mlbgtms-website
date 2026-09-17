<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= html_escape($title); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css'); ?>">
</head>

<body class="dashboard-page">
    <div class="dashboard-shell">
        <main class="dashboard-main">
            <div class="dashboard-topline">
                <span class="dashboard-eyebrow">MLB GTMS management</span>
                <a href="<?= site_url(); ?>" class="view-site-link" target="_blank" rel="noopener">View website <span aria-hidden="true">&#8599;</span></a>
            </div>

            <section class="dashboard-welcome">
                <span class="dashboard-eyebrow">Overview</span>
                <h1>Good to see you, <?= html_escape($user_name); ?>.</h1>
                <p>Manage the content that keeps your school community informed.</p>
            </section>

            <section class="dashboard-cards" aria-label="Website sections">
                <a href="<?= site_url('dashboard/home'); ?>" class="dashboard-card">
                    <span class="dashboard-card-icon">01</span>
                    <span><strong>Home</strong><small>Landing page content</small></span>
                    <span class="dashboard-card-arrow">&#8594;</span>
                </a>
                <a href="<?= site_url('dashboard/about-us'); ?>" class="dashboard-card">
                    <span class="dashboard-card-icon">02</span>
                    <span><strong>About Us</strong><small>School information</small></span>
                    <span class="dashboard-card-arrow">&#8594;</span>
                </a>
                <a href="<?= site_url('academics'); ?>" class="dashboard-card">
                    <span class="dashboard-card-icon">03</span>
                    <span><strong>Academics</strong><small>Programs and subjects</small></span>
                    <span class="dashboard-card-arrow">&#8594;</span>
                </a>
                <a href="<?= site_url('teachers'); ?>" class="dashboard-card">
                    <span class="dashboard-card-icon">04</span>
                    <span><strong>Teachers</strong><small>Staff profiles</small></span>
                    <span class="dashboard-card-arrow">&#8594;</span>
                </a>
                <a href="<?= site_url('events'); ?>" class="dashboard-card">
                    <span class="dashboard-card-icon">05</span>
                    <span><strong>Events</strong><small>News and activities</small></span>
                    <span class="dashboard-card-arrow">&#8594;</span>
                </a>
            </section>
        </main>

        <aside class="dashboard-sidebar">
            <div>
                <a href="<?= site_url('dashboard'); ?>" class="dashboard-logo">MLB<span>GTMS</span></a>
                <p class="dashboard-sidebar-label">Workspace</p>
                <nav class="dashboard-nav" aria-label="Dashboard navigation">
                    <a href="<?= site_url('dashboard'); ?>" class="active"><span>⌂</span>Dashboard</a>
                    <a href="<?= site_url('dashboard/home'); ?>"><span>01</span>Home</a>
                    <a href="<?= site_url('about-us'); ?>"><span>02</span>About Us</a>
                    <a href="<?= site_url('academics'); ?>"><span>03</span>Academics</a>
                    <a href="<?= site_url('teachers'); ?>"><span>04</span>Teachers</a>
                    <a href="<?= site_url('events'); ?>"><span>05</span>Events</a>
                </nav>
            </div>
            <div class="dashboard-user">
                <div class="dashboard-avatar"><?= html_escape(strtoupper(substr($user_name, 0, 1))); ?></div>
                <div><strong><?= html_escape($user_name); ?></strong><small><?= html_escape($user_email); ?></small></div>
                <a href="<?= site_url('logout'); ?>" class="dashboard-logout" aria-label="Log out">&#8594;</a>
            </div>
        </aside>
    </div>
</body>

</html>