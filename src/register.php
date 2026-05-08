<?php
    define("DB_HOST", "db");
    define("DB_USER", "root");
    define("DB_PASSWORD","root");
    define("DB_DATABASE", "lab4db");
    define("DB_PORT",3306);
   
    function save_to_file($payload){
        ["name"=>$name,"email"=>$email,"password"=>$password,"room"=>$room,"profile_pic"=>$profile_pic] = $payload;
        $sql_create_users_table = "CREATE TABLE IF NOT EXISTS users(
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(100) NOT NULL,
            room VARCHAR(100) NOT NULL,
            profile_pic VARCHAR(200) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

        )";
        $sql_insert_user = "INSERT INTO users (name,email,password,room,profile_pic)
                            VALUES('{$name}','{$email}','{$password}','{$room}','{$profile_pic}')";
        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE, DB_PORT);
        if (mysqli_connect_errno()) {
            trigger_error(mysqli_connect_error());
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
            return false;
        }
        //create table
        if(!mysqli_query($conn,$sql_create_users_table)){
            echo "Error: " . mysqli_error($conn);
            return false;
        }
        //insert user
        if(!mysqli_query($conn,$sql_insert_user)){
  
        
            echo "Error: " . mysqli_error($conn);
            return false;
        }
        mysqli_close($conn);
        return true;
        
    }
    function create_user(){
        
        $email_regex = "/.+@.+\..+/";
        $name_regex = "/^[a-zA-Z]+$/";
        $password_regex ="/^[a-z0-9_]{8}$/";
        $ROOM_TYPE=["cloud","Application1","Application2"];
        $allowed_types = ['image/jpeg', 'image/png'];
        $max_size      = 200 * 1024 * 1024; 
        $upload_dir    = 'profile_images/';

        if(!is_dir($upload_dir)){
            mkdir($upload_dir,0755,true);
        }

        if (!isset($_FILES['profile_pic']) || $_FILES['profile_pic']['error'] !== UPLOAD_ERR_OK) {
            print("Upload error: " . $_FILES['image']['error']);
            return false;
        }
        if(isset($_POST["name"]) && preg_match( $name_regex , $_POST["name"])){
            $name = trim($_POST["name"]) ;
        }else{
            echo  "invalid  name";
            echo  "{$_POST['name']}";
            return false;
        }
        if(isset($_POST["email"])&&  preg_match($email_regex,$_POST["email"])){
            $email = trim($_POST["email"]) ;
        }else{
            echo  "invalid email";
            return false;
        }
        if(isset($_POST["password"])&& preg_match($password_regex,$_POST["password"])){
            $password = $_POST["password"];
        }else{
            echo  "invalid password";
            return false;
        }
        if(!(isset($_POST["confirm_password"]) && $password === $_POST["confirm_password"])){
            echo  "make sure password match";

            return false;
        }
        if(isset($_POST["room"])){
            $room = $_POST["room"];
            $valid_room = false;
          
            foreach ($ROOM_TYPE as $type){
                if($room === $type){
                    $valid_room = true;
                    break;
                }
            }
            if(!$valid_room){
                echo "invalid selection";
                return false;
            }
        }else{
            echo "select a room";
            return false;
        }

        $image = $_FILES['profile_pic'];
        if ($image['size'] > $max_size) {
            print("File too large. Max 2MB allowed.");
            return false;
        }
        $finfo     = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $image['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime_type, $allowed_types)) {
            print("Invalid file type. Only JPG, PNG, GIF, WEBP allowed.");
            return false;
        }

        $mime_to_ext = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
        ];

        $extension = $mime_to_ext[$mime_type]; 
        $safe_name   = uniqid('img_', true) . '.' . strtolower($extension);
        $destination = $upload_dir . $safe_name;

        if (!move_uploaded_file($image['tmp_name'], $destination)) {
            print("Failed to save the file.");
            return false;
        }
        $password = password_hash($password,PASSWORD_BCRYPT);
        $payload = $_POST;
        $payload["profile_pic"]=$destination;
        $payload["password"] = $password;
        unset($payload["confirm_password"]);
        return save_to_file($payload);
        
    }
    if(create_user()){
      header('location:login.html',302);
    }
    
?>