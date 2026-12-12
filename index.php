<?php
require_once __DIR__ . '/config.php';
$sent = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
        $error = 'Please enter your name, a valid email and your message.';
    } else {
        $pdo = db();
        if ($pdo) {
            $stmt = $pdo->prepare('INSERT INTO messages (name, email, phone, message) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, $phone, $message]);
            $sent = true;
        } else {
            $error = 'The message form needs MySQL. Please use the email or WhatsApp buttons below, or configure database/connection first.';
        }
    }
}
$projects = [
 ['Jhalpadevi Cable Car Project','May 2025 – Present','Client Project Engineer','cable-car.jpeg','Construction coordination for bottom and top station buildings, restaurants, temple, 14 cable-car towers, adventure activities, roads, parking, landscaping and water lifting arrangements Adventure activities ( Zip line , Sky cycing, Gaint swing and Rollers coaster zip line)'],
 ['Lumbini Cable Car Project','March 2022 – May 2025','Client Project Engineer','lumbini.jpeg','Construction of the Lumbini Cable car   from Preliminary stage to final stage. In Lumbini Cable Car we had to construct the Bottom Station Building, Top Station Building, Top Station Veg/ Non-Veg Restaurant, Kamakhaya Mata Temple, Adventure Activities such Zip Line, Giant Swings, Sky Cycling and Couple Swings. And we had to constructed 9 number of the Tower for the. Lumbini Cable car. In Land Scape, we had to constructed Road, Parking, Garden and Children Park etc. Water Lifting from Bottom Station to Top Station. '],
 ['ILA Comfort Hotel Renovation','February 2024 – December 2024','Client Project Manager','construction.webp','Renovation supervision, setting out, construction management, quality assurance, site records, contractor coordination, work-program review and payment certification.    Renovation of the Ila Comfort Hotel by dismantling the school sub –structure such as Brick work, plaster etc. '],
 ['Super Hewa Hydropower Project – 6.0 MW','July 2017 – January 2022','Civil Engineer','hydropower.jpeg','Civil engineering works for a 6.0 MW hydropower project on Hewa Khola, Sankhuwasabha, including setting out, site supervision, quality assurance, contractor coordination and progress verification. Construction of Super Hewa Hydropower Project, 6.0MW in Hewa Khola in Sankhuwasabha District ']
];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Portfolio of Er. Sunny Kumar Chaurasiya, Civil Engineer — cable car, hydropower, hotel renovation and construction project experience.">
<title>Er. Sunny Kumar Chaurasiya | Civil Engineer</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">



</head>
<body>
<div class="blueprint-grid"></div>
<header class="topbar">
  <a class="brand" href="#home"><span class="brand-mark">SC<span>.</span></span><span class="brand-copy">ER. SUNNY KUMAR<br><small>CIVIL ENGINEER</small></span></a>
  <button class="menu-toggle" aria-label="Open navigation" aria-expanded="false">☰</button>
  <nav class="nav-links"><a class="active" href="#home">Home</a><a href="#about">About</a><a href="#services">Services</a><a href="#projects">Projects</a><li><a href="#gallery">Gallery</a></li><a href="#contact">Contact</a></nav>
  <a class="cv-button" href="assets/sunny-kumar-chaurasiya-cv.pdf" target="_blank">Download CV <span>↗</span></a>
</header>
<div class="ticker"><div class="ticker-track"><span>ER. SUNNY KUMAR CHAURASIYA</span><i>✦</i><span>CIVIL ENGINEER</span><i>✦</i><span>PLAN · DESIGN · BUILD</span><i>✦</i><span>ER. SUNNY KUMAR CHAURASIYA</span><i>✦</i><span>CIVIL ENGINEER</span><i>✦</i><span>PLAN · DESIGN · BUILD</span></div></div>
<main>
<section class="hero section" id="home">
  <div class="flag" aria-label="Nepal flag"><svg viewBox="0 0 72 90" role="img" aria-label="Flag of Nepal"><path d="M5 4 L54 30 L5 30 L54 57 L5 57 Z" fill="#dc143c" stroke="#fff" stroke-width="3"/><path d="M19 16a9 9 0 1 0 15 7 10 10 0 1 1-15-7M18 39l2 5 5 .3-4 3 1.5 5-4.5-3-4.5 3 1.5-5-4-3 5-.3z" fill="#fff"/></svg></div>
  <div class="hero-copy"><p class="eyebrow"><span></span> PROFESSIONAL CIVIL ENGINEER · NEPAL</p><h1>Building ideas.<br><em>Engineering</em> the future.</h1><p class="hero-lead">I’m <strong>Er. Sunny Kumar Chaurasiya</strong>, a Civil Engineer focused on turning complex infrastructure plans into safe, practical and lasting projects.</p><div class="hero-actions"><a class="button button-gold" href="#projects">Explore my work <span>↘</span></a><a class="text-link" href="#about">More about me <span>→</span></a></div><div class="hero-stats"><div><b>8+</b><small>Years of experience</small></div><div><b>4</b><small>Featured projects</small></div><div><b>NEC</b><small>Reg. 17581 · A Category</small></div></div></div>
  <div class="hero-visual"><img src="assets/images/sunny-engineer.webp" alt="Er. Sunny Kumar Chaurasiya, civil engineer, seated at a desk with laptop and engineering drawings"><div class="image-caption"><span class="caption-line"></span><span>ENGINEERING WITH PURPOSE</span></div><div class="vertical-note">DREAM · PLAN · DESIGN · BUILD</div></div>
  <div class="hero-bottom-note">SCROLL TO EXPLORE <span>↓</span></div>
