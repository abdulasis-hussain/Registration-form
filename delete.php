<?php
require_once ('index.php');
$id=$_GET['id'];
$delete="DELETE FROM student WHERE student_id='$id'";

if(mysqli_query($conn,$delete)){
    header('location: view.php');
    echo "deleted"; 
}else{
    echo "not deleted";
}





?>