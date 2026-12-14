<?php
include __DIR__ . '/navbar.php';

/*
|--------------------------------------------------------------------------
| GS KIGEME-A SCHOOL ACTIVITIES
| Replace sample activities and image paths with real school information.
| Store activity photos inside: images/activities/
|--------------------------------------------------------------------------
*/

$slides = [
    ['image' => 'images/activities/sports.jpg'],
    ['image' => 'images/activities/science.jpg'],
    ['image' => 'images/activities/culture.jpg'],
];

$activities = [
    [
        'title' => 'Sports and Games',
        'category' => 'Sports',
        'date' => 'School Sports',
        'description' => 'Students develop teamwork, discipline and confidence through sports and physical activities.',
        'image' => 'images/activities/sports.jpg',
        'icon' => 'bi-trophy-fill',
        'featured' => true
    ],
    [
        'title' => 'Science and Innovation',
        'category' => 'Academic',
        'date' => 'Academic Activities',
        'description' => 'Learners explore science, technology and creative ideas through practical learning.',
        'image' => 'images/activities/science.jpg',
        'icon' => 'bi-lightbulb-fill',
        'featured' => false
    ],
    [
        'title' => 'Music, Dance and Drama',
        'category' => 'Arts & Culture',
        'date' => 'Cultural Activities',
        'description' => 'Students express their talents, creativity and cultural identity through performance.',
        'image' => 'images/activities/culture.jpg',
        'icon' => 'bi-music-note-beamed',
        'featured' => false
    ],
    [
        'title' => 'Debate and Public Speaking',
        'category' => 'Academic',
        'date' => 'Student Development',
        'description' => 'Learners build communication skills, confidence, critical thinking and leadership.',
        'image' => 'images/activities/debate.jpg',
        'icon' => 'bi-mic-fill',
        'featured' => false
    ],
    [
        'title' => 'Environmental Protection',
        'category' => 'Community',
        'date' => 'Community Activities',
        'description' => 'Students learn responsibility by taking part in environmental care and school cleanliness.',
        'image' => 'images/activities/environment.jpg',
        'icon' => 'bi-tree-fill',
        'featured' => false
    ],
    [
        'title' => 'Christian and Spiritual Activities',
        'category' => 'Spiritual',
        'date' => 'Spiritual Development',
        'description' => 'Students are encouraged to develop good values, respect, compassion and responsibility.',
        'image' => 'images/activities/spiritual.jpg',
        'icon' => 'bi-heart-fill',
        'featured' => false
    ],
];

function activityEscape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$totalActivities = count($activities);
$categories = array_unique(array_column($activities, 'category'));

?>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* ==========================================
   GS KIGEME-A ACTIVITIES PAGE
========================================== */

:root {
    --activity-primary: #104B32;
    --activity-green: #176B46;
    --activity-emerald: #21885B;
    --activity-gold: #F2C45B;
    --activity-light: #F5F8F5;
    --activity-dark: #173B2B;
    --activity-text: #647168;
}

.activities-page {
    font-family: 'Inter', 'Segoe UI', sans-serif;
    color: var(--activity-dark);
    background: var(--activity-light);
    overflow: hidden;
}

/* HERO PHOTO SLIDER */
.activities-hero {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    min-height: 440px;
    padding: 100px 20px;
    display: flex;
    align-items: center;
    text-align: center;
    color: white;
    background: var(--activity-primary);
}

.hero-slider {
    position: absolute;
    inset: 0;
    z-index: 0;
    overflow: hidden;
    background: var(--activity-primary);
}

.hero-slide {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0;
    transform: scale(1.04);
    transition: opacity 1.2s ease-in-out, transform 6s ease;
}

.hero-slide.active {
    opacity: 1;
    transform: scale(1);
}

.activities-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background:
        radial-gradient(circle at 80% 20%, rgba(242,196,91,.16), transparent 35%),
        linear-gradient(115deg, rgba(10,48,32,.88), rgba(23,107,70,.67));
}

.activities-hero::after {
    content: "";
    height: 7px;
    background: var(--activity-gold);
    position: absolute;
    z-index: 3;
    bottom: 0;
    left: 0;
    width: 100%;
}

.activities-hero-content {
    position: relative;
    z-index: 2;
    max-width: 850px;
    margin: auto;
}

.activities-tag {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 10px 19px;
    color: var(--activity-gold);
    border: 1px solid rgba(242,196,91,.65);
    border-radius: 30px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 22px;
}

.activities-hero h1 {
    font-size: clamp(38px, 6vw, 65px);
    line-height: 1.13;
    font-weight: 850;
    margin-bottom: 20px;
}

