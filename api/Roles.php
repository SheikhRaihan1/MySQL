<?php
    include_once "db_config.php";


    function allroles(){
        global $db;
        $stmt = $db->query("select * from roles");
        $result = $stmt->fetch_all(MYSQLI_ASSOC);
        $stmtu = $db->query("select * from users");
        $result_users = $stmtu->fetch_all(MYSQLI_ASSOC);

        return ["roles"=> $result,  "users"=>  $result_users];
    }

    echo json_encode(allroles());


?>