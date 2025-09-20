<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h2>Delete Employee data</h2>
<form method="post" action="">
    <input type="text" name="id" placeholder=" Select ID to delete"><br>
   
    <button type="submit" name="submit">Delete Me</button>
</form>
<ul>
<li><a href="login.php">login</a></li>
<li><a href="update.php">update</a></li>
<li><a href="create.php">Register</a></li>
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
  
     $stmt = $conn->prepare("DELETE FROM items WHERE id= ?");
        
        $stmt->bind_param("s", $id);

       if ($stmt->execute()){
            echo "Record deleted sucessfully!!";
        }
        else{
            echo "Error". $stmt->error;
        }
    }
    
?>

