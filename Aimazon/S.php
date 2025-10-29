<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aimazon | Firearms E-Commerce</title>
  <link rel="stylesheet" href="S.css">
</head>
<body>

  <!-- Hero Section -->
  <section id="home" class="hero">
    <div class="hero-content">
      <h1>Welcome to <span>Aimazon</span></h1>
      <p>Your trusted firearm marketplace — safe, reliable, and affordable.</p>
      <a href="#bestsellers" class="btn">Shop Now</a>
    </div>
  </section>

  <!-- Best Sellers Section -->
  <section id="bestsellers" class="section">
    <h2>🔥 Best Sellers</h2>
    <div class="product-grid">
      <div class="product-card">
        <img src="AimazonProducts/ak47.png" alt="Product 1">
        <h3>AK-47</h3>
        <p>$4100</p>
        <a href="#" class="btn small">View</a>
      </div>
      <div class="product-card">
        <img src="AimazonProducts/remington.png" alt="Product 2">
        <h3>Remington</h3>
        <p>$800</p>
        <a href="#" class="btn small">View</a>
      </div>
      <div class="product-card">
        <img src="AimazonProducts/ssig.png" alt="Product 3">
        <h3>SSIG</h3>
        <p>$950</p>
        <a href="#" class="btn small">View</a>
      </div>
    </div>
  </section>

  <!-- Discounts Section -->
  <section id="discounts" class="section dark">
    <h2>💥 Hot Discounts</h2>
    <div class="product-grid">
      <div class="product-card">
        <img src="images/gun4.jpg" alt="Product 4">
        <h3>Desert Eagle</h3>
        <p><span class="old-price">$1500</span> $1200</p>
        <a href="#" class="btn small">Buy Now</a>
      </div>
      <div class="product-card">
        <img src="images/gun5.jpg" alt="Product 5">
        <h3>Beretta 92FS</h3>
        <p><span class="old-price">$900</span> $700</p>
        <a href="#" class="btn small">Buy Now</a>
      </div>
    </div>
  </section>

  <?php include ('AimazonFooter.php');?>
</body>
</html>