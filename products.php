<?php
include 'includes/config.php';
include 'includes/header.php';

$search = '';

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];

    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ?");
    $stmt->execute(["%$search%"]);
} else {
    $stmt = $conn->query("SELECT * FROM products");
}

$products = $stmt->fetchAll();
?>

<div class="container mt-5">

  <form method="GET" class="mb-4">
    <div class="input-group">
      <input 
        type="text" 
        name="search" 
        class="form-control" 
        placeholder="Search products..."
        value="<?php echo htmlspecialchars($search); ?>"
      >
      <button class="btn btn-dark">Search</button>
    </div>
  </form>

  <div class="row">

    <?php if(count($products) > 0): ?>

      <?php foreach($products as $p): ?>
        <div class="col-md-3 mb-4">
          <div class="card shadow-sm h-100">

            <img 
              src="images/<?php echo !empty($p['image']) ? $p['image'] : 'default.png'; ?>" 
              class="card-img-top" style="height:200px; object-fit:cover;">

            <div class="card-body text-center d-flex flex-column">

              <h5 class="card-title">
                <?php echo $p['name']; ?>
              </h5>

              <p class="card-text fw-bold text-success">
                <?php echo $p['price']; ?> EGP
              </p>

              <div class="d-flex gap-2 mt-auto">

                <a href="view.php?id=<?php echo $p['id']; ?>" class="btn btn-primary w-50">
                  View
                </a>

                <a href="delete.php?id=<?php echo $p['id']; ?>" 
                  class="btn btn-danger w-50" onclick="return confirm('Are you sure you want to delete this product?');">
                  Delete
                </a>

              </div>

              <a href="cart.php?action=add&id=<?php echo $p['id']; ?>" 
                class="btn btn-success mt-2 w-100">
                Add to Cart
              </a>

            </div>

          </div>
        </div>
      <?php endforeach; ?>

    <?php else: ?>

      <div class="col-12 text-center">
        <h5>No products found 😢</h5>
      </div>

    <?php endif; ?>

  </div>

</div>

<?php include 'includes/footer.php'; ?>