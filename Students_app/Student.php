<?php

class Student
{
    public $id;
    public $name;
    public $email;
    public $department;
    public $cgpa;

    public function __construct($id,$name,$email,$department,$cgpa)
    {
        $this->id = trim($id);
        $this->name = trim($name);
        $this->email = trim($email);
        $this->department = trim($department);
        $this->cgpa = trim($cgpa);
    }

    public function save ()
    {
        global $db;
        $result= $db->query("insert into students(name,email,department,cgpa)
                             values('$this->name', '$this->email', '$this->department', '$this->cgpa')");
         return $result;                    
    }

    public static function find ($id)
    {
      global $db;
      $stmt = $db->query("select * from students where id= $id");
      return  $stmt->fetch_object();

    }
    
     public static function all ()
    {
       global $db;
      $Data=[];

      
      $stmt= $db->query("select * from students");
      $data= $stmt->fetch_all(MYSQLI_ASSOC);

      foreach($data as $value){
          array_push( $Data ,  (object) $value)  ;
      }
      return $Data;
    }

     public function update ()
    {
        global $db;
        $stmt = $db->query("update students set
                             name= '$this->name',
                             email= '$this->email',
                             department= '$this->department',
                             cgpa= '$this->cgpa'
                             WHERE id=$this->id  
                             ");
        return $stmt;                       

    }

     public static function delete ($id)
    {
         global $db;
         $stmt= $db->query("delete from  students where id=$id");
         return $stmt;
    }





}

?>