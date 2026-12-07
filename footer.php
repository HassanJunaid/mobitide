<?php 
if ( ! defined( 'ABSPATH' ) ) {
  exit; // Exit if accessed directly.
}
 ?>
<footer class="bg-black text-crisp-white py-4">
  <div class="container">
    <div class="row">
      <!-- About Us -->
      <div class="col-lg-3 col-md-6 mb-4">
        <h5>About Us</h5>
        <p class="text-justify text-hyphenated">Mobitude offers expert reviews, buying guides, and advice on mobile technology, helping users make informed decisions about the best smartphones and optimizing their mobile experience.</p>
      </div>
      
      <!-- Contact Info -->
      <div class="col-lg-3 col-md-6 mb-4">
        <h5>Contact Us</h5>
        <ul class="list-unstyled">
          <li><i class="bi bi-envelope"></i>contact@mobitude.com</li>
          <li><i class="bi bi-geo-alt"></i>Islamabad, Pakistan</li>
        </ul>
      </div>
      
      <!-- Useful Links -->
      <div class="col-lg-3 col-md-6 mb-4">
        <h5>Quick Links</h5>
        <?php wp_nav_menu(array(
        'theme_location' => 'footer',
    )); ?>
      </div>
      
      <!-- Additional Links 1 -->
      <div class="col-lg-3 col-md-6 mb-4">
        <h5>Mobile Brands</h5>
        <?php wp_nav_menu(array(
        'theme_location' => 'brands',
    )); ?>
      </div>
    </div>
    
    <!-- Social Media -->
    <div class="text-center mt-4">
      <a href="#" class="btn btn-outline-crisp-white btn-sm me-2">
        <i class="fab fa-facebook"></i>
      </a>
      <a href="#" class="btn btn-outline-crisp-white btn-sm me-2">
        <i class="fab fa-tiktok"></i>
      </a>
      <a href="#" class="btn btn-outline-crisp-white btn-sm me-2">
        <i class="fab fa-instagram"></i>
      </a>
    </div>
    
    <div class="text-center mt-4">
      <p class="mb-0">&copy; <?php echo date('Y'); ?> Mobitude. All rights reserved.</p>
    </div>
  </div>
</footer>
		</div>
		<?php wp_footer(); ?>
	</body>
</html>