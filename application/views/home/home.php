<section class="red-section">
    <div id="bgCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <img src="<?= base_url('assets/img/event1.jpg') ?>" class="d-block w-100" alt="Slide 1">
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item">
                <img src="<?= base_url('assets/img/event1.jpg') ?>" class="d-block w-100" alt="Slide 2">
            </div>
            <!-- Slide 3 -->
            <div class="carousel-item">
                <img src="<?= base_url('assets/img/event1.jpg') ?>" class="d-block w-100" alt="Slide 3">
            </div>
        </div>
    </div>

    <!-- Overlay content -->
    <div class="overlay">
        <div class="container text-center">
            <h2>Welcome to Where Knowledge Meets Inspiration!</h2>
            <p>Unlocking Potential, Igniting Minds, Shaping Futures.</p>
            <a href="#" class="btn btn-contact mt-3">Contact Us</a>
        </div>
    </div>
</section>

<section class="white-section">
    <div class="container">
        <div class="row align-items-center">

            <!-- Left column: Image -->
            <div class="col-md-6 text-center">
                <img src="<?= base_url('assets/img/about.jpg') ?>" alt="About Image" class="about-img img-fluid">
            </div>

            <!-- Right column: Text -->
            <div class="col-md-6 text-md-start text-center mt-3 px-5">
                <h2 class="events-title">
                    Welcome to <span style="color:#000;">MLBGTMS</span>
                </h2>

                <p class="my-4">
                    We are dedicated to creating a learning environment where every student feels supported, encouraged, and inspired to achieve their best. Our school focuses on academic excellence, character development, and providing opportunities that help students grow into confident, responsible individuals.
                </p>
                <a href="#" class="btn btn-learn mt-3">Learn More</a>
            </div>

        </div>
    </div>
</section>

<section class="vision-section">
    <div class="container text-center">
        <h2 class="vision-title">Vision</h2>
        <p class="vision-slogan">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
        </p>
    </div>
</section>

<section class="principal-section">
    <div class="container">
        <div class="row align-items-center"> <!-- this makes both cols vertically middle -->

            <!-- Left column: Title, Note, Signature -->
            <div class="col-md-6 d-flex flex-column justify-content-center">
                <h2 class="events-title">
                    <span class="highlight">Principal’s</span> Greetings
                </h2>

                <p class="principal-note text-justify-custom my-4">
                    It is with great pleasure that I welcome you to our school website. Our institution is committed to nurturing young minds through quality education, discipline, and holistic development. We believe every child has unique potential, and our dedicated team of teachers strives to create an environment where students feel inspired to learn, grow, and achieve excellence.
                </p>

                <!-- Signature -->
                <img src="<?= base_url('assets/img/signature.png') ?>" alt="Principal Signature" class="principal-signature">
            </div>

            <!-- Right column: Principal Image -->
            <div class="col-md-6 text-center">
                <img src="<?= base_url('assets/img/principal.jpg') ?>" alt="Principal" class="principal-img img-fluid">
            </div>

        </div>
    </div>
</section>

<section class="mission-section">
    <div class="container text-center">
        <h2 class="vision-title">Mission</h2>
        <p class="vision-slogan">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
        </p>
    </div>
</section>

<section class="teachers-section">
    <div class="container text-center">
        <!-- Section Title -->
        <h2 class="events-title">
            <span class="highlight">Our</span> Teachers
        </h2>
        <p class="teachers-subtitle">
            Meet the dedicated educators who inspire and guide our students every day.
        </p>

        <!-- Teachers Grid -->
        <div class="row">
            <?php foreach ($teachers as $teacher): ?>

                <div class="col-md-4 col-sm-6 mb-3">

                    <div class="teacher-card position-relative">

                        <img
                            src="<?= base_url($teacher->image); ?>"
                            alt="<?= htmlspecialchars($teacher->firstname . ' ' . $teacher->lastname); ?>"
                            class="teacher-img img-fluid">

                        <div class="teacher-overlay">
                            <a href="<?= base_url('teachers/view/' . $teacher->id); ?>"
                                class="text-decoration-none text-white">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                        </div>

                    </div>

                    <div class="mt-2">
                        <div class="teacher-name text-uppercase">
                            <?= htmlspecialchars(
                                $teacher->title . ' ' .
                                    strtoupper(substr($teacher->lastname, 0, 1)) . '.' .
                                    $teacher->firstname
                            ); ?>
                        </div>

                        <div class="teacher-subject">
                            <?= htmlspecialchars($teacher->subject); ?>
                        </div>
                    </div>

                </div>

            <?php endforeach; ?>
        </div>

        <!-- View All Button -->
        <div class="mt-4">
            <a href="teachers.html" class="btn btn-view-all">View All</a>
        </div>

    </div>
