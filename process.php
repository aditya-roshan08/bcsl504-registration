<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

date_default_timezone_set('Asia/Kolkata');

function clean(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

$fullname   = clean($_POST['fullname'] ?? '');
$usn        = strtoupper(clean($_POST['usn'] ?? ''));
$email      = clean($_POST['email'] ?? '');
$mobile     = clean($_POST['mobile'] ?? '');
$department = clean($_POST['department'] ?? '');
$semester   = clean($_POST['semester'] ?? '');
$track      = clean($_POST['track'] ?? '');
$mode       = clean($_POST['mode'] ?? '');
$idea       = clean($_POST['idea'] ?? '');
$terms      = isset($_POST['terms']) ? 'Accepted' : 'Not Accepted';

$rawSkills = $_POST['skills'] ?? [];
$skills = [];
if (is_array($rawSkills)) {
    foreach ($rawSkills as $skill) {
        if (is_string($skill) && trim($skill) !== '') {
            $skills[] = clean($skill);
        }
    }
}

$regId     = 'SVIT-CS-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
$timestamp = date('d M Y, h:i:s A') . ' IST';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Confirmed | SVIT CodeSprint 2026–27</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container">
    <header class="hero-header">
      <p class="eyebrow">Department of Computer Science &amp; Engineering</p>
      <h1>SVIT CodeSprint 2026–27</h1>
      <p class="subtitle">Official Registration Confirmation Slip</p>
    </header>

    <main class="card">
      <div class="success-banner">
        <h2>&#10004; Registration Confirmed!</h2>
        <p>
          Thank you, <strong><?php echo $fullname; ?></strong>. Your entry has been recorded.
          Registration ID: <span class="reg-id"><?php echo $regId; ?></span>
        </p>
      </div>

      <table class="summary-table">
        <tbody>
          <tr>
            <th>Registration ID</th>
            <td><span class="reg-id"><?php echo $regId; ?></span></td>
          </tr>
          <tr>
            <th>Submitted At</th>
            <td><?php echo $timestamp; ?></td>
          </tr>
          <tr>
            <th>Full Name</th>
            <td><?php echo $fullname; ?></td>
          </tr>
          <tr>
            <th>VTU USN</th>
            <td><?php echo $usn; ?></td>
          </tr>
          <tr>
            <th>Email Address</th>
            <td><?php echo $email; ?></td>
          </tr>
          <tr>
            <th>Mobile Number</th>
            <td><?php echo $mobile; ?></td>
          </tr>
          <tr>
            <th>Department / Semester</th>
            <td><?php echo $department . ' &mdash; Semester ' . $semester; ?></td>
          </tr>
          <tr>
            <th>Competition Track</th>
            <td><?php echo $track; ?></td>
          </tr>
          <tr>
            <th>Participation Mode</th>
            <td><?php echo $mode; ?></td>
          </tr>
          <tr>
            <th>Primary Tech Stack</th>
            <td>
              <div class="badge-list">
                <?php if (!empty($skills)): ?>
                  <?php foreach ($skills as $skill): ?>
                    <span class="badge"><?php echo $skill; ?></span>
                  <?php endforeach; ?>
                <?php else: ?>
                  <span>None specified</span>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <tr>
            <th>Brief Project Idea</th>
            <td><?php echo nl2br($idea); ?></td>
          </tr>
          <tr>
            <th>Terms Declaration</th>
            <td><?php echo $terms; ?></td>
          </tr>
        </tbody>
      </table>

      <div class="actions no-print">
        <button type="button" class="btn btn-primary" onclick="window.print()">Print Confirmation</button>
        <a href="index.html" class="btn btn-secondary">Register Another Participant</a>
      </div>
    </main>

    <footer class="footer">
      <p>VTU Web Technology Lab (BCSL504) &bull; Assignment 2 &bull; SVIT Dept. of CSE</p>
    </footer>
  </div>
</body>
</html>
