<?php
if ( ! defined( 'ABSPATH' ) ) {
  exit; // Exit if accessed directly.
}
  get_header();
?>
<section>
  <div class="container">
    <div class="row">
        <div class="col-md-12">
            <!-- Breadcrumb -->
          <ul class="nav bg-black my-5 rounded p-3">
              <?php echo website_breadcrumbs(); ?>
          </ul>
        </div>
    </div>
  </div>
    <div class="container"> 
      <h1 class="text-black text-center" style="font-size: 10rem;">404</h1>
      <h2 class="text-black text-center"  >Page Not Found</h2>
      <p class="text-black text-center">Sorry, but the page you were trying to view does not exist.</p>
      <div class="d-flex justify-content-center" >
        <a  href="<?php echo get_site_url(); ?>" class=" btn text-crisp-white bg-black mb-5"><i class="fa fa-home"></i> Go To Homepage</a>
      </div>
    </div>
</section>
<?php
  get_footer();
?>