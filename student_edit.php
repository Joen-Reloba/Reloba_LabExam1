<?php
include "db.php";
$message = "";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  header("Location: index.php");
  exit;
}
$id = (int) $_GET['id'];
 
$get = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
$students= mysqli_fetch_assoc($get);
 
if (isset($_POST['update'])) {
  $studentID = $_POST['studentID'];
  $name = $_POST['name'];
  $email = $_POST['email'];
  $course = $_POST['course'];
 
  mysqli_query($conn, "UPDATE students
    SET studentID='$studentID', name='$name', email='$email', course='$course'
    WHERE id=$id");
 
  header("Location: index.php");
  exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    

    <h1>Edit Student Record</h1>
    <?php if ($message != "") { ?>
      <p><?php echo $message; ?></p>
    <?php } ?>


    <form method="post" action="?id=<?php echo $id; ?>">
        <label for="id">ID Number</label> 
        <br>
        <input type="text" id="studentID" name="studentID" value="<?php echo $students['studentID'];?>">
        <br>

        <label for="name">Name</label> 
        <br>
        <input type="text" id="name" name="name" value="<?php echo $students['name'];?>">
        <br>

        <label for="email">Email</label> 
        <br>
        <input type="email" id="email" name="email" value="<?php echo $students['email'];?>">

        <br>

        <label for="course">Course</label> 
        <br>
        <input type="text" id="course" name="course" value="<?php echo $students['course'];?>">
        <br>

        <button type="submit" name="update">Update Student</button> 
        <button onclick="window.location.href='index.php'">Cancel</button>




    </form>
</body>
</html>