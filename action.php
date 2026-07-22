<?php
require_once('connection.php');

if (isset($_GET['delete_id'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    $sql = "DELETE FROM student WHERE id='$delete_id'";
    if (mysqli_query($conn, $sql)) {
        header('Location: index.php?msg=deleted');
        exit;
    }
    echo 'Error deleting data: ' . mysqli_error($conn);
    exit;
}

if (isset($_POST['submit'])) {
    $original_id = mysqli_real_escape_string($conn, $_POST['original_id'] ?? '');
    $id = mysqli_real_escape_string($conn, $_POST['id'] ?? '');
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name'] ?? '');
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name'] ?? '');
    $gender = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $DOB = mysqli_real_escape_string($conn, $_POST['DOB'] ?? '');
    $course = mysqli_real_escape_string($conn, $_POST['course'] ?? '');
    $phone_no = mysqli_real_escape_string($conn, $_POST['phone_no'] ?? '');

    if (!empty($original_id)) {
        $sql = "UPDATE student SET first_name='$first_name', last_name='$last_name', gender='$gender', email='$email', dob='$DOB', course='$course', phone_no='$phone_no' WHERE id='$original_id'";
        if (mysqli_query($conn, $sql)) {
            header('Location: index.php?msg=updated');
            exit;
        }
        echo 'Error updating data: ' . mysqli_error($conn);
        exit;
    }

    if (empty($id)) {
        echo 'ID is required.';
        exit;
    }

    $sql = "INSERT INTO student (id, first_name, last_name, gender, email, dob, course, phone_no)
            VALUES ('$id', '$first_name', '$last_name', '$gender', '$email', '$DOB', '$course', '$phone_no')";
    if (mysqli_query($conn, $sql)) {
        header('Location: index.php?msg=inserted');
        exit;
    }
    echo 'Error inserting data: ' . mysqli_error($conn);
    exit;
}

echo 'No data received.';
?>
