<?php
$fname   = htmlspecialchars($_POST['fname']);
$lname   = htmlspecialchars($_POST['lname']);
$contact = htmlspecialchars($_POST['contact']);
$contact_value = htmlspecialchars($_POST['contact_value']);
$city    = htmlspecialchars($_POST['city']);
$comments= htmlspecialchars($_POST['comments']);
$amount  = htmlspecialchars($_POST['amount']);
$rate    = htmlspecialchars($_POST['rate']);
$monthly_payment = htmlspecialchars($amount * ($rate/100)) / 12;
?>
<!DOCTYPE html>
<html>
<head>
    <title>DU30 RealEstate - Results</title>
    <link rel="stylesheet" href="styleabi.css">
</head>
<body>
	<header class = "brand">
		<img src = "logo.jpg" alt = "Logo" class = "logo">
		<h1>DU30 RealEstate</h1>
	</header>
	
<div class="container">
    
    <div class="columns">
        
        <div class="guest">
           <h2>Thank You!</h2>
            <p>A representative will contact you soon.</p>
            <p><b>Information Submitted for:</b></p>
            <p><?php echo $fname . " " . $lname; ?></p>
            <p><?php echo "Your " . $contact . " is " . $contact_value; ?></p>
            <p>and you are interested in living in <b><?php echo $city; ?></b></p>
			<p>Our representative will review your comments below:</p>
            <p>Your comment: <i><?php echo $comments; ?></i></p> 
        </div>

        <!-- Right Column (Submitted Info - Fig 3) -->
        <div class="mortgage">
			<h2>Mortgage Calculation</h2>
            <p>If you finance $<?php echo number_format($amount,2); ?> at an interest rate of <?php echo $rate; ?>% ...</p>
            <p><b>Your Monthly Payment would be $<?php echo number_format($monthly_payment,2); ?></b></p>
        </div>
    </div>
</div>
</body>
</html>