.activities-hero h1 span {
    color: var(--activity-gold);
}

.activities-hero p {
    max-width: 700px;
    margin: auto;
    color: rgba(255,255,255,.92);
    font-size: 17px;
    line-height: 1.8;
}

/* INTRODUCTION */
.activities-intro { padding: 85px 0 55px; }

.section-heading {
    max-width: 730px;
    margin: 0 auto 45px;
    text-align: center;
}

.section-heading .eyebrow {
    color: var(--activity-emerald);
    text-transform: uppercase;
    font-size: 12px;
    font-weight: 850;
    letter-spacing: 2px;
}

.section-heading h2 {
    margin: 12px 0;
    color: var(--activity-primary);
    font-size: clamp(29px, 4vw, 43px);
    font-weight: 850;
}

.section-heading p {
    color: var(--activity-text);
    line-height: 1.8;
    margin: 0;
}

/* HIGHLIGHTS */
.activity-highlights { margin-top: -5px; }

.highlight-card {
    display: flex;
    align-items: center;
    gap: 16px;
    height: 100%;
    padding: 23px 20px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(16,75,50,.06);
    border-bottom: 3px solid var(--activity-gold);
    transition: .3s ease;
}

.highlight-card:hover { transform: translateY(-6px); }

.highlight-icon {
    flex-shrink: 0;
    width: 55px;
    height: 55px;
    display: grid;
    place-items: center;
    border-radius: 15px;
    color: var(--activity-green);
    background: #EAF4ED;
    font-size: 25px;
}

.highlight-card h4 {
    color: var(--activity-primary);
    font-size: 16px;
    font-weight: 800;
    margin: 0 0 5px;
}

.highlight-card p {
    color: var(--activity-text);
    font-size: 13px;
    margin: 0;
}

/* FEATURED ACTIVITY */
.featured-section { padding: 80px 0 30px; }

.featured-box {
    position: relative;
    display: grid;
    grid-template-columns: 1fr 1fr;
    min-height: 350px;
    overflow: hidden;
    border-radius: 22px;
    background: var(--activity-primary);
    box-shadow: 0 15px 40px rgba(16,75,50,.13);
}

.featured-image {
    position: relative;
    min-height: 350px;
    background: linear-gradient(135deg, #176B46, #104B32);
}

.featured-image img {
    width: 100%;
    height: 100%;
    min-height: 350px;
    object-fit: cover;
}

.featured-content {
    padding: 55px 45px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    color: white;
}

.featured-label {
    color: var(--activity-gold);
    font-size: 12px;
    font-weight: 850;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.featured-content h3 {
    font-size: clamp(25px, 3vw, 36px);
    font-weight: 850;
    margin: 15px 0;
}

.featured-content p {
    color: rgba(255,255,255,.8);
    line-height: 1.8;
}

.featured-content .featured-icon {
    color: var(--activity-gold);
    font-size: 32px;
    margin-bottom: 8px;
}

/* ACTIVITY DIRECTORY */
.activities-directory { padding: 85px 0; }

.activity-tools {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 18px;
    margin-bottom: 35px;
}

.activity-search {
    position: relative;
    width: min(100%, 390px);
}

.activity-search i {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--activity-green);
}

.activity-search input {
    width: 100%;
    padding: 14px 16px 14px 45px;
    background: white;
    border: 1px solid #DCE8DF;
    border-radius: 10px;
    outline: none;
    transition: .3s;
}

.activity-search input:focus {
    border-color: var(--activity-emerald);
    box-shadow: 0 0 0 4px rgba(33,136,91,.1);
}

.activity-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
}

.activity-filter {
    border: 1px solid #DCE8DF;
    background: white;
    color: var(--activity-primary);
    border-radius: 9px;
    padding: 11px 15px;
    font-size: 12px;
    font-weight: 800;
    transition: .3s;
}

.activity-filter:hover,
.activity-filter.active {
    color: white;
    background: var(--activity-primary);
    border-color: var(--activity-primary);
}

/* ACTIVITY CARDS */
.activity-card {
    height: 100%;
    overflow: hidden;
    background: white;
    border: 1px solid #E7EEE8;
    border-radius: 17px;
    box-shadow: 0 7px 25px rgba(16,75,50,.05);
    transition: .35s ease;
}

.activity-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 18px 38px rgba(16,75,50,.13);
}

.activity-card-image {
    position: relative;
    height: 225px;
    overflow: hidden;
    background: linear-gradient(135deg, #104B32, #21885B);
}

.activity-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .5s ease;
}

