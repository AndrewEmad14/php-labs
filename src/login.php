<?php
  function get_user($email){
        if(file_exists("users.txt")){
            $file = file("users.txt");
            foreach($file as $line){
                    $user = json_decode($line,true); 
                    if ($user["email"]===$email){
                        return $user;
                    }
            }
        }
        return null;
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
    $_SESSION["user"]=$user;
    return true;
  }
  if(check_user()){
    header("Location: index.php", true, 302);
    exit();
  }

?>