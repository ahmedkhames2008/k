<?php
include 'includes/config.php';
include 'includes/header.php';

if(isset($_GET['action']) && $_GET['action'] == 'add'){
    $id = $_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM cart WHERE product_id = ?");
    $stmt->execute([$id]);

    if($stmt->rowCount() > 0){
        $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE product_id = ?")
             ->execute([$id]);
    }else{
        $conn->prepare("INSERT INTO cart (product_id, quantity) VALUES (?, 1)")
             ->execute([$id]);
    }

    header("Location: cart.php");
    exit;
}


if(isset($_GET['action']) && $_GET['action'] == 'delete'){
    $id = $_GET['id'];

 $stmt = $conn->prepare("DELETE FROM cart WHERE product_id = ?");
    $stmt->execute([$id]);

    header("Location: cart.php");
    exit;
}

$total = 0;
$stmt = $conn->query("
SELECT cart.*, products.name, products.price 
FROM cart 
JOIN products ON cart.product_id = products.id
");

$products = $stmt->fetchAll();
?>

<div class="container mt-5">
    <h2 class="mb-4">🛒 Shopping Cart</h2>

    <?php if($products): ?>
    <table class="table table-bordered text-center">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($products as $product): 
            $sub = $product['price'] * $product['quantity'];
            $total += $sub;
        ?>
            <tr>
                <td><?= $product['name']; ?></td>
                <td><?= $product['price']; ?> EGP</td>
                <td><?= $product['quantity']; ?></td>
                <td><?= $sub; ?> EGP</td>
                <td>
                    <a href="cart.php?action=delete&id=<?= $product['product_id']; ?>" class="btn btn-danger btn-sm">
                        Remove
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h4 class="text-end">Total: <?= $total; ?> EGP</h4>

    <div class="text-end">
        <a href="products.php" class="btn btn-secondary">Continue Shopping</a>
        <a href="checkout.php" class="btn btn-success">Checkout</a>
    </div>

    <?php else: ?>
    <h3 class="text-center text-danger mt-5">Cart is empty 😢</h3>
    <div class="text-center">
        <a href="products.php" class="btn btn-primary mt-3">Go Shopping</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>