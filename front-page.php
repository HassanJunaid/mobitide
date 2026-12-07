<?php 
if ( ! defined( 'ABSPATH' ) ) {
  exit; // Exit if accessed directly.
}
get_header();

 ?>
<section id="mainSection">
<div id="carouselExampleDark" class="carousel  slide carousel-fade" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button"  data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button"  data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <?php
     for ($i = 1; $i <= 3; $i++) {
        // Retrieve each setting for the carousel item
        $image_url = get_theme_mod("carousel_item_{$i}_image", '');
        $mob_image_url = get_theme_mod("carousel_item_{$i}_mobileimage", '');
        $heading = get_theme_mod("carousel_item_{$i}_heading", '');
        $description = get_theme_mod("carousel_item_{$i}_description", '');
        $link = get_theme_mod("carousel_item_{$i}_link", '');
        $button = get_theme_mod("carousel_item_{$i}_button", '');
/*
        // Determine which image to use based on mobile or desktop
        if (wp_is_mobile() && !empty($mob_image_url)) {
            $src = esc_url($mob_image_url); // Use mobile image if on mobile
        } else {
            $src = esc_url($image_url); // Use desktop image
        }*/
    ?>
    <?php if(wp_is_mobile()){ ?>
    <div id="carousel-container" class="mobile_carousel carousel-item <?php if($i==1) echo 'active'; else echo ''; ?>" data-bs-interval="10000">
        <img src="<?php echo $mob_image_url; ?>" width="100vw" height="70vh" alt="featured slide">
      <div class="carousel-caption d-block">
        <h2 class="text-crisp-white"><?php echo $heading; ?></h2>
        <h3 class="text-crisp-white"><?php echo $description; ?></h3>
        <a href="<?php echo $link; ?>" class="me-2"><button type="button" class="px-3 py-sm-3 px-sm-5 btn bg-crisp-white text-black rounded-pill carousel-content-btn1"><?php echo $button; ?></button></a>
      </div>
    </div>
  <?php }else{ ?>
     <div id="carousel-container" class="desktop_carousel carousel-item <?php if($i==1) echo 'active'; else echo ''; ?>" data-bs-interval="10000">
        <img src="<?php echo $image_url; ?>" width="100vw" height="70vh" alt="featured slide">
      <div class="carousel-caption d-block">
        <h2 class="text-crisp-white"><?php echo $heading; ?></h2>
        <h3 class="text-crisp-white"><?php echo $description; ?></h3>
        <a href="<?php echo $link; ?>" class="me-2"><button type="button" class="px-3 py-sm-3 px-sm-5 btn bg-crisp-white text-black rounded-pill carousel-content-btn1"><?php echo $button; ?></button></a>
      </div>  
    </div>
    <?php
    }
        }
    ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
