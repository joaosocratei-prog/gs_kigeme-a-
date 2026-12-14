
<?php
include 'navbar.php';

/*
|--------------------------------------------------------------------------
| GS KIGEME-A STAFF DIRECTORY
| Replace the sample names and details with your real staff information.
| Put staff photos inside: images/staff/
|--------------------------------------------------------------------------
*/

$staffMembers = [
    [
        'name' => 'Staff Member 1',
        'position' => 'Head Teacher',
        'department' => 'Administration',
        'qualification' => 'Add qualification here',
        'description' => 'Add a short biography and responsibilities here.',
        'photo' => 'images/headteacher.png',
        'initials' => 'SM'
    ],
    [
        'name' => 'Staff Member 2',
        'position' => 'Deputy Head Teacher',
        'department' => 'Administration',
        'qualification' => 'Add qualification here',
        'description' => 'Add a short biography and responsibilities here.',
        'photo' => 'images/cloudine.png',
        'initials' => 'SM'
    ],
    [
        'name' => 'Staff Member 3',
        'position' => 'Mathematics Teacher',
        'department' => 'Teaching',
        'qualification' => 'Add qualification here',
        'description' => 'Add a short biography and responsibilities here.',
        'photo' => 'images/englisgteacher.png',
        'initials' => 'SM'
    ],
    [
        'name' => 'Staff Member 4',
        'position' => 'Computer Science Teacher',
        'department' => 'Teaching',
        'qualification' => 'Add qualification here',
        'description' => 'Add a short biography and responsibilities here.',
        'photo' => 'images/englisgteacher.png',
        'initials' => 'SM'
    ],
    [
        'name' => 'Staff Member 5',
        'position' => 'English Teacher',
        'department' => 'Teaching',
        'qualification' => 'Add qualification here',
        'description' => 'Add a short biography and responsibilities here.',
        'photo' => 'images/englisgteacher.png',
        'initials' => 'SM'
    ],
    [
        'name' => 'Staff Member 6',
        'position' => 'School Accountant',
        'department' => 'Support',
        'qualification' => 'Add qualification here',
        'description' => 'Add a short biography and responsibilities here.',
        'photo' => 'images/englisgteacher.png',
        'initials' => 'SM'
    ],
];

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$totalStaff = count($staffMembers);
$administrationCount = count(array_filter($staffMembers, fn($s) => $s['department'] === 'Administration'));
$teachingCount = count(array_filter($staffMembers, fn($s) => $s['department'] === 'Teaching'));
$supportCount = count(array_filter($staffMembers, fn($s) => $s['department'] === 'Support'));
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

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* =========================================
   GS KIGEME-A STAFF PAGE
========================================= */

:root {
    --staff-primary: #104B32;
    --staff-green: #176B46;
    --staff-emerald: #21885B;
    --staff-gold: #F2C45B;
    --staff-light: #F5F8F5;
    --staff-dark: #173B2B;
    --staff-text: #59665E;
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

.staff-page {
    background: var(--staff-light);
    color: var(--staff-dark);
    font-family: 'Inter', 'Segoe UI', sans-serif;
    overflow: hidden;
}


/* HERO SECTION */

.staff-hero {
    position: relative;
    padding: 100px 20px 115px;
    background:
        linear-gradient(120deg, rgba(10,48,32,.96), rgba(23,107,70,.91)),
        url('images/school.jpg') center/cover no-repeat;
    color: white;
    text-align: center;
}

.staff-hero::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 7px;
    background: var(--staff-gold);
}

.staff-hero-content {
    position: relative;
    z-index: 2;
    max-width: 850px;
    margin: auto;
}

.staff-label {
    display: inline-block;
    padding: 9px 19px;
    border: 1px solid rgba(242,196,91,.7);
    border-radius: 30px;
    color: var(--staff-gold);
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 2px;
    margin-bottom: 22px;
}

.staff-hero h1 {
    font-size: clamp(38px, 6vw, 65px);
    font-weight: 800;
    line-height: 1.15;
    margin-bottom: 20px;
}

