<?php 
$db= new mysqli("localhost", "root", "", "exam_mysql");

$stmt= $db->query("select * from allProduct");
$result =  array_map( fn($p)=> (object) $p , $stmt->fetch_all(MYSQLI_ASSOC));  

$stmtmanu= $db->query("select * from manufacture");
$resultmanu =  array_map( fn($e)=> (object) $e , $stmtmanu->fetch_all(MYSQLI_ASSOC)) ;

// print_r($resultdep);

if(isset($_GET["deleteId"])){
   $id= $_GET["deleteId"];
   $stmt= $db->query("delete from manufacture where id=$id");
   header("location:index.php");
}
if(isset($_POST["btn_submit"])){
   $name= $_POST["name"];
   $location= $_POST["location"];
   $stmt= $db->query("call createManufacture('$name','$location'
   
   
   
   
   )");
   header("location:index.php");
}





?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <h1>Manufacture</h1>
       <table>
            <thead>
                 <tr>
                    <th>Id</th>
                    <th>name</th>
                    <th>location</th>
                    <th>Action</th>
                 </tr>
            </thead>

            <tbody>
                  <?php 
                  
                    foreach ($resultmanu as $key => $manu) {
                        $key ++;
                       echo "
                       
                       <tr>
                        <th>$key</th>
                        <th>$manu->name</th>
                        <th>$manu->location</th>
                        <th> <a href='index.php?deleteId=$manu->id'>Delete</a> </th>
                       </tr>
                       
                       ";
                    }
                  
                  
                  
                  ?>
            </tbody>
       </table>

       <hr>
    <h1>Product</h1>
          <table>
            <thead>
                 <tr>
                    <th>Id</th>
                    <th>name</th>
                    <th>price</th>
                    <th>Manufacture</th>
                   
                 </tr>
            </thead>

            <tbody>
                  <?php 
                  
                    foreach ($result as $key => $pro) {
                        $key ++;
                       echo "
                       
                       <tr>
                        <th>$key</th>
                        <th>$pro->name</th>
                        <th>$pro->price</th>
                        <th>$pro->manufacture</th>
                        
                       </tr>
                       
                       ";
                    }
                  
                  
                  
                  ?>
            </tbody>
       </table>

       <hr>

       <form action="" method="post">
           <div>
              <label for="name">name</label><br>
              <input type="text" name="name" id="">
           </div>
           <div>
              <label for="location">location</label><br>
              <input type="text" name="location" id="">
           </div>
           <div>
              <input type="submit" name="btn_submit" id="">
           </div>
       </form>
</body>
</html>