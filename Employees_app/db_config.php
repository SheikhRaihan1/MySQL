<?php
try {
    $db = new mysqli("localhost", "root", "", "employees");
} catch (\Throwable $th) {
    echo $th->getMessage();
}


?>