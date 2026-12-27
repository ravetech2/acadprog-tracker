<?php require_once __DIR__ . '/includes/functions.php';
if (current_user())
    redirect_role();
page_header('AcadProg Tracker'); ?>
<section class="hero">
    <div>
        <p class="eyebrow">SCHOOL REQUIREMENTS</p>
        <h1>AcadProg Tracker</h1>
        <p>Know what to submit, to whom, and by when.</p><a class="btn" href="auth/login.php">Sign in</a> <a
            class="btn outline" href="auth/signup.php">Create student account</a>
    </div>
    <div class="hero-card">
        <h2>AcadProg</h2>
        <p>Requirements · Progress · Reports</p>
    </div>
</section><?php page_footer(); ?>