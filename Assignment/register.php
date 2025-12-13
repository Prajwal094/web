<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Success</title>
  <link rel="stylesheet" href="style1.css">
</head>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $gender = $_POST['gender'];

  echo "
  <div class='success-box'>
    <h2>Registration Successful ✅</h2>
    <p><strong>Name:</strong> $name</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Phone:</strong> $phone</p>
    <p><strong>Gender:</strong> $gender</p>
    <br>
    <a href='register.html'>Go Back</a>
  </div>
  ";
}
?>

</body>
</html>
