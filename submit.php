<?php
$name = $_POST['fullname'];
$street = $_POST['street'];
$barangay = $_POST['barangay'];
$city = $_POST['city'];
$province = $_POST['province'];
$fullAddress = "$street, $barangay, $city, $province";

$area = $_POST['area'];
$activity = $_POST['activity'];

$days = implode(", ", $_POST['days']);
$from = $_POST['from'];
$to = $_POST['to'];
$notes = $_POST['notes'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Thank You!</title>
    <style>
        body {
  background-image: url('sign-that-say-thank-you.jpg');
  background-size: cover;       
  background-repeat: no-repeat; 
  background-position: center;  
        }
        .card {
            background: rgba(172, 141, 141, 0.2);
            padding: 30px;
            border-radius: 20px;
            max-width: 700px;
            margin: auto;
            text-align: center;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 20px rgba(176, 10, 10, 0.4);
        }
        h1 {
            font-size: 32px;
            text-shadow: 2px 2px 6px black;
        }
        p {
            font-size: 20px;
            line-height: 1.6;
        }
    </style>
</head>

<body>

<div class="card">
    <h1> Thank You for Volunteering! 🎉</h1>

    <p>
        Thank you for volunteering <b><?= $name ?></b> of  
        <b><?= $fullAddress ?></b>.  
        You will be assigned to take care of the 
        <b><?= $area ?></b> area for the following activity  
        <b><?= $activity ?></b>.  
    </p>

    <p>
        We understand that you are available during  
        <b><?= $days ?></b>  
        from <b><?= $from ?></b> to <b><?= $to ?></b>.  
        Additional notes you provided:  
        <i><?= $notes ?></i>
    </p>

    <p>We appreciate your dedication. See you at the next activity!</p>
</div>

</body>
</html>
