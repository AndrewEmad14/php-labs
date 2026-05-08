<?php
    session_start();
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
    function get_data(){
        $sql_select_statment = "SELECT * FROM users";
        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE, DB_PORT);
        if (mysqli_connect_errno()) {
            trigger_error(mysqli_connect_error());
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
            return false;
        }
        $result = mysqli_query($conn, "SELECT * FROM users");
        $users  = mysqli_fetch_all($result, MYSQLI_ASSOC);
        return $users;
    }
    function display($data){
        if(!isset($_SESSION["login"])){
            header('Location:login.html',true,301);
            return;
        }
        if($data == null){
            echo "<p>No Users</p>";
            return;
        }

        $user = get_user($_SESSION["user_id"]);
        $welcome_message = "Thanks  {$user["name"]}
                            <p>Please review your info</p>
                            email: {$user["email"]}
                            room: {$user["room"]}
                            image:<img width='500' height='500' src={$user["profile_pic"]} alt=nope>";
        echo (nl2br($welcome_message));
        echo "<table>";
            echo "<thead>";
                    echo "<tr>";
                            echo "<th>id</th>";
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
                    $id = $row["id"];
                    echo "<td> <button onclick='window.location=\"update.php?id={$id}\"'>Update</button> </td>";
                    echo "<td> <button onclick='window.location=\"delete.php?id={$id}\"'>Delete</button> </td>";
                    echo "</tr>";
                }
            echo "</tbody>";
        echo "</table>";
        echo " <button onclick='window.location=\"logout.php\"'>Logout</button>";

    }
    display(get_data());
?>