<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h2>Login form</h2>
<form method="post" action="">
    <input type="text" name="id" placeholder="ID"><br>
    
    <input type="email" name="email" placeholder="Email" required><br>
    
    <button type="submit" name="submit">login</button>
</form>
<ul>
<li><a href="create.php">Register</a></li>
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
    $email = $_POST['email'];

     $stmt = $conn->prepare("SELECT id, email,  FROM items WHERE id = ? AND email = ?");
        $stmt->bind_param("ss", $id, $email);
        $stmt->execute();
        
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()){
            header("LOCATION:update.php");
        }
        else{
            echo "Wrong Credentials";
        }
        $stmt->close();
    }
    
?>

