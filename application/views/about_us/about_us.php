<section class="page-hero">
    <div class="hero-overlay">
        <h1>About Us</h1>
    </div>
</section>

<section class="about-intro py-5 bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-5 text-center mb-4 mb-md-0">
                <img src="<?= base_url($about['logo_image']) ?>" alt="School Logo" class="about-logo mb-3">
                <h4 class="about-tagline"><span class="theme-color"><?= html_escape($about['tagline_first']) ?></span> <?= html_escape($about['tagline_second']) ?></h4>
            </div>
            <div class="col-md-7">
                <h3 class="welcome-title mb-3 text-center title-text"><span class="welcome-text">Welcome to</span> <span class="theme-text"><?= html_escape($about['school_name']) ?></span></h3>
                <?php foreach ($intro_paragraphs as $paragraph): ?>
                    <p class="text-justify"><?= html_escape($paragraph) ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="vision-mission-section">
    <div class="overlay">
        <div class="container">
            <div class="row justify-content-center gx-5">
                <div class="col-md-5">
                    <div class="vm-box">
                        <h3>Our Vision</h3>
                        <p><?= html_escape($vision) ?></p>
                    </div>
                </div>
                <div class="col-md-2"></div>
                <div class="col-md-5">
                    <div class="vm-box">
                        <h3>Our Mission</h3>
                        <p><?= html_escape($mission) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="history-section py-5 bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-4 d-flex flex-column justify-content-center">
                <h3 class="history-title"><span class="text-dark">Our</span> <span class="text-theme">History</span></h3>
            </div>
            <div class="col-md-8">
                <?php foreach ($history as $paragraph): ?><p class="history-text"><?= html_escape($paragraph) ?></p><?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="count-section-about">
    <div class="container text-center">
        <div class="row justify-content-center g-4">
            <div class="col-md-4">
                <h1 class="count-number" data-target="<?= (int) $counts->students ?>">0</h1>
                <p class="fst-italic">Students</p>
            </div>
            <div class="col-md-4">
                <h1 class="count-number" data-target="<?= (int) $counts->teachers ?>">0</h1>
                <p class="fst-italic">Teachers</p>
            </div>
            <div class="col-md-4">
                <h1 class="count-number" data-target="<?= (int) $counts->grades ?>">0</h1>
                <p class="fst-italic">Grades</p>
            </div>
        </div>
    </div>
</section>

<section class="our-principals py-5">
    <div class="text-center title-text mb-4">
        <h3 class="history-title d-inline-block position-relative"><span class="text-dark">Our</span> <span class="text-theme">Principals</span><span class="title-underline"></span></h3>
    </div>
    <div class="container position-relative">
        <button class="slider-arrow prev" type="button" aria-label="Previous principals">&#10094;</button>
        <button class="slider-arrow next" type="button" aria-label="Next principals">&#10095;</button>
        <div class="slider-wrapper">
            <div class="row flex-nowrap principal-row g-4">
                <?php foreach ($principals as $principal): ?>
                    <div class="col-md-3">
                        <div class="principal-box text-center">
                            <img src="<?= base_url($principal['image_path']) ?>" class="img-fluid principal-photo" alt="<?= html_escape($principal['full_name']) ?>">
                            <div class="principal-name-box">
                                <div class="principal-name"><?= html_escape($principal['full_name']) ?></div>
                                <div class="principal-year"><?= html_escape($principal['service_period']) ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.count-number').forEach(function(counter) {
            const target = Number(counter.dataset.target);
            const start = Date.now();
            const duration = 1200;

            function update() {
                const progress = Math.min((Date.now() - start) / duration, 1);
                counter.textContent = Math.floor(progress * target);
                if (progress < 1) requestAnimationFrame(update);
            }
            requestAnimationFrame(update);
        });

        const row = document.querySelector('.principal-row');
        const cards = row ? row.children : [];
        const previous = document.querySelector('.slider-arrow.prev');
        const next = document.querySelector('.slider-arrow.next');
        let index = 0;

        function updateSlider() {
            const visible = window.innerWidth < 768 ? 1 : 4;
            const max = Math.max(0, cards.length - visible);
            index = Math.min(index, max);
            if (cards.length) row.style.transform = 'translateX(-' + (index * (cards[0].offsetWidth + 24)) + 'px)';
            previous.disabled = index === 0;
            next.disabled = index >= max;
        }
        previous.addEventListener('click', function() {
            index--;
            updateSlider();
        });
        next.addEventListener('click', function() {
            index++;
            updateSlider();
        });
        window.addEventListener('resize', updateSlider);
        updateSlider();
    });
</script>
