<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php 
session_start();
if(isset($_POST["username"]) && isset($_POST["password"])){
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "oop";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

    $username = $_POST["username"];
    $password = $_POST["password"];
    $sql = "SELECT * FROM account WHERE username = '$username'";
    //excute
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        var_dump($row);
        if(password_verify($password, $row["password"])) {
            $_SESSION["username"] = $row["username"];
            echo "<h1>WELCOME " . $_SESSION['username'] . "</h1>";
        }
    } else {
        echo "0 results";
    }
}
    ?>
    <form action="login.php" method="post">
        <input type="text" placeholder="Enter name: " name="username">
        <input type="password" placeholder="Enter password: " name="password">
        <button type="submit">login</button>
    </form>

</body>
</html>