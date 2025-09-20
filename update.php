<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h2>Update your data</h2>
<form method="post" action="">
    <input type="text" name="id" placeholder="ID"><br>
    <input type="text" name="fullname" placeholder="Full Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="text" name="department" placeholder="Department"><br>
    <button type="submit" name="submit">Updata Me</button>
</form>
<ul>
<li><a href="login.php">login</a></li>
<li><a href="create.php">Register</a></li>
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

     $stmt = $conn->prepare("UPDATE  items SET fullname=?, email=?, department=? WHERE id=?");
        
        $stmt->bind_param("ssss", $fullname, $email,  $department, $id);
       if ($stmt->execute()){
            if($stmt->affected_rows > 0)
            {
                echo "Records updated sucessfully";
            }
            else{
                echo "No updates were updated";
            }
        }
        else{
            echo "Error". $stmt->error;
        }
        
    }
    
?>
