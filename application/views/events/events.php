<!-- Hero Section -->
<section class="page-hero">
    <div class="hero-overlay">
        <h1>Events</h1>
    </div>
</section>

<?php
$upcoming_event = null;
if (!empty($events)) {
    foreach ($events as $event) {
        if (isset($event->is_upcoming) && (int) $event->is_upcoming === 1) {
            $upcoming_event = $event;
            break;
        }
    }
}
?>

<section id="coming_event" class="py-5">
    <div class="container position-relative">
        <?php if ($upcoming_event !== null): ?>
            <?php
            $upcoming_time = !empty($upcoming_event->event_time) ? $upcoming_event->event_time : '00:00:00';
            $upcoming_timestamp = strtotime($upcoming_event->event_date . ' ' . $upcoming_time);
            ?>
            <img src="<?= base_url('assets/img/events/' . $upcoming_event->event_image) ?>"
                class="img-fluid w-100 shadow event-img" alt="<?= html_escape($upcoming_event->event_title) ?>">

            <div class="event-box shadow" data-countdown-target="<?= $upcoming_timestamp * 1000 ?>">
                <div class="countdown-boxes">
                    <div class="time-box">
                        <h5 data-countdown="days">00</h5><small>Days</small>
                    </div>
                    <div class="time-box">
                        <h5 data-countdown="hours">00</h5><small>Hours</small>
                    </div>
                    <div class="time-box">
                        <h5 data-countdown="minutes">00</h5><small>Mins</small>
                    </div>
                    <div class="time-box">
                        <h5 data-countdown="seconds">00</h5><small>Sec</small>
                    </div>
                </div>

                <h4 class="mt-5"><?= html_escape($upcoming_event->event_title) ?></h4>
                <p><?= html_escape($upcoming_event->event_description) ?></p>

                <div class="event-details d-flex flex-wrap justify-content-between mt-4 px-4">
                    <div class="d-flex align-items-center me-4 mb-2">
                        <i class="fa-solid fa-calendar-days me-2 text-primary"></i>
                        <span><?= date('d F Y', $upcoming_timestamp) ?></span>
                    </div>
                    <div class="d-flex align-items-center me-4 mb-2">
                        <i class="fa-solid fa-clock me-2 text-success"></i>
                        <span><?= html_escape($upcoming_event->event_time) ?></span>
                    </div>
                    <?php if (isset($upcoming_event->event_location) && $upcoming_event->event_location !== ''): ?>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fa-solid fa-location-dot me-2 text-danger"></i>
                            <span><?= html_escape($upcoming_event->event_location) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <p class="text-center">No upcoming event available.</p>
        <?php endif; ?>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const countdown = document.querySelector('[data-countdown-target]');
        if (!countdown) return;

        function updateCountdown() {
            const remaining = Math.max(0, Number(countdown.dataset.countdownTarget) - Date.now());
            const values = {
                days: Math.floor(remaining / 86400000),
                hours: Math.floor(remaining / 3600000) % 24,
                minutes: Math.floor(remaining / 60000) % 60,
                seconds: Math.floor(remaining / 1000) % 60
            };
            Object.keys(values).forEach(function(unit) {
                countdown.querySelector('[data-countdown="' + unit + '"]').textContent = String(values[unit]).padStart(2, '0');
            });
        }

        updateCountdown();
        window.setInterval(updateCountdown, 1000);
    });
</script>

<section id="events_cards" class="py-5">
    <div class="container">
        <div class="row g-4">

            <?php if (!empty($events)): ?>
                <?php foreach ($events as $event): ?>
                    <?php $event_date = strtotime($event->event_date); ?>
                    <div class="col-md-4">
                        <a href="<?= site_url('events/view/' . (int) $event->id); ?>" class="event-list-link">
                            <div class="shadow-sm mb-4">
                                <img src="<?= base_url('assets/img/events/' . $event->event_image) ?>"
                                    class="card-img-top" alt="<?= html_escape($event->event_title) ?>">
                            </div>

                            <div>
                                <div class="d-flex">
                                    <div class="date-box text-center me-3">
                                        <div class="day"><?= date('d', $event_date) ?></div>
                                        <div class="month"><?= strtoupper(date('M', $event_date)) ?></div>
                                    </div>

                                    <div>
                                        <h6 class="mb-1"><?= html_escape($event->event_title) ?></h6>
                                        <p class="mb-1 text-muted"><?= html_escape($event->event_description) ?></p>
                                        <small class="text-secondary">
                                            <i class="fa-solid fa-clock me-1 text-danger"></i> <?= html_escape($event->event_time) ?>
                                        </small>
                                        <small class="text-secondary">
                                            <i class="fa-solid fa-calendar-days me-1 text-success"></i>
                                            <?= date('d F Y', $event_date) ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p>No events available.</p>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const currentPage = window.location.pathname.split("/").pop();

        document.querySelectorAll(".nav-link").forEach(link => {
            if (link.getAttribute("href") === currentPage) {
                link.classList.add("active");
            }
        });
    });
</script>
</body>