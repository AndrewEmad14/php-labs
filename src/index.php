<?php
    session_start();
    function get_data(){
        if(file_exists("users.txt")){
            $file = file("users.txt");
            $data = [];
            foreach($file as $line){
                    array_push($data,json_decode($line));  
            }
            return $data;
        }
        return null;
        
    }
    function display($data){
         if(!isset($_SESSION["user"])){
            header('Location:login.html',true,301);
            return;
        }
        if($data == null){
            echo "<p>FILE NOT FOUND</p>";
            return;
        }
       
        $user = $_SESSION["user"];
        $welcome_message = "Thanks  {$user["name"]}
                            <p>Please review your info</p>
                            email: {$user["email"]}
                            room: {$user["room"]}
                            ext:{$user["ext"]}
                            image:<img width='500' height='500' src={$user["profile_pic"]} alt=nope>";
        echo (nl2br($welcome_message));
        echo "<table>";
            echo "<thead>";
                    echo "<tr>";
                            echo "<th>name</th>";
                            echo "<th>email</th>";
                            echo "<th>room</th>";
                            echo "<th>ext</th>";
                            echo "<th>image</th>";
                    echo "/<tr>";
            echo "</thead>";
            echo "<tbody>";
                foreach ($data as $row){
                    echo "<tr>";
                        foreach ($row as $key => $value) {
                                if($key=="profile_pic"){
                                    echo "<td><img width='50' height='50' src={$value} alt='nope'></td>";
                                }elseif($key != "password"){
                                    echo "<td>{$value}</td>";
                                }
                        } 
                        
                    echo "</tr>";
                }
            echo "</tbody>";
        echo "</table>";
    }
    display(get_data());

    $_SESSION = array();
    session_destroy();
    echo session_status();
?>