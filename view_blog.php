<?php
include_once('includes/db_connect.php');

$id = $_GET['id'];
$sql = "SELECT * FROM blogs WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$blog = $result->fetch_assoc();

include_once('templates/header.php');
?>

<div class="container">
    <h2><?php echo $blog['title']; ?></h2>
    <p><small>Posted on: <?php echo $blog['created_at']; ?></small></p>
    <div>
        <?php echo nl2br($blog['content']); ?>
    </div>
</div>

<?php include_once('templates/footer.php'); ?>