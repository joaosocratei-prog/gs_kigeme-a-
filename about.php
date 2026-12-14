<?php
$pageTitle = 'About Us | GS KIGEME -A-';
$metaDescription = 'Learn about GS KIGEME -A-, its background, mission, vision and values.';
$slides = [
    [
        'image' => 'images/activities/environment.jpg'
    ],
    [
        'image' => 'images/activities/science.jpg'
    ],
    [
        'image' => 'images/activities/spiritual.jpg'
    ]
];// make slide

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8'); ?>">

    <!-- Bootstrap 5 and Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --green: #238653;
            --dark-green: #0b3d27;
            --deep-green: #063b25;
            --gold: #e0b32e;
            --white: #fff;
            --light: #f4f8f5;
            --text: #34443b;
            --muted: #6b7b72;
            --shadow: 0 18px 50px rgba(6, 59, 37, .10);
            --radius: 22px;
        }
        .hero-slider {
    position: absolute;
    inset: 0;
    z-index: 0;
    overflow: hidden;
    background: var(--deep-green);
}

.hero-slide {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    opacity: 0;
    transform: scale(1.04);
    transition: opacity 1.2s ease-in-out, transform 6s ease;
    will-change: opacity, transform;
}

.hero-slide.active {
    opacity: 1;
    transform: scale(1);
}

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            color: var(--text);
            background: #fff;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            line-height: 1.7;
        }
        a { text-decoration: none; }
        .section-space { padding: 88px 0; }
        .section-kicker {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--green);
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }
        .section-kicker::before {
            content: "";
            width: 28px;
            height: 3px;
            border-radius: 5px;
            background: var(--gold);
        }
        .section-title {
            color: var(--deep-green);
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -.04em;
        }
        .section-lead { max-width: 680px; color: var(--muted); }

        /* Page hero */
        .about-hero {
    position: relative;
    min-height: 560px;
    display: flex;
    align-items: center;
    overflow: hidden;
    isolation: isolate;
    background: var(--deep-green);
}

.about-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background: linear-gradient(
        90deg,
        rgba(3, 35, 20, .76) 0%,
        rgba(3, 35, 20, .52) 52%,
        rgba(3, 35, 20, .24) 100%
    );
}

