<?php
$event_date = strtotime($event->event_date . ' ' . ($event->event_time ?: '00:00:00'));
$main_image = $event->event_image ?: 'event1.jpg';
?>

<section class="event-single-section py-5">
    <div class="container">
        <a href="<?= site_url('events'); ?>" class="event-back-link">
            <i class="fa-solid fa-arrow-left me-2"></i>Back to events
        </a>

        <div class="event-single-hero mt-4">
            <img src="<?= base_url('assets/img/events/' . $main_image); ?>"
                alt="<?= html_escape($event->event_title); ?>"
                class="event-single-main-image">
            <div class="event-single-heading">
                <span class="event-single-kicker"><?= date('d F Y', $event_date); ?></span>
                <h1><?= html_escape($event->event_title); ?></h1>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-lg-8">
                <article class="event-single-content">
                    <h2>About this event</h2>
                    <p><?= nl2br(html_escape($event->event_description)); ?></p>
                </article>
            </div>
            <div class="col-lg-4">
                <aside class="event-single-details">
                    <h3>Event details</h3>
                    <div><i class="fa-solid fa-calendar-days"></i><span><?= date('l, d F Y', $event_date); ?></span></div>
                    <?php if (!empty($event->event_time)): ?>
                        <div><i class="fa-solid fa-clock"></i><span><?= html_escape(date('g:i A', strtotime($event->event_time))); ?></span></div>
                    <?php endif; ?>
                </aside>
            </div>
        </div>

        <?php if (!empty($event_images)): ?>
            <section class="event-gallery mt-5">
                <div class="mb-4">
                    <span class="event-single-kicker">Moments from the day</span>
                    <h2>Event gallery</h2>
                </div>
                <div class="row g-4">
                    <?php foreach ($event_images as $image): ?>
                        <div class="col-sm-6 col-lg-4">
                            <figure class="event-gallery-item">
                                <img src="<?= base_url('assets/img/events/' . $image->image_path); ?>"
                                    alt="<?= html_escape($image->caption ?: $event->event_title); ?>">
                                <?php if (!empty($image->caption)): ?><figcaption><?= html_escape($image->caption); ?></figcaption><?php endif; ?>
                            </figure>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</section>