</section>
<section id="latest-releases" class="container my-5">
  <h2 class="mb-4 text-center">Latest Mobile Releases</h2>
  <div class="row justify-content-center">
    <?php 
    $query = new WP_Query(array(
      'post_type' => 'mobile',
      'meta_query' => array(
          array(
              'key' => 'latest',
              'value' => 1,
              'compare' => '='
            )
        ),
      'posts_per_page' => 1
     
      ));
      if($query->have_posts()){
          while ($query->have_posts()) {
              $query->the_post();
     ?>
    <!-- Large Item on the Left -->
    <div class="col-lg-6 d-flex mt-4">
      <div class="card bg-gray border-0 text-center d-flex justify-content-center align-items-center flex-column w-100">
        <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="Latest mobile" class="card-img-top img-fluid" style=" flex-grow: 1; height: 300px; width: 200px;">
        <div class="card-body d-flex flex-column justify-content-center">
          <h3 class="card-title"><?php echo get_the_title(); ?></h3>
          <p class="card-text">Discover the newest features and advancements in this phone.</p>
          <a href="<?php echo get_permalink(); ?>" class="text-center mt-3">
            <button type="button" class="px-4 py-sm-3 px-sm-5 btn bg-black text-crisp-white rounded-pill carousel-content-btn1">View</button>
          </a>
        </div>
      </div>
    </div>
    <?php 
        }
    }
        wp_reset_postdata();
    ?>
    <!-- Four Smaller Items on the Right -->
    <div class="col-lg-6 mt-4">
      <div class="row g-4  justify-content-center">
        <?php 
        $query = new WP_Query(array(
          'post_type' => 'mobile',
          'meta_query' => array(
              array(
                  'key' => 'latest',
                  'value' => 1,
                  'compare' => '='
                )
            ),
          'posts_per_page' => 4,
          'offset' => 1
         
          ));
          if($query->have_posts()){
              while ($query->have_posts()) {
                  $query->the_post();
         ?>
        <div class="col-md-6 col-12">
          <div class="card bg-gray border-0 text-center d-flex justify-content-center align-items-center flex-column">
            <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="Latest item" class="card-img-top img-fluid" style=" flex-grow: 1; height: 150px; width: 75px;">
            <div class="card-body d-flex flex-column justify-content-center">
              <h4 class="card-title"><?php echo get_the_title(); ?></h4>
              <p class="card-text">Discover the newest features and advancements in this phone.</p>
              <a href="<?php echo get_permalink(); ?>" class="text-center mt-3">
                <button type="button" class="px-4 py-sm-3 px-sm-5 btn bg-black text-crisp-white rounded-pill carousel-content-btn1">View</button>
              </a>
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
  </div>
</section>
<section id="news-section" class="container my-5">
  <h2 class="mb-4 text-center">Articles and Stories</h2>
  <div class="row g-4">
    <?php 
    $query = new WP_Query(array(
      'post_type' => 'post',
      'post_status' => 'publish',
      'posts_per_page' => 3
     
      ));
      if($query->have_posts()){
          while ($query->have_posts()) {
              $query->the_post();
     ?>
    <!-- News Card -->
    <div class="col-lg-4 col-md-6">
 <!-- Mobile Frame Design -->
  <div class="mobile-frame mx-auto">
    <div class="screen bg-black text-crisp-white" style="height: 500px; display: flex; flex-direction: column; padding: 0px" >
      
      <!-- News Post Item -->
      <div class="news-post" style="flex: 1; display: flex; flex-direction: column;">
        
        <!-- Image Section -->
        <div class="fixed-height-img-container" style="flex: 1;">
          <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="News Thumbnail" class="img-fluid w-100 h-100" style="object-fit: cover;">
        </div>
        
        <!-- Content Section -->
        <div class="bg-crisp-white text-black p-1 m-0 text-center" style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
          <div>
            <h4 class="m-0"><?php echo get_the_title(); ?></h4>
            <p class="mb-3"><?php echo get_the_excerpt(); ?></p>
          </div>
          <div>
            <a href="<?php echo get_permalink(); ?>" class="btn bg-black text-crisp-white mb-2 rounded-pill">Read Story</a>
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
  <div class="mt-3 text-center">
    <a href="<?php echo get_site_url()."/journal/" ?>" class="text-center ">
      <button type="button" class="px-4 py-sm-3 px-sm-5 btn bg-black text-crisp-white rounded-pill carousel-content-btn1">More Stories</button>
    </a>
  </div>
</section>

<section id="brand-mobiles" class="container my-5">

<?php 

$custom_taxonomy = get_terms( array('taxonomy' => 'mobile-brand','hide_empty' => true) );
foreach($custom_taxonomy as $item){
  if($item->parent !=0){
$item_name=$item->name;
?>  
  <h2 class="mb-4 text-center"><?php echo "Mobiles from ".$item_name; ?></h2>
  <div class="row g-4 justify-content-center">
    <?php 
    $args1= array( 
      'post_status' => 'publish',
      'posts_per_page' => 3,
      'post_type' => 'mobile',
      'tax_query' => array(
      array(
      'taxonomy' => 'mobile-brand',
      'field' => 'term_id',
      'terms' => $item
      )
      )
      );
      $query1 = new WP_Query( $args1 );
      if ( $query1->have_posts() ) {
      while ( $query1->have_posts() ) {
      $query1->the_post();

     ?>
    <!-- Mobile Item -->
    <div class="col-lg-4 col-md-6 d-flex justify-content-center">
      <div class="mobile-frame shadow-lg">
        <div class="mobile-screen">
          <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="Mobile Model 1" class="img-fluid">
        </div>
        <div class="mobile-info p-3 text-center">
          <h3 class="mb-3"><?php echo get_the_title(); ?></h3>
          <p><?php echo get_the_excerpt(); ?></p>
          <a href="<?php echo get_permalink(); ?>" class="btn btn-dark rounded-pill">View Mobile</a>
        </div>
      </div>
    </div>
    <?php 
      }
    }
    wp_reset_postdata(); 
    ?>
  </div>
  <div class="mt-3 text-center">
    <a href="<?php echo get_term_link($item); ?>" class="text-center ">
      <button type="button" class="px-4 py-sm-3 px-sm-5 btn bg-black text-crisp-white rounded-pill carousel-content-btn1">More Mobiles</button>
    </a>
  </div>
<?php 
}
} 
?>
</section>

<section id="newsletter" class="bg-gray py-5">
  <div class="container">
    <div class="row align-items-center">
      <!-- Newsletter Text -->
      <div class="col-md-6 mb-4 mb-md-0">
        <h2 class="text-center text-black">Stay Updated</h2>
        <p class="text-center text-black">Subscribe to our newsletter to receive the latest news, updates, and special offers directly in your inbox.</p>
      </div>
      <!-- Newsletter Form -->
      <div class="col-md-6">
        <form method="post" action="" class="d-flex flex-column flex-md-row justify-content-center">
          <input type="email" class="form-control mb-3 mb-md-0 me-md-3" name="senderEmail" placeholder="Enter your email" required>
          <button type="submit" class="btn btn-dark text-crisp-white px-4 py-2" name="subscribe">Subscribe</button>
        </form>
      </div>
      <?php 
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Retrieve form data
  $email = $_POST["senderEmail"];

  // Recipient email address
  $to = "subscribe@mobitude.com";


  // Build the email message
  $message = "New user has subscribed to the website."."<br>Team Mobitude";

  // Set headers
  $headers = "From: $email" . "\r\n";
  $headers .= "Reply-To: $email" . "\r\n";
  $headers .= "X-Mailer: PHP/" . phpversion();

  // Send the email
  if (mail($to, 'New Subsription', $message, $headers)) {
      echo "Email sent successfully.";
  } else {
    echo "Email delivery failed.";
  }
  }


?>
    </div>
  </div>
</section>

<script type="text/javascript" src="<?php echo get_theme_file_uri().'/assets/js/main.js' ?>">
</script>
<script type="text/javascript">
   if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>
 <?php 

 	get_footer();

  ?>