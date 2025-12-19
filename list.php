<?php session_start(); ?>
<?php
$connect = mysqli_connect("localhost", "root", "", "fb");
$username = $_SESSION['my_fb_username'];
// echo $username; exit;
$query = "SELECT firstname, lastname FROM users WHERE username = '$username'";
// echo $query; exit;
$run_query = mysqli_query($connect, $query);
$fetching_data = mysqli_fetch_assoc($run_query);
// echo "<pre>"; print_r($fetching_data); exit;
if(!isset($_SESSION['my_fb_username'])){
  header("Location:login.php");
  exit;
}
$getting_all_data = "SELECT * FROM users";
$running_getalldata = mysqli_query($connect, $getting_all_data);


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Users List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
      <h4 class="mb-0">Registered Users</h4>
      <label>Welcome <?php echo $fetching_data['firstname']." ".$fetching_data['lastname'];  ?></label>
      <a href="register.html" class="btn btn-success btn-sm">Add New</a>
      <a href="logout.php" class="btn btn-success btn-sm">Logout</a>
    </div>
    <div class="card-body">
      <table class="table table-bordered table-hover align-middle text-center">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Username</th>
            <th>Email</th>
            <th>City</th>
            <th>State</th>
            <th>Country</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = mysqli_fetch_assoc($running_getalldata)){ ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['firstname']. " " . $row['lastname']; ?></td>
            <td><?php echo $row['username']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['city']; ?></td>
            <td><?php echo $row['state']; ?></td>
            <td><?php echo $row['country']; ?></td>
            <td>
              <button class="btn btn-info btn-sm">View</button>
              <button class="btn btn-warning btn-sm">Update</button>
              <button class="btn btn-danger btn-sm">Delete</button>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