.staff-hero h1 span {
    color: var(--staff-gold);
}

.staff-hero p {
    color: rgba(255,255,255,.85);
    font-size: 17px;
    line-height: 1.8;
    max-width: 700px;
    margin: auto;
}

/* GENERAL SECTION */

.staff-section {
    padding: 85px 0;
}

.staff-heading {
    text-align: center;
    max-width: 700px;
    margin: 0 auto 45px;
}

.staff-heading .small-title {
    color: var(--staff-emerald);
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 13px;
    font-weight: 800;
}

.staff-heading h2 {
    color: var(--staff-primary);
    font-size: clamp(29px, 4vw, 42px);
    font-weight: 800;
    margin: 12px 0;
}

.staff-heading p {
    color: var(--staff-text);
    line-height: 1.8;
}

/* STATISTICS */

.staff-stats {
    position: relative;
    z-index: 5;
    margin-top: -48px;
}

.stat-card {
    height: 100%;
    padding: 27px 15px;
    background: white;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 10px 35px rgba(16,75,50,.09);
    border-bottom: 4px solid var(--staff-gold);
    transition: .3s ease;
}

.stat-card:hover {
    transform: translateY(-7px);
}

.stat-icon {
    width: 52px;
    height: 52px;
    margin: 0 auto 12px;
    display: grid;
    place-items: center;
    border-radius: 14px;
    background: #EAF4ED;
    color: var(--staff-green);
    font-size: 23px;
}

.stat-card h3 {
    color: var(--staff-primary);
    font-size: 30px;
    font-weight: 800;
    margin: 0;
}

.stat-card p {
    color: var(--staff-text);
    font-size: 14px;
    margin: 5px 0 0;
}

/* SEARCH AND FILTERS */

.staff-tools {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 32px;
}

.staff-search {
    position: relative;
    flex: 1;
    min-width: 240px;
    max-width: 400px;
}

.staff-search i {
    position: absolute;
    left: 17px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--staff-green);
}

.staff-search input {
    width: 100%;
    padding: 14px 18px 14px 45px;
    border: 1px solid #DCE8DF;
    border-radius: 10px;
    outline: none;
    background: white;
    transition: .3s;
}

.staff-search input:focus {
    border-color: var(--staff-emerald);
    box-shadow: 0 0 0 4px rgba(33,136,91,.1);
}

.staff-filters {
    display: flex;
    gap: 9px;
    flex-wrap: wrap;
}

.filter-btn {
    border: 1px solid #DCE8DF;
    background: white;
    color: var(--staff-primary);
    padding: 11px 17px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    transition: .3s;
}

.filter-btn:hover,
.filter-btn.active {
    background: var(--staff-primary);
    color: white;
    border-color: var(--staff-primary);
}

/* STAFF CARDS */

.staff-card {
    height: 100%;
    overflow: hidden;
    border: 1px solid #E8EFE9;
    border-radius: 17px;
    background: white;
    box-shadow: 0 7px 25px rgba(16,75,50,.055);
    transition: .35s ease;
}

.staff-card:hover {
    transform: translateY(-9px);
    box-shadow: 0 18px 38px rgba(16,75,50,.13);
}

.staff-photo {
    height: 245px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: linear-gradient(135deg, #104B32, #21885B);
}

.staff-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: .5s;
}

.staff-card:hover .staff-photo img {
    transform: scale(1.06);
}

.staff-initials {
    width: 105px;
    height: 105px;
    border: 3px solid rgba(242,196,91,.85);
    border-radius: 50%;
    display: grid;
    place-items: center;
    color: white;
    background: rgba(255,255,255,.12);
    font-size: 32px;
    font-weight: 800;
}

.staff-department {
    position: absolute;
    bottom: 14px;
    left: 14px;
    padding: 7px 12px;
    border-radius: 30px;
    background: var(--staff-gold);
    color: var(--staff-primary);
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
}

