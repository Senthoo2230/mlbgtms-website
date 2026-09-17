<section class="teachers-hero">
    <div class="teachers-hero-overlay">
        <h1>Our Teachers</h1>
    </div>
</section>

<section class="teachers-directory py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="teachers-title"><span>Meet</span> Our Teachers</h2>
            <p class="teachers-intro">The dedicated educators who inspire and guide our students every day.</p>
        </div>

        <?php if (!empty($teachers)): ?>
            <div class="row g-4 justify-content-center">
                <?php foreach ($teachers as $teacher): ?>
                    <?php $teacher_name = trim($teacher->title . ' ' . $teacher->firstname . ' ' . $teacher->lastname); ?>
                    <div class="col-md-6 col-lg-4">
                        <a href="<?= site_url('teachers/view/' . (int) $teacher->id); ?>" class="teacher-profile-link">
                            <article class="teacher-profile">
                                <div class="teacher-image-wrap">
                                    <span class="teacher-image-bg"></span>
                                    <img
                                        src="<?= base_url($teacher->image); ?>"
                                        alt="<?= htmlspecialchars($teacher_name, ENT_QUOTES, 'UTF-8'); ?>"
                                        class="teacher-profile-image">
                                </div>
                                <div class="teacher-profile-copy">
                                    <h3><?= htmlspecialchars($teacher_name, ENT_QUOTES, 'UTF-8'); ?></h3>
                                    <p><?= htmlspecialchars($teacher->subject, ENT_QUOTES, 'UTF-8'); ?></p>
                                </div>
                            </article>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-center teachers-empty">Teacher profiles will be updated soon.</p>
        <?php endif; ?>
    </div>
</section>