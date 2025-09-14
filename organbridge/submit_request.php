<?php
$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "organbridge";
$port = 3306;

$conn = new mysqli($host, $username, $password, $database, $port);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

function clean($value) {
  return trim(htmlspecialchars($value ?? ''));
}

$name       = clean($_POST['name']);
$age        = clean($_POST['age']);
$gender     = clean($_POST['gender']);
$phone      = clean($_POST['phone']);
$email      = clean($_POST['email']);
$bloodGroup = clean($_POST['blood_group']);
$organ      = clean($_POST['organ']);
$city       = clean($_POST['city']);
$state      = clean($_POST['state']);
$message    = clean($_POST['message']);

if (!$name || !$age || !$gender || !$phone || !$email || !$bloodGroup || !$organ || !$city || !$state) {
  die("All required fields must be filled.");
}

$stmt = $conn->prepare("INSERT INTO organ_requests (name, age, gender, phone, email, blood_group, requested_organ, city, state, message, requested_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
$stmt->bind_param("sissssssss", $name, $age, $gender, $phone, $email, $bloodGroup, $organ, $city, $state, $message);

if ($stmt->execute()) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Request Submitted</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f0f8ff;
      font-family: Arial, sans-serif;
    }
    .thankyou-box {
      max-width: 600px;
      margin: 100px auto;
      padding: 40px;
      background: white;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      text-align: center;
    }
    .thankyou-box h2 {
      color: #0d6efd;
      font-weight: bold;
    }
    .thankyou-box p {
      font-size: 1.1rem;
      margin-top: 15px;
    }
    .btn-home {
      margin-top: 30px;
    }
  </style>
</head>
<body>
  <div class="thankyou-box">
    <h2>Thank You, <?= htmlspecialchars($name) ?>!</h2>
    <p>Your organ request has been successfully submitted.</p>
    <p>We will reach out to you shortly if a matching donor is available.</p>
    <p>Thank you for using our platform.</p>
    <a href="index.html" class="btn btn-primary btn-home">Return to Home</a>
  </div>
</body>
</html>
<?php
} else {
  echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
