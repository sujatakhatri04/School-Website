<?php
$page_title = 'Admissions';
session_start();
require_once 'config/database.php';
include 'includes/header.php';
?>
<section class="page-header">
    <div class="container">
        <h1>Admissions</h1>
        <p>Join the Springfield School community</p>
    </div>
</section>

<section class="content-section">
    <div class="container">
        <div class="content-grid" style="margin-bottom:40px;">
            <div class="card">
                <h2>Admission Process</h2>
                <ol style="padding-left:20px;line-height:2.2;">
                    <li><strong>Submit Application</strong> &mdash; Complete the online application form below.</li>
                    <li><strong>Document Review</strong> &mdash; Submit previous academic records and recommendation letters.</li>
                    <li><strong>Assessment</strong> &mdash; Students undergo a grade-appropriate academic assessment.</li>
                    <li><strong>Interview</strong> &mdash; Family interview with our admissions team.</li>
                    <li><strong>Decision</strong> &mdash; Admission decision communicated within two weeks.</li>
                    <li><strong>Enrollment</strong> &mdash; Complete enrollment forms and pay fees.</li>
                </ol>
            </div>
            <div class="card">
                <h2>Requirements</h2>
                <ul style="padding-left:20px;line-height:2;">
                    <li>Completed application form</li>
                    <li>Birth certificate (copy)</li>
                    <li>Previous school records (last 2 years)</li>
                    <li>Two passport-size photographs</li>
                    <li>Immunization records</li>
                    <li>Recommendation from previous teacher</li>
                </ul>
                <p style="margin-top:15px;"><strong>Age Requirements:</strong></p>
                <ul style="padding-left:20px;line-height:2;">
                    <li>Kindergarten: 5 years by September 1</li>
                    <li>Grade 1: 6 years by September 1</li>
                </ul>
            </div>
        </div>

        <div class="card">
            <h2>Important Dates</h2>
            <div class="table-container" style="margin-top:15px;">
                <table>
                    <thead>
                        <tr><th>Event</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Application Opens</td><td>January 15, 2026</td></tr>
                        <tr><td>Application Deadline</td><td>March 31, 2026</td></tr>
                        <tr><td>Assessments</td><td>April 10-14, 2026</td></tr>
                        <tr><td>Interviews</td><td>April 20-25, 2026</td></tr>
                        <tr><td>Decisions Released</td><td>May 5, 2026</td></tr>
                        <tr><td>Enrollment Deadline</td><td>May 30, 2026</td></tr>
                        <tr><td>School Year Begins</td><td>September 1, 2026</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div style="text-align:center;margin-top:40px;">
            <p style="margin-bottom:20px;font-size:1.1rem;">Ready to begin your journey at Springfield School?</p>
            <a href="contact.php" class="btn btn-primary">Contact Admissions Office</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
