<?php
$msg = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        // Prepare data line
        $data = "Name: $name | Email: $email | Message: $message" . PHP_EOL;

        // Append to file
        file_put_contents("submissions.txt", $data, FILE_APPEND | LOCK_EX);
        $msg = "Form submitted successfully ✅";
    } else {
        $msg = "Please fill in all fields ❌";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Submit Form</title>
<style>
body{font-family:Arial, sans-serif;background:#eef6ff;display:flex;justify-content:center;align-items:center;height:100vh;margin:0;}
.container{background:white;padding:60px;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);width:400px;}
h2{text-align:center;color:#0077cc;}
input, textarea{width:100%;padding:12px;margin:10px 0;border:1px solid #ccc;border-radius:8px;font-size:15px;}
button{padding:12px 25px;background:#0077cc;color:white;border:none;border-radius:8px;cursor:pointer;font-size:16px;font-weight:bold;transition:0.3s;}
button:hover{background:#005fa3;transform:scale(1.05);}
.msg{margin-top:15px;font-weight:bold;color:green;}
.error{margin-top:15px;font-weight:bold;color:red;}
</style>
</head>
<body>
<div class="container">
  <h2>Submit Your Details</h2>
  <form method="POST">
    <input type="text" name="name" placeholder="Enter your name" required>
    <input type="email" name="email" placeholder="Enter your email" required>
    <textarea name="message" placeholder="Enter your message" rows="4" required></textarea>
    <button type="submit">Submit</button>
  </form>
  <?php 
  if($msg != ""){
      $class = strpos($msg,'❌')!==false ? "error":"msg";
      echo "<p class='$class'>$msg</p>";
  }
  ?>
</div>
</body>
</html>
