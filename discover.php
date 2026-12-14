<?php
/*
|--------------------------------------------------------------------------
| GS KIGEME-A DISCOVER PAGE
|--------------------------------------------------------------------------
| School profile and learning environment.
| Replace sample descriptions with verified school information.
|--------------------------------------------------------------------------
*/

$slides = [
    ['image' => 'images/activities/culture.jpg'],
    ['image' => 'images/activities/debate.jpg'],
    ['image' => 'images/activities/environment.jpg'],
];

$schoolHighlights = [
    [
        'icon' => 'bi-book-half',
        'title' => 'Quality Education',
        'description' => 'Encouraging learners to build knowledge, skills and a strong foundation for their future.'
    ],
    [
        'icon' => 'bi-laptop',
        'title' => 'Technology and Innovation',
        'description' => 'Creating opportunities for learners to explore technology, creativity and innovation.'
    ],
    [
        'icon' => 'bi-people-fill',
        'title' => 'Student Development',
        'description' => 'Supporting students to develop confidence, responsibility and positive relationships.'
    ],
    [
        'icon' => 'bi-heart-fill',
        'title' => 'Values and Character',
        'description' => 'Promoting respect, discipline, integrity and care for the community.'
    ]
];

$learningAreas = [
    [
        'number' => '01',
        'icon' => 'bi-mortarboard-fill',
        'title' => 'Academic Learning',
        'description' => 'An environment that encourages curiosity, knowledge, critical thinking and academic growth.',
        'image' => 'images/discover/academic.jpg',
        'link' => 'academic.php'
    ],
    [
        'number' => '02',
        'icon' => 'bi-pc-display',
        'title' => 'Technology and ICT',
        'description' => 'Exploring digital skills, computer knowledge and the opportunities offered by technology.',
        'image' => 'images/discover/technology.jpg',
        'link' => 'academic.php'
    ],
    [
        'number' => '03',
        'icon' => 'bi-trophy-fill',
        'title' => 'Sports and Activities',
        'description' => 'Developing talents, teamwork, creativity and confidence beyond the classroom.',
        'image' => 'images/discover/activities.jpg',
        'link' => 'activities.php'
    ]
];

function discoverEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

include __DIR__ . '/navbar.php';
?>

<!-- BOOTSTRAP 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- BOOTSTRAP ICONS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root {
    --discover-primary: #104B32;
    --discover-green: #176B46;
    --discover-emerald: #21885B;
    --discover-gold: #F2C45B;
    --discover-light: #F5F8F5;
    --discover-dark: #173B2B;
    --discover-text: #647168;
}

.discover-page {
    font-family: 'Inter', 'Segoe UI', sans-serif;
    background: var(--discover-light);
    color: var(--discover-dark);
    overflow: hidden;
}

/* HERO SLIDESHOW — layered like the homepage */
.discover-hero {
    min-height: 570px;
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: flex;
    align-items: center;
    padding: 100px 20px;
    color: white;
    background: var(--discover-primary);
}

.discover-hero .hero-slider {
    position: absolute;
    inset: 0;
    z-index: 0;
    overflow: hidden;
}

.discover-hero .hero-slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    transform: scale(1.04);
    transition: opacity 1.2s ease-in-out, transform 6s ease;
}

.discover-hero .hero-slide.active {
    opacity: 1;
    transform: scale(1);
}

.discover-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 1;
    background: linear-gradient(110deg,
        rgba(9,43,29,.88),
        rgba(16,75,50,.75),
        rgba(23,107,70,.60));
    pointer-events: none;
}

.discover-hero::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    z-index: 3;
    width: 100%;
    height: 7px;
    background: var(--discover-gold);
}

.discover-hero-content {
    position: relative;
    z-index: 2;
    max-width: 800px;
}

.discover-label {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 10px 19px;
    border: 1px solid rgba(242,196,91,.7);
    border-radius: 30px;
    color: var(--discover-gold);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 25px;
}

.discover-hero h1 {
    font-size: clamp(40px, 6vw, 72px);
    font-weight: 850;
    line-height: 1.1;
    margin-bottom: 23px;
}

.discover-hero h1 span { color: var(--discover-gold); }

.discover-hero p {
    max-width: 680px;
    color: rgba(255,255,255,.9);
    font-size: 17px;
    line-height: 1.9;
    margin-bottom: 30px;
}

.discover-buttons { display: flex; flex-wrap: wrap; gap: 13px; }

.discover-btn-primary,
.discover-btn-outline {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 23px;
    border-radius: 9px;
    font-size: 14px;
    font-weight: 800;
    text-decoration: none;
    transition: .3s;
}

