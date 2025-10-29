<?php
$firstName = htmlspecialchars($_POST['first_name']);
$lastName = htmlspecialchars($_POST['last_name']);
$contactPref = htmlspecialchars($_POST['contact_pref']);
$contactInfo = htmlspecialchars($_POST['contact_info']);
$city = htmlspecialchars($_POST['city']);
$comments = nl2br(htmlspecialchars($_POST['comments']));
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Thank You - DU30 Real Estate</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Logo -->
  <div class="logo">
    <img src="logo.jpg" alt="DU30 Real Estate Logo">
  </div>

  <h1>Thank You!</h1>
  <p>Thank you, <?php echo $firstName . ' ' . $lastName; ?>.  
  A representative will contact you soon via your <?php echo $contactPref; ?>.</p>

  <h2>Your Details:</h2>
  <ul>
    <li><strong>Name:</strong> <?php echo $firstName . ' ' . $lastName; ?></li>
    <li><strong>Contact by:</strong> <?php echo ucfirst($contactPref); ?> - <?php echo $contactInfo; ?></li>
    <li><strong>Preferred City:</strong> <?php echo $city; ?></li>
    <li><strong>Comments:</strong> <?php echo $comments; ?></li>
  </ul>
</body>
</html>