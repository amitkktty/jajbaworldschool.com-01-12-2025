<!doctype html>
<html lang="zxx" class="theme-light">

<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
   <title>ADMISSION ENQURY | Jajba World School </title>
   <?php include('include/head.php'); ?>
</head>

<body>
   <?php include('include/preloader.php'); ?>
   <?php include('include/header.php'); ?>

   <section class="register-area">
      <div class="row m-0">
         <div class="col-lg-6 col-md-12 p-0">
            <div class="register-image">
               <img src="images/regiatrtion.jpg" alt="image">
            </div>
         </div>
         <div class="col-lg-6 col-md-12 p-0">
            <div class="register-content">
               <div class="d-table">
                  <div class="d-table-cell">
                     <div class="register-form">
                        <div class="logo">
                           <a href="index.php" style="max-width: 350px;"><img src="images/jajba-logo.png"
                                 class="black-logo" alt="image"></a>
                           <a href="index.php"><img src="images/jajba-logo.png" class="white-logo" alt="image"></a>
                        </div>
                        <h3>ADMISSION ENQURY</h3>
                        <form action="mail_admission_enquiry.php" method="post">
                           <div class="form-group">
                              <input type="text" name="name" id="name" placeholder="Full Name" class="form-control" required>
                           </div>

                           <div class="form-group">
                              <input type="email" name="email" id="name" placeholder="Email Address" class="form-control" required>
                           </div>
                           <div class="form-group">
                              <input type="text" name="class" id="name" placeholder="Class" class="form-control" required>
                           </div>
                           <div class="form-group">
                              <input type="text" name="number" maxlength=10
                              onkeypress='return event.charCode >= 48 && event.charCode <= 57' id="name" placeholder="Parents Mobile Number"
                                 class="form-control" required>
                           </div>
                           <div class="form-group">
                              <input type="text" name="location" id="name" placeholder="Location" class="form-control" required>
                           </div>

                           <button type="submit" name="btn">Save Here Now</button>   
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <?php include('include/footer.php'); ?>
   <?php include('include/footer-js.php'); ?>