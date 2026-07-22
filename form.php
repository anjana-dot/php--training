<?php
require_once('connection.php');
$student = [];
$isEdit = false;
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $sql = "SELECT * FROM student WHERE id='$id' LIMIT 1";
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $student = mysqli_fetch_assoc($result);
        $isEdit = true;
    }
}
function fieldValue($student, $key) {
    return isset($student[$key]) ? htmlspecialchars($student[$key]) : '';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $isEdit ? 'Edit Student' : 'Add New Student'; ?></title>
</head>
<body>

<h2><?php echo $isEdit ? 'Edit Student' : 'Add New Student'; ?></h2>
<form action="action.php" method="POST">
    <?php if ($isEdit): ?>
        <input type="hidden" name="original_id" value="<?php echo fieldValue($student, 'id'); ?>">
        ID: <strong><?php echo fieldValue($student, 'id'); ?></strong><br><br>
    <?php else: ?>
        ID:
        <input type="text" name="id" value="<?php echo fieldValue($student, 'id'); ?>" required><br><br>
    <?php endif; ?>

    First Name:
    <input type="text" name="first_name" value="<?php echo fieldValue($student, 'first_name'); ?>" required><br><br>

    Last Name:
    <input type="text" name="last_name" value="<?php echo fieldValue($student, 'last_name'); ?>" required><br><br>

    Gender:
    <label><input type="radio" name="gender" value="Male" <?php echo fieldValue($student, 'gender') === 'Male' ? 'checked' : ''; ?>> Male</label>
    <label><input type="radio" name="gender" value="Female" <?php echo fieldValue($student, 'gender') === 'Female' ? 'checked' : ''; ?>> Female</label><br><br>

    Email:
    <input type="email" name="email" value="<?php echo fieldValue($student, 'email'); ?>" required><br><br>

    Phone Number:
    <input type="text" name="phone_no" value="<?php echo fieldValue($student, 'phone_no'); ?>" required><br><br>

    Date of Birth:
    <input type="date" name="DOB" value="<?php echo fieldValue($student, 'dob'); ?>" required><br><br>

    Course:
    <select name="course" required>
        <option value="BCA" <?php echo fieldValue($student, 'course') === 'BCA' ? 'selected' : ''; ?>>BCA</option>
        <option value="BBA" <?php echo fieldValue($student, 'course') === 'BBA' ? 'selected' : ''; ?>>BBA</option>
        <option value="BSC" <?php echo fieldValue($student, 'course') === 'BSC' ? 'selected' : ''; ?>>BSC</option>
    </select><br><br>

    <input type="submit" name="submit" value="<?php echo $isEdit ? 'Update' : 'Submit'; ?>">
</form>

</body>
</html>