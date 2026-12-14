<?php
$pageTitle = 'Academics | GS KIGEME -A-';
$metaDescription = 'Explore the academic environment and learning approach at GS KIGEME -A-.';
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
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8'); ?>">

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
            --line: #e5eee8;
            --shadow: 0 18px 50px rgba(6, 59, 37, .09);
            --radius: 22px;
        }
        .hero {
    position: relative;
    overflow: hidden;
    isolation: isolate;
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
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0;
    transform: scale(1.04);
    transition: opacity 1.2s ease-in-out,
                transform 6s ease;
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
        .section-space { padding: 86px 0; }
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
            font-weight: 850;
            line-height: 1.14;
            letter-spacing: -.04em;
        }
        .section-lead { max-width: 690px; color: var(--muted); }

        /* Hero */
        .academic-hero {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 430px;
            overflow: hidden;
            isolation: isolate;
            background: var(--deep-green);
        }
        .academic-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background: linear-gradient(
                90deg,
                rgba(4, 42, 26, .88) 0%,
                rgba(6, 59, 37, .70) 58%,
                rgba(6, 59, 37, .48) 100%
            );
        }
        .academic-hero::after {
            content: "";
            position: absolute;
            z-index: 1;
            pointer-events: none;
            width: 440px;
            height: 440px;
            right: -130px;
            bottom: -240px;
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 50%;
            box-shadow: 0 0 0 48px rgba(255,255,255,.035), 0 0 0 96px rgba(255,255,255,.025);
        }
        .academic-hero .hero-content {
            position: relative;
            z-index: 2;
            max-width: 760px;
            padding: 82px 0;
            color: #fff;
        }
        .hero-label {
            display: inline-block;
            padding: 8px 15px;
            margin-bottom: 20px;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 50px;
            color: #ffe28a;
            background: rgba(255,255,255,.08);
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }
        .academic-hero h1 {
            margin: 0 0 18px;
            font-size: clamp(2.7rem, 6vw, 4.8rem);
            font-weight: 900;
            line-height: 1.02;
            letter-spacing: -.055em;
        }
        .academic-hero p { max-width: 640px; color: rgba(255,255,255,.84); font-size: 1.08rem; }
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

        /* Intro and highlight */
        .intro-panel {
            padding: 34px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: #fff;
            box-shadow: var(--shadow);
        }
        .intro-icon {
            display: grid;
            width: 62px;
            height: 62px;
            margin-bottom: 20px;
            place-items: center;
            border-radius: 18px;
            color: var(--deep-green);
            background: #e8f3eb;
            font-size: 1.7rem;
        }
        .intro-panel h2 { color: var(--deep-green); font-size: 1.55rem; font-weight: 850; }
        .intro-panel p { margin-bottom: 0; color: var(--muted); }
        .highlight-list { display: grid; gap: 15px; margin: 25px 0 0; padding: 0; list-style: none; }
        .highlight-list li { display: flex; gap: 12px; align-items: flex-start; color: var(--text); }
        .highlight-list i { margin-top: 3px; color: var(--green); }

        /* Academic areas - placeholders until official combinations are supplied */
        .program-card {
            position: relative;
            height: 100%;
            padding: 30px;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: #fff;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }
        .program-card:hover { transform: translateY(-7px); border-color: rgba(35,134,83,.35); box-shadow: var(--shadow); }
        .program-icon {
            display: grid;
            width: 58px;
            height: 58px;
            margin-bottom: 20px;
            place-items: center;
            border-radius: 17px;
            color: var(--deep-green);
            background: #e8f3eb;
            font-size: 1.55rem;
        }
        .program-card h3 { color: var(--deep-green); font-size: 1.2rem; font-weight: 850; }
        .program-card p { margin-bottom: 0; color: var(--muted); }
        .program-tag {
            display: inline-block;
            margin-top: 18px;
            padding: 6px 11px;
            border-radius: 30px;
            color: var(--green);
            background: #edf6f0;
            font-size: .75rem;
            font-weight: 800;
        }

        /* Learning approach */
        .approach-section { background: var(--light); }
        .approach-card {
            display: flex;
            gap: 18px;
            height: 100%;
            padding: 25px;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 8px 28px rgba(6,59,37,.045);
        }
        .approach-card .number {
            flex: 0 0 42px;
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border-radius: 13px;
            color: var(--deep-green);
            background: #f8edc9;
            font-weight: 900;
        }
        .approach-card h3 { margin: 0 0 6px; color: var(--deep-green); font-size: 1.05rem; font-weight: 850; }
        .approach-card p { margin: 0; color: var(--muted); font-size: .94rem; }

        /* CTA */
        .academic-cta {
            padding: 55px 30px;
            border-radius: 28px;
            text-align: center;
            color: #fff;
            background: linear-gradient(115deg, var(--dark-green), var(--green));
        }
        .academic-cta h2 { font-size: clamp(1.8rem, 4vw, 2.6rem); font-weight: 900; }
        .academic-cta p { max-width: 640px; margin: 12px auto 24px; color: rgba(255,255,255,.82); }

        .reveal { opacity: 0; transform: translateY(22px); transition: opacity .65s ease, transform .65s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        @media (max-width: 767.98px) {
            .section-space { padding: 64px 0; }
            .academic-hero { min-height: 400px; }
            .academic-hero .hero-content { padding: 68px 0; }
            .academic-hero::before {
                background: linear-gradient(
                    90deg,
                    rgba(4, 42, 26, .88),
                    rgba(6, 59, 37, .68)
                );
            }
            .intro-panel { padding: 26px; }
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
    <section class="academic-hero">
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
                <span class="hero-label">GS KIGEME -A- · Academic life</span>
                <h1>Learning today.<br><span style="color:var(--gold);">Leading tomorrow.</span></h1>
                <p>Explore the academic environment at GS KIGEME -A- and our commitment to helping learners build knowledge, skills and responsible character.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="#learning" class="btn-gold">Explore learning <i class="bi bi-arrow-down"></i></a>
                    <a href="contact.php" class="btn-outline-light-custom">Make an enquiry <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Academic introduction -->
    <section class="section-space">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-5 reveal">
                    <span class="section-kicker">Our academics</span>
                    <h2 class="section-title mt-3 mb-3">Building a strong foundation for the future</h2>
                    <p class="section-lead">Education is more than classroom lessons. It is a journey of discovery, discipline, practice and personal growth.</p>
                </div>
                <div class="col-lg-7 reveal">
                    <div class="intro-panel">
                        <div class="intro-icon"><i class="bi bi-mortarboard"></i></div>
                        <h2>Learning with purpose</h2>
                        <p>At GS KIGEME -A-, academic learning is presented as an important part of preparing learners for further education, work and service to their communities.</p>
                        <ul class="highlight-list">
                            <li><i class="bi bi-check-circle-fill"></i><span>Developing knowledge and understanding.</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span>Encouraging independent thinking and problem-solving.</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span>Building discipline, responsibility and confidence.</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Academic programmes -->
    <section class="section-space pt-0" id="learning">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <span class="section-kicker">Areas of learning</span>
                <h2 class="section-title mt-3">Explore our academic programmes</h2>
                <p class="section-lead mx-auto">This section can display the school's official levels, combinations and subjects. The cards below are general learning areas, not a confirmed list of GS KIGEME -A- subject combinations.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4 reveal">
                    <article class="program-card">
                        <div class="program-icon"><i class="bi bi-calculator"></i></div>
                        <h3>Mathematics &amp; Sciences</h3>
                        <p>Developing logical thinking, scientific understanding, investigation and problem-solving skills.</p>
                        <span class="program-tag">Analytical thinking</span>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4 reveal">
                    <article class="program-card">
                        <div class="program-icon"><i class="bi bi-globe2"></i></div>
                        <h3>Languages &amp; Humanities</h3>
                        <p>Strengthening communication, reading, writing and understanding of people and society.</p>
                        <span class="program-tag">Communication</span>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4 reveal">
                    <article class="program-card">
                        <div class="program-icon"><i class="bi bi-laptop"></i></div>
                        <h3>Technology &amp; Innovation</h3>
                        <p>Encouraging digital awareness, creativity and the responsible use of technology in learning.</p>
                        <span class="program-tag">Digital skills</span>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- Learning approach -->
    <section class="section-space approach-section">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <span class="section-kicker">Our learning approach</span>
                <h2 class="section-title mt-3">Skills that go beyond the classroom</h2>
                <p class="section-lead mx-auto">A supportive academic environment helps learners develop habits and skills that are useful throughout life.</p>
            </div>
            <div class="row g-3">
                <div class="col-md-6 reveal">
                    <article class="approach-card">
                        <span class="number">01</span>
                        <div>
                            <h3>Active participation</h3>
                            <p>Taking part in lessons, asking questions and sharing ideas to deepen understanding.</p>
                        </div>
                    </article>
                </div>
                <div class="col-md-6 reveal">
                    <article class="approach-card">
                        <span class="number">02</span>
                        <div>
                            <h3>Critical thinking</h3>
                            <p>Learning to examine information, reason carefully and approach challenges thoughtfully.</p>
                        </div>
                    </article>
                </div>
                <div class="col-md-6 reveal">
                    <article class="approach-card">
                        <span class="number">03</span>
                        <div>
                            <h3>Personal responsibility</h3>
                            <p>Developing good study habits, time management and respect for others.</p>
                        </div>
                    </article>
                </div>
                <div class="col-md-6 reveal">
                    <article class="approach-card">
                        <span class="number">04</span>
                        <div>
                            <h3>Practical application</h3>
                            <p>Connecting classroom knowledge with real-life situations and everyday problem-solving.</p>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- Explore other pages -->
    <section class="section-space">
        <div class="container">
            <div class="academic-cta reveal">
                <span class="section-kicker" style="color:#ffe28a;">Discover more</span>
                <h2 class="mt-3">Be part of our learning community</h2>
                <p>Learn more about school life, activities and the people who make GS KIGEME -A- a community of learning.</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="activities.php" class="btn-gold">School activities <i class="bi bi-arrow-right"></i></a>
                    <a href="contact.php" class="btn-outline-light-custom">Contact us <i class="bi bi-chat-dots"></i></a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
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
document.addEventListener('DOMContentLoaded', () => {
    const reduceMotion = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.querySelectorAll('.hero-slider').forEach((slider) => {
        const slides = Array.from(slider.querySelectorAll('.hero-slide'));

        if (slides.length <= 1 || reduceMotion) return;

        let currentSlide = slides.findIndex((slide) =>
            slide.classList.contains('active')
        );

        if (currentSlide < 0) {
            currentSlide = 0;
            slides[currentSlide].classList.add('active');
        }

        window.setInterval(() => {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }, 5000);
    });
});
</script>
</body>
</html>
