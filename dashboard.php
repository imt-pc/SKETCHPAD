<?php
session_start();

// Redirect to login if session is not set
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Studio - Drawing Lessons</title>
    <link rel="stylesheet" href="design.css"> </head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <div class="logo">SketchPad.</div>
        <ul class="nav-links">
            <li><a href="#" class="active">All Lessons</a></li>
            <li><a href="#">Activities</a></li>
            <li><a href="#">About</a></li>
        </ul>
        <div class="nav-right">
            <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_full_name']); ?></span>
            <a href="logout.php" class="logout-btn">Log Out</a>
        </div>
    </div>
</nav>

<div class="content-wrapper">
    <div class="overview-box">

<div class="main-content">
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['user_full_name']); ?>!</h1>
        </div>
  

    <div class="overview-box">
        <h2>Computer-Aided Instructional Materials</h2>
        <p>
            Computer-Aided Instructional Materials in Drawing Concepts and Strategies refers to the use of technology and digital tools to help teach drawing skills and concepts. 
            These materials include software, apps, videos, slideshows, and interactive programs that make it easier for students to learn and understand drawing techniques such as 
            <strong>line, shape, proportion, perspective, and shading</strong>. Instead of using only traditional paper and pencil, teachers use computers or devices to 
            present lessons, show examples, and guide students step by step in developing their drawing skills.
        </p>
    </div>
        
    <div class="grid">
    <div class="lesson-card">
        <div class="card-img" style="background-image: url('img/concept.gif');">
        </div>
        
        <div class="card-body">
            <h3>1. Drawing Concepts and Strategies</h3>
            <p>Mastering fundamental elements—line, shape, form, value, and perspective—to create accurate representations.</p>
            <a href="viewer.php?lesson=drawing_concepts" target="_blank" class="btn-start">Start Lesson</a>
        </div>
    </div>

    <div class="lesson-card">
    <div class="card-img" style="background-image: url('img/composition.gif');">
        </div>
        <div class="card-body">
            <h3>2. Composition Strategies</h3>
            <p>Learn how to arrange visual elements effectively to guide the viewer's eye and create impact.</p>
            <a href="viewer.php?lesson=composition" target="_blank" class="btn-start">Start Lesson</a>
        </div>
    </div>

    <div class="lesson-card">
    <div class="card-img" style="background-image: url('img/perspective.gif');">
        </div>
        <div class="card-body">
            <h3>3. Perspective Drawing</h3>
            <p>Understanding vanishing points and spatial depth to create realistic three-dimensional environments.</p>
            <a href="#" class="btn-start">Start Lesson</a>
        </div>
    </div>

    <div class="lesson-card">
    <div class="card-img" style="background-image: url('img/color.gif');">
        </div>
        <div class="card-body">
            <h3>4. Color Theory</h3>
            <p>Explore the color wheel, harmonies, and how to use color to evoke specific moods in your art.</p>
            <a href="#" class="btn-start">Start Lesson</a>
        </div>
    </div>
</div>

</body>
</html>