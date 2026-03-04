<?php
// submit_enquiry.php
require __DIR__ . '/db_config.php';

// Accept POST only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}

// Basic validation
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$model   = trim($_POST['model'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = [];
if ($name === '')   { $errors[] = 'Name is required'; }
if ($email === '')  { $errors[] = 'Email is required'; }
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Email format is invalid'; }

if (!empty($errors)) {
    http_response_code(422);
    echo '<h3>There were problems with your submission:</h3><ul>';
    foreach ($errors as $e) { echo '<li>'.htmlspecialchars($e).'</li>'; }
    echo '</ul><p><a href="contact.html">Back to the form</a></p>';
    exit;
}

// Insert with prepared statement
$stmt = $mysqli->prepare("INSERT INTO contacts (name, email, phone, model, message) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    http_response_code(500);
    echo 'Failed to prepare statement';
    exit;
}
$stmt->bind_param('sssss', $name, $email, $phone, $model, $message);
$ok = $stmt->execute();

if (!$ok) {
    http_response_code(500);
    echo 'Failed to save your enquiry. Please try again later.';
    exit;
}

// On success, simple thank you message
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Thank you</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <main class="container" style="padding:40px 16px">
    <h1>Thank you</h1>
    <p>Your enquiry has been received.</p>
    <p><a class="btn" href="contact.html">Back</a> <a class="btn primary" href="view_contacts.php">View saved enquiries</a></p>
  </main>
</body>
</html>