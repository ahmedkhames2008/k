<?php
include 'includes/config.php';
include 'includes/header.php';

$id = $_GET['id'] ?? null;

if(!$id){
    echo "<div class='container mt-5'><h3 class='text-danger'>Product not found</h3></div>";
    include 'includes/footer.php';
    exit;
}

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if(!$product){
    echo "<div class='container mt-5'><h3 class='text-danger'>Product not found</h3></div>";
    include 'includes/footer.php';
    exit;
}
?>

<div class="container mt-5">
  <div class="row">

    <div class="col-md-6">
      <img src="images/<?= $product['image'] ?: 'default.png' ?>" 
           class="img-fluid rounded shadow-sm" 
           alt="<?= $product['name'] ?>">
    </div>

    <div class="col-md-6">
      <h2 class="fw-bold"><?= $product['name'] ?></h2>
      <h4 class="text-primary"><?= $product['price'] ?> EGP</h4>
      <p class="mt-3">
       This is a <?= $product['name'] ?>
      </p>

      <a href="cart.php?action=add&id=<?= $product['id'] ?>" 
         class="btn btn-success btn-lg mt-3">
         Add to Cart 🛒
      </a>

        <a href="delete.php?action=add&id=<?= $product['id'] ?>" 
         class="btn btn-danger btn-lg mt-3">
         Delete
      </a>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>