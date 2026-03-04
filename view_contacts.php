<?php
// view_contacts.php
require __DIR__ . '/db_config.php';

$result = $mysqli->query("SELECT id, name, email, phone, model, message, created_at FROM contacts ORDER BY created_at DESC");
if (!$result) {
    http_response_code(500);
    die('Query failed: ' . $mysqli->error);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Saved Enquiries</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="style.css" />
  <style>
    table{width:100%;border-collapse:collapse;background:var(--card);border:1px solid #1f2a39;border-radius:12px;overflow:hidden}
    th,td{padding:10px;border-bottom:1px solid #1f2a39;text-align:left;color:var(--text)}
    th{background:var(--muted);color:var(--sub)}
    tbody tr:hover{background:#0f1620}
    .wrap{white-space:pre-wrap;word-break:break-word;max-width:480px}
  </style>
</head>
<body>
  <header>
    <div class="container nav">
      <div class="brand">
        <div class="logo">CS</div>
        <div>Car Sale Company</div>
      </div>
      <nav class="menu">
        <a href="home.html">Home</a>
        <a href="about.html">About Us</a>
        <a href="gallery.html">Gallery</a>
        <a href="contact.html">Contact Us</a>
      </nav>
    </div>
  </header>
  <main class="container" style="padding:32px 16px">
    <h1 class="section-title">Saved enquiries</h1>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Model</th>
          <th>Message</th>
          <th>Created</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo (int)$row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
            <td><?php echo htmlspecialchars($row['model']); ?></td>
            <td class="wrap"><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </main>
</body>
</html>