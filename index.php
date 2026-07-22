<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Displaying Data from Database</h3>
    <div>
        <button onclick="window.location.href='form.php'">Add New Student</button>
    </div>
    <table border="1" cellspacing="0" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Gender</th>
            <th>Email</th>
            <th>DOB</th>
            <th>Course</th>
            <th>Phone Number</th>
            <th>Action</th>
        </tr>
        <?php
        require_once('connection.php');
        $sql = "SELECT * FROM student";
        $query = mysqli_query($conn, $sql);
        if ($query && mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['first_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['last_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['gender']) . "</td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "<td>" . htmlspecialchars($row['DOB']) . "</td>";
                echo "<td>" . htmlspecialchars($row['course']) . "</td>";
                echo "<td>" . htmlspecialchars($row['phone_no']) . "</td>";
                echo "<td><a href='form.php?id=" . urlencode($row['id']) . "'>Edit</a> | ";
                echo "<a href='action.php?delete_id=" . urlencode($row['id']) . "' onclick=\"return confirm('Delete this student?');\">Delete</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='9'>No records found.</td></tr>";
        }
        ?>
    </table>
</body>
</html>  