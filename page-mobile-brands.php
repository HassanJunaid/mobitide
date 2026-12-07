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
          <section id="mobile-brands" class="container my-5">
  <h2 class="mb-4 text-center">Mobile Brands</h2>
  <div class="row g-4 justify-content-center">
    <?php 

      $custom_categories = get_terms( array(
    'taxonomy' => 'mobile-brand',
    'hide_empty' => false, // Show all terms, even if they have no posts associated with them
) );

if ( ! empty( $custom_categories ) && ! is_wp_error( $custom_categories ) ) {
    foreach ( $custom_categories as $category ) {
      if($category->parent !=0){
    

     ?>
    <!-- Mobile Item 1 -->
<div class="col-lg-4 col-md-6 d-flex justify-content-center">
  <div class="mobile-frame shadow-lg d-flex justify-content-center align-items-center">
    <div class="text-crisp-white text-center">
      <a href="<?php echo get_term_link($category); ?>"><img class="glowing-logo" src="<?php echo get_site_url().'/wp-content/uploads/2024/09/'.$category->name.'-Logo.png'; ?>"></a>
    </div> 
  </div>
</div>
<?php
    }
  }
}

 ?>
  </div>

</section>
</div>
</div>
 <?php 

get_footer();

  ?>