.activity-card:hover .activity-card-image img { transform: scale(1.07); }

.activity-image-icon {
    position: absolute;
    top: 15px;
    right: 15px;
    width: 45px;
    height: 45px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    color: var(--activity-primary);
    background: var(--activity-gold);
    font-size: 21px;
}

.activity-category {
    position: absolute;
    bottom: 14px;
    left: 14px;
    padding: 7px 12px;
    border-radius: 30px;
    background: var(--activity-gold);
    color: var(--activity-primary);
    font-size: 11px;
    font-weight: 850;
}

.activity-card-body { padding: 23px; }

.activity-card-body h3 {
    color: var(--activity-primary);
    font-size: 19px;
    font-weight: 850;
    margin-bottom: 11px;
}

.activity-date {
    color: var(--activity-emerald);
    font-size: 12px;
    font-weight: 750;
    margin-bottom: 13px;
}

.activity-card-body p {
    color: var(--activity-text);
    font-size: 14px;
    line-height: 1.8;
    min-height: 75px;
}

.activity-details-btn {
    display: inline-flex;
    gap: 8px;
    align-items: center;
    padding: 0;
    border: none;
    background: transparent;
    color: var(--activity-green);
    font-size: 13px;
    font-weight: 850;
}

.activity-details-btn:hover { color: #B68A23; }

.activity-empty {
    display: none;
    padding: 50px 15px;
    text-align: center;
    background: white;
    border-radius: 15px;
    color: var(--activity-text);
}

/* BENEFITS */
.benefits-section { padding: 85px 0; background: white; }

.benefit-card {
    height: 100%;
    padding: 30px 25px;
    border-radius: 16px;
    border: 1px solid #E6EEE8;
    background: var(--activity-light);
    transition: .3s;
}

.benefit-card:hover {
    transform: translateY(-6px);
    border-color: var(--activity-gold);
}

.benefit-card i {
    font-size: 32px;
    color: var(--activity-emerald);
}

.benefit-card h4 {
    margin: 17px 0 10px;
    font-size: 18px;
    font-weight: 850;
    color: var(--activity-primary);
}

.benefit-card p {
    margin: 0;
    color: var(--activity-text);
    font-size: 14px;
    line-height: 1.8;
}

/* CALL TO ACTION */
.activities-cta {
    padding: 70px 20px;
    text-align: center;
    color: white;
    background: linear-gradient(110deg, #103D2B, #176B46);
}

.activities-cta h2 {
    font-size: clamp(27px, 4vw, 40px);
    font-weight: 850;
    margin-bottom: 15px;
}

.activities-cta p {
    max-width: 650px;
    margin: 0 auto 25px;
    color: rgba(255,255,255,.82);
    line-height: 1.8;
}

.activities-cta a {
    display: inline-block;
    padding: 14px 25px;
    color: var(--activity-primary);
    background: var(--activity-gold);
    text-decoration: none;
    border-radius: 9px;
    font-weight: 850;
    transition: .3s;
}

.activities-cta a:hover {
    background: white;
    transform: translateY(-3px);
}

/* MODAL */
.activity-modal .modal-content {
    overflow: hidden;
    border: none;
    border-radius: 16px;
}

.activity-modal .modal-header {
    color: white;
    background: var(--activity-primary);
    border: none;
}

.activity-modal .modal-title { font-weight: 850; }
.activity-modal .btn-close { filter: brightness(0) invert(1); }
.activity-modal .modal-body { padding: 28px; color: var(--activity-text); line-height: 1.8; }
.activity-modal h4 { color: var(--activity-primary); font-weight: 850; }

/* RESPONSIVE */
@media (max-width: 768px) {
    .activities-hero { min-height: 390px; padding: 75px 18px; }

    .activities-hero::before {
        background:
            radial-gradient(circle at 80% 20%, rgba(242,196,91,.12), transparent 35%),
            linear-gradient(110deg, rgba(10,48,32,.9), rgba(23,107,70,.72));
    }

    .activities-intro,
    .activities-directory,
    .benefits-section { padding: 65px 0; }

    .featured-box { grid-template-columns: 1fr; }

    .featured-image,
    .featured-image img { min-height: 240px; height: 240px; }

    .featured-content { padding: 32px 25px; }
    .activity-tools { align-items: stretch; }
    .activity-search { width: 100%; }
    .activity-filters { justify-content: center; }
    .activity-filter { flex: 1 1 auto; }
}

@media (max-width: 480px) {
    .activities-hero p { font-size: 15px; }
    .activity-card-body { padding: 19px; }
}

@media (prefers-reduced-motion: reduce) {
    .hero-slide,
    .activity-card,
    .activity-card-image img,
    .highlight-card,
    .benefit-card,
    .activities-cta a {
        transition-duration: .01ms !important;
    }
}
</style>

<main class="activities-page">

    <!-- HERO SECTION WITH AUTOMATIC PHOTO SLIDER -->
    <section class="activities-hero">
        <div class="hero-slider" aria-hidden="true">
            <?php foreach ($slides as $index => $slide): ?>
                <div
                    class="hero-slide <?= $index === 0 ? 'active' : '' ?>"
                    style="background-image: url('<?= activityEscape($slide['image']) ?>')"
                ></div>
            <?php endforeach; ?>
        </div>

        <div class="container">
            <div class="activities-hero-content">
                <span class="activities-tag">
                    <i class="bi bi-stars"></i>
                    LIFE BEYOND THE CLASSROOM
                </span>

                <h1>
                    Discover Our <span>School Activities</span>
                </h1>

                <p>
                    Learning is more than what happens in the classroom.
                    At GS KIGEME-A, activities give students opportunities
                    to discover talents, develop skills, build friendships
                    and become responsible leaders.
                </p>
            </div>
        </div>
    </section>

    <!-- INTRODUCTION -->
    <section class="activities-intro">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Explore. Participate. Grow.</span>
                <h2>Making Every School Experience Count</h2>
                <p>
                    We believe that education should develop the whole person.
                    Our activities encourage students to learn, create,
                    collaborate and contribute positively to society.
                </p>
            </div>

            <div class="row g-4 activity-highlights">
                <div class="col-sm-6 col-lg-3">
                    <div class="highlight-card">
                        <div class="highlight-icon"><i class="bi bi-trophy"></i></div>
                        <div><h4>Discover Talents</h4><p>Explore personal interests and abilities.</p></div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="highlight-card">
                        <div class="highlight-icon"><i class="bi bi-people"></i></div>
                        <div><h4>Build Teamwork</h4><p>Learn cooperation and respect for others.</p></div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="highlight-card">
                        <div class="highlight-icon"><i class="bi bi-lightbulb"></i></div>
                        <div><h4>Think Creatively</h4><p>Develop ideas and solve real problems.</p></div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="highlight-card">
                        <div class="highlight-icon"><i class="bi bi-person-check"></i></div>
                        <div><h4>Become Leaders</h4><p>Grow confidence and responsibility.</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURED ACTIVITY -->
    <section class="featured-section">
        <div class="container">
            <div class="featured-box">
                <div class="featured-image">
                    <img
                        src="images/activities/sports.jpg"
                        alt="Students participating in sports"
                        loading="lazy"
                        onerror="this.style.display='none'"
                    >
                </div>
                <div class="featured-content">
                    <span class="featured-label">Featured Activity</span>
                    <i class="bi bi-trophy-fill featured-icon"></i>
                    <h3>Developing Talents Through Sports</h3>
                    <p>
                        Sports and games help students develop discipline,
                        teamwork, confidence and a healthy lifestyle.
                        They also create opportunities to discover and
                        develop individual talents.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ACTIVITIES DIRECTORY -->
    <section class="activities-directory" id="activities-list">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Life at GS KIGEME-A</span>
                <h2>Explore Our Activities</h2>
                <p>
                    Discover different areas where students can participate,
                    develop their abilities and make meaningful contributions.
                </p>
            </div>

            <div class="activity-tools">
                <div class="activity-search">
                    <i class="bi bi-search"></i>
                    <input
                        type="search"
                        id="activitySearch"
                        placeholder="Search activities..."
                        aria-label="Search activities"
                    >
                </div>

                <div class="activity-filters">
                    <button type="button" class="activity-filter active" data-filter="all">All Activities</button>
                    <?php foreach ($categories as $category): ?>
                        <button
                            type="button"
                            class="activity-filter"
                            data-filter="<?= activityEscape($category) ?>"
                        ><?= activityEscape($category) ?></button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="row g-4" id="activityGrid">
                <?php foreach ($activities as $activity): ?>
                    <div
                        class="col-sm-6 col-lg-4 activity-item"
                        data-category="<?= activityEscape($activity['category']) ?>"
                        data-search="<?= activityEscape(strtolower($activity['title'] . ' ' . $activity['description'] . ' ' . $activity['category'])) ?>"
                    >
                        <article class="activity-card">
                            <div class="activity-card-image">
                                <img
                                    src="<?= activityEscape($activity['image']) ?>"
                                    alt="<?= activityEscape($activity['title']) ?>"
                                    loading="lazy"
                                    onerror="this.style.display='none'"
                                >
                                <div class="activity-image-icon">
                                    <i class="bi <?= activityEscape($activity['icon']) ?>"></i>
                                </div>
                                <span class="activity-category"><?= activityEscape($activity['category']) ?></span>
                            </div>

                            <div class="activity-card-body">
                                <div class="activity-date">
                                    <i class="bi bi-calendar-event me-1"></i>
                                    <?= activityEscape($activity['date']) ?>
                                </div>
                                <h3><?= activityEscape($activity['title']) ?></h3>
                                <p><?= activityEscape($activity['description']) ?></p>
                                <button
                                    type="button"
                                    class="activity-details-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#activityModal"
                                    data-title="<?= activityEscape($activity['title']) ?>"
                                    data-category="<?= activityEscape($activity['category']) ?>"
                                    data-description="<?= activityEscape($activity['description']) ?>"
                                >
                                    Discover More <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="activity-empty" id="activityEmpty" role="status" aria-live="polite">
                <i class="bi bi-search fs-1"></i>
                <h4 class="mt-3">No activities found</h4>
                <p>Try searching for another activity or category.</p>
            </div>
        </div>
    </section>

    <!-- BENEFITS -->
    <section class="benefits-section">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Growing Together</span>
                <h2>Why Activities Matter</h2>
                <p>
                    Every activity is an opportunity to develop skills
                    that support learning, personal growth and future success.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="benefit-card">
                        <i class="bi bi-person-arms-up"></i>
                        <h4>Personal Development</h4>
                        <p>Students gain confidence, discipline, independence and self-awareness.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="benefit-card">
                        <i class="bi bi-people-fill"></i>
                        <h4>Social Skills</h4>
                        <p>Activities encourage friendship, teamwork, communication and mutual respect.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="benefit-card">
                        <i class="bi bi-mortarboard-fill"></i>
                        <h4>Practical Learning</h4>
                        <p>Students apply knowledge, explore new ideas and develop useful everyday skills.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION -->
    <section class="activities-cta">
        <div class="container">
            <h2>Be Part of Our School Community</h2>
            <p>
                At GS KIGEME-A, every learner has an opportunity
                to participate, discover their potential and contribute
                to a positive school environment.
            </p>
            <a href="contact.php">
                Contact Our School <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </section>
</main>

<!-- ACTIVITY DETAILS MODAL -->
<div class="modal fade activity-modal" id="activityModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-stars me-2"></i>Activity Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 id="modalActivityTitle"></h4>
                <p class="text-success fw-bold" id="modalActivityCategory"></p>
                <hr>
                <p id="modalActivityDescription"></p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    /* Automatic hero slideshow */
    const reduceMotion = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.querySelectorAll('.hero-slider').forEach(function (slider) {
        const slides = Array.from(slider.querySelectorAll('.hero-slide'));

        if (slides.length <= 1 || reduceMotion) return;

        let currentSlide = slides.findIndex(function (slide) {
            return slide.classList.contains('active');
        });

        if (currentSlide < 0) {
            currentSlide = 0;
            slides[currentSlide].classList.add('active');
        }

        window.setInterval(function () {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }, 5000);
    });

    /* Search and category filtering */
    const searchInput = document.getElementById('activitySearch');
    const filterButtons = document.querySelectorAll('.activity-filter');
    const activityItems = document.querySelectorAll('.activity-item');
    const emptyMessage = document.getElementById('activityEmpty');

    let currentCategory = 'all';

    function filterActivities() {
        const searchValue = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        activityItems.forEach(function (item) {
            const category = item.dataset.category;
            const searchData = item.dataset.search;
            const matchesCategory = currentCategory === 'all' || category === currentCategory;
            const matchesSearch = searchData.includes(searchValue);

            if (matchesCategory && matchesSearch) {
                item.style.display = '';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        emptyMessage.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    searchInput.addEventListener('input', filterActivities);

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            filterButtons.forEach(function (btn) {
                btn.classList.remove('active');
            });

            button.classList.add('active');
            currentCategory = button.dataset.filter;
            filterActivities();
        });
    });

    /* Activity details modal */
    const activityModal = document.getElementById('activityModal');

    activityModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        if (!button) return;

        document.getElementById('modalActivityTitle').textContent = button.dataset.title || '';
        document.getElementById('modalActivityCategory').textContent = button.dataset.category || '';
        document.getElementById('modalActivityDescription').textContent = button.dataset.description || '';
    });
});
</script>

<?php include __DIR__ . '/footer.php'; ?>
