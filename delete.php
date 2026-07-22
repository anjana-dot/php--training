<?php
require_once('connection.php');
$id = mysqli_real_escape_string($conn, $_GET['delete_id']);
$sql = "DELETE FROM student WHERE id='$id'";
if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
    exit();
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>
 