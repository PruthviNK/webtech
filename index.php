<?php
// index.php
// Simple server-side sanitize helper
function e($s) {
    return htmlspecialchars(trim($s ?? ''), ENT_QUOTES, 'UTF-8');
}

$errors = [];
$submittedData = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize
    $name    = e($_POST['name'] ?? '');
    $email   = e($_POST['email'] ?? '');
    $phone   = e($_POST['phone'] ?? '');
    $dob     = e($_POST['DOB'] ?? '');
    $address = e($_POST['address'] ?? '');

    // Basic server validation
    if ($name === '') $errors[] = "Name is required.";
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email is required.";

    if (empty($errors)) {
        // Successful submission: prepare data to show (you can save to DB here)
        $submittedData = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'DOB' => $dob,
            'address' => $address
        ];

        // If you want to save to a database, see the notes below
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Online Registration</title>
    <link rel="stylesheet" href="style.css" />
    <!-- jQuery (used by script.js) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
  <div class="container">
    <h1>Registration Form</h1>

    <!-- Show server-side errors (if any) -->
    <?php if (!empty($errors)): ?>
      <div class="errorBox">
        <ul>
          <?php foreach($errors as $err): ?><li><?php echo $err; ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <!-- If form submitted successfully, show the formatted success area -->
    <?php if ($submittedData): ?>
      <div id="successMessage" class="successBox">
        <h2>Registration Successful!</h2>
        <p>Thank you for registering. Here are your details:</p>
        <div id="displayData" class="displayData">
          <p><strong>Name:</strong> <?php echo $submittedData['name']; ?></p>
          <p><strong>Email:</strong> <?php echo $submittedData['email']; ?></p>
          <p><strong>Phone:</strong> <?php echo $submittedData['phone']; ?></p>
          <p><strong>Date of Birth:</strong> <?php echo $submittedData['DOB']; ?></p>
          <p><strong>Address:</strong> <?php echo nl2br($submittedData['address']); ?></p>
        </div>

        <a class="btn" href="<?php echo $_SERVER['PHP_SELF']; ?>">Register another</a>
      </div>
    <?php else: ?>
      <!-- The form (will be submitted via AJAX by script.js, or fallback to normal POST if JS disabled) -->
      <form id="registrationForm" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" novalidate>
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required value="<?php echo e($_POST['name'] ?? ''); ?>">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required value="<?php echo e($_POST['email'] ?? ''); ?>">

        <label for="phone">Phone:</label>
        <input type="tel" id="phone" name="phone" value="<?php echo e($_POST['phone'] ?? ''); ?>">

        <label for="DOB">DOB:</label>
        <input type="date" id="DOB" name="DOB" value="<?php echo e($_POST['DOB'] ?? ''); ?>">

        <label for="address">Address:</label>
        <textarea id="address" name="address" rows="3"><?php echo e($_POST['address'] ?? ''); ?></textarea>

        <button type="submit" id="submitBtn">Register</button>
      </form>
    <?php endif; ?>
  </div>

  <script src="script.js"></script>
</body>
</html>
