<?php
$username = "Customer";
$pagbati = 'Hello, ' . $username;
$offer = array(
    'Lollipop',
    4,             
    50,           
    40,            
);

$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;
?>

<?php require 'header.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>The Candy Store</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <h1>The Candy Store</h1>
    <h2><?= $pagbati ?></h2>

    <div class="saving">
        Save $<?= $saving?>
    </div>

    <p>Buy <?= $offer[1] ?> packs of <?= $offer[0] ?> for $<?= $offer_price ?></p>
    <p>(usual price $<?= $reg_price ?>)</p>
</body>
</html>

<?php include 'footer.php'; ?>