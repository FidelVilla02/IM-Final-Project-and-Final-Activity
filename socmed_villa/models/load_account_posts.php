<?php
include 'db/dbconnect.php';

$aid = $_SESSION['aid'];

// Make sure to use your actual timestamp column name here
$sql = "SELECT * FROM post WHERE aid = '$aid' ORDER BY post_date DESC";  
$result = $con->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
?>
        <div class="post-card">
            <div class="post-header">
                <div class="account-name">
                    <?= htmlspecialchars($_SESSION['firstname']." ".$_SESSION['lastname']); ?>
                </div>
                <div class="post-date">
                    <?= $row['post_date']; ?>
                </div>
            </div>

            <div class="post-text">
                <?= nl2br(htmlspecialchars($row['post_text'])); ?>
            </div>
        </div>
<?php
    }
} else {
    echo "<p class='text-muted'>No posts yet.</p>";
}

$con->close();
?>