<?php
    include 'db.php';

    $numStudent = mysqli_fetch_assoc(mysqli_query($conn, "SELECT count(*) as total FROM students"))['total'];

    $result = mysqli_query($conn, "SELECT * FROM students");
    
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
   


    <h1>Student Records Management System</h1>
    <button onclick="window.location.href='student_add.php'">Add Student</button>

    <table>
        <tr>
            <th>ID Number</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['studentID']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['course']; ?></td>
                <td>
                    <button onclick="window.location.href='student_edit.php?id=<?php echo $row['id']; ?>'">Edit</button>
                    <button onclick="window.location.href='student_delete.php?id=<?php echo $row['id']; ?>'">Delete</button>
                </td>
            </tr>
        <?php } ?>
    </table>



</body>
</html>