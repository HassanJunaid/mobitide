<?php 
if ( ! defined( 'ABSPATH' ) ) {
  exit; // Exit if accessed directly.
}
get_header();
 ?>
 <div class="container">
<div class=" row">
            <div class="col-md-12">
                <!-- Breadcrumb Start -->
                <ul class="nav bg-black my-5 rounded p-3">
                    <?php  echo website_breadcrumbs(); ?>
                </ul>
                <!-- Breadcrumb End -->
            </div>
        </div>
  <section id="features" class="container my-5">
  <h2 class="mb-4 text-center">Website Features</h2>
  <div class="row g-4 justify-content-center">
    <!-- Mobile Item 1 -->
<div class="col-lg-4 col-md-6 d-flex justify-content-center">
  <div class="mobile-frame shadow-lg d-flex justify-content-center align-items-center">
    <div class="text-crisp-white text-center">
      <h3 class="mb-3">Mobile Model 1</h3>
      <p>Brief description of Mobile Model 1, highlighting key features and specs.</p>
      <a href="#" class="btn btn-dark rounded-pill">Learn More</a>
    </div> 
  </div>
</div>
    <!-- Mobile Item 2 -->
    <div class="col-lg-4 col-md-6 d-flex justify-content-center">
  <div class="mobile-frame shadow-lg d-flex justify-content-center align-items-center">
    <div class="text-crisp-white text-center">
      <h3 class="mb-3">Mobile Model 1</h3>
      <p>Brief description of Mobile Model 1, highlighting key features and specs.</p>
      <a href="#" class="btn btn-dark rounded-pill">Learn More</a>
    </div> 
  </div>
</div>
    <!-- Mobile Item 3 -->
   <div class="col-lg-4 col-md-6 d-flex justify-content-center">
  <div class="mobile-frame shadow-lg d-flex justify-content-center align-items-center">
    <div class="text-crisp-white text-center">
      <h3 class="mb-3">Mobile Model 1</h3>
      <p>Brief description of Mobile Model 1, highlighting key features and specs.</p>
      <a href="#" class="btn btn-dark rounded-pill">Learn More</a>
    </div> 
  </div>
</div>
  </div>
  <div class="mt-3 text-center">
    <a href="#" class="text-center ">
      <button type="button" class="px-4 py-sm-3 px-sm-5 btn bg-black text-crisp-white rounded-pill carousel-content-btn1">View More</button>
    </a>
  </div>
</section>
</div>
    <?php get_footer(); ?>