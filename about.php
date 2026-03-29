<?php 
include "./includes/config.php";
include "./includes/header.php";
?>

<div class='container text-center py-4'>
  <h2 class='fw-bold text-danger mb-3'>About Us</h2>

  <p class='text-dark mb-4'>
    Welcome to Ecommerce website, E-commerce is one of the leading stores in terms of quality and price.
    We offer you the flexibility to shop in-store or online—whichever is more convenient for you.
  </p>

  <div class="d-flex justify-content-center flex-row gap-3 flex-wrap">

    <div class="card bg-success-subtle shadow-sm" style="width: 18rem;">
      <div class="card-body">
        <h5 class="card-title text-primary">Our Vision</h5>
        <p class="card-text">
          To be the first choice for customers looking for premium decor online.
        </p>
      </div>
    </div>

    <div class="card bg-success-subtle shadow-sm" style="width: 18rem;">
      <div class="card-body">
        <h5 class="card-title text-primary">Our Mission</h5>
        <p class="card-text">
          To enrich your daily life with products that make a difference,
          while offering an easy and reliable shopping experience.
        </p>
      </div>
    </div>

    <div class="card bg-success-subtle shadow-sm" style="width: 18rem;">
      <div class="card-body">
        <h5 class="card-title text-primary">Why Choose Us?</h5>
        <p class="card-text">
          ✅ High quality in every product<br>
          ✅ Modern and practical designs<br>
          ✅ Fast and secure shipping
        </p>
      </div>
    </div>

  </div>

    <div class="row mt-5">
        <div class="col-12">
            <div class="bg-light p-5 rounded text-center">
                <h3>Have Questions?</h3>
                <p class="lead">We're here to help! Contact our customer service team for assistance.</p>
                <a href="contact.php" class="btn btn-primary btn-lg">Contact Us</a>
            </div>
        </div>
    </div>
</div>

<?php 
include "./includes/footer.php";
?>