.about-hero .hero-content {
    position: relative;
    z-index: 2;
    max-width: 760px;
    padding: 100px 0;
    color: #fff;
}

        .about-hero::after {
            content: "";
            position: absolute;
            z-index: 1;
            pointer-events: none;
            width: 420px;
            height: 420px;
            right: -120px;
            bottom: -220px;
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 50%;
            box-shadow: 0 0 0 45px rgba(255,255,255,.035), 0 0 0 90px rgba(255,255,255,.025);
        }
        .hero-content { max-width: 760px; padding: 86px 0; color: #fff; }
        .hero-label {
            display: inline-block;
            padding: 8px 15px;
            margin-bottom: 20px;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 50px;
            color: #ffe28a;
            background: rgba(255,255,255,.08);
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }
        .about-hero h1 {
            margin: 0 0 18px;
            font-size: clamp(2.7rem, 6vw, 4.8rem);
            font-weight: 850;
            line-height: 1.02;
            letter-spacing: -.055em;
        }
        .about-hero p { max-width: 620px; color: rgba(255,255,255,.83); font-size: 1.08rem; }
        .btn-gold {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 13px 22px;
            border: 0;
            border-radius: 50px;
            color: var(--deep-green);
            background: var(--gold);
            font-weight: 800;
            transition: .25s ease;
        }
        .btn-gold:hover { color: var(--deep-green); background: #f2c94c; transform: translateY(-3px); }
        .btn-outline-light-custom {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 12px 21px;
            border: 1px solid rgba(255,255,255,.65);
            border-radius: 50px;
            color: #fff;
            font-weight: 700;
            transition: .25s ease;
        }
        .btn-outline-light-custom:hover { color: var(--deep-green); background: #fff; }

        /* Intro */
        .intro-image-wrap { position: relative; padding: 0 18px 18px 0; }
        .intro-image {
            width: 100%;
            min-height: 390px;
            object-fit: cover;
            border-radius: var(--radius);
            background: linear-gradient(135deg, #dcebe1, #a8cbb5);
            box-shadow: var(--shadow);
        }
        .image-accent {
            position: absolute;
            z-index: -1;
            right: 0;
            bottom: 0;
            width: 58%;
            height: 58%;
            border-radius: var(--radius);
            background: var(--gold);
        }
        .since-card {
            position: absolute;
            left: -12px;
            bottom: 38px;
            max-width: 175px;
            padding: 18px;
            border-radius: 16px;
            color: #fff;
            background: var(--dark-green);
            box-shadow: var(--shadow);
        }
        .since-card strong { display: block; color: var(--gold); font-size: 2rem; line-height: 1.1; }
        .since-card span { font-size: .82rem; }

        /* Quick facts */
        .facts-strip { margin-top: -1px; background: var(--deep-green); }
        .fact-item { padding: 25px 15px; color: #fff; text-align: center; }
        .fact-item i { display: block; margin-bottom: 7px; color: var(--gold); font-size: 1.5rem; }
        .fact-item strong { display: block; font-size: 1rem; }
        .fact-item span { color: rgba(255,255,255,.68); font-size: .82rem; }

        /* Mission / vision */
        .purpose-section { background: var(--light); }
        .purpose-card {
            height: 100%;
            padding: 34px;
            border: 1px solid rgba(11,61,39,.07);
            border-radius: var(--radius);
            background: #fff;
            box-shadow: 0 10px 35px rgba(6,59,37,.05);
            transition: transform .25s ease, box-shadow .25s ease;
        }
        .purpose-card:hover { transform: translateY(-7px); box-shadow: var(--shadow); }
        .purpose-icon {
            display: grid;
            width: 58px;
            height: 58px;
            margin-bottom: 22px;
            place-items: center;
            border-radius: 17px;
            color: var(--deep-green);
            background: #e7f2ea;
            font-size: 1.55rem;
        }
        .purpose-card h3 { color: var(--deep-green); font-size: 1.35rem; font-weight: 800; }
        .purpose-card p { margin: 0; color: var(--muted); }

        /* History */
        .history-panel {
            position: relative;
            overflow: hidden;
            padding: 42px;
            border-radius: 28px;
            color: #fff;
            background: linear-gradient(120deg, var(--deep-green), #176b46);
        }
        .history-panel::after {
            content: "1965";
            position: absolute;
            right: 20px;
            bottom: -45px;
            color: rgba(255,255,255,.055);
            font-size: clamp(6rem, 16vw, 13rem);
            font-weight: 900;
            line-height: 1;
            pointer-events: none;
        }
        .history-year {
            display: inline-block;
            margin-bottom: 14px;
            color: var(--gold);
            font-size: 2.8rem;
            font-weight: 900;
            line-height: 1;
        }
        .history-panel p { max-width: 760px; margin-bottom: 0; color: rgba(255,255,255,.82); }

        /* Values */
        .value-card {
            height: 100%;
            padding: 25px 22px;
            border: 1px solid #e7eee9;
            border-radius: 18px;
            background: #fff;
            transition: .25s ease;
        }
        .value-card:hover { border-color: rgba(35,134,83,.35); transform: translateY(-5px); }
        .value-number { color: var(--gold); font-size: .8rem; font-weight: 900; letter-spacing: .12em; }
        .value-card h3 { margin: 8px 0; color: var(--deep-green); font-size: 1.08rem; font-weight: 800; }
        .value-card p { margin: 0; color: var(--muted); font-size: .92rem; }

        /* Location / CTA */
        .location-card {
            height: 100%;
            padding: 32px;
            border-radius: var(--radius);
            background: var(--light);
        }
        .location-card i { color: var(--green); font-size: 1.5rem; }
        .location-card h3 { margin: 13px 0 8px; color: var(--deep-green); font-size: 1.2rem; font-weight: 800; }
        .location-card p { margin: 0; color: var(--muted); }
        .map-link { display: inline-flex; gap: 8px; align-items: center; margin-top: 18px; color: var(--green); font-weight: 800; }
        .map-link:hover { color: var(--deep-green); }
        .contact-cta {
            padding: 55px 30px;
            border-radius: 28px;
            text-align: center;
            color: #fff;
            background: linear-gradient(115deg, var(--dark-green), var(--green));
        }
        .contact-cta h2 { font-size: clamp(1.8rem, 4vw, 2.6rem); font-weight: 850; }
        .contact-cta p { max-width: 620px; margin: 12px auto 24px; color: rgba(255,255,255,.8); }

        .reveal { opacity: 0; transform: translateY(22px); transition: opacity .65s ease, transform .65s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        @media (max-width: 767.98px) {
            .section-space { padding: 65px 0; }
            .about-hero { min-height: 470px; }
            .about-hero .hero-content { padding: 76px 0; }
            .about-hero::before { background: linear-gradient(90deg, rgba(3,35,20,.78), rgba(3,35,20,.48)); }
            .hero-content { padding: 70px 0; }
            .intro-image { min-height: 280px; }
            .since-card { left: 8px; bottom: 28px; }
            .history-panel { padding: 30px 24px; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { transition-duration: .01ms !important; animation-duration: .01ms !important; }
            .reveal { opacity: 1; transform: none; }
        }
    </style>
</head>
<body>

<?php include __DIR__ . '/navbar.php'; ?>

<main>
    
    <!-- Hero -->
    <section class="about-hero">
        <div class="hero-slider" aria-hidden="true">
    <?php foreach ($slides as $index => $slide): ?>
        <div
            class="hero-slide <?= $index === 0 ? 'active' : '' ?>"
            style="background-image: url('<?= htmlspecialchars($slide['image'], ENT_QUOTES, 'UTF-8') ?>')"
        ></div>
    <?php endforeach; ?>
</div>

        
        <div class="container">
            <div class="hero-content">
                <span class="hero-label">GS KIGEME -A- · </span>
                <h1>About our<br><span style="color: var(--gold);">school</span></h1>
                <p>Discover our school, our purpose and the values that guide our commitment to education and the development of responsible citizens.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="#our-story" class="btn-gold">Discover our story <i class="bi bi-arrow-down"></i></a>
                    <a href="contact.php" class="btn-outline-light-custom">Contact us <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Facts strip -->
    <section class="facts-strip">
        <div class="container">
            <div class="row g-0">
                <div class="col-6 col-lg-3 fact-item">
                    <i class="bi bi-calendar2-check"></i>
                    <strong>Since 1965</strong>
                    <span>A long-standing school journey</span>
                </div>
                <div class="col-6 col-lg-3 fact-item">
                    <i class="bi bi-geo-alt"></i>
                    <strong>Kigeme, Rwanda</strong>
                    <span>Nyamagabe District</span>
                </div>
                <div class="col-6 col-lg-3 fact-item">
                    <i class="bi bi-book"></i>
                    <strong>Education</strong>
                    <span>Learning and development</span>
                </div>
                <div class="col-6 col-lg-3 fact-item">
                    <i class="bi bi-heart"></i>
                    <strong>Christian values</strong>
                    <span>Guidance through values</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Our story -->
    <section class="section-space" id="our-story">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 reveal">
                    <div class="intro-image-wrap">
                        <img class="intro-image" src="images/OVERVIEW.jpg" alt="Overview of GS KIGEME -A-" onerror="this.style.display='none'; this.parentElement.style.background='linear-gradient(135deg,#dcebe1,#a8cbb5)'; this.parentElement.style.minHeight='390px';">
                        <div class="image-accent"></div>
                        <div class="since-card">
                            <strong>1965</strong>
                            <span>Our school journey began</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 reveal">
                    <span class="section-kicker">Who we are</span>
                    <h2 class="section-title mt-3 mb-4">A place to learn, grow and serve</h2>
                    <p class="section-lead">GS KIGEME -A- is a secondary school located in Kigeme, Nyamagabe District, in the Southern Province of Rwanda.</p>
                    <p>Our school is associated with the Anglican Church of Rwanda, Kigeme Diocese, and works in collaboration with the Government of Rwanda. Since 1965, the school has been part of the education journey in its community.</p>
                    <p>We believe education should help learners build knowledge, develop discipline, live by positive values and prepare to contribute meaningfully to society.</p>
                    <a href="academic.php" class="map-link">Explore our academics <i class="bi bi-arrow-up-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission and vision -->
    <section class="section-space purpose-section">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <span class="section-kicker">Our purpose</span>
                <h2 class="section-title mt-3">What guides our work</h2>
                <p class="section-lead mx-auto">Our mission and vision express the direction we work towards as a school community.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 reveal">
                    <article class="purpose-card">
                        <div class="purpose-icon"><i class="bi bi-bullseye"></i></div>
                        <h3>Our Mission</h3>
                        <p>To provide quality education based on knowledge, discipline, Christian values and practical skills, helping learners become responsible members of society.</p>
                    </article>
                </div>
                <div class="col-md-6 reveal">
                    <article class="purpose-card">
                        <div class="purpose-icon"><i class="bi bi-eye"></i></div>
                        <h3>Our Vision</h3>
                        <p>To become a centre of excellence that produces responsible, skilled and innovative citizens who can contribute positively to their communities and country.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- History -->
    <section class="section-space">
        <div class="container">
            <div class="history-panel reveal">
                <span class="section-kicker" style="color:#ffe28a;">Our journey</span>
                <div class="history-year mt-3">1965</div>
                <h2 class="h2 fw-bold mb-3">A journey of education</h2>
                <p>GS KIGEME -A- has been part of the education community since 1965. Its story is connected to the growth of learning in Kigeme and the continued commitment to helping young people develop knowledge, discipline and values.</p>
            </div>
        </div>
    </section>

    <!-- Values -->
    <section class="section-space pt-0">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <span class="section-kicker">What matters to us</span>
                <h2 class="section-title mt-3">Our core values</h2>
                <p class="section-lead mx-auto">The principles that shape our learning environment and school community.</p>
            </div>
            <div class="row g-3">
                <div class="col-sm-6 col-lg-3 reveal">
                    <article class="value-card">
                        <span class="value-number">01 / LEARNING</span>
                        <h3>Knowledge</h3>
                        <p>Building understanding, curiosity and a commitment to lifelong learning.</p>
                    </article>
                </div>
                <div class="col-sm-6 col-lg-3 reveal">
                    <article class="value-card">
                        <span class="value-number">02 / CHARACTER</span>
                        <h3>Discipline</h3>
                        <p>Encouraging responsibility, respect and positive conduct.</p>
                    </article>
                </div>
                <div class="col-sm-6 col-lg-3 reveal">
                    <article class="value-card">
                        <span class="value-number">03 / FAITH</span>
                        <h3>Christian values</h3>
                        <p>Promoting compassion, integrity, service and care for others.</p>
                    </article>
                </div>
                <div class="col-sm-6 col-lg-3 reveal">
                    <article class="value-card">
                        <span class="value-number">04 / PROGRESS</span>
                        <h3>Excellence</h3>
                        <p>Striving to improve and do our best in learning and daily life.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- Location -->
    <section class="section-space purpose-section">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5 reveal">
                    <span class="section-kicker">Find us</span>
                    <h2 class="section-title mt-3 mb-3">Rooted in the Kigeme community</h2>
                    <p class="section-lead">Our school is located in Kigeme, Nyamagabe District, Southern Province, Rwanda.</p>
                </div>
                <div class="col-lg-7 reveal">
                    <div class="location-card">
                        <i class="bi bi-geo-alt-fill"></i>
                        <h3>GS KIGEME -A-</h3>
                        <p>Kigeme, Nyamagabe District<br>Southern Province, Rwanda</p>
                        <a class="map-link" href="https://www.google.com/maps/search/?api=1&query=GS+Kigeme+A+Nyamagabe+Rwanda" target="_blank" rel="noopener">Find us on Google Maps <i class="bi bi-box-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact CTA -->
    <section class="section-space">
        <div class="container">
            <div class="contact-cta reveal">
                <span class="section-kicker" style="color:#ffe28a;">Connect with us</span>
                <h2 class="mt-3">Would you like to know more?</h2>
                <p>Get in touch with GS KIGEME -A- for more information about our school and its learning community.</p>
                <a href="contact.php" class="btn-gold">Contact the school <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Subtle reveal effect; content remains visible if JavaScript is unavailable.
    document.addEventListener('DOMContentLoaded', () => {
        const items = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window)) {
            items.forEach(item => item.classList.add('visible'));
            return;
        }
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        items.forEach(item => observer.observe(item));
    });
</script>
<script>
document.querySelectorAll('.hero-slider').forEach(function (slider) {
    const slides = Array.from(slider.querySelectorAll('.hero-slide'));
    if (slides.length <= 1) return;

    // Respect visitors who prefer reduced motion.
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    let currentSlide = slides.findIndex(slide => slide.classList.contains('active'));
    if (currentSlide < 0) currentSlide = 0;

    window.setInterval(function () {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }, 5000);
});
</script>
</body>
</html>