.discover-btn-primary {
    background: var(--discover-gold);
    color: var(--discover-primary);
}

.discover-btn-primary:hover {
    background: white;
    color: var(--discover-primary);
    transform: translateY(-3px);
}

.discover-btn-outline {
    border: 1px solid rgba(255,255,255,.7);
    color: white;
    background: rgba(255,255,255,.08);
}

.discover-btn-outline:hover {
    background: white;
    color: var(--discover-primary);
}

/* INTRODUCTION */
.discover-intro { padding: 95px 0; }

.discover-intro-image {
    position: relative;
    min-height: 420px;
    height: 100%;
    border-radius: 20px;
    overflow: hidden;
    background: #DCE9DF;
}

.discover-intro-image img {
    width: 100%;
    height: 100%;
    min-height: 420px;
    object-fit: cover;
}

.discover-image-label {
    position: absolute;
    bottom: 20px;
    left: 20px;
    right: 20px;
    padding: 17px 20px;
    border-left: 4px solid var(--discover-gold);
    background: rgba(16,75,50,.92);
    color: white;
    border-radius: 8px;
    font-weight: 700;
}

.discover-eyebrow {
    color: var(--discover-emerald);
    font-size: 12px;
    font-weight: 850;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.discover-intro-content h2 {
    color: var(--discover-primary);
    font-size: clamp(30px, 4vw, 43px);
    font-weight: 850;
    line-height: 1.2;
    margin: 15px 0 20px;
}

.discover-intro-content p {
    color: var(--discover-text);
    font-size: 15px;
    line-height: 1.95;
    margin-bottom: 17px;
}

.discover-checks { list-style: none; padding: 0; margin: 25px 0; }

.discover-checks li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 14px;
    color: var(--discover-dark);
    font-weight: 650;
    font-size: 14px;
}

.discover-checks i { color: var(--discover-emerald); font-size: 18px; }

/* HIGHLIGHTS */
.discover-highlights { padding: 85px 0; background: white; }

.discover-section-heading {
    max-width: 720px;
    text-align: center;
    margin: 0 auto 48px;
}

.discover-section-heading h2 {
    color: var(--discover-primary);
    font-size: clamp(29px, 4vw, 43px);
    font-weight: 850;
    margin: 12px 0;
}

.discover-section-heading p { color: var(--discover-text); line-height: 1.85; }

.discover-highlight-card {
    height: 100%;
    padding: 30px 24px;
    border: 1px solid #E6EEE8;
    border-radius: 16px;
    background: var(--discover-light);
    transition: .3s;
}

.discover-highlight-card:hover {
    transform: translateY(-7px);
    border-color: var(--discover-gold);
    box-shadow: 0 14px 30px rgba(16,75,50,.08);
}

.discover-highlight-icon {
    width: 58px;
    height: 58px;
    display: grid;
    place-items: center;
    border-radius: 15px;
    background: #E4F1E8;
    color: var(--discover-green);
    font-size: 26px;
    margin-bottom: 20px;
}

.discover-highlight-card h3 {
    color: var(--discover-primary);
    font-size: 18px;
    font-weight: 850;
    margin-bottom: 12px;
}

.discover-highlight-card p {
    color: var(--discover-text);
    font-size: 14px;
    line-height: 1.85;
    margin: 0;
}

/* LEARNING AREAS */
.discover-learning { padding: 90px 0; }

.discover-learning-card {
    height: 100%;
    overflow: hidden;
    border-radius: 17px;
    background: white;
    border: 1px solid #E6EEE8;
    box-shadow: 0 8px 25px rgba(16,75,50,.05);
    transition: .35s;
}

.discover-learning-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 18px 35px rgba(16,75,50,.12);
}

.discover-learning-image {
    height: 240px;
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg,#104B32,#21885B);
}

.discover-learning-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .5s;
}

.discover-learning-card:hover .discover-learning-image img { transform: scale(1.07); }

.discover-learning-number {
    position: absolute;
    top: 15px;
    left: 15px;
    padding: 8px 13px;
    background: var(--discover-gold);
    color: var(--discover-primary);
    border-radius: 7px;
    font-size: 12px;
    font-weight: 850;
}

.discover-learning-body { padding: 25px; }

.discover-learning-body h3 {
    color: var(--discover-primary);
    font-size: 20px;
    font-weight: 850;
    margin-bottom: 12px;
}

.discover-learning-body p {
    color: var(--discover-text);
    font-size: 14px;
    line-height: 1.85;
    min-height: 78px;
}

