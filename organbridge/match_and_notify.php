<?php
// DB connection
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'organbridge';
$port = 3306;

$conn = new mysqli($host, $user, $pass, $db, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$requests = $conn->query("SELECT * FROM organ_requests");

$matches = [];

while ($req = $requests->fetch_assoc()) {
    $requestedOrgan = strtolower(trim($req['requested_organ']));
    $bloodGroup = strtolower(trim($req['blood_group']));

    $sql = "SELECT * FROM organ_pledges 
            WHERE blood_group IS NOT NULL 
              AND LOWER(blood_group) = '$bloodGroup'";

    $pledgeResult = $conn->query($sql);

    while ($donor = $pledgeResult->fetch_assoc()) {
        $donorOrgans = explode(',', strtolower($donor['organs']));
        $donorOrgans = array_map('trim', $donorOrgans);

        if (in_array($requestedOrgan, $donorOrgans)) {
            $matches[] = [
                'request_name' => $req['name'],
                'request_email' => $req['email'],
                'organ' => ucfirst($requestedOrgan),
                'blood_group' => strtoupper($bloodGroup),
                'donor_name' => $donor['full_name'],
                'donor_email' => $donor['email']
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Organ Match Results</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f0f8ff; padding: 20px; }
    h2 { color: #198754; margin-bottom: 20px; }
  </style>
</head>
<body>
<div class="container">
  <h2>Organ Match Results</h2>

  <?php if (!empty($matches)) { ?>
    <table class="table table-bordered table-striped">
      <thead class="table-success">
        <tr>
          <th>Requester Name</th>
          <th>Requester Email</th>
          <th>Organ</th>
          <th>Blood Group</th>
          <th>Donor Name</th>
          <th>Donor Email</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($matches as $match): ?>
        <tr>
          <td><?= htmlspecialchars($match['request_name']) ?></td>
          <td><?= htmlspecialchars($match['request_email']) ?></td>
          <td><?= htmlspecialchars($match['organ']) ?></td>
          <td><?= htmlspecialchars($match['blood_group']) ?></td>
          <td><?= htmlspecialchars($match['donor_name']) ?></td>
          <td><?= htmlspecialchars($match['donor_email']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php } else { ?>
    <div class="alert alert-warning">No matches found.</div>
  <?php } ?>
</div>
</body>
</html>

<?php
$conn->close();
?>