</section>

<section class="count-section">
    <div class="container text-center">

        <div class="row">

            <div class="col-md-4">

                <h1
                    class="count-number"
                    data-target="<?= (int)$counts->students; ?>">
                    0
                </h1>

                <p class="fst-italic">Students</p>

            </div>


            <div class="col-md-4">

                <h1
                    class="count-number"
                    data-target="<?= (int)$counts->teachers; ?>">
                    0
                </h1>

                <p class="fst-italic">Teachers</p>

            </div>


            <div class="col-md-4">

                <h1
                    class="count-number"
                    data-target="<?= (int)$counts->grades; ?>">
                    0
                </h1>

                <p class="fst-italic">Programs</p>

            </div>

        </div>

    </div>
</section>

<section class="recent-events-section">
    <div class="container text-center">
        <!-- Section Title -->
        <h2 class="events-title">
            <span class="highlight">Recent</span> Events
        </h2>
        <p class="events-subtitle">
            Stay updated with the latest happenings and memorable moments from our school.
        </p>

        <!-- Events Grid -->
        <div class="row mt-5">
            <!-- Event 1 -->
            <div class="col-md-4 mb-4">
                <div class="event-card">
                    <img src="<?= base_url('assets/img/event1.jpg') ?>" alt="Event 1" class="event-img img-fluid">
                    <div class="event-body">
                        <h5 class="event-date">Nov 25, 2025</h5>
                        <h4 class="event-title">Science Fair</h4>
                        <p class="event-desc">
                            Our students showcased innovative projects and experiments at the annual science fair.
                        </p>
                        <div class="mt-4 text-end">
                            <a href="events.html" class="btn btn-see-more">See More</a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Event 1 -->
            <div class="col-md-4 mb-4">
                <div class="event-card">
                    <img src="<?= base_url('assets/img/event1.jpg') ?>" alt="Event 1" class="event-img img-fluid">
                    <div class="event-body">
                        <h5 class="event-date">Nov 25, 2025</h5>
                        <h4 class="event-title">Science Fair</h4>
                        <p class="event-desc">
                            Our students showcased innovative projects and experiments at the annual science fair.
                        </p>
                        <div class="mt-4 text-end">
                            <a href="events.html" class="btn btn-see-more">See More</a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Event 1 -->
            <div class="col-md-4 mb-4">
                <div class="event-card">
                    <img src="<?= base_url('assets/img/event1.jpg') ?>" alt="Event 1" class="event-img img-fluid">
                    <div class="event-body">
                        <h5 class="event-date">Nov 25, 2025</h5>
                        <h4 class="event-title">Science Fair</h4>
                        <p class="event-desc">
                            Our students showcased innovative projects and experiments at the annual science fair.
                        </p>
                        <div class="mt-4 text-end">
                            <a href="events.html" class="btn btn-see-more">See More</a>
                        </div>
                    </div>

                </div>
            </div>



        </div>

        <!-- View All Button -->
        <div class="mt-4">
            <a href="events.html" class="btn btn-view-all">View All Events</a>
        </div>
    </div>
</section>

<section class="contact-section">
    <div class="">
        <div class="contact-box">
            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6 contact-text">
                    <h3>Join us and stay tuned!</h3>
                    <p>
                        We’d love to hear from you! Whether you have questions, feedback, or need assistance,
                        feel free to reach out to us.
                    </p>
                </div>

                <!-- Right Column -->
                <div class="col-md-6 contact-text">
                    <form class="contact-form">
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <input type="text" class="form-control contact-input" placeholder="Your Name">
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control contact-input" placeholder="Your Email">
                            </div>
                        </div>
                        <div class="mb-4">
                            <textarea class="form-control contact-input" rows="5" placeholder="Type your message here"></textarea>
                        </div>
                        <div class="text-start">
                            <button type="submit" class="btn btn-send">Send Message</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>