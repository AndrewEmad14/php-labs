<?php
    $ROOM_TYPE=["cloud","Application1","Application2"];
    function save_to_file($payload){
        $row = json_encode($payload)."\n";
        file_put_contents("customer.txt",$row,FILE_APPEND);
    }
   
    function get_data(){
        if(file_exists("customer.txt")){
            $file = file("customer.txt");
            $data = [];
            foreach($file as $line){
                    array_push($data,json_decode($line));  
            }
            return $data;
        }
        return null;
        
    }
    function display_table($data){
        if($data == null){
            echo "<p>FILE NOT FOUND</p>";
            return;
        }
        echo "<table>";
            echo "<thead>";
                    echo "<tr>";
                            echo "<th>first_name</th>";
                            echo "<th>last_name</th>";
                            echo "<th>address</th>";
                            echo "<th>country</th>";
                            echo "<th>gender</th>";
                            echo "<th>skills</th>";
                            echo "<th>email</th>";
                            echo "<th>password</th>";
                            echo "<th>department</th>";
                            echo "<th>captcha</th>";
                    echo "/<tr>";
            echo "</thead>";
            echo "<tbody>";
                foreach ($data as $row){
                    echo "<tr>";
                        foreach ($row as $key => $value) {
                            if(is_array($value)){
                                $skills = implode(",",$value);
                                echo "<td>{$skills}</td>";
                            }else{

                                echo "<td>{$value}</td>";
                            }
                        }
                    echo "</tr>";
                }
            echo "</tbody>";
        echo "</table>";
    }
    function greet_user(){
        $name_regex = "/^[a-zA-Z]+$/";
        $email_regex = "/.+@.+\..+/";
        if(isset($_POST["name"]) && preg_match( $name_regex , $_POST["name"])){
            $name = $_POST["name"] ;
        }else{
            echo  "invalid  name";
            return false;
        }
        if(isset($_POST["email"])&& filter_var($_POST["email"],FILTER_VALIDATE_EMAIL) && preg_match($email_regex,$_POST["email"])){
            $email = $_POST["email"] ;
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
        if(isset($_POST["confirm_password"]) && $password === $_POST["confirm_password"]){
            $password = $_POST["confirm_password"];
        }else{
            echo  "make sure password match";
            return false;
        }
        if(isset($_POST["room"])){
            $room = $_POST["room"];
            $valid_room = false;
            global $ROOM_TYPE;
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
        
        $welcome_message = "Thanks  $name
                            <p>Please review your info</p>
                            email: {$email}
                            room: {$room}
                            ext:{$ext}
                            image{$image}";
        echo (nl2br($welcome_message));

        save_to_file($_POST);
        return true;
    }
    
   
    if( greet_user()){
        display_table(get_data());
    }
?>