</section>


<section class="intro-strip"><span>01 / INTRODUCTION</span><p>“Great engineering is not only about building structures — it is about building trust, safety and a better tomorrow.”</p></section>
<section class="section about-section" id="about"><div class="section-head"><p class="eyebrow">02 / ABOUT ME</p><h2>Engineering experience<br><em>with a clear purpose.</em></h2></div><div class="about-layout"><div class="about-summary"><p class="large-copy">A hands-on Civil Engineer with experience across cable car infrastructure, hydropower construction and hotel renovation projects in Nepal.</p><p>My work brings together site supervision, construction management, quality assurance, contractor coordination and project documentation. I believe every successful project starts with careful planning and finishes with responsible execution.</p><a class="download-link" href="assets/sunny-kumar-chaurasiya-cv.pdf" target="_blank">View complete CV <span>↗</span></a></div><div class="profile-data"><div><span>FULL NAME</span><b>Er. Sunny Kumar Chaurasiya</b></div><div><span>PROFESSION</span><b>Civil Engineer</b></div><div><span>NEC REGISTRATION</span><b>17581 · Civil · A Category</b></div><div><span>LOCATION</span><b>Birgunj-16, Parsa, Nepal</b></div><div><span>EMAIL</span><a href="mailto:sunnychaurasiya093@gmail.com">sunnychaurasiya093@gmail.com</a></div><div><span>PHONE</span><a href="tel:+9779765570329">+977 9765570329</a></div></div></div>
<div class="timeline"><h3>Education & professional journey</h3><div class="timeline-row"><span>2017</span><div><b>Bachelor in Civil Engineering</b><small>Kurukshetra University, Haryana, India</small></div></div><div class="timeline-row"><span>2013</span><div><b>Intermediate in Science</b><small>Pentagon International College, Kathmandu, Nepal</small></div></div><div class="timeline-row"><span>2011</span><div><b>School Leaving Certificate</b><small>Children Paradise Secondary School, Birgunj, Nepal</small></div></div><div class="timeline-row"><span>2017 — Present</span><div><b>Professional Civil Engineering Experience</b><small>CE Construction · Lumbini Cable Car · ILA Comfort Hotel · Jhalpadevi Cable Car</small></div></div></div>
<div class="language-row"><span>LANGUAGES</span><p>English · Nepali · Hindi · Maithili · Bhojpuri</p></div></section>
<section class="services-section section" id="services"><div class="section-head"><p class="eyebrow">03 / WHAT I DO</p><h2>Practical skills.<br><em>Reliable execution.</em></h2></div><div class="service-grid"><article><span>01</span><h3>Construction Management</h3><p>Planning, site coordination, contractor follow-up and construction progress monitoring.</p></article><article><span>02</span><h3>Site Supervision</h3><p>Setting out, work inspections, site records and verification of completed works.</p></article><article><span>03</span><h3>Quality & Safety</h3><p>Quality assurance, material and workmanship checks, specifications and safety compliance.</p></article><article><span>04</span><h3>Project Documentation</h3><p>DPR support, bidding documents, work programs, claims, variations and payment certificates.</p></article></div></section>
<section class="projects-section section" id="projects"><div class="section-head projects-heading"><div><p class="eyebrow">04 / SELECTED EXPERIENCE</p><h2>Projects that shape<br><em>the landscape.</em></h2></div><p class="section-aside">A selection of infrastructure and construction assignments from my professional journey.</p></div><div class="project-list">
<?php foreach ($projects as $i => $p): $videoPath = 'assets/videos/project-' . ($i+1) . '.mp4'; ?>
<article class="project-card"><div class="project-image"><img src="assets/images/<?= htmlspecialchars($p[3]) ?>" alt="Project visual for <?= htmlspecialchars($p[0]) ?>"><span class="project-number">0<?= $i+1 ?></span><span class="image-tag">PROJECT VISUAL</span></div><div class="project-info"><div class="project-meta"><span><?= htmlspecialchars($p[1]) ?></span><span><?= htmlspecialchars($p[2]) ?></span></div><h3><?= htmlspecialchars($p[0]) ?></h3><p><?= htmlspecialchars($p[4]) ?></p><div class="project-footer"><span>NEPAL · CIVIL ENGINEERING</span><button class="video-toggle" type="button" data-video="<?= htmlspecialchars($videoPath) ?>" data-title="<?= htmlspecialchars($p[0]) ?>">▶ Project video</button></div></div></article>
<?php endforeach; ?>
</div><div class="video-note"><span class="video-icon">▶</span><div><b>Project video gallery</b><p>Project video slots are ready. Add your original MP4 files to <code>assets/videos/</code> using the names listed in the README to display them here.</p></div></div></section>



