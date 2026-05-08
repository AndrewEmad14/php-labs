<?php

define("DB_HOST", "db");
define("DB_USER", "root");
define("DB_PASSWORD","root");
define("DB_DATABASE", "lab4db");
define("DB_PORT",3306);
$id = $_GET['id'] ?? null;

if($id === null){
    exit("No ID provided");
}

$sql  = "DELETE FROM users WHERE id = ?";
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE, DB_PORT);
        if (mysqli_connect_errno()) {
            trigger_error(mysqli_connect_error());
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
            return false;
        }
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("Location: index.php", true, 302);
exit();



?>