<?php
session_start();
//echo "<pre>"; print_r($_SESSION);  exit;
if(isset($_SESSION['my_fb_username'])){
  header("Location: list.php");
  exit;
}
?>

<?php //echo "<pre>"; print_r($_SESSION); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow mx-auto" style="max-width: 400px;">
    <div class="card-header bg-success text-white text-center">
      <h4>Login</h4>
    </div>
    <div class="card-body">
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Username or Email</label>
          <input type="text" class="form-control" name="txtusername">
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" class="form-control" name="txtpassword">
        </div>
        <div class="text-center">
          <button type="submit" name="btn_login" class="btn btn-success w-100">Login</button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
<?php
$conn = mysqli_connect("localhost","root", "", "fb");
if(!$conn){
  echo "db not connected";
}
if(isset($_REQUEST['btn_login'])){
  $username = $_REQUEST['txtusername'];
  $password = $_REQUEST['txtpassword'];

  $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
  $run_query = mysqli_query($conn, $sql);
  $num_rows = mysqli_num_rows($run_query);
  //echo "<center><h1>".$num_rows."</h1></center>";
  if($num_rows == 1){
    $_SESSION['my_fb_username'] = $username;
    header("Location:list.php");
    exit;
    //echo "<pre>"; print_r($_SESSION);
   // echo "<center><h1>login successful</h1></center>";
  } else  {
    echo "<center><h1>login failed</h1></center>";
  }
}
?>