.staff-info {
    padding: 23px 21px;
}

.staff-info h4 {
    color: var(--staff-primary);
    font-size: 18px;
    font-weight: 800;
    margin-bottom: 7px;
}

.staff-position {
    color: var(--staff-emerald);
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 15px;
}

.staff-divider {
    height: 1px;
    background: #EAF0EB;
    margin-bottom: 15px;
}

.staff-qualification {
    color: var(--staff-text);
    font-size: 13px;
    min-height: 20px;
    margin-bottom: 18px;
}

.staff-view-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: none;
    background: transparent;
    color: var(--staff-green);
    font-size: 13px;
    font-weight: 800;
    padding: 0;
}

.staff-view-btn:hover {
    color: #B68A23;
}

.no-results {
    display: none;
    text-align: center;
    padding: 45px 15px;
    color: var(--staff-text);
    background: white;
    border-radius: 15px;
}

/* VALUES SECTION */

.staff-values {
    background: white;
    padding: 75px 0;
}

.value-card {
    padding: 30px 23px;
    height: 100%;
    border-radius: 15px;
    background: var(--staff-light);
    border: 1px solid #E7EFE9;
    transition: .3s;
}

.value-card:hover {
    border-color: var(--staff-gold);
    transform: translateY(-5px);
}

.value-card i {
    color: var(--staff-emerald);
    font-size: 30px;
}

.value-card h4 {
    color: var(--staff-primary);
    font-size: 18px;
    font-weight: 800;
    margin: 17px 0 10px;
}

.value-card p {
    color: var(--staff-text);
    font-size: 14px;
    line-height: 1.8;
    margin: 0;
}

/* CALL TO ACTION */

