<!doctype html>
<html lang="zxx" class="theme-light">
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <title>CONTACT US  | Jajba World School </title>
      <?php include('include/head.php'); ?>
   </head>
   <body>
      <?php include('include/preloader.php'); ?>
      <?php include('include/header.php'); ?>
      <div class="page-title-area page-title-style-two item-bg2 jarallax" data-jarallax='{"speed": 0.3}'>
         <div class="container">
            <div class="page-title-content">
               <ul>
                  <li><a href="index.php">Home</a></li>
                  <li>About</li>
               </ul>
               <h2>CONTACT US </h2>
            </div>
         </div>
      </div>
      <!-- Start Contact Info Area -->
      <section class="contact-info-area pt-100 pb-70">
         <div class="container">
            <div class="row">
               <div class="col-lg-4 col-md-6 col-sm-6">
                  <div class="contact-info-box mb-30">
                     <div class="icon">
                        <i class='bx bx-envelope'></i>
                     </div>
                     <h3>Email Here</h3>
                     <p><a href=""><span class="__cf_email__">hr.jajba@gmail.com</span></a></p>
                     <p><a href=""><span class="__cf_email__">hr.jajba@gmail.com</span></a></p>
                      
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 col-sm-6">
                  <div class="contact-info-box mb-30">
                     <div class="icon">
                        <i class='bx bx-map'></i>
                     </div>
                     <h3>Location Here</h3>
                     <p><a href="" >खिज़रसराय - टेउसा - अतरी रोड, Tetarpur, Bihar 804404</a></p>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 col-sm-6 offset-lg-0 offset-md-3 offset-sm-3">
                  <div class="contact-info-box mb-30">
                     <div class="icon">
                        <i class='bx bx-phone-call'></i>
                     </div>
                     <h3>Call Here</h3>
                     <p><a href="tel:+91-99317 84162">+91-99317 84162</a></p>
                     <p><a href="tel:+91-99317 84162">+91-99317 84162</a></p>
                  </div>
               </div>
            </div>
         </div>
         <div id="particles-js-circle-bubble-2"></div>
      </section> 
      <section class="contact-area pb-100">
         <div class="container">
            <div class="section-title">
               <span class="sub-title">Contact Us</span>
               <h2>Drop us Message for any Query</h2> 
            </div>
            <div class="contact-form">
               <form id="contactForm" action="" method="post">
                  <div class="row">
                     <div class="col-lg-6 col-md-12">
                        <div class="form-group">
                           <input type="text" name="name" id="name" class="form-control" required data-error="Please enter your name" placeholder="Your Name">
                           <div class="help-block with-errors"></div>
                        </div>
                     </div>
                     <div class="col-lg-6 col-md-12">
                        <div class="form-group">
                           <input type="email" name="email" id="email" class="form-control" required data-error="Please enter your email" placeholder="Your Email">
                           <div class="help-block with-errors"></div>
                        </div>
                     </div>
                     <div class="col-lg-6 col-md-12">
                        <div class="form-group">
                           <input type="text" name="phone_number" maxlength=10
                           onkeypress='return event.charCode >= 48 && event.charCode <= 57' id="phone_number" required data-error="Please enter your number" class="form-control" placeholder="Your Phone">
                           <div class="help-block with-errors"></div>
                        </div>
                     </div>
                     <div class="col-lg-6 col-md-12">
                        <div class="form-group">
                           <input type="text" name="msg_subject" id="msg_subject" class="form-control" required data-error="Please enter your subject" placeholder="Your Subject">
                           <div class="help-block with-errors"></div>
                        </div>
                     </div>
                     <div class="col-lg-12 col-md-12">
                        <div class="form-group">
                           <textarea name="message" class="form-control" id="message" cols="30" rows="5" required data-error="Write your message" placeholder="Your Message"></textarea>
                           <div class="help-block with-errors"></div>
                        </div>
                     </div>
                     <div class="col-lg-12 col-md-12">
                        <button type="submit" class="default-btn"><i class='bx bx-paper-plane icon-arrow before'></i><span class="label">Send Message</span><i class="bx bx-paper-plane icon-arrow after"></i></button>
                        <div id="msgSubmit" class="h3 text-center hidden"></div>
                        <div class="clearfix"></div>
                     </div>
                  </div>
               </form>
            </div>
         </div>
         <div id="particles-js-circle-bubble-3"></div>
         <div class="contact-bg-image"><img src="assets/img/map.png" alt="image"></div>
      </section> 
      <div id="map">
         <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14469.27321454946!2d85.10137918073696!3d24.955282794146694!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f2da79dc57da07%3A0xe13e771a06189800!2sTetarpur%2C%20Bihar%20804404!5e0!3m2!1sen!2sin!4v1649178283831!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div> 
      <?php include('include/footer.php'); ?>
      <?php include('include/footer-js.php'); ?>