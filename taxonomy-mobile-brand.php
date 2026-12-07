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
          <h2 class="text-center mb-4"><?php echo get_queried_object()->name. " Mobiles"; ?></h2>
  <div class="row g-4 justify-content-center">
    <?php 
    if(have_posts()){ 
        while(have_posts()){
          the_post();
    ?>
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
     ?>
  </div>
      <!-- Pagination -->
    <div class="pagination-wrapper text-center my-4">
      <h5>
      <?php
        echo paginate_links( array(
          'prev_text' => '«', // Previous button text
          'next_text' => '»', // Next button text
        ) );
      ?>
    </h5>
    </div>
</section>
</div>

 <?php 

 	get_footer();

  ?>