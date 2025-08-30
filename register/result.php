<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Submitted Details</title>
   <style>
    body {
       align-items:center; 
       height:100vh;
      }
    .card {
      padding:20px; 
      border-radius:10px; 
      width:360px;
       }
  </style>

</head>
<body>
  <div class="card">

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']); 
        echo "Name:$name<br>";
        echo "Email:$email<br>";
        echo "Password:$password<br>";
    } else {
        echo "<p>No data submitted.</p>";
    }
    ?>
    <a href="index.html">Go Back</a>
  </div>
</body>
</html>