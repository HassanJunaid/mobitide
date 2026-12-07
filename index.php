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

<section id="brand-mobiles" class="container my-5">
  <h2 class="mb-4 text-center">Top Mobiles from Brand</h2>
  <div class="row g-4 justify-content-center">
    <?php 
    $query_args = array(
      'post_type' => 'mobile',
      'post_status' => 'publish'
    );
    $query = new WP_Query($query_args);
      if($query->have_posts()){
        while($query->have_posts()){
          $query->the_post();
     ?>
    <!-- Mobile Item 1 -->
    <div class="col-lg-4 col-md-6 d-flex justify-content-center">
      <div class="mobile-frame shadow-lg">
        <div class="mobile-screen">
          <img src="<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>" alt="<?php echo get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ); ?>" class="img-fluid">
        </div>
        <div class="mobile-info p-3 text-center">
          <h5 class="mb-3"><?php the_title(); ?></h5>
          <a href="<?php echo get_the_permalink(); ?>" class="btn btn-dark rounded-pill">View Mobile</a>
        </div>
      </div>
    </div>
    <?php 
      }
    }

    wp_reset_postdata();
     ?>
  </div>
</section>
</div>
 <?php 

    get_footer();

  ?>