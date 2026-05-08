<?php

define("DB_HOST", "db");
define("DB_USER", "root");
define("DB_PASSWORD","root");
define("DB_DATABASE", "lab4db");
define("DB_PORT",3306);


function get_user($id){
        $sql_select_statment = "SELECT * FROM users WHERE id = ?";
        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE, DB_PORT);
        if (mysqli_connect_errno()) {
            trigger_error(mysqli_connect_error());
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
            return false;
        }

        if ($stmt = mysqli_prepare($conn, $sql_select_statment)) {
            mysqli_stmt_bind_param($stmt, "s", $id);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $user   = mysqli_fetch_assoc($result);
        }
        mysqli_close($conn);
        mysqli_free_result($result); 
        mysqli_stmt_close($stmt);   
        return $user;
}

function update_user($id,$user){
    

    $user_db = $user;
    
    $email_regex = "/.+@.+\..+/";
    $name_regex = "/^[a-zA-Z]+$/";
    $password_regex ="/^[a-z0-9_]{8}$/";
    $ROOM_TYPE=["cloud","Application1","Application2"];
    $allowed_types = ['image/jpeg', 'image/png'];
    $max_size      = 200 * 1024 * 1024; 
    $upload_dir    = 'profile_images/';

    $name = "";
    $email = "";
    $password = "";
    $room = "";
    $ext = "";
    $profile_pic="";
    $image="";
    $destination = "";

    if (isset($_FILES['profile_pic'])&& $_FILES['profile_pic']['error'] !== UPLOAD_ERR_NO_FILE) {
        if($_FILES['profile_pic']['error'] !== UPLOAD_ERR_OK){
            print("Upload error: " . $_FILES['profile_pic']['error']);
            return false; 
            }else{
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
        }
    }
    if(!empty($_POST["name"])){
        if(preg_match( $name_regex , $_POST["name"])){
            $name = trim($_POST["name"]) ;
        }else{
        echo  "invalid  name";
        return false;
    }
    }
    if(!empty($_POST["email"])){
     
        if( preg_match($email_regex,$_POST["email"])){
            $email = trim($_POST["email"]) ;
        }else{
        echo  "invalid email";
        return false;
        }
    }
    if(!empty($_POST["password"])){
        if(preg_match($password_regex,$_POST["password"])){
            $password = $_POST["password"]; 
        }else{
            echo  "invalid password";
            return false;
        }
        
    }
    if(!empty($_POST["room"])){
        $room = $_POST["room"];
        if(!in_array($room,$ROOM_TYPE)){
            echo "invalid selection";
            return false;
        }
    }
    if(!empty($_POST["ext"])){
        $ext = $_POST["ext"];
    }
    if ($image!=null && $destination != null) {
        $check_move = move_uploaded_file($image['tmp_name'], $destination);
        if(!$check_move){
            print("Failed to save the file.");
            return false;
        }
    }

    $sql  = "UPDATE users
    SET name = ?, email = ? , password=?,room=?,profile_pic=?
    WHERE id=?";
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE, DB_PORT);
            if (mysqli_connect_errno()) {
                trigger_error(mysqli_connect_error());
                echo "Failed to connect to MySQL: " . mysqli_connect_error();
                return false;
            }
    $stmt = mysqli_prepare($conn, $sql);
    $updated_name = $name ?: $user_db["name"];
    $updated_email = $email ?: $user_db["email"];
    $updated_password = $password ?: $user_db["password"];
    $updated_room = $room ?: $user_db["room"];
    $updated_profile_pic = $destination ?: $user_db["profile_pic"];

    mysqli_stmt_bind_param($stmt, "sssssi", $updated_name,$updated_email,$updated_password,$updated_room,$updated_profile_pic,$id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    return true;
}


if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user = get_user($id);
    if($user === null){
        echo "no user found";
        exit();
    }
}else{
    echo "No ID provided";
    exit();
}
$result = filter_var($id, FILTER_VALIDATE_INT);
if($result){
    $id = intval($id);
}else{
    echo "invalid id";
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (update_user($id,$user)) {
        header("Location: index.php", true, 302);
        exit();
    }
}




?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration</title>
    <style>
        body { font-family: sans-serif; padding: 20px; line-height: 1.6; }
        .form-group { margin-bottom: 15px; display: flex; align-items: flex-start; }
        label { width: 120px; font-weight: bold; }
        input[type="text"], input[type="password"], textarea, select { width: 300px; padding: 5px; }
        .radio-group, .checkbox-group { display: flex; gap: 15px; flex-wrap: wrap; width: 300px; }
        .captcha-container { margin-left: 120px; }
        .buttons,a { margin-left: 120px; margin-top: 20px; }
        button,a { padding: 5px 15px; cursor: pointer; }
    </style>
</head>
<body>

    <h2>Update</h2>
    <form action="update.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
        
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="<?php echo $user["name"]?>">
        </div>

        <div class="form-group">
            <label for="email">email</label>
            <input type="text" id="email" name="email" placeholder="<?php echo $user["email"]?>">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
        </div>


        <div class="form-group">
                <label for="room">Choose a room:</label>
                <select name="room" id="room">
                        <option value=""><?php echo $user["room"]?></option>
                        <option value="cloud">cloud</option>
                        <option value="Application1">Application1</option>
                        <option value="Application2">Application2</option>
                </select>
        </div>
        




        <div class="form-group">
            <label for="profile_pic">profile pic</label>
            <input type="file" id="profile_pic" name="profile_pic">
            <img src="<?php echo $user["profile_pic"]?>" width=100 height=100 alt="nope">
        </div>
        



        <div class="buttons">
            <button type="submit">Submit</button>
            <button type="reset">Reset</button>
        </div>

    </form>

</body>
</html>