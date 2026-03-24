<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Get the lesson from the URL
$lesson = $_GET['lesson'] ?? 'default';

// Map the ID to the actual PDF filename in your folder
$files = [
    'drawing_concepts' => 'pdfs/concepts.pdf',
    'composition'      => 'pdfs/composition.pdf',
    'perspective'      => 'pdfs/perspective.pdf',
    'color_theory'     => 'pdfs/color.pdf'
];

$pdf_path = $files[$lesson] ?? 'pdfs/not_found.pdf';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SketchPad - Lesson Viewer</title>
    <link rel="stylesheet" href="design.css">
    <style>
        body { margin: 0; padding: 0; display: flex; flex-direction: column; height: 100vh; }
        
        .viewer-container {
            flex: 1;
            display: flex;
            flex-direction: column; /* Stack PDF and Activity Button */
            background: #0f172a; 
            padding: 20px;
            align-items: center;
            overflow-y: auto; /* Enables scrolling for the trigger */
        }

        .pdf-frame {
            width: 90%;
            min-height: 85vh; /* Standardized height to ensure scrolling is needed */
            border: 1px solid #334155;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            flex-shrink: 0;
        }

        .back-nav {
            background: #1e293b;
            padding: 15px 40px;
            border-bottom: 1px solid #334155;
            display: flex;
            align-items: center;
            justify-content: space-between; /* Keeps logo and close button separated */
        }

        /* Activity Button Styles */
        .activity-trigger-zone {
            text-align: center;
            padding: 40px;
            opacity: 0; /* Hidden by default */
            transform: translateY(20px);
            transition: all 0.5s ease;
        }

        .activity-trigger-zone.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .btn-activity {
            display: inline-block;
            padding: 15px 40px;
            background: #6366f1; /* Your brand purple */
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
            transition: 0.3s;
        }

        .btn-activity:hover {
            background: #4f46e5;
            transform: scale(1.05);
        }

        .logo { font-weight: bold; color: #6366f1; }
        
        .close-btn {
            color: #94a3b8;
            text-decoration: none;
            padding: 8px 16px;
            border: 1px solid #334155;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="back-nav">
    <div style="display: flex; align-items: center;">
        <div class="logo" style="margin-right: 20px;">SketchPad.</div>
        <span style="color: #94a3b8;">Lesson: <?php echo ucwords(str_replace('_', ' ', $lesson)); ?></span>
    </div>
    <a href="javascript:window.close();" class="close-btn">Close Tab</a>
</div>

<div class="viewer-container" id="scrollWindow">
    <iframe src="<?php echo $pdf_path; ?>#toolbar=0" class="pdf-frame"></iframe>

    <div class="activity-trigger-zone" id="activityZone">
        <p style="color: #94a3b8; margin-bottom: 15px;">Excellent work! You've finished reading.</p>
        <a href="quiz.php?lesson=<?php echo $lesson; ?>" class="btn-activity">Take Activity</a>
    </div>
</div>

<script>
    const scrollWindow = document.getElementById('scrollWindow');
    const activityZone = document.getElementById('activityZone');
    let activityShown = false;

    // Detect when the user scrolls near the bottom of the container
    scrollWindow.addEventListener('scroll', () => {
        const scrollPosition = scrollWindow.scrollTop + scrollWindow.clientHeight;
        const scrollHeight = scrollWindow.scrollHeight;

        // Trigger when within 50px of the bottom
        if (!activityShown && (scrollHeight - scrollPosition) < 50) {
            activityZone.classList.add('visible');
            activityShown = true;
        }
    });
</script>

</body>
</html>