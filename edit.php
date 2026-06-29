<?php
include 'db.php';

// CHECK ID EXISTS
if(!isset($_GET['id'])){
    die("Invalid Request");
}

$id = $_GET['id'];

// GET DATA
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

// IF NO DATA FOUND
if(!$row){
    die("Student not found");
}

// UPDATE DATA
if(isset($_POST['update'])){

    $name = $_POST['name'];
    $email = $_POST['email'];

    mysqli_query($conn, "UPDATE students SET name='$name', email='$email' WHERE id=$id");

    header("Location: view.php");
    exit();
}
?>

<h2>Edit Student</h2>

<form method="POST">
    <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
    <input type="email" name="email" value="<?php echo $row['email']; ?>" required>

    <button name="update">Update</button>
</form>