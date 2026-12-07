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

<section id="news-section" class="container my-5">
  <h2 class="text-center mb-4">Articles and Stories</h2>
  <div class="row justify-content-center g-4">

    <?php 
    $query_args = array(
      'post_type' => 'post',
      'post_status' => 'publish',
      'paged' => get_query_var( 'paged',1 ),
    );
    $query = new WP_Query($query_args);
      if($query->have_posts()){
        while($query->have_posts()){
          $query->the_post();
     ?>
        <div class="col-lg-4 col-md-6">
 <!-- Mobile Frame Design -->
  <div class="mobile-frame mx-auto">
    <div class="screen bg-black text-crisp-white" style="height: 500px; display: flex; flex-direction: column; padding: 0px" >
      
      <!-- News Post Item -->
      <div class="news-post" style="flex: 1; display: flex; flex-direction: column;">
        
        <!-- Image Section -->
        <div class="fixed-height-img-container" style="flex: 1;">
          <img src="<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>" alt="<?php echo get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ); ?>" class="img-fluid w-100 h-100" style="object-fit: cover;">
        </div>
        
        <!-- Content Section -->
        <div class="bg-crisp-white text-black p-1 m-0 text-center" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
          <div>
            <h4 class="m-0"><?php the_title(); ?></h4>
            <p class="mb-3"><?php the_excerpt(); ?></p>
          </div>
          <div>
            <a href="<?php the_permalink(); ?>" class="btn bg-black text-crisp-white mb-2 rounded-pill">Read Story</a>
          </div>
        </div>
        
      </div>
      
    </div>
  </div>

    </div>
    <?php 
      }
    }

    wp_reset_postdata();
     ?>

  </div>
      <!-- Pagination -->
    <div class="text-center my-4">
      <h4>
      <?php
        echo paginate_links( array(
          'total' => $query->max_num_pages,
          'current' => max( 1, get_query_var( 'paged' ) ),
          'format' => '?paged=%#%',
          'prev_text' => '«',
          'next_text' => '»',
        ) );
      ?>
      </h4>
    </div>
</section>
</div>
 <?php 

 	get_footer();

  ?>