<!-- PREMIUM PROJECT GALLERY -->
<section id="gallery" class="gallery-section">

  <div class="gallery-heading">
    <span>MY WORK & ACHIEVEMENTS</span>
    <h2>OUR PROJECT <b>GALLERY</b></h2>
    <p>A collection of civil engineering projects, construction work and infrastructure development.</p>
    <div class="gold-line"></div>
  </div>

  <div class="gallery-filters">
    <button class="active" onclick="filterGallery('all',this)">ALL</button>
    <button onclick="filterGallery('cable',this)">CABLE CAR</button>
    <button onclick="filterGallery('hydro',this)">HYDROPOWER</button>
    <button onclick="filterGallery('hotel',this)">HOTEL</button>
  </div>

  <div class="gallery-grid">

    <div class="gallery-item cable">
      <img src="assets/gallery/01.jpg" alt="Jhalpadevi Cable Car">
      <div class="gallery-info">
        <span>CABLE CAR PROJECT</span>
        <h3>Jhalpadevi Cable Car</h3>
        <p>Infrastructure & Construction Work</p>
      </div>
    </div>

    <div class="gallery-item cable">
      <img src="assets/gallery/02.jpg" alt="Lumbini Cable Car">
      <div class="gallery-info">
        <span>CABLE CAR PROJECT</span>
        <h3>Lumbini Cable Car</h3>
        <p>Cable Car Infrastructure</p>
      </div>
    </div>

    <div class="gallery-item hydro">
      <img src="assets/gallery/03.jpg" alt="Super Hewa Hydropower">
      <div class="gallery-info">
        <span>HYDROPOWER PROJECT</span>
        <h3>Super Hewa Hydropower</h3>
        <p>Hydropower Development Work</p>
      </div>
    </div>

    <div class="gallery-item hotel">
      <img src="assets/gallery/04.jpg" alt="ILA Comfort Hotel">
      <div class="gallery-info">
        <span>RENOVATION PROJECT</span>
        <h3>ILA Comfort Hotel</h3>
        <p>Hotel Renovation Work</p>
      </div>
    </div>

    <div class="gallery-item cable">
      <img src="assets/gallery/05.jpg" alt="Cable Car Construction">
      <div class="gallery-info">
        <span>ENGINEERING WORK</span>
        <h3>Cable Car Construction</h3>
        <p>Site Development</p>
      </div>
    </div>

    <div class="gallery-item hydro">
      <img src="assets/gallery/06.jpeg" alt="Hydropower Construction">
      <div class="gallery-info">
        <span>ENGINEERING WORK</span>
        <h3>Hydropower Construction</h3>
        <p>Project Site Work</p>
      </div>
    </div>

    <div class="gallery-item hotel">
      <img src="assets/gallery/07.jpeg" alt="Hotel Renovation">
      <div class="gallery-info">
        <span>RENOVATION WORK</span>
        <h3>Hotel Interior Work</h3>
        <p>Renovation & Finishing</p>
      </div>
    </div>

    <div class="gallery-item cable">
      <img src="assets/gallery/08.jpeg" alt="Cable Car Station">
      <div class="gallery-info">
        <span>INFRASTRUCTURE</span>
        <h3>Cable Car Station</h3>
        <p>Structural Development</p>
      </div>
    </div>

    <div class="gallery-item hydro">
      <img src="assets/gallery/09.jpeg" alt="Hydropower Site">
      <div class="gallery-info">
        <span>HYDROPOWER</span>
        <h3>Project Site Inspection</h3>
        <p>Engineering Site Work</p>
      </div>
    </div>

    <div class="gallery-item cable">
      <img src="assets/gallery/10.jpeg" alt="Cable Car Project">
      <div class="gallery-info">
        <span>PROJECT WORK</span>
        <h3>Cable Car Development</h3>
        <p>Infrastructure Work</p>
      </div>
    </div>

    <div class="gallery-item hotel">
      <img src="assets/gallery/11.jpeg" alt="Hotel Project">
      <div class="gallery-info">
        <span>PROJECT WORK</span>
        <h3>Building Renovation</h3>
        <p>Construction & Finishing</p>
      </div>
    </div>

    <div class="gallery-item hydro">
      <img src="assets/gallery/12.jpeg" alt="Hydropower Project">
      <div class="gallery-info">
        <span>PROJECT WORK</span>
        <h3>Hydropower Development</h3>
        <p>Engineering & Construction</p>
      </div>
    </div>

  </div>
