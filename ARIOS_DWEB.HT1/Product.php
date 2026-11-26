<?php
$price     = 50;
$qty       = 3;
$discount  = 20;

$subtotal  = $price * $qty;
$total     = $subtotal - $discount;
$freeShip  = ($total >= 100) ? "Yes (Free Delivery)" : "No (₱30 Fee)";
?>
<!DOCTYPE html>
<html>
<head>
    <?php require 'header.php'; ?>
</head>
<body>

    <h3>Welcome back, ivy</h3>
    <h2>LoLLIPOP DISCOUNTS</h2>

    <table>
        <tr>
            <th>PACKS</th>
            <th>PRICE</th>
        </tr>
        <tr>
            <td>1 pack</td>
            <td>$ 1.92</td>
        </tr>
        <tr>
            <td>2 packs</td>
            <td>$ 3.68</td>
        </tr>
        <tr>
            <td>3 packs</td>
            <td>$ 5.28</td>
        </tr>
        <tr>
            <td>5 packs</td>
            <td>$ 8</td>
        </tr>

        <tr>
            <td>6 packs</td>
            <td>$ 9.12</td>
        </tr>

        <tr>
            <td>7 packs</td>
            <td>$ 10.08</td>
        </tr>

        <tr>
            <td>8 packs</td>
            <td>$ 10.88</td>
        </tr>

        <tr>
            <td>9 packs</td>
            <td>$ 11.62</td>
        </tr>

        <tr>
            <td>10 packs</td>
            <td>$ 12</td>
        </tr>
    </table>

    <?php require 'footer.php'; ?>
</body>
</html>