<?php

    function get_last_id(){
        if(file_exists("users.txt")){
            $file = file("users.txt");
            foreach($file as $line){
                    $user=json_decode($line);  
            }
            return $user["id"] ?? 0;
        }
        return null;
        
    }
    function save_to_file($payload){
        $payload["id"]=get_last_id();
        $row = json_encode($payload)."\n";
        file_put_contents("users.txt",$row,FILE_APPEND);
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
        if(isset($_POST["ext"])){
            $ext = $_POST["ext"];
        }else{
            echo  "invalid ext";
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
        save_to_file($payload);
        return true;
    }
    if(create_user()){
      header('location:login.html',301);
    }
    
?>