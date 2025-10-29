<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aimazon | Firearms E-Commerce</title>
  <link rel="stylesheet" href="T.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>



  <!-- Hero Section -->
  <section class="hero reveal">
    <div class="hero-content">
      <img src="AimazonLogoBackground/aimlogo.png" alt="Logo">
      <p>Quality firearms and accessories, built for performance and reliability.</p>
      <a href="#" class="btn">Shop Now</a>
    </div>
  </section>

  <!-- Best Sellers -->
  <section class="products reveal">
    <h2>🔥 Best Sellers</h2>
    <div class="product-list">
      <div class="product-card">
        <img src="AimazonProducts/ak47.png" alt="Product 1">
        <h3>AK-47</h3>
        <p>₱45,000</p>
        <button>Add to Cart</button>
      </div>
      <div class="product-card">
        <img src="AimazonProducts/remington.png" alt="Product 2">
        <h3>Remington</h3>
        <p>₱32,000</p>
        <button>Add to Cart</button>
      </div>
      <div class="product-card">
        <img src="AimazonProducts/ssig.png" alt="Product 3">
        <h3>SIG</h3>
        <p>₱28,500</p>
        <button>Add to Cart</button>
      </div>
    </div>
  </section>

  <!-- Discounts -->
  <section class="discounts reveal">
    <h2>💥 Special Offers</h2>
    <p>Get up to <strong>20% OFF</strong> on all accessories this week!</p>
    

    <!-- Discounted Products -->
    <div class="product-list discount-products">
      <div class="product-card">
        <img src="AimazonProducts/remington.png" alt="Discounted Product 1">
        <h3>Glock 17</h3>
        <p><del>₱30,000</del> <strong>₱24,000</strong></p>
        <button>Add to Cart</button>
      </div>
      <div class="product-card">
        <img src="AimazonProducts/remington.png" alt="Discounted Product 2">
        <h3>Precision Scope</h3>
        <p><del>₱5,000</del> <strong>₱4,000</strong></p>
        <button>Add to Cart</button>
      </div>
      <div class="product-card">
        <img src="AimazonProducts/remington.png" alt="Discounted Product 3">
        <h3>Tactical Helmet</h3>
        <p><del>₱7,000</del> <strong>₱5,600</strong></p>
        <button>Add to Cart</button>
      </div>
    </div>
  </section>

  <!-- Search by Category -->
  <section class="products reveal">
    <h2> Shop by category</h2>
    <div class="product-list">
      <div class="product-card">
        <img src="AimazonProducts/ak47.png" alt="Product 1">
        <h3>Pistol</h3>
        <button>To Shop</button>
      </div>
      <div class="product-card">
        <img src="AimazonProducts/remington.png" alt="Product 2">
        <h3>Revolver</h3>
        <button>To Shop</button>
      </div>
      <div class="product-card">
        <img src="AimazonProducts/ssig.png" alt="Product 3">
        <h3>Sub Machine Gun</h3>
        <button>To Shop</button>
      </div>
	  <div class="product-card">
        <img src="AimazonProducts/ssig.png" alt="Product 3">
        <h3>Shotgun</h3>
        <button>To Shop</button>
      </div>
	  <div class="product-card">
        <img src="AimazonProducts/ssig.png" alt="Product 3">
        <h3>Rifle</h3>
        <button>To Shop</button>
      </div>
	
	  <div class="product-card">
        <img src="AimazonProducts/ssig.png" alt="Product 3">
        <h3>Sniper Rifle</h3>
        <button>To Shop</button>
      </div>
	  <div class="product-card">
        <img src="AimazonProducts/ssig.png" alt="Product 3">
        <h3>Light Machine Gun</h3>
        <button>To Shop</button>
      </div>
	  <div class="product-card">
        <img src="AimazonProducts/ssig.png" alt="Product 3">
        <h3>Melee</h3>
        <button>To Shop</button>
      </div>
	  <div class="product-card">
        <img src="AimazonProducts/ssig.png" alt="Product 3">
        <h3>Loadout</h3>
        <button>To Shop</button>
      </div>
    </div>
  </section>

  

 

 

  <?php include ('AimazonFooter.php')?>

  <!-- Scroll Reveal Script -->
  <script>
    const reveals = document.querySelectorAll(".reveal");
    window.addEventListener("scroll", () => {
      for (let i = 0; i < reveals.length; i++) {
        const windowHeight = window.innerHeight;
        const revealTop = reveals[i].getBoundingClientRect().top;
        const revealPoint = 100;
        if (revealTop < windowHeight - revealPoint) {
          reveals[i].classList.add("active");
        } else {
          reveals[i].classList.remove("active");
        }
      }
    });
  </script>

</body>
</html>