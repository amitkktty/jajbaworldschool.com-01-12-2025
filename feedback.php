<!doctype html>
<html lang="zxx" class="theme-light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>FEEDBACK | Jajba World School </title>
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
                <h2>FEEDBACK </h2>
            </div>
        </div>
    </div>
    <section class=" bg-info ptb-100 jarallax" data-jarallax='{"speed": 0.3}'>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12">
                    <div class="students-feedback-form-content">
                        <h2>Learning together, we achieve great things.</h2>
                    </div>
                </div>

                <div class="col-lg-6 col-md-12">
                    <div class="students-feedback-form">
                        <h3> Feedback Form</h3>

                        <form action="mail_feedback.php" method="post">
                            <div class="row">
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="name" class="form-control" placeholder="Your name*" required>
                                        <span class="label-title"><i class='bx bx-user'></i></span>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="address" class="form-control" placeholder="Your address*" required>
                                        <span class="label-title"><i class='bx bx-home'></i></span>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <input type="email" name="email" class="form-control" placeholder="Your email*" required>
                                        <span class="label-title"><i class='bx bx-envelope'></i></span>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="number" maxlength=10
                                        onkeypress='return event.charCode >= 48 && event.charCode <= 57' class="form-control" placeholder="Your phone*" required>
                                        <span class="label-title"><i class='bx bx-phone'></i></span>
                                    </div>
                                </div>

                                <div class="col-lg-12 col-md-12">
                                    <div class="form-group">
                                        <textarea cols="30" rows="5" name="message" class="form-control"
                                            placeholder="Write something here (Optional)" required></textarea>
                                        <span class="label-title"><i class='bx bx-edit'></i></span>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12">
                                    <button type="submit" name="btn" class="default-btn"><i
                                            class='bx bx-paper-plane icon-arrow before'></i><span class="label">Send
                                            Message</span><i class="bx bx-paper-plane icon-arrow after"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php include('include/footer.php'); ?>
    <?php include('include/footer-js.php'); ?>