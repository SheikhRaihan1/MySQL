<?php
// connected the school database created at php myadmin
try {
    $db= new mysqli("localhost", "root", "", "school");
    // echo "Connected succefully";
} catch (\Throwable $th) {
    echo $th->getMessage();
}

// select table and fetch the data from students table 

// $data = $db->query("select * from students");
// $students = $data->fetch_all(MYSQLI_ASSOC);

// foreach ($students as $value){

//     echo $value["id"] ."<br>";
//     echo $value["name"] ."<br>";
//     echo $value["email"] ."<br>";
//     echo $value["gender"] ."<br>";

//     echo "<br>";
//     echo "<br>";
//     echo "<br>";
// }

?>