<?php
  define("DB_HOST", "db");
  define("DB_USER", "root");
  define("DB_PASSWORD","root");
  define("DB_DATABASE", "lab4db");
  define("DB_PORT",3306);
  function get_user($email){
        $sql_select_statment = "SELECT * FROM users WHERE email = ?";
        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE, DB_PORT);
        if (mysqli_connect_errno()) {
            trigger_error(mysqli_connect_error());
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
            return false;
        }

        if ($stmt = mysqli_prepare($conn, $sql_select_statment)) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $user   = mysqli_fetch_assoc($result);
        }
        mysqli_close($conn);
        mysqli_free_result($result); 
        mysqli_stmt_close($stmt);   
        return $user;
    }
  function check_user(){
    if(isset($_POST["email"])&&  filter_var($_POST["email"],FILTER_VALIDATE_EMAIL) ){
                $email = trim($_POST["email"]) ;
            }else{
                echo  "invalid email";
                return false;
            }
    if(isset($_POST["password"])){
            $password = $_POST["password"];
        }else{
            echo  "invalid password";
            return false;
        }
    $user = get_user($email);
 
    if($user === null|| !password_verify($password,$user["password"])){
      echo "wrong email or password";
      return false;
    }
    session_start();
    
    $_SESSION["login"]=true;
    $_SESSION["user_id"]=$user["id"];
    return true;
  }
  if(check_user()){
    header("Location: index.php", true, 302);
    exit();
  }

?>