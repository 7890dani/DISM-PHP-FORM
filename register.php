<?php
session_start();
// echo $_SESSION['my_fb_username']; exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registration Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-primary text-white text-center">
      <h4>Registration Form</h4>
    </div>
    <div class="card-body">
      <form method="post">
        <div class="row mb-3">
          <div class="col">
            <label class="form-label">First Name</label>
            <input type="text" class="form-control" name="txtfirstname">
          </div>
          <div class="col">
            <label class="form-label">Last Name</label>
            <input type="text" class="form-control" name="txtlastname">
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-4">
            <label class="form-label">Age</label>
            <input type="number" class="form-control" name="txtage">
          </div>
          <div class="col-md-8">
            <label class="form-label">Phone Number</label>
            <input type="text" class="form-control" name="txtphone_number">
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-4">
            <label class="form-label">Country</label>
            <input type="text" class="form-control" name="txtcountry">
          </div>
          <div class="col-md-4">
            <label class="form-label">State</label>
            <input type="text" class="form-control" name="txtstate">
          </div>
          <div class="col-md-4">
            <label class="form-label">City</label>
            <input type="text" class="form-control" name="txtcity">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" class="form-control" name="txtusername">
        </div>

        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email" class="form-control" name="txtemail">
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" class="form-control" name="txtpassword">
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-primary" name="btn_register">Register</button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
<?php
$conn = mysqli_connect("localhost","root", "", "fb");
if(isset($_REQUEST['btn_register'])){
    $firstname = $_REQUEST['txtfirstname'];
    $lastname = $_REQUEST['txtlastname'];
    $age = $_REQUEST['txtage'];
    $phone_number = $_REQUEST['txtphone_number'];
    $country = $_REQUEST['txtcountry'];
    $state = $_REQUEST['txtstate'];
    $city = $_REQUEST['txtcity'];
    $username = $_REQUEST['txtusername'];
    $emailaddress = $_REQUEST['txtemail'];
    $password = $_REQUEST['txtpassword'];
    
    $query = "INSERT INTO users (firstname, lastname, age, phone_number, state, city, country, username, email, password) VALUES ('$firstname', '$lastname', '$age', '$phone_number', '$country', '$state', '$city', '$username', '$emailaddress', '$password')";
    
    if(mysqli_query($conn, $query)){
        echo "<br><center><b>Registration Successful</center></b>";
    }   else    {
        echo "<br><center><b>Registration Failed</center></b>";
    }
    
}
?>