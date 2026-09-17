<?php
$teacher_name = trim($teacher->title . ' ' . $teacher->firstname . ' ' . $teacher->lastname);
$image = $teacher->image ?: 'assets/img/teacher-placeholder.jpg';
$social_links = array(
    'facebook' => array('label' => 'Facebook', 'icon' => 'fa-facebook-f'),
    'linkedin' => array('label' => 'LinkedIn', 'icon' => 'fa-linkedin-in'),
    'twitter' => array('label' => 'Twitter', 'icon' => 'fa-twitter'),
);
?>

<section class="staff-single-section py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="staff-profile-box">
                    <div class="staff-image-box mb-4">
                        <img src="<?= base_url($image); ?>" alt="<?= htmlspecialchars($teacher_name, ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid staff-single-img">
                    </div>
                    <div class="staff-description">
                        <h2 class="staff-single-name"><?= htmlspecialchars($teacher_name, ENT_QUOTES, 'UTF-8'); ?></h2>
                        <?php if (!empty($teacher->bio)): ?>
                            <p><?= nl2br(htmlspecialchars($teacher->bio, ENT_QUOTES, 'UTF-8')); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="staff-info-box">
                    <h4 class="mb-4">Profile Details</h4>
                    <hr>
                    <ul class="list-unstyled staff-info-list">
                        <li><strong>Name:</strong> <?= htmlspecialchars($teacher->firstname . ' ' . $teacher->lastname, ENT_QUOTES, 'UTF-8'); ?></li>
                        <li><strong>Designation:</strong> <?= htmlspecialchars($teacher->subject, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php if (!empty($teacher->experience)): ?><li><strong>Experience:</strong> <?= htmlspecialchars($teacher->experience, ENT_QUOTES, 'UTF-8'); ?></li><?php endif; ?>
                        <?php if (!empty($teacher->phone)): ?><li><strong>Phone:</strong> <?= htmlspecialchars($teacher->phone, ENT_QUOTES, 'UTF-8'); ?></li><?php endif; ?>
                        <?php if (!empty($teacher->email)): ?><li><strong>Email:</strong> <?= htmlspecialchars($teacher->email, ENT_QUOTES, 'UTF-8'); ?></li><?php endif; ?>
                        <?php if (!empty($teacher->address)): ?><li><strong>Address:</strong> <?= htmlspecialchars($teacher->address, ENT_QUOTES, 'UTF-8'); ?></li><?php endif; ?>
                        <?php if ($teacher->facebook || $teacher->linkedin || $teacher->twitter): ?>
                            <li><strong>Contact:</strong>
                                <?php foreach ($social_links as $field => $social): ?>
                                    <?php if (!empty($teacher->{$field})): ?><a href="<?= htmlspecialchars($teacher->{$field}, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" aria-label="<?= $social['label']; ?>"><i class="fab <?= $social['icon']; ?>"></i></a><?php endif; ?>
                                <?php endforeach; ?>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>