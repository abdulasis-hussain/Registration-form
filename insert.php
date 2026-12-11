<?php
require_once "index.php";

if (isset($_POST['submit'])) {
    $full_name = $_POST['fullname'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $school_name = $_POST['school'];
    $index_number = $_POST['index'];
    $subjects =$_POST['subject']?? [];
    
//student
    $sql_student = "INSERT INTO student (full_name,dob,gender) VALUES 
                                ('$full_name','$dob','$gender')";
          if(mysqli_query($conn,$sql_student)){
            $std_id=mysqli_insert_id($conn);

            //school
    $sql_school="INSERT INTO school(st_id,schoolname,indexnumber)VALUES
                 ('$std_id','$school_name','$index_number')";
       mysqli_query($conn,$sql_school); 
        
        //subject
        foreach($subjects as $sub){
            $sql_subject="INSERT INTO subject(subjects,st_id)VALUES
                                              ('$sub','$std_id')";
                  mysqli_query($conn,$sql_subject);                          
        }
          echo"student register successfull";                         
         }else{
            echo"error occured";
         }

         }else{
            echo"sucess";
         }
  
      
$conn->close();
?>
