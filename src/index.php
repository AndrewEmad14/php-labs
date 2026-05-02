<?php
    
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
                        echo "<button onClick="{deleteRow()}"></button>"
                    echo "</tr>";
                }
            echo "</tbody>";
        echo "</table>";
    }
    function greet_user(){
        $name_regex = "/^[a-zA-Z]+$/";
        if(isset($_POST["gender"])){
            $gender = $_POST["gender"] ;
        }else{
            echo  "invalid gender";
            return false;
        }
        if(isset($_POST["first_name"]) && preg_match( $name_regex , $_POST["first_name"])){
            $first_name = $_POST["first_name"] ;
        }else{
            echo  "invalid first name";
            return false;
        }
        if(isset($_POST["last_name"]) && preg_match( $name_regex , $_POST["last_name"])){
            $last_name = $_POST["last_name"] ;
        }else{
            echo  "invalid last name";
            return false;
        }
        if(isset($_POST["email"])&& filter_var($_POST["email"],FILTER_VALIDATE_EMAIL)){
            $email = $_POST["email"] ;
        }else{
            echo  "invalid email";
            return false;
        }
        $skills = isset($_POST["skills"])?$_POST["skills"]:[];
        [
        'address'    => $address,
        'country'    => $country,
        'password'   => $password,
        'department' => $department,
        'captcha'    => $captcha
        ] = $_POST;
        $welcome_message = "Thanks  $first_name $last_name";
        print($welcome_message);
        echo "<p>Please review your info</p><br>".PHP_EOL;
        echo "Name: {$email}<br>";
        echo "address: {$address}<br>";
        echo "Your Skills<br>";
        if(count($skills)>0){
            echo implode(", ", $skills) . "<br>";    
        }
            
       
    
        echo "Department {$department} </br>";

        save_to_file($_POST);
        return true;
    }
    
   
    if( greet_user()){
        display_table(get_data());
    }
?>