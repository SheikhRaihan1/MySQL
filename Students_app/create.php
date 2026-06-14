

<?php 
  include_once "db_config.php";
  include_once("Student.php");

  $errors=[];
  if(isset($_POST['btn_submit'])){

     $id= 1;
     $name= $_POST["name"];
     $email= $_POST["email"];
     $department= $_POST["department"];
     $cgpa= $_POST["cgpa"];

   //   print_r($_POST);

     if($name == ""){
      $errors["name"]= "name must have given value";
     }

     if(!count($errors)){
       $student= new Student($id,$name, $email,$department, $cgpa);
       $success=  $student->save();
        
       echo  $success;
       header("location:index.php");

     }
  }

?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/css/bootstrap.min.css" integrity="sha512-Ez0cGzNzHR1tYAv56860NLspgUGuQw16GiOOp/I2LuTmpSK9xDXlgJz3XN4cnpXWDmkNBKXR/VDMTCnAaEooxA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/js/bootstrap.min.js" integrity="sha512-EKWWs1ZcA2ZY9lbLISPz8aGR2+L7JVYqBAYTq5AXgBkSjRSuQEGqWx8R1zAX16KdXPaCjOCaKE8MCpU0wcHlHA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
</head>
<body>
    <div class="container mt-5">
         <div class="row">
             <div class="col-lg-12">

        <a class="btn btn-primary" href="index.php">Manage Student</a>
    
    <form action="#" method="post">
       <!-- <div>
         <label class="form-label" for="id">ID</label> <br>
          <input class="form-control" type="text" name="id" id="id">
          <span style="color:red"><?php //echo isset($errors["id"]) ? "{$errors["id"]}":"" ?> </span> 
       </div> -->
       <div>
         <label  class="form-label"for="name">Name</label> <br>
          <input class="form-control" type="text" name="name" id="">
       </div>
       <div>
         <label class="form-label"  for="email">Email</label> <br>
          <input  class="form-control" type="text" name="email" id="">
       </div>
       <div>
         <label for="department">Department</label> <br>
           <select class="form-select" name="department" id="">
            <option value="Science">Science</option>
            <option value="IT">IT</option>
            <option value="ICT">ICT</option>
            <option value="Management">Management</option>
           </select>
       </div>
        <div>
         <label class="form-label" for="cgpa">Cgpa</label> <br>
          <input class="form-control" type="text" name="cgpa" id="cgpa">
       </div>
        <div>
        
          <input class="btn btn-primary mt-2" type="submit" name="btn_submit" >
       </div>

    </form>
   

        </div>
         </div>
    </div>
</body>
</html>