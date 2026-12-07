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
            <!-- Main Content Area -->
  <div class="container my-5">
      <div class="row">
          <!-- Post Content -->
          <div class="col-lg-8">
              <img src="<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>" alt="<?php echo get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ); ?>" class="img-fluid w-100 mb-4 rounded">
              <article class="bg-gray p-4 rounded shadow text-black">
                <div class="border-bottom border-black">
                <h1 class="mb-3"><?php the_title(); ?></h1>
                <p class="lead"><?php echo time_display(); ?></p>
                </div>
                <p><?php the_content(); ?></p>
              </article>

              <!-- Related Stories -->
          </div>
          <div class="col-lg-4 justify-content-center my-5">
            <aside>
              <div class="container">
                <h2 class="text-center">Related Stories</h2>
                  <div class="row d-flex flex-column justify-content-center">
                    <?php 
                      $post_id = get_the_ID();
                      $category = get_the_category($post_id)[0]->cat_ID;
                      $related_args = array(
                        'post_type' => 'post',
                        'posts_per_page' => 2,
                        'post__not_in' => array($post_id),
                        'post_status' => 'publish',
                        'cat' => $category
                      );

                      $related_query = new WP_Query($related_args);

                      if($related_query->have_posts()){
                        while ($related_query->have_posts()) {
                          $related_query->the_post();
                        
                    ?>
                    <div class=" mb-4 d-flex justify-content-center">                         
                      <div class="mobile-frame mx-auto">
                        <div class="screen bg-black text-crisp-white" style="height: 500px; display: flex; flex-direction: column; padding: 0px" >
                          
                          <div class="news-post" style="flex: 1; display: flex; flex-direction: column;">
                            
                            <div class="fixed-height-img-container" style="flex: 1;">
                              <img src="<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>" alt="<?php echo get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ); ?>" class="img-fluid w-100 h-100" style="object-fit: cover;">
                            </div>
                            <div class="bg-crisp-white text-black p-1 m-0 text-center" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                              <div>
                                <h4 class="m-0"><?php the_title(); ?></h4>
                                <p class="mb-3"><?php echo get_the_excerpt(); ?></p>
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
                </div>
            </aside>
          </div>      
      </div>
  </div>
</div>

 <?php 

 	get_footer();

  ?>