.discover-learning-body a {
    display: inline-flex;
    gap: 9px;
    align-items: center;
    color: var(--discover-green);
    font-size: 13px;
    font-weight: 850;
    text-decoration: none;
}

.discover-learning-body a:hover { color: #B68A23; }

/* SCHOOL VALUES */
.discover-values {
    padding: 90px 0;
    background: var(--discover-primary);
    color: white;
    position: relative;
}

.discover-values .discover-section-heading h2 { color: white; }
.discover-values .discover-section-heading p { color: rgba(255,255,255,.75); }
.discover-values .discover-eyebrow { color: var(--discover-gold); }

.discover-value-card {
    height: 100%;
    padding: 30px 24px;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 15px;
    background: rgba(255,255,255,.07);
    transition: .3s;
}

.discover-value-card:hover {
    background: rgba(255,255,255,.13);
    transform: translateY(-6px);
}

.discover-value-card i { font-size: 32px; color: var(--discover-gold); }

.discover-value-card h3 {
    font-size: 18px;
    font-weight: 850;
    margin: 17px 0 10px;
}

.discover-value-card p {
    color: rgba(255,255,255,.77);
    font-size: 14px;
    line-height: 1.85;
    margin: 0;
}

/* DISCOVER CTA */
.discover-cta { padding: 80px 20px; text-align: center; background: white; }

.discover-cta h2 {
    color: var(--discover-primary);
    font-size: clamp(28px, 4vw, 42px);
    font-weight: 850;
    margin-bottom: 15px;
}

.discover-cta p {
    max-width: 660px;
    color: var(--discover-text);
    line-height: 1.85;
    margin: 0 auto 27px;
}

/* RESPONSIVE */
@media(max-width: 768px) {
    .discover-hero { min-height: 490px; padding: 80px 18px; }
    .discover-intro, .discover-highlights, .discover-learning, .discover-values { padding: 65px 0; }
    .discover-intro-image, .discover-intro-image img { min-height: 300px; }
    .discover-intro-content { padding-top: 15px; }
    .discover-learning-image { height: 220px; }
}

@media(max-width: 480px) {
    .discover-hero h1 { font-size: 39px; }
    .discover-hero p { font-size: 15px; }
    .discover-buttons { flex-direction: column; }
    .discover-btn-primary, .discover-btn-outline { justify-content: center; }
}

@media(prefers-reduced-motion: reduce) {
    .discover-hero .hero-slide { transition: none; transform: none; }
    .discover-highlight-card, .discover-learning-card, .discover-value-card,
    .discover-btn-primary, .discover-btn-outline { transition: none; }
}
</style>

<main class="discover-page">

    <!-- HERO WITH AUTOMATIC SLIDESHOW -->
    <section class="discover-hero">
        <div class="hero-slider" aria-hidden="true">
            <?php foreach ($slides as $index => $slide): ?>
                <div
                    class="hero-slide <?= $index === 0 ? 'active' : '' ?>"
                    style="background-image: url('<?= discoverEscape($slide['image']) ?>')"
                ></div>
            <?php endforeach; ?>
        </div>

        <div class="container">
            <div class="discover-hero-content">
                <span class="discover-label">
                    <i class="bi bi-stars"></i>
                    WELCOME TO GS KIGEME-A
                </span>

                <h1>Discover a Place to <span>Learn and Grow</span></h1>

                <p>
                    Explore the learning environment, educational opportunities and school community of GS KIGEME-A.
                    Discover a place where learners are encouraged to develop knowledge, talents and positive values.
                </p>

                <div class="discover-buttons">
                    <a href="#about-discover" class="discover-btn-primary">
                        Discover Our School <i class="bi bi-arrow-down"></i>
                    </a>
                    <a href="contact.php" class="discover-btn-outline">
                        <i class="bi bi-envelope"></i> Contact Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- INTRODUCTION -->
    <section class="discover-intro" id="about-discover">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="discover-intro-image">
                        <img src="images/school.jpg" alt="GS KIGEME-A school environment" loading="lazy">
                        <div class="discover-image-label">
                            <i class="bi bi-mortarboard-fill me-2"></i>
                            GS KIGEME-A — Indatwa n'Inkesha
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="discover-intro-content">
                        <span class="discover-eyebrow">Get to Know Our School</span>
                        <h2>Discover the Spirit of GS KIGEME-A</h2>
                        <p>
                            GS KIGEME-A is a school community in Kigeme, Nyamagabe District, Rwanda.
                            Its identity is represented by the spirit of learning, personal development and community.
                        </p>
                        <p>
                            We aim to provide learners with opportunities to develop academically, socially and morally
                            while preparing them for future responsibilities.
                        </p>

                        <ul class="discover-checks">
                            <li><i class="bi bi-check-circle-fill"></i> A learning-focused school environment</li>
                            <li><i class="bi bi-check-circle-fill"></i> Opportunities for student participation</li>
                            <li><i class="bi bi-check-circle-fill"></i> Encouragement of positive values</li>
                            <li><i class="bi bi-check-circle-fill"></i> Personal growth and responsible citizenship</li>
                        </ul>

                        <a href="about.php" class="discover-btn-primary">
                            Learn More About Us <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SCHOOL HIGHLIGHTS -->
    <section class="discover-highlights">
        <div class="container">
            <div class="discover-section-heading">
                <span class="discover-eyebrow">What Defines Our School</span>
                <h2>Opportunities to Discover Your Potential</h2>
                <p>
                    Education is about more than academic knowledge. It is also about developing the skills,
                    character and confidence needed for life.
                </p>
            </div>

            <div class="row g-4">
                <?php foreach ($schoolHighlights as $highlight): ?>
                    <div class="col-sm-6 col-lg-3">
                        <div class="discover-highlight-card">
                            <div class="discover-highlight-icon">
                                <i class="bi <?= discoverEscape($highlight['icon']) ?>"></i>
                            </div>
                            <h3><?= discoverEscape($highlight['title']) ?></h3>
                            <p><?= discoverEscape($highlight['description']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- LEARNING EXPERIENCES -->
    <section class="discover-learning">
        <div class="container">
            <div class="discover-section-heading">
                <span class="discover-eyebrow">Explore School Life</span>
                <h2>Discover Different Learning Experiences</h2>
                <p>
                    Explore some of the areas that contribute to learning, creativity and student development at GS KIGEME-A.
                </p>
            </div>

            <div class="row g-4">
                <?php foreach ($learningAreas as $area): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="discover-learning-card">
                            <div class="discover-learning-image">
                                <img
                                    src="<?= discoverEscape($area['image']) ?>"
                                    alt="<?= discoverEscape($area['title']) ?>"
                                    loading="lazy"
                                    onerror="this.style.display='none'"
                                >
                                <span class="discover-learning-number"><?= discoverEscape($area['number']) ?></span>
                            </div>

                            <div class="discover-learning-body">
                                <h3>
                                    <i class="bi <?= discoverEscape($area['icon']) ?> me-2"></i>
                                    <?= discoverEscape($area['title']) ?>
                                </h3>
                                <p><?= discoverEscape($area['description']) ?></p>
                                <a href="<?= discoverEscape($area['link']) ?>">
                                    Explore More <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- SCHOOL VALUES -->
    <section class="discover-values">
        <div class="container">
            <div class="discover-section-heading">
                <span class="discover-eyebrow">Our Foundation</span>
                <h2>Values That Guide Our Community</h2>
                <p>
                    Positive values help learners grow into respectful, responsible and active members of their communities.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="discover-value-card">
                        <i class="bi bi-shield-check"></i>
                        <h3>Integrity</h3>
                        <p>Encouraging honesty, responsibility and doing what is right.</p>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="discover-value-card">
                        <i class="bi bi-award"></i>
                        <h3>Excellence</h3>
                        <p>Striving for improvement and giving our best in every learning experience.</p>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="discover-value-card">
                        <i class="bi bi-people"></i>
                        <h3>Respect</h3>
                        <p>Valuing every individual and promoting understanding within the community.</p>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="discover-value-card">
                        <i class="bi bi-heart"></i>
                        <h3>Service</h3>
                        <p>Inspiring learners to care for others and contribute positively to society.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION -->
    <section class="discover-cta">
        <div class="container">
            <span class="discover-eyebrow">Your Journey Starts Here</span>
            <h2>Discover More About GS KIGEME-A</h2>
            <p>
                Explore our school pages and learn more about the people, learning opportunities and activities
                that make up our school community.
            </p>

            <div class="discover-buttons justify-content-center">
                <a href="staff.php" class="discover-btn-primary">
                    Meet Our Staff <i class="bi bi-people"></i>
                </a>
                <a href="activities.php" class="discover-btn-outline"
                   style="background:#104B32;color:white;border-color:#104B32;">
                    Explore Activities <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const hero = document.querySelector('.discover-hero');
    if (!hero || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const slides = hero.querySelectorAll('.hero-slide');
    if (slides.length < 2) return;

    let currentSlide = 0;

    window.setInterval(function () {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }, 5000);
});
</script>

<?php include __DIR__ . '/footer.php'; ?>
