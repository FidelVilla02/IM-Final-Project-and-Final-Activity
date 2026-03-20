<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="views/res/style.css" rel="stylesheet">
</head>
<body>
    <div class="app-wrapper">  
        <?php
        session_start();
        if (!isset($_SESSION['aid'])) {
            header("Location: login.php");
            exit();
        }
        include 'views/nav.php';
        ?>

        <div class="container">
            <div class="banner">
                    <div class="pro-pic">
                  </div>
                <div class="banner-name">
                    <?= htmlspecialchars($_SESSION['firstname']." ".$_SESSION['lastname']); ?>
                </div>
            </div>
           
            
            <div class="post-container">
                <form id="post-form" action="models/add_post.php" method="POST">
                   <textarea id="post-area" name="post-area" class="form-control custom-textarea" placeholder="What's on your mind?"></textarea>
                    <input type="submit" id="post-button" class="btn btn-primary" value="post">
                </form>      
            </div>
            
            <div class="account-post">
                <?php include 'models/load_account_posts.php'; ?>
            </div>
        </div>
    </div>

    <?php include 'views/footer.php' ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>