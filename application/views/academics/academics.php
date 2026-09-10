<section class="page-hero">
    <div class="hero-overlay">
        <h1>Academics</h1>
    </div>
</section>

<section id="term_exam" class="py-4 bg-white term_exam">
    <div class="text-center">
        <h3 class="title-text"><span class="text-dark">Term</span> <span class="text-theme">Examination</span></h3>
    </div>
    <div class="py-3">
        <div class="container">
            <div class="row justify-content-center g-3">
                <div class="col-md-3 col-sm-6"><select id="termExamYear" class="form-select theme-select">
                        <option selected disabled>Select Year</option>
                        <?php foreach ($term_exam_years as $year): ?>
                            <option value="<?= html_escape($year['year']) ?>"><?= html_escape($year['year']) ?></option>
                        <?php endforeach; ?>
                    </select></div>
                <div class="col-md-3 col-sm-6"><select id="termExamTerm" class="form-select theme-select">
                        <option selected disabled>Select Term</option>
                        <?php foreach ($term_exam_terms as $term): ?>
                            <option value="<?= html_escape($term) ?>"><?= html_escape($term) ?></option>
                        <?php endforeach; ?>
                    </select></div>
                <div class="col-md-3 col-sm-6"><select id="termExamGrade" class="form-select theme-select">
                        <option selected disabled>Select Grade</option>
                        <?php foreach ($grades as $grade): ?>
                            <option value="<?= html_escape($grade['grade_label']) ?>"><?= html_escape($grade['grade_label']) ?></option>
                        <?php endforeach; ?>
                    </select></div>
            </div>
        </div>
    </div>
    <div class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h5 id="termStudentCount" class="text-center mb-4 text-theme">No of Students - 0</h5><canvas id="termBarChart" height="120"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="count-section-about">
    <div class="container text-center">
        <div class="row">
            <?php foreach ($academic_statistics as $statistic): ?>
                <div class="col-md-3">
                    <h1 class="count-number" data-target="<?= html_escape($statistic['metric_value']) ?>">0</h1>
                    <p class="fst-italic"><?= html_escape($statistic['metric_label']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="student_count py-5">
    <div class="text-center">
        <h3 class="title-text"><span class="text-dark">Student</span> <span class="text-theme">Counts</span></h3>
    </div>
    <div class="container my-5">
        <div class="row">
            <div class="col-md-6 mb-3">
                <table class="table table-hover student_tbl text-center">
                    <thead class="table-light">
                        <tr>
                            <th>Grade</th>
                            <th>Boys</th>
                            <th>Girls</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $primary_boys_total = 0;
                        $primary_girls_total = 0;
                        $primary_total = 0; ?>
                        <?php foreach ($primary_grade_counts as $grade_count): ?>
                            <?php
                            $primary_boys_total += (int) $grade_count['boys'];
                            $primary_girls_total += (int) $grade_count['girls'];
                            $primary_row_total = (int) $grade_count['boys'] + (int) $grade_count['girls'];
                            $primary_total += $primary_row_total;
                            ?>
                            <tr>
                                <td><?= html_escape($grade_count['grade_label']) ?></td>
                                <td class="number"><?= html_escape($grade_count['boys']) ?></td>
                                <td class="number"><?= html_escape($grade_count['girls']) ?></td>
                                <td class="number"><?= $primary_row_total ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td>Total</td>
                            <td class="number"><?= $primary_boys_total ?></td>
                            <td class="number"><?= $primary_girls_total ?></td>
                            <td class="number"><?= $primary_total ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-md-6 mb-3">
                <table class="table table-hover student_tbl text-center">
                    <thead class="table-light">
                        <tr>
                            <th>Grade</th>
                            <th>Boys</th>
                            <th>Girls</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $secondary_boys_total = 0;
                        $secondary_girls_total = 0;
                        $secondary_total = 0; ?>
                        <?php foreach ($secondary_grade_counts as $grade_count): ?>
                            <?php
                            $secondary_boys_total += (int) $grade_count['boys'];
                            $secondary_girls_total += (int) $grade_count['girls'];
                            $secondary_row_total = (int) $grade_count['boys'] + (int) $grade_count['girls'];
                            $secondary_total += $secondary_row_total;
                            ?>
                            <tr>
                                <td><?= html_escape($grade_count['grade_label']) ?></td>
                                <td class="number"><?= html_escape($grade_count['boys']) ?></td>
                                <td class="number"><?= html_escape($grade_count['girls']) ?></td>
                                <td class="number"><?= $secondary_row_total ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td>Total</td>
                            <td class="number"><?= $secondary_boys_total ?></td>
                            <td class="number"><?= $secondary_girls_total ?></td>
                            <td class="number"><?= $secondary_total ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<section class="ol_result">
    <div class="title-text theme-gradient-lr" style="padding: 50px 20px;">O/L Achievements</div>
    <div class="py-5">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-3"><select id="olAchievementYear" class="form-select theme-select">
                        <option selected disabled>Select Year</option>
                        <?php foreach ($ol_achievement_years as $year): ?>
                            <option value="<?= html_escape($year['year']) ?>"><?= html_escape($year['year']) ?></option>
                        <?php endforeach; ?>
                    </select></div>
            </div>
            <div class="py-5">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5 id="olSelectedYear" class="text-center text-theme">Select Year</h5>
                                    </div>
                                    <div class="col-md-6">
                                        <h5 id="olStudentCount" class="text-center text-theme">No of Students - 0</h5>
                                    </div>
                                </div>
                                <p id="olUpdatingMessage" class="text-center text-theme d-none">Updating soon</p>
                                <canvas id="olBarChart" height="120"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="text-center mb-5">
    <h3 class="title-text"><span class="text-dark">Best</span> <span class="text-theme">Performers</span></h3>
</div>
<div class="container-fluid p-0">
    <div id="perfomers" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php if ($best_performers): ?>
                <?php foreach ($best_performers as $index => $performer): ?>
                    <div class="carousel-item best-performer-slide <?= $index === 0 ? 'active' : '' ?>" data-year="<?= html_escape($performer['year']) ?>">
                        <div class="row g-0" style="height:400px">
                            <div class="col-md-6 h-100"><img src="<?= base_url($performer['image_path']) ?>" alt="<?= html_escape($performer['student_name']) ?>" class="img-fluid w-100 h-100 object-fit-cover"></div>
                            <div class="col-md-6 d-flex justify-content-center align-items-center h-100 best_bg">
                                <div class="text-center">
                                    <div class="title-text"><?= html_escape($performer['student_name']) ?></div>
                                    <div class="title-text text-theme mt-1"><?= html_escape($performer['result']) ?></div>
                                    <div class="text-theme mt-2"><?= html_escape($performer['year']) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="py-5 text-center text-theme">Updating soon</div>
            <?php endif; ?>
        </div>
        <div id="bestPerformersEmpty" class="py-5 text-center text-theme d-none">Updating soon</div>
        <button class="carousel-control-prev" type="button" data-bs-target="#perfomers" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button><button class="carousel-control-next" type="button" data-bs-target="#perfomers" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
    </div>
</div>

<section id="scholership" class="mb-5">
    <div class="title-text theme-gradient-rl" style="padding: 50px 20px;">Scholarship Achievements</div>
    <div class="py-5">
        <div class="container">
            <div class="col-md-3"><select id="scholarshipAchievementYear" class="form-select theme-select">
                    <option selected disabled>Select Year</option>
                    <?php foreach ($scholarship_achievement_years as $year): ?>
                        <option value="<?= html_escape($year['year']) ?>"><?= html_escape($year['year']) ?></option>
                    <?php endforeach; ?>
                    <?php foreach ($scholarship_best_performer_years as $year): ?>
                        <?php if (!in_array($year['year'], array_column($scholarship_achievement_years, 'year'))): ?>
                            <option value="<?= html_escape($year['year']) ?>"><?= html_escape($year['year']) ?></option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select></div>
        </div>
    </div>
    <div class="percentage-section d-flex justify-content-center align-items-center">
        <div class="text-center">
            <div id="scholarshipPercentage" class="percentage-text">0%</div>
            <div class="passed-text">Passed</div>
        </div>
    </div>

    <div id="scholarship_best_perform">
        <div class="text-center mb-5">
            <h3 class="title-text">
                <span class="text-dark">Best</span>
                <span class="text-theme" style="color: #A0153E;">Perfomers</span>
            </h3>
        </div>
        <div class="container-fluid p-0">
            <div id="scholership_perfomers" class="carousel slide">

                <div class="carousel-inner">
                    <?php if ($scholarship_best_performers): ?>
                        <?php foreach ($scholarship_best_performers as $index => $performer): ?>
                            <div class="carousel-item scholarship-best-performer-slide <?= $index === 0 ? 'active' : '' ?>" data-year="<?= html_escape($performer['year']) ?>">
                                <div class="row g-0" style="height: 400px;">
                                    <div class="col-md-6 d-flex justify-content-center align-items-center h-100 best_bg">
                                        <div class="text-center">
                                            <div class="title-text"><?= html_escape($performer['name']) ?></div>
                                            <div class="title-text text-theme mt-1">Marks: <?= html_escape($performer['marks']) ?></div>
                                            <div class="text-theme mt-2"><?= html_escape($performer['year']) ?></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 h-100">
                                        <img src="<?= base_url('assets/img/ol.jpg') ?>" alt="<?= html_escape($performer['name']) ?>" class="img-fluid w-100 h-100 object-fit-cover">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="py-5 text-center text-theme">Updating soon</div>
                    <?php endif; ?>

                </div>
                <div id="scholarshipPerformersEmpty" class="py-5 text-center text-theme d-none">Updating soon</div>

                <!-- Prev Button -->
                <button id="scholarshipPerformersPrevious" class="carousel-control-prev" type="button">

                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="40" height="40" style="transform: rotate(180deg);">
                        <path fill="#a0153e" d="M439.1 297.4C451.6 309.9 451.6 330.2 439.1 342.7L279.1 502.7C266.6 515.2 246.3 515.2 233.8 502.7C221.3 490.2 221.3 469.9 233.8 457.4L371.2 320L233.9 182.6C221.4 170.1 221.4 149.8 233.9 137.3C246.4 124.8 266.7 124.8 279.2 137.3L439.2 297.3z" />
                    </svg>
                </button>

                <!-- Next Button -->
                <button id="scholarshipPerformersNext" class="carousel-control-next" type="button">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="40" height="40">
                        <path fill="#a0153e" d="M439.1 297.4C451.6 309.9 451.6 330.2 439.1 342.7L279.1 502.7C266.6 515.2 246.3 515.2 233.8 502.7C221.3 490.2 221.3 469.9 233.8 457.4L371.2 320L233.9 182.6C221.4 170.1 221.4 149.8 233.9 137.3C246.4 124.8 266.7 124.8 279.2 137.3L439.2 297.3z" />
                    </svg>
                </button>

            </div>
        </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.count-number').forEach(function(counter) {
            const target = +counter.dataset.target;
            const start = Date.now();
            (function update() {
                const progress = Math.min((Date.now() - start) / 1000, 1);
                counter.textContent = Math.floor(target * progress);
                if (progress < 1) requestAnimationFrame(update);
            })();
        });
        const chartData = {
            labels: ['Maths', 'Science', 'English', 'Tamil', 'History', 'Religion'],
            datasets: [{
                data: [75, 68, 82, 70, 65, 75],
                backgroundColor: ['#FF6B6B', '#FFD93D', '#6BCB77', '#4D96FF', '#A66DD4', '#FF8C42']
            }]
        };
        const options = {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#eee'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        };
        const termExamResults = <?= json_encode($term_exam_results) ?>;
        const termChart = new Chart(document.getElementById('termBarChart'), {
            type: 'bar',
            data: {
                labels: [],
                datasets: [{
                    data: [],
                    backgroundColor: chartData.datasets[0].backgroundColor
                }]
            },
            options: options
        });

        const updateTermChart = () => {
            const year = document.getElementById('termExamYear').value;
            const term = document.getElementById('termExamTerm').value;
            const grade = document.getElementById('termExamGrade').value;
            const selectedResults = termExamResults.filter((result) =>
                String(result.year) === year && result.term === term && result.grade === grade
            );

            termChart.data.labels = selectedResults.map((result) => result.subject_name);
            termChart.data.datasets[0].data = selectedResults.map((result) => result.subject_score);
            document.getElementById('termStudentCount').textContent = 'No of Students - ' +
                (selectedResults.length ? selectedResults[0].student_count : 0);
            termChart.update();
        };

        ['termExamYear', 'termExamTerm', 'termExamGrade'].forEach((id) => {
            document.getElementById(id).addEventListener('change', updateTermChart);
        });

        if (termExamResults.length) {
            document.getElementById('termExamYear').value = termExamResults[0].year;
            document.getElementById('termExamTerm').value = termExamResults[0].term;
            document.getElementById('termExamGrade').value = termExamResults[0].grade;
            updateTermChart();
        }

        const olAchievementResults = <?= json_encode($ol_achievement_results) ?>;
        const olChart = new Chart(document.getElementById('olBarChart'), {
            type: 'bar',
            data: {
                labels: [],
                datasets: [{
                    data: [],
                    backgroundColor: chartData.datasets[0].backgroundColor
                }]
            },
            options: options
        });

        const bestPerformerSlides = Array.from(document.querySelectorAll('.best-performer-slide'));
        const updateBestPerformers = (year) => {
            const selectedSlides = bestPerformerSlides.filter((slide) => slide.dataset.year === year);
            const hasPerformers = selectedSlides.length > 0;

            bestPerformerSlides.forEach((slide) => {
                slide.classList.toggle('d-none', slide.dataset.year !== year);
                slide.classList.remove('active');
            });
            if (hasPerformers) {
                selectedSlides[0].classList.add('active');
            }
            document.getElementById('bestPerformersEmpty').classList.toggle('d-none', hasPerformers);
            document.querySelectorAll('#perfomers .carousel-control-prev, #perfomers .carousel-control-next').forEach((control) => {
                control.classList.toggle('d-none', selectedSlides.length < 2);
            });
        };

        const updateOlChart = () => {
            const year = document.getElementById('olAchievementYear').value;
            const selectedResults = olAchievementResults.filter((result) => String(result.year) === year);
            const hasResults = selectedResults.length > 0;

            olChart.data.labels = selectedResults.map((result) => result.subject_name);
            olChart.data.datasets[0].data = selectedResults.map((result) => result.subject_score);
            document.getElementById('olSelectedYear').textContent = year || 'Select Year';
            document.getElementById('olStudentCount').textContent = 'No of Students - ' +
                (hasResults ? selectedResults[0].student_count : 0);
            document.getElementById('olUpdatingMessage').classList.toggle('d-none', hasResults);
            document.getElementById('olBarChart').classList.toggle('d-none', !hasResults);
            olChart.update();
        };

        document.getElementById('olAchievementYear').addEventListener('change', () => {
            updateOlChart();
            updateBestPerformers(document.getElementById('olAchievementYear').value);
        });

        if (olAchievementResults.length) {
            document.getElementById('olAchievementYear').value = olAchievementResults[0].year;
            updateOlChart();
            updateBestPerformers(document.getElementById('olAchievementYear').value);
        }

        const scholarshipAchievements = <?= json_encode($scholarship_achievements) ?>;
        let scholarshipSlideIndex = 0;
        const showScholarshipSlide = (index) => {
            const slides = Array.from(document.querySelectorAll('.scholarship-best-performer-slide:not(.d-none)'));
            if (!slides.length) return;

            scholarshipSlideIndex = (index + slides.length) % slides.length;
            slides.forEach((slide) => slide.classList.remove('active'));
            slides[scholarshipSlideIndex].classList.add('active');
        };

        const updateScholarshipPercentage = () => {
            const year = document.getElementById('scholarshipAchievementYear').value;
            const selectedResult = scholarshipAchievements.find((result) => String(result.year) === year);
            const performerSlides = Array.from(document.querySelectorAll('.scholarship-best-performer-slide'));
            const selectedSlides = performerSlides.filter((slide) => slide.dataset.year === year);
            scholarshipSlideIndex = 0;
            document.getElementById('scholarshipPercentage').textContent =
                (selectedResult ? selectedResult.passed_percentage : 0) + '%';
            performerSlides.forEach((slide) => {
                slide.classList.toggle('d-none', slide.dataset.year !== year);
                slide.classList.remove('active');
            });
            if (selectedSlides.length) {
                selectedSlides[0].classList.add('active');
            }
            document.getElementById('scholarshipPerformersEmpty').classList.toggle('d-none', selectedSlides.length > 0);
            document.querySelectorAll('#scholership_perfomers .carousel-control-prev, #scholership_perfomers .carousel-control-next').forEach((control) => {
                control.classList.toggle('d-none', selectedSlides.length < 2);
            });
        };

        document.getElementById('scholarshipPerformersPrevious').addEventListener('click', () => {
            showScholarshipSlide(scholarshipSlideIndex - 1);
        });
        document.getElementById('scholarshipPerformersNext').addEventListener('click', () => {
            showScholarshipSlide(scholarshipSlideIndex + 1);
        });

        document.getElementById('scholarshipAchievementYear').addEventListener('change', updateScholarshipPercentage);

        if (scholarshipAchievements.length) {
            document.getElementById('scholarshipAchievementYear').value = scholarshipAchievements[0].year;
            updateScholarshipPercentage();
        }
    });
</script>