<?php
include 'db.php';

$message = "";

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];

    $sql = "INSERT INTO students(name, email) VALUES('$name', '$email')";

    if(mysqli_query($conn, $sql)){
        $message = "Data inserted successfully";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

<div class="container">

    <h2>Student Registration Form</h2>

    <?php if($message) echo "<p>$message</p>"; ?>

    <!-- 👉 PASTE YOUR FORM HERE -->
    <form method="POST">

        <input type="text" name="name" placeholder="Enter Your Name" required>

        <input type="email" name="email" placeholder="Enter Your Email" required>

        <button type="submit" name="submit">Register</button>

    </form>

    <br><br>
    <a href="view.php">👉 View All Students</a>

</div>

</body>
</html>