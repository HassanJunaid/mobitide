<?php
if ( ! defined( 'ABSPATH' ) ) {
  exit; // Exit if accessed directly.
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <?php
          wp_head();
        ?>
    </head>
    <body class="off-white" <?php body_class(); ?>>
     	<?php 
     		wp_body_open();
     		$custom_logo_id = get_theme_mod('custom_logo');
        $logo_url = wp_get_attachment_image_src($custom_logo_id, 'full'); 
      ?>
     	<div id="page" class="site">

<header class="bg-black border-bottom border-light " id="header">
    <!-- Top Navigation Menu -->
    <div class="bg-gray">
      <?php wp_nav_menu(array(
        'container_class' => 'd-xl-flex d-lg-flex justify-content-center',
        'container_id' => 'navbarCollapse',
        'theme_location' => 'primary',
        'menu_class' => 'nav d-flex justify-content-center p-3', // Add 'text-black' for black color
    )); ?>
  </div>

    <!-- Bottom Header Portion -->
    <div class="d-flex justify-content-between align-items-center p-3">
        <div class="logo">
            <a class="mb-0 pr-3" href="<?php echo get_site_url(); ?>" aria-label="Mobitude Homepage Link" > 
               <img width="150px" decoding="async" loading="eager" src="<?php echo esc_url( wp_get_attachment_image_src( get_theme_mod( 'custom_logo' ), 'full' )[0] ); ?>">
            </a>
        </div>
        <div>
            <div class="d-flex justify-content-end align-items-center">
              <button type="button" class="bg-black me-4 border-0" data-bs-toggle="modal" data-bs-target="#exampleModal">
                <i class="fas fa-search text-gray fa-2x"></i>
              </button>
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar">
                  <i class="fas fa-mobile-alt text-gray fa-2x"></i>
                </button>
            </div>
                    <!-- Modal Start -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-transparent border-0">
              <div class="modal-header border-0 ">
                <button type="button" class="btn-close btn-close-black bg-white rounded-5" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="d-flex justify-content-center align-items-center">
                  <!-- Mobile Screen Effect -->
                  <div class="mobile-frame">
                    <div class="screen bg-black text-crisp-white d-flex justify-content-center align-items-center">
                        <div class="content text-center">
                            <!-- Generalized Title and Description -->
                            <h2 class="text-crisp-white mb-3">Search Our Website</h2>
                            <p class="text-crisp-white mb-4">Use the search bar below to find content across our site.</p>
                            
                            <!-- Search Form -->
                            <div class="input-group mb-5">
                                <form action="<?php echo get_site_url('/'); ?>" method="get" class="w-100">
                                    <div class="row no-gutters">
                                        <div class="col">
                                            <input class="form-control border-black bg-gray" type="search" name="s" value="" placeholder="Search" id="example-search-input4">
                                        </div>
                                        <div class="col-auto">
                                            <input type="submit" name="" class="btn border-gray text-crisp-white bg-black" value="Search">
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                  </div>
                </div>  
              </div>
            </div>
          </div>
        </div>
        <!-- Modal End -->
                    <div class="bg-black offcanvas offcanvas-end w-auto p-0" tabindex="-1" id="offcanvasDarkNavbar" aria-labelledby="offcanvasDarkNavbarLabel">
            <div class="offcanvas-header">
               <button type="button" class="btn-close btn-close-black bg-white rounded-5" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column align-items-center">
              <div class="list-group h-100 d-flex flex-column justify-content-between">
                <a href="<?php echo get_site_url().'/mobile-brand/samsung/'; ?>">
                  <img src="<?php echo get_site_url().'/wp-content/uploads/2024/09/Samsung-Logo.png' ?>" alt="Samsung Logo" class="glowing-logo icon">
                </a>
                <a href="<?php echo get_site_url().'/mobile-brand/apple/'; ?>" class="mb-4">
                  <img src="<?php echo get_site_url().'/wp-content/uploads/2024/09/Apple-Logo.png' ?>" alt="Apple Logo" class="glowing-logo icon">
                </a>
                <a href="<?php echo get_site_url().'/mobile-brand/infinix/'; ?>" class="mb-4">
                  <img src="<?php echo get_site_url().'/wp-content/uploads/2024/09/Infinix-Logo.png' ?>" alt="Infinix Logo" class="glowing-logo icon">
                </a>
                <a href="<?php echo get_site_url().'/mobile-brand/xiaomi/'; ?>" class="mb-4">
                  <img src="<?php echo get_site_url().'/wp-content/uploads/2024/09/Xiaomi-Logo.png' ?>" alt="Xiaomi Logo" class="glowing-logo icon">
                </a>
                <a href="<?php echo get_site_url().'/mobile-brand/tecno/'; ?>" class="mb-4">
                  <img src="<?php echo get_site_url().'/wp-content/uploads/2024/09/Tecno-Logo.png' ?>" alt="Tecno Logo" class="glowing-logo icon">
                </a>
              </div>
            </div>
            <div class="offcanvas-footer">
              <div class="container d-flex justify-content-center my-3">
                <div>
                  <a href="<?php echo get_site_url().'/mobile-brands/'; ?>" class="glow-text bg-gray rounded-5 p-2 text-black" style="font-family: Now; font-size: 20px;" >
                   All Brands</a>
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
</header>

</body>
</html>

