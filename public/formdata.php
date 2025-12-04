<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Job Application Form</title>
  <link rel="stylesheet" href="/PHP/public/css/job.css" />

  <?php include __DIR__ . '/../controllers/sessionCheck.php';?>
</head>
<body>
  
 <form action="../../PHP/controllers/dataController.php" method="POST" >
  <!-- <form action="../../PHP/controllers/displayDataController.php" method="POST" > -->
    <h3>Job Application Form
    </h3>
    <!-- Personal Details -->
    <fieldset>
      <legend>Personal Details</legend>

      <div class="form-group">
        <label>First Name <span class="red">*</span>:</label>
        <input type="text" class="clear" name="fname" />
      </div>

      <div class="form-group">
        <label>Middle Name<span class="red">*</span>:</label>
        <input type="text" class="clear" name="mname" />
      </div>

      <div class="form-group">
        <label>Last Name<span class="red">*</span>:</label>
        <input type="text" class="clear" name="lname" />
      </div>

      <div class="form-group">
        <label>Address:</label>
        <textarea name="address" class="clear"></textarea>
      </div>

      <div class="form-group">
        <label>Gender<span class="red">*</span>:</label>
        <div class="radio-group">
          <label><input type="radio" name="gender" value="Male" /> Male</label>
          <label><input type="radio" name="gender" value="Female" /> Female</label>
        </div>
      </div>

      <div class="form-group">
        <label>Email<span class="red">*</span>:</label>
        <input type="email" name="email" class="clear" />
      </div>

      <div class="form-group">
  <label>Date of Birth<span class="red">*</span>:</label>
  <input type="date" name="dob" id="dob" max="" />
</div>

      <div class="form-group">
        <label>Mobile No<span class="red">*</span>:</label>
        <input type="tel" name="mobile" class="clear" />
      </div>

      <div class="form-group">
        <label>Alternative No:</label>
        <input type="tel" name="alt_mobile" />
      </div>
    </fieldset>

    <!-- Education Details -->
    <fieldset>
      <legend>Education Details</legend>

      <div class="form-group">
        <label>Highest Qualification<span class="red">*</span>:</label>
        <select name="qualification" >
          <option value="">Select</option>
          <option>Matric Passed</option>
          <option>12th Passed</option>
          <option>Graduate</option>
          <option>Post Graduate</option>
        </select>
      </div>

      <div class="form-group">
        <label>SSC Marks(%)<span class="red">*</span>:</label>
        <input type="number" name="ssc"  />
      </div>

      <div class="form-group">
        <label>HSC Marks(%)<span class="red">*</span>:</label>
        <input type="number" name="hsc"  />
      </div>

      <div class="form-group">
        <label>School Name<span class="red">*</span>:</label>
        <input type="text" class="clear" name="school"  />
      </div>

      <div class="form-group">
        <label>College Name<span class="red">*</span>:</label>
        <input type="text" name="college"  />
      </div>

      <div class="form-group">
        <label>Degree<span class="red">*</span>:</label>
        <input type="text" class="clear" name="degree" />
      </div>

      <div class="form-group">
        <label>SPGA (Out of 10)<span class="red">*</span>:</label>
        <input type="text" name="sgpa" class="clear"  />
      </div>

      <div class="form-group">
        <label>CGPA (Out of 10)<span class="red">*</span>:</label>
        <input type="text" name="cgpa"  class="clear" />
      </div>

      <div class="form-group">
        <label>Any Prior Work Experience:</label>
        <select name="experience" id="experience">
          <option value="">Select</option>
          <option value="Yes">Yes</option>
          <option value="No">No</option>
        </select>
      </div>
    </fieldset>

    <!-- Previous Employment Details -->
    <fieldset id="empFieldset" style="display: none">
      <legend>Previous Employment Details</legend>

      <div class="form-group">
        <label>Work Experience<span class="red">*</span>:</label>
        <select name="work_exp" >
          <option value="">Select</option>
          <option>1 Year</option>
          <option>2 Years</option>
          <option>3+ Years</option>
          <option>No Experience</option>
        </select>
      </div>

      <div class="form-group">
        <label>Previous Employer's Name:</label>
        <input type="text" class="clear" name="employer" />
      </div>

      <div class="form-group">
        <label>Your Job in Previous Year:</label>
        <input type="text" class="clear" name="job" />
      </div>
    </fieldset>
    <fieldset>
      <legend>Your details</legend>
      <div class="form-group">
        <label>Applying for<span class="red">*</span>:</label>
        <select name="role" id="">
          <option value="Senior developer">Senior developer</option>
          <option value="Junior developer">Junior developer</option>
          <option value="Project Manager">Project Manager</option>
          <option value="HR">Human Resource Department</option>
        </select>


        <label>Resume<span class="red">*</span>:</label>
        <input type="file" name="resume"  />
      </div>
      </fieldset>

    <!-- Submit + Home Buttons -->
    <div class="btn-container">
      <button type="submit">Submit</button>
      
    </div>
  </form>
  <script>
    const urlParams = new URLSearchParams(window.location.search);
    const success = urlParams.get('success');

    if (success) {
        const toast = document.getElementById('toast');
        toast.style.display = 'block';
      

        // Hide after 3 seconds
        setTimeout(() => {
            toast.style.display = 'none';

            // Remove the query string so toast doesn't appear again on reload
            const url = new URL(window.location);
            // url.searchParams.delete('success');
            window.history.replaceState({}, document.title, url);
        }, 3000);

        setTimeout(()=>{toast2.style.display ='block';}, 3000);

        setTimeout(() => {
          toast2.style.display = 'none';
          const url = new URL(window.location);
          window.history.replaceState({}, document.title, url);
          
        }, 6000);
    }
  </script>
</body>
</html>
