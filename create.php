<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h2>Add New Employee</h2>
<form method="post" action="">
    <input type="text" name="id" placeholder="ID"><br>
    <input type="text" name="fullname" placeholder="Full Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="text" name="department" placeholder="Department"><br>
    <button type="submit" name="submit">Add Employee</button>
</form>
<ul>
<li><a href="login.php">login</a></li>
<li><a href="update.php">update</a></li>
<li><a href="delete.php">Delete</a></li>
</ul>
</body>
</html>

<?php
$servername="localhost";
$ussername = "root";
$password = '';
$dbname = "brand";

$conn = new mysqli($servername, $ussername, $password, $dbname);
if($conn->connect_error){
    die("connection failed".$conn->connect_error);
}
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $id = $_POST['id'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $department = $_POST['department'];

     $stmt = $conn->prepare("INSERT INTO items (id, fullname, email,  department) VALUES (?, ?, ?, ?)");
        
        $stmt->bind_param("ssss", $id, $fullname, $email,  $department);

        if ($stmt->execute()){
            //header("LOCATION:.php");
            //exit;
        }
        else{
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }
    
?>

