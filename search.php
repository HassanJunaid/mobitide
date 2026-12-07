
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
                <?php
                $search=get_search_query();
                if($search!=''){
                  $custom_taxonomy = get_terms( array('taxonomy' => 'mobile-brand','hide_empty' => false) );
                  $taxonomy_list=array();
                  foreach($custom_taxonomy as $item){
                  $item_name=$item->slug;
                  if (strpos($item_name, $search)!==false) {
                  array_push($taxonomy_list,$item->term_id);
                  }
                  }
                  $matched_posts=array();
                  $args1= array( 
                  'post_status' => 'publish',
                  'posts_per_page' => -1,
                  'tax_query' => array(
                  array(
                  'taxonomy' => 'mobile-brand',
                  'field' => 'term_id',
                  'terms' => $taxonomy_list
                  )
                  )
                  );
                  $query1 = new WP_Query( $args1 );
                  if ( $query1->have_posts() ) {
                  while ( $query1->have_posts() ) {
                  $query1->the_post();
                  array_push($matched_posts,get_the_id());
                  }
                  wp_reset_postdata();
                  } else {

                  }
                  // now we will do the normal wordpress search
                  $query2 = new WP_Query( array( 's' => $search,'posts_per_page' => -1 ) );
                  if ( $query2->have_posts() ) {
                  while ( $query2->have_posts() ) {
                  $query2->the_post();
                  array_push($matched_posts,get_the_id());
                  }
                  wp_reset_postdata();
                  } else {

                  }
                  $matched_posts= array_unique($matched_posts);
                  $matched_posts=array_values(array_filter($matched_posts));
                  $paged = ( get_query_var('paged') ) ? get_query_var('paged') : 1;
                  $query3 = new WP_Query( array( 'post_type'=>'any','post__in' => (count($matched_posts) > 0) ? $matched_posts : array(-1)  ,'paged' => $paged) );
                 if(count($matched_posts) > 0){?>
                  <div class="row justify-content-center g-4">
                  <h5 class="bg-gray p-3 rounded mb-3"><?php echo "Results found in ".count($matched_posts)." items" ?></h5>  
                  <?php
                  if($query3->have_posts()){ 
                    while ($query3->have_posts()){ 
                    $query3->the_post();
                    $post_type = get_post_type();
                    if($post_type=='post'){
                  ?>
                  <!-- News Card 1 -->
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
                      }else{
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
                  }
                     ?>
                </div>
                  <?php
                  }else{ ?>
                  <div class="row justify-content-center g-4">
                    <h5 class="bg-gray p-3 rounded mb-3"> No search results found</h5>  
                    <div class="container row justify-content-center">
                          <?php get_search_form(); ?>
                    </div>
                  </div>
               <?php }
                }else{ ?>
                  <div class="row justify-content-center g-4">
                    <h5 class="bg-gray p-3 rounded mb-3"> No search query found</h5>  
                    <div class="container row justify-content-center">
                          <?php get_search_form(); ?>
                    </div>
                  </div>
                <?php } 
                ?>

</section>
</div>


 <?php 

    get_footer();

  ?>