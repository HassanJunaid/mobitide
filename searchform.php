<?php 

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

 ?>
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
