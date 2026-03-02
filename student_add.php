<?php
    include 'db.php';

  $message = "";

    if (isset($_POST['save'])) {
$studentID = $_POST['studentID'];
  $name = $_POST['name'];
  $email = $_POST['email'];
  $course = $_POST['course'];
 
  
  if ($name == "" || $email == "" || $course == "") {
    $message = "All fields are required!";
  } else {
    $sql = "INSERT INTO students (studentID, name, email, course)
            VALUES ('$studentID', '$name', '$email', '$course')";
    if (mysqli_query($conn, $sql)) {
      header("Location: index.php");
      exit;
    } else {
      $message = "Failed to save student.";
    }
  }
}

    

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    

    <h1>Create Student Record</h1>

    

    <form method="POST" action="">
        <label for="studentID">ID Number</label> 
        <br>
        <input type="text" id="studentID" name="studentID" required>
        <br>

        <label for="name">Name</label> 
        <br>
        <input type="text" id="name" name="name" required>
        <br>

        <label for="email">Email</label> 
        <br>
        <input type="email" id="email" name="email" required>
        <br>

        <label for="course">Course</label> 
        <br>
        <input type="text" id="course" name="course" required>
        <br>

        <button type="submit" name="save">Add Student</button> 
        <button type="button" onclick="window.location.href='index.php'">Cancel</button>




    </form>
</body>
</html>