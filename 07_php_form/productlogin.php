
<?php

if (isset($_POST['submit'])) {

    $Product_ID = htmlspecialchars($_POST['ID']);
    $Product_Name = htmlspecialchars($_POST['name']);
    $Price = (float) $_POST['price'];
    $Qty = (int) $_POST['qty'];
    $Discount = (float) $_POST['discount'];

    $Subtotal = $Price * $Qty;
    $Discount_Amount = $Subtotal * ($Discount / 100);
    $Total = $Subtotal - $Discount_Amount;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Product Result</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f5f3eb;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.container {
    background: white;
    width: 450px;
    padding: 30px;
    border-radius: 12px;
    border: 1px solid #e5dfcc;
}

h2 {
    text-align: center;
    color: #222;
    margin-bottom: 25px;
}

h2 span {
    color: #b58b12;
}

.info {
    display: flex;
    justify-content: space-between;
    padding: 13px 5px;
    border-bottom: 1px solid #eee;
    color: #444;
}

.total {
    background: #b58b12;
    color: white;
    padding: 17px;
    margin-top: 20px;
    border-radius: 7px;
    display: flex;
    justify-content: space-between;
    font-size: 19px;
    font-weight: bold;
}

a {
    display: block;
    text-align: center;
    text-decoration: none;
    background: #222;
    color: white;
    padding: 13px;
    border-radius: 6px;
    margin-top: 20px;
}

a:hover {
    background: #444;
}
</style>
</head>

<body>

<div class="container">
    <h2>PRODUCT <span>RESULT</span></h2>
    <?php if (isset($_POST['submit'])) { ?>
        <div class="info">
            <span>Product ID</span>
            <strong><?php echo $Product_ID; ?></strong>
        </div>
        <div class="info">
            <span>Product Name</span>
            <strong><?php echo $Product_Name; ?></strong>
        </div>
        <div class="info">
            <span>Price</span>
            <strong>$<?php echo number_format($Price, 2); ?></strong>
        </div>
        <div class="info">
            <span>Quantity</span>
            <strong><?php echo $Qty; ?></strong>
        </div>
        <div class="info">
            <span>Subtotal</span>
            <strong>$<?php echo number_format($Subtotal, 2); ?></strong>
        </div>
        <div class="info">
            <span>Discount (<?php echo $Discount; ?>%)</span>
            <strong>$<?php echo number_format($Discount_Amount, 2); ?></strong>
        </div>
        <div class="total">
            <span>Total</span>
            <span>$<?php echo number_format($Total, 2); ?></span>
        </div>
        <a href="product.php">Back to Product Form</a>
    <?php } ?>

</div>
</body>
</html>
