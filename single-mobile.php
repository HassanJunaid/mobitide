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
          <section class="container my-5">
    <div class="row justify-content-center bg-gray rounded p-4">
      <!-- Left Side: Main Mobile Image with Variations -->
      <div class="col-md-6 d-flex flex-column align-items-center">
        <!-- Main Image -->
        <div class="main-image mb-3">
          <img id="mainImage" src="<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>" alt="<?php echo get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ); ?>" class="img-fluid rounded" style="width: 300px;height: 500px; position: relative;">
        </div>
        <!-- Small Variation Images -->
        <div class="d-flex justify-content-center">
          <img src="<?php echo get_field('color_1'); ?>" alt="<?php echo get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ); ?>" class="img-thumbnail mx-1" style="cursor: pointer; max-width: 20%;" onclick="changeImage('<?php echo get_field('color_1') ?>')">
          <img src="<?php echo get_field('color_2'); ?>" alt="<?php echo get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ); ?>" class="img-thumbnail mx-1" style="cursor: pointer; max-width: 20%;" onclick="changeImage('<?php echo get_field('color_2') ?>')">
          <img src="<?php echo get_field('color_3'); ?>" alt="<?php echo get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ); ?>" class="img-thumbnail mx-1" style="cursor: pointer; max-width: 20%;" onclick="changeImage('<?php echo get_field('color_3'); ?>')">
          
        </div>
      </div>
      <?php 
        $price_min;
        $price_max;
        $price = array();
        $general1 = get_field('general_1');
        /*foreach ($general1 as $key => $value) {
          if($key=='price'){
            array_push($price, $value);
          }}*/
          array_push($price, $general1['price']);
        $general2 = get_field('general_2');
        /*foreach ($general2 as $key => $value) {
          if($key=='price'){
            array_push($price, $value);
          }}*/
          array_push($price, $general2['price']);
        $general3 = get_field('general_3');
        /*foreach ($general3 as $key => $value) {
          if($key=='price'){
            array_push($price, $value);
          }
          }*/
          array_push($price, $general3['price']);
          $price_min = min($price);
          $price_max = max($price);
        
       ?>

      <!-- Right Side: Name, Price, Mobile Details -->
      <div class="col-md-6 d-flex flex-column justify-content-center text-black">
        <h2 class="mb-3 text-black"><?php the_title(); ?></h2>
        <h4 class="mb-4 text-black"><?php echo "PKR ". $price_min.' - '.$price_max; ?></h4>
        <div class="text-black"><?php the_content(); ?></div>
      </div>
    </div>
  </section>
  <!-- Mobile Features Section with Tabs and Enhanced Table -->
  <section class="my-5">
    <div class="row justify-content-center">
      <div class="col-md-12">
         <h2 class="text-center mb-4">Mobile Features</h2>
         <div class="accordion accordion-flush" id="accordionFlushExample">
          <?php
          $mobile_variants = 'group_66cef1a0b94a5';
          $mobile_specifications = array('group_66cc232b385ac','group_66d0140e7e801','group_66d0142c7ab0a'); // create array of all mobile specifications

          $variants_group = acf_get_field_group($mobile_variants);
          $variants = acf_get_fields($variants_group['key']);
          if($variants){
            // Get the field group object.
            $variant_count = 0;
            foreach ($variants as $variant) {
              $variant_name = $variant['name'];
              $variant = get_field($variant_name);
              if($variant !=""){
          ?>
          <div class="accordion-item">
            <h2 class="accordion-header">

                <button class="accordion-button collapsed bg-black text-crisp-white rounded" type="button" data-bs-toggle="collapse" data-bs-target="<?php echo "#".$variant_name; ?>" aria-expanded="false" aria-controls="flush-collapseOne">
                  <?php echo $variant; ?>
                </button>
              </h2>
              <div id="<?php echo $variant_name; ?>" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                <div class="accordion-body">
                  <div class="table-responsive">
                      <table class="table table-borderless" style="<?php echo wp_is_mobile()?'width:150vw':''; ?>">
                        <thead class="border-bottom border-dark">
                          <tr>
                            <th>Main Feature</th>
                            <th>Sub Features</th>
                            <th>Description</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php 
                        $group = acf_get_field_group($mobile_specifications[$variant_count]); // use array 
                        if ($group) {
                            $fields = acf_get_fields($group['key']);
                            if ($fields) {
                              foreach ($fields as $field) {
                                // Get the field name and its value.
                                $field_name = $field['name'];
                                $field_label = $field['label'];
                                $field_value = get_field($field_name);
                                $count = 0;
                                $length = count($field_value);
                                foreach ($field_value as $field => $value) {
                                  $field_object = acf_get_field($field);
                        ?>
                        <tr class="<?php echo ($count==$length-1)?'border-bottom border-dark':'' ?>">
                         <td><?php echo ($count==0)? $field_label : ""; ?></td>
                          <td><?php echo $field_object['label']; ?></td>
                          <td><?php echo $value; ?></td>
                        </tr>
                        <?php
                          $count++;
                                     }
                                  }
                              } else {
                                  echo '<p>No fields found in this field group.</p>';
                              }
                          } else {
                              echo '<p>Field group not found.</p>';
                          } 
                        ?>
                        </tbody>
                      </table>
                    </div>
                </div>
              </div>
            </div>
            <?php
              }
              $variant_count++;
                }
              }
            ?>       
        </div>
      </div>
    </div>
  </section>
  <?php 
$post_id = get_the_ID();
$brand_slug;

// Get the terms associated with the current post under the 'mobile_brand' taxonomy
$taxonomies = get_object_taxonomies(get_post($post_id)->post_type, 'names');
//print_r($taxonomies);
foreach ($taxonomies as $taxonomy) {
    $mobile_brands[$taxonomy] = get_the_terms($post_id, $taxonomy);
}

if ($mobile_brands && !is_wp_error($mobile_brands)) {

    // Loop through each term to get its child terms
    foreach ($mobile_brands as $brand) {
      foreach($brand as $term){
        if($term->parent !=0){
           $brand_slug = $term->slug;
        }
      }
    }

    $related_args = array(
        'post_type' => 'mobile',
        'posts_per_page' => 3,
        'post__not_in' => array($post_id),
        'post_status' => 'publish',
        'tax_query' => array(
            array(
                'taxonomy' => 'mobile-brand', // query_var
                'field'    => 'slug',
                'terms'    => $brand_slug, // Include the child term IDs
                'include_children' => true, // Include child terms
                'operator' => 'IN'
            ),
        ),
    );

    $related_query = new WP_Query($related_args);

   ?>

  <section id="brand-mobiles" class="container my-5">
    <h2 class="mb-4 text-center">Other Mobiles from Brand</h2>
    <div class="row g-4 justify-content-center">
      <?php 
        if($related_query->have_posts()){
          while($related_query->have_posts()){
            $related_query->the_post();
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
      }

      ?>
    </div> 
  </section>
</div>
<script>
    function changeImage(imageSrc) {
      document.getElementById('mainImage').src = imageSrc;
    }
  </script>
 <?php 

 	get_footer();

  ?>