</section>


```html
<section class="contact-section section" id="contact">
  <div class="contact-top">
    <div>
      <p class="eyebrow">05 / GET IN TOUCH</p>
      <h2>Have a project<br>in <em>mind?</em></h2>
    </div>
    <p class="contact-intro">For professional enquiries, project discussions or collaboration, feel free to reach out.</p>
  </div>

  <div class="contact-grid">

    <a href="mailto:sunnychaurasiya093@gmail.com" class="contact-item">
      <span class="contact-logo email-logo">✉</span>
      <div><span>EMAIL</span><b>sunnychaurasiya093@gmail.com</b></div>
      <span class="contact-arrow">↗</span>
    </a>

    <a href="https://wa.me/9779804236853" target="_blank" class="contact-item">
      <span class="contact-logo whatsapp-logo">◉</span>
      <div><span>WHATSAPP</span><b>+977 9804236853</b></div>
      <span class="contact-arrow">↗</span>
    </a>

    <a href="tel:+9779765570329" class="contact-item">
      <span class="contact-logo phone-logo">☎</span>
      <div><span>PHONE</span><b>+977 9765570329</b></div>
      <span class="contact-arrow">↗</span>
    </a>

    <div class="contact-item">
      <span class="contact-logo location-logo">⌖</span>
      <div><span>LOCATION</span><b>Birgunj-16, Parsa, Nepal</b></div>
    </div>

  </div>

  <?php if ($sent): ?>
    <p class="form-message success">Thank you. Your message has been saved.</p>
  <?php elseif ($error): ?>
    <p class="form-message error"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form class="contact-form" method="post" action="#contact">
    <div class="form-heading">
      <p class="eyebrow">LET'S CONNECT</p>
      <h3>Send a Message</h3>
      <p>Have a question or project in mind? Write to me.</p>
    </div>

    <div class="form-row">
      <label>Your Name
        <input name="name" required placeholder="Enter your full name">
      </label>
      <label>Email Address
        <input name="email" type="email" required placeholder="Enter your email">
      </label>
    </div>

    <label>Phone Number
      <input name="phone" placeholder="Enter your phone number">
    </label>

    <label>Your Message
      <textarea name="message" rows="5" required placeholder="Write your message here..."></textarea>
    </label>

    <button class="button button-gold" type="submit" name="contact_submit">
      Send Message <span>↗</span>
    </button>
  </form>
</section>
```


<footer class="footer"><a class="brand" href="#home"><span class="brand-mark">SC<span>.</span></span><span class="brand-copy">ER. SUNNY KUMAR<br><small>CIVIL ENGINEER</small></span></a><p>PLAN · DESIGN · BUILD</p><span>© <?= date('Y') ?> Er. Sunny Kumar Chaurasiya. All rights reserved.</span><a href="#home" class="back-top">BACK TO TOP ↑</a></footer>
<div class="video-modal" aria-hidden="true"><div class="video-dialog"><button class="video-close" aria-label="Close video">×</button><p class="eyebrow">PROJECT VIDEO</p><h3 class="video-title"></h3><video controls playsinline></video><p class="video-fallback">Video file not added yet. Place the original project video in <code>assets/videos/</code> using the filename shown in the README.</p></div></div>
<script src="assets/js/main.js"></script>
</body></html>
