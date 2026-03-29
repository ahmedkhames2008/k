<?php
include "./includes/config.php";
include "./includes/header.php";

$total = 0;

$stmt = $conn->query("
SELECT cart.*, products.price 
FROM cart 
JOIN products ON cart.product_id = products.id
");

$products = $stmt->fetchAll();

foreach($products as $product){
    $total += $product['price'] * $product['quantity'];
}

$alert = '';

if(isset($_POST['order'])){

    
    if(empty($_POST['name']) || empty($_POST['email']) || empty($_POST['address'])){
        $alert = "<div class='alert alert-danger text-center'>Please fill all fields first ❌</div>";
    } else {

        
        if(!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)){
            $alert = "<div class='alert alert-danger text-center'>Invalid Email ❌</div>";
        } else {

            $pdo = $conn->prepare("INSERT INTO orders (name,email,address,total) VALUES (?,?,?,?)");
            $pdo->execute([
                htmlspecialchars($_POST["name"]),
                htmlspecialchars($_POST["email"]),
                htmlspecialchars($_POST["address"]),
                $total
            ]);

           
            $conn->query("DELETE FROM cart");

            $alert = "<div class='alert alert-success text-center mt-3'>Order placed successfully ✅</div>";
        }
    }
}
?>

<div class="container mt-5">
    <h2>CheckOut</h2>

    <?php if(!empty($alert)) echo $alert; ?>

    <form method="POST">

        <div class="mb-3">
            <input type="text" class="form-control" placeholder="Name" name="name" 
            value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>" required>
        </div>

        <div class="mb-3">
            <input type="email" class="form-control" placeholder="Email" name="email" 
            value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" required>
        </div>

        <div class="mb-3">
            <input type="text" class="form-control" placeholder="Address" name="address" 
            value="<?php echo isset($_POST['address']) ? $_POST['address'] : ''; ?>" required>
        </div>

        <button type="submit" name="order" class="btn btn-primary">
            Place Order
        </button>

    </form>

    <h4 class="mt-4">Total: <?php echo $total; ?> $</h4>

</div>

<?php
include "./includes/footer.php";
?>