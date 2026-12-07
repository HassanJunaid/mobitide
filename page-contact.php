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


<section id="contact" class="container py-5">
  <h2 class="text-center mb-4">Stay in Touch with Us</h2>
  
<div class="d-flex justify-content-center align-items-center">
    

  <!-- Mobile Screen Effect -->
  <div class="mobile-frame ">
    <div class="screen bg-black text-crisp-white">
      <!-- Contact Form -->
      <div id="contact-form ">
        <form method="post" action="">
          <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control bg-gray text-black border-0" id="name" name="senderName" placeholder="Enter your name">
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control bg-gray text-black border-0" id="email" name="senderEmail" placeholder="Enter your email">
          </div>
          <div class="mb-3">
            <label for="subject" class="form-label">Subject</label>
            <input type="text" class="form-control bg-gray text-black border-0" id="subject" name="subject" placeholder="Enter subject">
          </div>
          <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control bg-gray text-black border-0" id="message" rows="3" name="message" placeholder="Write your message"></textarea>
          </div>
          <div class="text-center">
            <button type="submit" class="btn bg-gray text-black w-100">Send Message</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  </div>
  <?php 
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
          // Retrieve form data
          $name = $_POST["senderName"];
          $email = $_POST["senderEmail"];
          $subject = $_POST["subject"];
          $message_body = $_POST["message"];

          // Recipient email address
          $to = "contact@mobitude.com";

          // Email subject
          $email_subject = $subject;

          // Build the email message
          $message = "Name: $name\n";
          $message .= "Email: $email\n";
          $message .= "Message:\n$message_body";

          // Set headers
          $headers = "From: $email" . "\r\n";
          $headers .= "Reply-To: $email" . "\r\n";
          $headers .= "X-Mailer: PHP/" . phpversion();

          // Send the email
          if (mail($to, $email_subject, $message, $headers)) {
              echo "Email sent successfully.";
          } else {
              echo "Email delivery failed.";
          }
      }
    ?>
</section>
</div>
<script type="text/javascript">
   if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>
 <?php 

 	get_footer();

  ?>