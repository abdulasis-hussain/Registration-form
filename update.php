<?php
require_once('index.php');
$id = $_GET['id'];


$student_q = "SELECT * FROM student WHERE student_id='$id'";
$res_student = mysqli_query($conn, $student_q);
$student = mysqli_fetch_assoc($res_student);


$school_q = "SELECT * FROM school WHERE st_id='$id'";
$res_school = mysqli_query($conn, $school_q);
$student_school = mysqli_fetch_assoc($res_school);

// Fetch subjects (multiple)
$subject_q = "SELECT * FROM subject WHERE st_id='$id'";
$res_subjects = mysqli_query($conn, $subject_q);
$student_subjects = [];
while($row = mysqli_fetch_assoc($res_subjects)) {
    $student_subjects[] = $row['subjects'];
}


// Handle update
if (isset($_POST['update'])) {
    $full_name = $_POST['fullname'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $school_name = $_POST['school'];
    $index_number = $_POST['index'];
    $subjects = $_POST['subject'] ?? [];

    // UPDATE student
    $updateStudent = "UPDATE student SET
                      full_name='$full_name',
                      dob='$dob',
                      gender='$gender'
                      WHERE student_id='$id'";

    // UPDATE school
    $updateSchool = "UPDATE school SET
                      schoolname='$school_name',
                      indexnumber='$index_number'
                      WHERE st_id='$id'";

    // DELETE old subjects
    $delete_subjects = "DELETE FROM subject WHERE st_id='$id'";
    mysqli_query($conn, $delete_subjects);

    // INSERT new subjects
    foreach($subjects as $sub){
        $sql_subject="INSERT INTO subject(subjects,st_id) VALUES ('$sub','$id')";
        mysqli_query($conn,$sql_subject);                          
    }

    if (mysqli_query($conn, $updateStudent) && mysqli_query($conn, $updateSchool)) {
        header("Location: view.php");
        exit;
    } else {
        echo "Failed: " . mysqli_error($conn);
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Registration Form</title>
  <link rel="stylesheet" href="styl.css">
</head>
<body>

  <div class="container">
    <img src="download.png" alt="flag">
    <h2>Student Registration Form</h2>
    <form  method="post">
      
    <!-- section1 -->
    <div class="section">
      <h3>Personal Information</h3>
      <label  for="fullname">Candidate Full Name:</label>
      <input id="btn" type="text" id="fullname" name="fullname" value="<?php echo $student['full_name'] ?>" required>

      <label for="dob">Date of Birth:</label> 
      <input id="data" type="date" id="dob" name="dob" value="<?php echo $student['dob'] ?>"  required>

      <label for="gender">Gender:</label>
      <select id="gender" name="gender" required>
        <option value="">--Select Gender--</option>
      <option value="Male" <?php if(strtolower($student['gender'])=='male') echo 'selected'; ?>>Male</option>
      <option value="Female" <?php if(strtolower($student['gender'])=='female') echo 'selected'; ?>>Female</option>

      </select>
      </div>


      <!-- section2 -->
       <div class="section">
        <h3>School Information</h3>
    
        <label for="school">School Name:</label>
      <input type="text" id="school" name="school" value="<?php echo $student_school['schoolname'] ?>" required>

      <label for="index">Index Number:</label>
      <input type="text" id="index" name="index" placeholder="U0001/001" value="<?php echo $student_school['indexnumber'] ?>"  required>

      
         </div>

         <div class="section3">
          <h3>Subject choices</h3>
         

              <div class="subjects">
              
                
               <?php $selectedSubject = explode(", ", $row['subjects'] ?? ""); ?>

<?php $selectedSubject = $student_subjects; ?>

<label><input type="checkbox" name="subject[]" value="maths"   <?php if(in_array("maths", $selectedSubject)) echo 'checked'; ?>> Maths</label>
<label><input type="checkbox" name="subject[]" value="English" <?php if(in_array("English", $selectedSubject)) echo 'checked'; ?>> English</label>
<label><input type="checkbox" name="subject[]" value="arabic"  <?php if(in_array("arabic", $selectedSubject)) echo 'checked'; ?>> Arabic</label>
<label><input type="checkbox" name="subject[]" value="science" <?php if(in_array("science", $selectedSubject)) echo 'checked'; ?>> Science</label>
<label><input type="checkbox" name="subject[]" value="physics" <?php if(in_array("physics", $selectedSubject)) echo 'checked'; ?>> Physics</label>
<label><input type="checkbox" name="subject[]" value="biology" <?php if(in_array("biology", $selectedSubject)) echo 'checked'; ?>> Biology</label>
<label><input type="checkbox" name="subject[]" value="islamic" <?php if(in_array("islamic", $selectedSubject)) echo 'checked'; ?>> Islamic</label>
<label><input type="checkbox" name="subject[]" value="history" <?php if(in_array("history", $selectedSubject)) echo 'checked'; ?>> History</label>
<label><input type="checkbox" name="subject[]" value="computer" <?php if(in_array("computer", $selectedSubject)) echo 'checked'; ?>> Computer</label>
<label><input type="checkbox" name="subject[]" value="socail" <?php if(in_array("socail", $selectedSubject)) echo 'checked'; ?>> socail</label>
<label><input type="checkbox" name="subject[]" value="history" <?php if(in_array("history", $selectedSubject)) echo 'checked'; ?>> history</label>
<label><input type="checkbox" name="subject[]" value="physics" <?php if(in_array("physics", $selectedSubject)) echo 'checked'; ?>> physics</label>
<label><input type="checkbox" name="subject[]" value="islamic" <?php if(in_array("islamic", $selectedSubject)) echo 'checked'; ?>> islamic</label>
<label><input type="checkbox" name="subject[]" value="Nutrition" <?php if(in_array("Nutrition", $selectedSubject)) echo 'checked'; ?>> Nutrition</label>

              </div>
              </div>

              <div class="buttons">
      <button id="regi" class="regi" name="update">update Registration</button> 
      <button id="clear" type="reset">clear Form</button>
      </div>
   
    </form>
  </div>

  <script src="assests/scrip.js"></script>

</body>
</html>
