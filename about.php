<?php
$page_title = 'About Us';
session_start();
require_once 'config/database.php';
include 'includes/header.php';
?>
<section class="page-header">
    <div class="container">
        <h1>About Springfield School</h1>
    </div>
</section>

<section class="content-section">
    <div class="container">
        <div class="card">
            <h2>Our Mission</h2>
            <p>To provide a nurturing and challenging environment that empowers students to become lifelong learners, critical thinkers, and responsible global citizens.</p>
        </div>

        <div class="content-grid" style="margin-top:40px;">
            <div class="card">
                <h2>Our History</h2>
                <p>Founded in 1995, Springfield School began with just 120 students and a vision to transform education. Over the past three decades, we have grown into a premier institution serving over 2,000 students from kindergarten through grade 12.</p>
                <p>Our campus has expanded to include state-of-the-art science labs, a performing arts center, a full-size gymnasium, and a dedicated innovation lab.</p>
            </div>
            <div class="card">
                <h2>Our Vision</h2>
                <p>We envision a world where every student discovers their unique potential and is equipped with the knowledge, skills, and character to make a positive impact.</p>
                <p>Springfield School is committed to fostering an inclusive community that celebrates diversity and encourages academic curiosity.</p>
            </div>
        </div>

        <div class="card" style="margin-top:30px;">
            <h2>Core Values</h2>
            <div class="features-grid" style="margin-top:20px;">
                <div class="feature-card"><h3>Integrity</h3><p>Honesty and strong moral principles guide everything we do.</p></div>
                <div class="feature-card"><h3>Excellence</h3><p>We strive for the highest standards in academics and character.</p></div>
                <div class="feature-card"><h3>Respect</h3><p>We value every individual and foster a culture of mutual respect.</p></div>
                <div class="feature-card"><h3>Innovation</h3><p>We embrace creativity and forward-thinking in education.</p></div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
