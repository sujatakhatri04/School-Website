<?php
$page_title = 'Academics';
session_start();
require_once 'config/database.php';
include 'includes/header.php';

$classes = [];
try {
    $stmt = $pdo->query("
        SELECT c.*, t.first_name, t.last_name 
        FROM classes c 
        LEFT JOIN teachers t ON c.teacher_id = t.id 
        ORDER BY c.class_name
    ");
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) { /* table may not exist */ }
?>
<section class="page-header">
    <div class="container">
        <h1>Academics</h1>
        <p>Comprehensive education from kindergarten through grade 12</p>
    </div>
</section>

<section class="content-section">
    <div class="container">
        <div class="content-grid" style="margin-bottom:40px;">
            <div class="card">
                <h2>Our Academic Programs</h2>
                <p>Springfield School offers a comprehensive curriculum designed to prepare students for success in college and beyond. Our experienced faculty members are dedicated to providing individualized attention and fostering a love for learning.</p>
                <p>We offer Advanced Placement (AP) courses, honors programs, and a wide range of electives including computer science, robotics, creative writing, and foreign languages.</p>
            </div>
            <div class="card">
                <h2>Program Highlights</h2>
                <ul style="padding-left:20px;line-height:2;">
                    <li>Advanced Placement (AP) courses in 12 subjects</li>
                    <li>STEM Academy with dedicated lab facilities</li>
                    <li>World Languages: Spanish, French, Mandarin</li>
                    <li>College counseling from grade 9 onward</li>
                    <li>After-school enrichment programs</li>
                    <li>Summer learning and internship opportunities</li>
                </ul>
            </div>
        </div>

        <?php if (!empty($classes)): ?>
        <h2 style="color:#1a237e;margin-bottom:20px;">Our Classes</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Class</th>
                        <th>Section</th>
                        <th>Room</th>
                        <th>Class Teacher</th>
                        <th>Capacity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($classes as $class): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($class['class_name']); ?></td>
                        <td><?php echo htmlspecialchars($class['section'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($class['room_number'] ?? 'N/A'); ?></td>
                        <td><?php echo $class['first_name'] ? htmlspecialchars($class['first_name'] . ' ' . $class['last_name']) : 'Not assigned'; ?></td>
                        <td><?php echo htmlspecialchars($class['capacity'] ?? '30'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
