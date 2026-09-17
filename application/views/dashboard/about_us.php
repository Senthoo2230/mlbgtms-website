<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= html_escape($title); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard_home.css'); ?>">
</head>

<body class="dashboard-page">
    <div class="dashboard-shell">
        <main class="dashboard-main dashboard-editor-main">
            <div class="dashboard-topline">
                <span class="dashboard-eyebrow">About us content</span>
                <a href="<?= site_url(); ?>" class="view-site-link" target="_blank" rel="noopener">View website <span aria-hidden="true">&#8599;</span></a>
            </div>

            <section class="dashboard-editor-heading">
                <span class="dashboard-eyebrow">Database editor</span>
                <h1>Update the About Us page.</h1>
                <p>Changes here update the school details shown on the public About Us page.</p>
            </section>

            <?php if ($saved): ?><div class="dashboard-save-alert">About Us content saved successfully.</div><?php endif; ?>
            <?php if ($principal_saved): ?><div class="dashboard-save-alert">Principal saved successfully.</div><?php endif; ?>

            <div class="dashboard-subtabs" style="display:flex; gap:12px; margin:20px 0 24px;">
                <a href="<?= site_url('dashboard/about-us'); ?>?tab=details" class="btn <?= $active_tab === 'details' ? 'btn-primary' : 'btn-outline-secondary' ?>">About Details</a>
                <a href="<?= site_url('dashboard/about-us'); ?>?tab=principal" class="btn <?= $active_tab === 'principal' ? 'btn-primary' : 'btn-outline-secondary' ?>">Our Principal</a>
            </div>

            <?php if ($active_tab === 'details'): ?>
                <form method="post" action="<?= site_url('dashboard/about-us'); ?>">
                    <section class="editor-section">
                        <div class="editor-section-heading"><span>01</span>
                            <div>
                                <h2>School details</h2>
                                <p>Basic information, logo, and introductory text.</p>
                            </div>
                        </div>
                        <div class="editor-grid editor-grid-five">
                            <label>School name<input type="text" name="school_name" value="<?= html_escape($about['school_name']); ?>"></label>
                            <label>Tagline first<input type="text" name="tagline_first" value="<?= html_escape($about['tagline_first']); ?>"></label>
                            <label>Tagline second<input type="text" name="tagline_second" value="<?= html_escape($about['tagline_second']); ?>"></label>
                            <label>Logo image path<input type="text" name="logo_image" value="<?= html_escape($about['logo_image']); ?>"></label>
                        </div>
                    </section>

                    <section class="editor-section">
                        <div class="editor-section-heading"><span>02</span>
                            <div>
                                <h2>Intro paragraphs</h2>
                                <p>The welcome text shown at the top of the About Us page.</p>
                            </div>
                        </div>
                        <div class="editor-records">
                            <div class="editor-record">
                                <div class="editor-grid editor-grid-one">
                                    <label>Intro paragraph 1<textarea name="intro_paragraph_1" rows="3"><?= html_escape($about['intro_paragraph_1']); ?></textarea></label>
                                    <label>Intro paragraph 2<textarea name="intro_paragraph_2" rows="3"><?= html_escape($about['intro_paragraph_2']); ?></textarea></label>
                                    <label>Intro paragraph 3<textarea name="intro_paragraph_3" rows="3"><?= html_escape($about['intro_paragraph_3']); ?></textarea></label>
                                    <label>Intro paragraph 4<textarea name="intro_paragraph_4" rows="3"><?= html_escape($about['intro_paragraph_4']); ?></textarea></label>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="editor-section">
                        <div class="editor-section-heading"><span>03</span>
                            <div>
                                <h2>Vision & mission</h2>
                                <p>These statements appear in the About Us overview.</p>
                            </div>
                        </div>
                        <div class="editor-records">
                            <div class="editor-record">
                                <div class="editor-grid editor-grid-two">
                                    <label>Vision<textarea name="vision" rows="4"><?= html_escape($about['vision']); ?></textarea></label>
                                    <label>Mission<textarea name="mission" rows="4"><?= html_escape($about['mission']); ?></textarea></label>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="editor-section">
                        <div class="editor-section-heading"><span>04</span>
                            <div>
                                <h2>History</h2>
                                <p>The school history paragraphs displayed on the page.</p>
                            </div>
                        </div>
                        <div class="editor-records">
                            <div class="editor-record">
                                <div class="editor-grid editor-grid-two">
                                    <label>History paragraph 1<textarea name="history_paragraph_1" rows="4"><?= html_escape($about['history_paragraph_1']); ?></textarea></label>
                                    <label>History paragraph 2<textarea name="history_paragraph_2" rows="4"><?= html_escape($about['history_paragraph_2']); ?></textarea></label>
                                </div>
                            </div>
                        </div>
                    </section>

                    <div class="editor-actions"><button type="submit">Save about us content</button></div>
                </form>
            <?php else: ?>
                <section class="editor-section">
                    <div class="editor-section-heading"><span>01</span>
                        <div>
                            <h2>Add principal</h2>
                            <p>Create a new principal record for the About Us page.</p>
                        </div>
                    </div>
                    <form method="post" action="<?= site_url('dashboard/about-us'); ?>?tab=principal" enctype="multipart/form-data">
                        <input type="hidden" name="tab" value="principal">
                        <input type="hidden" name="principal_id" value="<?= (int) ($principal['id'] ?? 0); ?>">
                        <div class="editor-grid editor-grid-five">
                            <label>Full name<input type="text" name="principal_full_name" value="<?= html_escape($principal['full_name'] ?? ''); ?>" required></label>
                            <label>Service period<input type="text" name="principal_service_period" value="<?= html_escape($principal['service_period'] ?? ''); ?>" required></label>
                            <label>Principal image<input type="file" name="principal_image" accept="image/*" <?= empty($principal) ? 'required' : ''; ?>></label>
                            <label>Display order<input type="number" min="0" name="principal_display_order" value="<?= (int) ($principal['display_order'] ?? 0); ?>"></label>
                            <label>Active<input type="checkbox" name="principal_is_active" value="1" <?= (!empty($principal) ? ((int) ($principal['is_active'] ?? 1) === 1 ? 'checked' : '') : 'checked'); ?>></label>
                        </div>
                        <div class="editor-actions"><button type="submit">Save principal</button></div>
                    </form>
                </section>

                <section class="editor-section">
                    <div class="editor-section-heading"><span>02</span>
                        <div>
                            <h2>Principal list</h2>
                            <p>View and manage principal entries.</p>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Full Name</th>
                                    <th>Service Period</th>
                                    <th>Image Path</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($principals)): ?>
                                    <?php foreach ($principals as $item): ?>
                                        <tr>
                                            <td><?= (int) $item['id']; ?></td>
                                            <td><?= html_escape($item['full_name']); ?></td>
                                            <td><?= html_escape($item['service_period']); ?></td>
                                            <td><?= html_escape($item['image_path']); ?></td>
                                            <td><?= (int) $item['display_order']; ?></td>
                                            <td><?= (int) $item['is_active'] === 1 ? 'Active' : 'Inactive'; ?></td>
                                            <td>
                                                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                                    <a href="<?= site_url('dashboard/about-us'); ?>?tab=principal&edit_principal_id=<?= (int) $item['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                                    <form method="post" action="<?= site_url('dashboard/about-us'); ?>?tab=principal" style="display:inline;">
                                                        <input type="hidden" name="tab" value="principal">
                                                        <input type="hidden" name="delete_principal_id" value="<?= (int) $item['id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this principal?');">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No principal records available.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            <?php endif; ?>
        </main>

        <aside class="dashboard-sidebar">
            <div>
                <a href="<?= site_url('dashboard'); ?>" class="dashboard-logo">MLB<span>GTMS</span></a>
                <p class="dashboard-sidebar-label">Workspace</p>
                <nav class="dashboard-nav" aria-label="Dashboard navigation">
                    <a href="<?= site_url('dashboard'); ?>"><span>⌂</span>Dashboard</a>
                    <a href="<?= site_url('dashboard/home'); ?>"><span>01</span>Home</a>
                    <a href="<?= site_url('dashboard/about-us'); ?>" class="active"><span>02</span>About Us</a>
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