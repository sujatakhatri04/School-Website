<?php
$page_title = 'Home';
session_start();
require_once 'config/database.php';
include 'includes/header.php';

// Fetch latest news
$news = [];
try {
    $stmt = $pdo->query("SELECT * FROM news_events WHERE is_published = 1 AND type = 'News' ORDER BY created_at DESC LIMIT 3");
    $news = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) { /* table may not exist yet */ }
?>
<section class="hero">
    <div class="container">
        <h1>Welcome to Springfield School</h1>
        <p>Empowering young minds with quality education, character building, and a passion for lifelong learning since 1995.</p>
        <a href="about.php" class="btn btn-secondary">Learn More</a>
        <a href="admissions.php" class="btn btn-primary" style="margin-left:10px;">Apply Now</a>
    </div>
</section>

<section class="features">
    <div class="container">
        <h2>Why Choose Springfield?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <span class="icon">&#127891;</span>
                <h3>Academic Excellence</h3>
                <p>Rigorous curriculum designed to challenge and inspire students to reach their full potential.</p>
            </div>
            <div class="feature-card">
                <span class="icon">&#127908;</span>
                <h3>Arts & Culture</h3>
                <p>Rich programs in music, theater, and visual arts to nurture creative expression.</p>
            </div>
            <div class="feature-card">
                <span class="icon">&#9917;</span>
                <h3>Sports & Athletics</h3>
                <p>State-of-the-art facilities and competitive teams promoting teamwork and fitness.</p>
            </div>
            <div class="feature-card">
                <span class="icon">&#128218;</span>
                <h3>Modern Library</h3>
                <p>Extensive digital and print resources with dedicated research support.</p>
            </div>
            <div class="feature-card">
                <span class="icon">&#128640;</span>
                <h3>STEM Programs</h3>
                <p>Hand-on learning in science, technology, engineering, and mathematics.</p>
            </div>
            <div class="feature-card">
                <span class="icon">&#129309;</span>
                <h3>Community</h3>
                <p>Supportive environment fostering friendships, leadership, and social responsibility.</p>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($news)): ?>
<section class="news-section">
    <div class="container">
        <h2>Latest News</h2>
        <div class="news-grid">
            <?php foreach ($news as $item): ?>
            <div class="news-card">
                <div class="date"><?php echo date('F j, Y', strtotime($item['created_at'])); ?></div>
                <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                <p><?php echo htmlspecialchars(substr($item['content'], 0, 150)) . '...'; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
