<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="views/res/style.css?v=2" rel="stylesheet">
</head>
<body>

<div class="app-wrapper">  

<?php include 'views/nav.php'?>

<!-- MAIN CONTENT -->
<div class="main-content container my-4">

    <!-- Timeline Container -->
    <div class="timeline-container">
        <?php include 'models/load_timeline.php' ?>
    </div>

</div>

<?php include 'views/footer.php' ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>