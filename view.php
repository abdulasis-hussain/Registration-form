<?php
require_once('index.php');


//get students
$sql_students="SELECT * FROM student";
$result_students=mysqli_query($conn,$sql_students);
if(mysqli_num_rows($result_students)>0){
    ?>
    <table border="1">
          <style>
            table{
                background-color:bink;
                color:width;
                 margin-left:30px;
                 margin-top:4rem;
            }
            th{
                background-color:blue;
                color:white;
                padding:4px;
            }
        
    </style>


      
    <caption> <h2>Registered Students</h2></caption>
    <tr>
            <th>id</th>
            <th>full_name</th>
            <th>dob</th>
            <th>gender</th>
            <th>schoolname</th>
            <th>indexnumber</th>
            <th>subjects</th>
            <th>action</th>
    </tr>

    
    <?php
    while($student=mysqli_fetch_assoc($result_students)){
        ?>
        <tr>
            <td><?php echo $student['student_id'];?> </th>
            <td><?php echo $student['full_name']; ?></td>
            <td><?php echo  $student ['dob']; ?></td>
            <td><?php echo $student['gender'];  ?></td>
       
        <?php
        //get school information
        $id=$student['student_id'];
        $sql_school="SELECT * FROM school WHERE st_id=$id";
        $result_school=mysqli_query($conn,$sql_school);
        if(mysqli_num_rows($result_school)>0){
            $school=mysqli_fetch_assoc($result_school);
            ?>
            <td><?php echo $school['schoolname']; ?></td>
            <td><?php echo $school['indexnumber'];  ?></td>
            
            
            
             <?php
        }else{
            ?>
           
            
            
           
             <?php
        }
        //get subjects
        $sql_subjects="SELECT * FROM subject WHERE st_id=$id";
        $result_subjects=mysqli_query($conn,$sql_subjects);
        $subjects=[];
        if($result_subjects){
            while($sub=mysqli_fetch_assoc($result_subjects)){
                $subjects[]=$sub['subjects'];
            }
        }
        ?>
        <td><?php  echo implode(", ",$subjects);  ?></td>
        <td>
         <a href="delete.php?id=<?php echo $student['student_id'] ?>">delete</a>
         <a href="update.php?id=<?php echo $student['student_id'] ?>">update</a>
        </td>
          </tr>
        <?php
    }
    ?>
  

  
    </table>
    <?php
}else{
    echo "not found student";
}


?>





