<?php
require_once 'includes/config.php';

$featured = mysqli_query($conn, "
    SELECT * FROM products
    LIMIT 3
");

include 'includes/header.php';
?>

<!-- HERO SECTION -->
<section class="hero">
    <div class="container text-center">
        <h1>HS Jewelry Collection</h1>
        <p>Elegant Silver Rings, Luxury Necklaces & Premium Earrings</p>

        <a href="shop.php" class="btn btn-warning btn-lg mt-3">
            Shop Now
        </a>
    </div>
</section>

<!-- CATEGORIES -->
<section class="container my-5">

    <h2 class="text-center mb-5">Shop By Category</h2>

    <div class="row">

        <div class="col-md-4 mb-4">
            <div class="card text-center shadow border-0">
                <div class="card-body">
                    <h3>💍 Rings</h3>
                    <p>Luxury silver rings for every style.</p>

                    <a href="shop.php?category=ring"
                       class="btn btn-dark">
                       View Rings
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card text-center shadow border-0">
                <div class="card-body">
                    <h3>📿 Necklaces</h3>
                    <p>Elegant necklaces for special occasions.</p>

                    <a href="shop.php?category=necklace"
                       class="btn btn-dark">
                       View Necklaces
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card text-center shadow border-0">
                <div class="card-body">
                    <h3>✨ Earrings</h3>
                    <p>Beautiful earrings with premium quality.</p>

                    <a href="shop.php?category=earrings"
                       class="btn btn-dark">
                       View Earrings
                    </a>
                </div>
            </div>
        </div>

    </div>

</section>

<!-- WHY CHOOSE US -->
<section class="bg-light py-5">

    <div class="container">

        <h2 class="text-center mb-5">
            Why Choose HS Shopping?
        </h2>

        <div class="row text-center">

            <div class="col-md-3">
                <h4>💎 Premium Quality</h4>
                <p>Carefully selected silver jewelry.</p>
            </div>

            <div class="col-md-3">
                <h4>🚚 Fast Delivery</h4>
                <p>Quick and secure shipping.</p>
            </div>

            <div class="col-md-3">
                <h4>🔒 Secure Shopping</h4>
                <p>Safe ordering experience.</p>
            </div>

            <div class="col-md-3">
                <h4>⭐ Customer Satisfaction</h4>
                <p>Trusted by our customers.</p>
            </div>

        </div>

    </div>

</section>

<!-- FEATURED PRODUCTS -->
<section class="container my-5">

    <h2 class="text-center mb-5">Featured Jewelry</h2>

    <div class="row">

    <?php while($product = mysqli_fetch_assoc($featured)): ?>

        <div class="col-md-4 mb-4">

            <div class="card shadow-sm border-0">

                <img src="assets/images/<?= $product['image']; ?>"
                     class="card-img-top"
                     style="height:300px; object-fit:cover;"
                     alt="<?= $product['name']; ?>">

                <div class="card-body text-center">

                    <h5><?= $product['name']; ?></h5>

                    <p class="text-muted">
                        <?= $product['category']; ?>
                    </p>

                    <p class="fw-bold">
                        $<?= $product['price']; ?>
                    </p>

                    <a href="product-details.php?id=<?= $product['id']; ?>"
                       class="btn btn-dark w-100">
                       View Product
                    </a>

                </div>

            </div>

        </div>

    <?php endwhile; ?>

    </div>

</section>

<!-- CONTACT CTA -->
<section class="container text-center my-5">

    <h2>Need Help Choosing Jewelry?</h2>

    <p>
        Contact our team for assistance and recommendations.
    </p>

    <a href="contact.php" class="btn btn-warning btn-lg">
        Contact Us
    </a>

</section>

<?php include 'includes/footer.php'; ?>