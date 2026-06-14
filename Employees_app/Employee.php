<?php

class Employee
{
   public $id;
   public $name;
   public $phone;
   public $department;
   public $designation;
   public $salary;


   public function __construct($id, $name, $phone, $department, $designation, $salary)
   {
      $this->id = trim($id);
      $this->name = trim($name);
      $this->phone = trim($phone);
      $this->department = trim($department);
      $this->designation = trim($designation);
      $this->salary = trim($salary);
   }


   public function save()
   {
      global $db;
      $result= $db->query("insert into employees(name,phone,department,designation,salary)
                        values('$this->name', '$this->phone', '$this->department', '$this->designation', '$this->salary')");
      return $db->insert_id;
   }

   public static function find($id)
   {
      global $db;
      $stmt = $db->query("select * from employees where id= $id");
      return  $stmt->fetch_object();

      
      return $employee;
   }

   public static function all()
   {
      global $db;
      $employeeData=[];

      
      $stmt= $db->query("select * from employees");
      $data= $stmt->fetch_all(MYSQLI_ASSOC);

      foreach($data as $value){
          array_push( $employeeData ,  (object) $value)  ;
      }
      return $employeeData;
   }


   public function update()
   {
       global $db;

       $stmt= $db->query("update employees set 
                          name='$this->name',
                          phone='$this->phone',
                          department='$this->department',
                          designation='$this->designation', 
                          salary='$this->salary' where id = $this->id
                        ");


      return $stmt;
   }

   public static function delete($id)
   {
      global $db;
      $stmt=$db->query("delete from employees where id=$id");
      return   $stmt;
   }


   private function getData()
   {
      return file("employees_data.txt",FILE_SKIP_EMPTY_LINES | FILE_IGNORE_NEW_LINES);
   }
}

//  $student= new Student(2,"Kazi Ahmed","rasel@gmail.com","male", "011111111");
//  $student->update();

//  print_r( Student::find(2) );