.staff-cta {
    padding: 65px 20px;
    text-align: center;
    background: linear-gradient(110deg, #103D2B, #176B46);
    color: white;
}

.staff-cta h2 {
    font-size: clamp(26px, 4vw, 38px);
    font-weight: 800;
    margin-bottom: 13px;
}

.staff-cta p {
    color: rgba(255,255,255,.8);
    margin-bottom: 25px;
}

.staff-cta a {
    display: inline-block;
    padding: 13px 25px;
    background: var(--staff-gold);
    color: var(--staff-primary);
    text-decoration: none;
    border-radius: 9px;
    font-weight: 800;
    transition: .3s;
}

.staff-cta a:hover {
    background: white;
    transform: translateY(-3px);
}

/* PROFILE MODAL */

.staff-modal .modal-content {
    border: none;
    border-radius: 17px;
    overflow: hidden;
}

.staff-modal .modal-header {
    background: var(--staff-primary);
    color: white;
    border: none;
    padding: 20px 25px;
}

.staff-modal .modal-title {
    font-weight: 800;
}

.staff-modal .btn-close {
    filter: brightness(0) invert(1);
}

.staff-modal .modal-body {
    padding: 28px;
    color: var(--staff-text);
    line-height: 1.8;
}

.modal-staff-name {
    color: var(--staff-primary);
    font-weight: 800;
    font-size: 22px;
}

.modal-staff-position {
    color: var(--staff-emerald);
    font-weight: 700;
}

/* RESPONSIVE */

@media (max-width: 768px) {
    .staff-hero {
        padding: 75px 18px 90px;
    }

    .staff-section {
        padding: 65px 0;
    }

    .staff-tools {
        align-items: stretch;
    }

    .staff-search {
        max-width: 100%;
    }

    .staff-filters {
        justify-content: center;
    }

    .filter-btn {
        flex: 1 1 auto;
    }

    .staff-photo {
        height: 220px;
    }
}

@media (max-width: 480px) {
    .staff-info {
        padding: 20px 17px;
    }

    .staff-hero p {
        font-size: 15px;
    }
}
</style>

<main class="staff-page">

    <!-- HERO -->
    <section class="staff-hero">
        <div class="hero-slider" aria-hidden="true">
    <?php foreach ($slides as $index => $slide): ?>
        <div
            class="hero-slide <?= $index === 0 ? 'active' : '' ?>"
            style="background-image: url('<?= htmlspecialchars($slide['image'], ENT_QUOTES, 'UTF-8') ?>')"
        ></div>
    <?php endforeach; ?>
</div>
        <div class="staff-hero-content">
            <span class="staff-label">
                <i class="bi bi-people-fill me-2"></i>
                OUR SCHOOL COMMUNITY
            </span>

            <h1>
                Meet Our <span>Dedicated Staff</span>
            </h1>

            <p>
                Behind every successful learner is a dedicated team.
                Meet the people who guide, teach, support and inspire
                the students of GS KIGEME-A.
            </p>
        </div>
    </section>

    <!-- STAFF STATISTICS -->
    <section class="staff-stats">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="bi bi-people"></i></div>
                        <h3><?= $totalStaff ?></h3>
                        <p>Listed Staff</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="bi bi-building"></i></div>
                        <h3><?= $administrationCount ?></h3>
                        <p>Administration</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="bi bi-book"></i></div>
                        <h3><?= $teachingCount ?></h3>
                        <p>Teaching Staff</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="bi bi-person-check"></i></div>
                        <h3><?= $supportCount ?></h3>
                        <p>Support Staff</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STAFF DIRECTORY -->
    <section class="staff-section" id="staff-directory">
        <div class="container">

            <div class="staff-heading">
                <span class="small-title">The people behind our success</span>
                <h2>Our Staff Directory</h2>
                <p>
                    Our staff members work together to create a supportive
                    learning environment and help every student achieve
                    their full potential.
                </p>
            </div>

            <!-- SEARCH AND FILTERS -->
            <div class="staff-tools">

                <div class="staff-search">
                    <i class="bi bi-search"></i>
                    <input
                        type="search"
                        id="staffSearch"
                        placeholder="Search staff by name or position..."
                        aria-label="Search staff"
                    >
                </div>

                <div class="staff-filters">
                    <button class="filter-btn active" data-filter="all">All Staff</button>
                    <button class="filter-btn" data-filter="Administration">Administration</button>
                    <button class="filter-btn" data-filter="Teaching">Teaching</button>
                    <button class="filter-btn" data-filter="Support">Support</button>
                </div>

            </div>

            <!-- STAFF CARDS -->
            <div class="row g-4" id="staffGrid">

                <?php foreach ($staffMembers as $index => $staff): ?>

                    <div
                        class="col-sm-6 col-lg-4 staff-item"
                        data-department="<?= e($staff['department']) ?>"
                        data-search="<?= e(strtolower($staff['name'] . ' ' . $staff['position'] . ' ' . $staff['department'])) ?>"
                    >

                        <div class="staff-card">

                            <div class="staff-photo">

                                <?php if (!empty($staff['photo'])): ?>
                                    <img
                                        src="<?= e($staff['photo']) ?>"
                                        alt="<?= e($staff['name']) ?>"
                                        loading="lazy"
                                    >
                                <?php else: ?>
                                    <div class="staff-initials">
                                        <?= e($staff['initials']) ?>
                                    </div>
                                <?php endif; ?>

                                <span class="staff-department">
                                    <?= e($staff['department']) ?>
                                </span>

                            </div>

                            <div class="staff-info">

                                <h4><?= e($staff['name']) ?></h4>

                                <div class="staff-position">
                                    <i class="bi bi-person-badge me-1"></i>
                                    <?= e($staff['position']) ?>
                                </div>

                                <div class="staff-divider"></div>

                                <p class="staff-qualification">
                                    <i class="bi bi-mortarboard me-2"></i>
                                    <?= e($staff['qualification']) ?>
                                </p>

                                <button
                                    type="button"
                                    class="staff-view-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#staffModal"
                                    data-name="<?= e($staff['name']) ?>"
                                    data-position="<?= e($staff['position']) ?>"
                                    data-department="<?= e($staff['department']) ?>"
                                    data-qualification="<?= e($staff['qualification']) ?>"
                                    data-description="<?= e($staff['description']) ?>"
                                >
                                    View Profile
                                    <i class="bi bi-arrow-right"></i>
                                </button>

                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>

            </div>

            <div class="no-results" id="noResults">
                <i class="bi bi-search fs-1"></i>
                <h4 class="mt-3">No staff members found</h4>
                <p>Try another name or choose a different department.</p>
            </div>

        </div>
    </section>

    <!-- OUR VALUES -->
    <section class="staff-values">
        <div class="container">

            <div class="staff-heading">
                <span class="small-title">What makes our team special</span>
                <h2>Our Shared Values</h2>
                <p>
                    The principles that guide our staff in serving
                    learners and building a better future.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="value-card">
                        <i class="bi bi-heart-fill"></i>
                        <h4>Dedication</h4>
                        <p>
                            We are committed to supporting learners
                            and helping them reach their goals.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="value-card">
                        <i class="bi bi-award-fill"></i>
                        <h4>Excellence</h4>
                        <p>
                            We encourage quality teaching, discipline
                            and continuous improvement.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="value-card">
                        <i class="bi bi-people-fill"></i>
                        <h4>Teamwork</h4>
                        <p>
                            We work together to create a welcoming,
                            respectful and productive school community.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CALL TO ACTION -->
    <section class="staff-cta">
        <div class="container">
            <h2>Building a Brighter Future Together</h2>
            <p>
                At GS KIGEME-A, every member of our team plays
                an important role in shaping tomorrow's leaders.
            </p>
            <a href="contact.php">
                Contact Our School
                <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </section>

</main>

<!-- STAFF PROFILE MODAL -->
<div class="modal fade staff-modal" id="staffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-person-circle me-2"></i>
                    Staff Profile
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <h4 class="modal-staff-name" id="modalName"></h4>
                <p class="modal-staff-position" id="modalPosition"></p>

                <hr>

                <p>
                    <strong>Department:</strong>
                    <span id="modalDepartment"></span>
                </p>

                <p>
                    <strong>Qualification:</strong>
                    <span id="modalQualification"></span>
                </p>

                <p id="modalDescription"></p>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('staffSearch');
    const filterButtons = document.querySelectorAll('.filter-btn');
    const staffItems = document.querySelectorAll('.staff-item');
    const noResults = document.getElementById('noResults');

    let currentFilter = 'all';

    function filterStaff() {
        const searchValue = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        staffItems.forEach(function (item) {
            const department = item.dataset.department;
            const searchData = item.dataset.search;

            const matchesDepartment =
                currentFilter === 'all' || department === currentFilter;

            const matchesSearch = searchData.includes(searchValue);

            if (matchesDepartment && matchesSearch) {
                item.style.display = '';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    searchInput.addEventListener('input', filterStaff);

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            filterButtons.forEach(btn => btn.classList.remove('active'));

            button.classList.add('active');
            currentFilter = button.dataset.filter;

            filterStaff();
        });
    });

    // Populate staff profile modal
    const staffModal = document.getElementById('staffModal');

    staffModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        document.getElementById('modalName').textContent =
            button.dataset.name;

        document.getElementById('modalPosition').textContent =
            button.dataset.position;

        document.getElementById('modalDepartment').textContent =
            button.dataset.department;

        document.getElementById('modalQualification').textContent =
            button.dataset.qualification;

        document.getElementById('modalDescription').textContent =
            button.dataset.description;
    });

});
</script>
<script>
document.querySelectorAll('.hero-slider').forEach(function(slider) {

    const slides = slider.querySelectorAll('.hero-slide');

    if (slides.length <= 1) return;

    let currentSlide = 0;

    setInterval(function() {

        slides[currentSlide].classList.remove('active');

        currentSlide++;

        if (currentSlide >= slides.length) {
            currentSlide = 0;
        }

        slides[currentSlide].classList.add('active');

    }, 5000);

});
</script>

<?php include 'footer.php'; ?>
