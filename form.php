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
    <form action="insert.php" method="post">
      
    <!-- section1 -->
    <div class="section">
      <h3>Personal Information</h3>
      <label  for="fullname">Candidate Full Name:</label>
      <input  type="text" id="fullname" name="fullname" >

      <label for="dob">Date of Birth:</label>
      <input  type="date" id="dob" name="dob" >

      <label for="gender">Gender:</label>
      <select id="gender" name="gender" >
        <option value="">--Select Gender--</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select>
      </div>


      <!-- section2 -->
       <div class="section">
        <h3>School Information</h3>
    
        <label for="school">School Name:</label>
      <input type="text" id="school" name="school" >

      <label for="index">Index Number:</label>
      <input type="text" id="index" name="index" placeholder="U0001/001" >

      
         </div>

         <div class="section3">
          <h3>Subject choices</h3>
         

              <div class="subjects">
                <label for=""><input type="checkbox" value="maths" name="subject[]"> maths</label>
                <label for=""><input type="checkbox"value="English"name="subject[]">english</label>
                <label for=""><input type="checkbox" value="arabic"name="subject[]">arabic</label>
                <label for=""><input type="checkbox" value="social"name="subject[]">social</label>
               <label for=""><input type="checkbox" value="history"name="subject[]">history</label>
               <label for=""><input type="checkbox" value="science"name="subject[]">science</label>
               <label for=""><input type="checkbox" value="physics"name="subject[]">physics</label>
               <label for=""><input type="checkbox" value="islamic"name="subject[]">islamic</label>
               <label for=""><input type="checkbox" value="biology"name="subject[]">biology</label>
                <label for=""><input type="checkbox" value="computer"name="subject[]">computer</label>
                <label for=""><input type="checkbox" value="social"name="subject[]">social</label>
               <label for=""><input type="checkbox" value="history"name="subject[]">history</label>
               <label for=""><input type="checkbox" value="science"name="subject[]">science</label>
               <label for=""><input type="checkbox" value="physics"name="subject[]">physics</label>
               <label for=""><input type="checkbox" value="islamic"name="subject[]">islamic</label>
              </div>
              </div>

              <div class="buttons">
      <button id="regi" class="regi" name="submit">Submit Registration</button> 
      <button id="clear" type="reset">clear Form</button>
      </div>
   
    </form>
  </div>

  <script src="scrip.js"></script>

</body>
</html>
