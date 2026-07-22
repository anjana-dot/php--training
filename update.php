<?php

require_once('connection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = mysqli_real_escape_string($conn, $_POST['original_id']);
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone_no = mysqli_real_escape_string($conn, $_POST['phone_no']);
    $DOB = mysqli_real_escape_string($conn, $_POST['DOB']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);

    $sql = "UPDATE student SET first_name='$first_name', last_name='$last_name', gender='$gender', email='$email', phone_no='$phone_no', DOB='$DOB', course='$course' WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}

?>