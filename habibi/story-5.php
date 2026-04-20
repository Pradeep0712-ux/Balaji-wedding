<!DOCTYPE html>
<html lang="en">

<?php include './partials/head.php' ?>

<body>

    <!-- start page-wrapper -->
    <div class="page-wrapper">
        <!-- start preloader -->
        <?php include './partials/preloader.php' ?>
        <!-- end preloader -->
        <!-- Start header -->
        <?php
        $HeaderStyle = 'wpo-header-style-3';
        ?>
        <?php include './partials/header.php' ?>
        <!-- end of header -->
        <!-- start of hero -->
        <?php
        $mainTitle = 'Story';
        $Title = 'Home';
        $Title2 = 'Story';
        ?>
        <?php include './partials/page-header.php' ?>
        <!-- end of hero slider -->
        
        <!-- start wpo-story-section-s5 -->
        <section class="wpo-story-section-s5 section-padding pb-0" id="story">
            <div class="container">
                <div class="row">
                    <div class="wpo-section-title">
                        <span>Our Story</span>
                        <h2>How It Happened</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="story-timeline">
                            <div class="round-shape"></div>
                            <div class="row">
                                <div class="col col-lg-6 col-12">
                                    <div class="img-holder right-align-text left-site wow fadeInLeftSlow"
                                        data-wow-duration="1000ms">
                                        <img src="assets/images/story/1.png" alt class="img img-responsive">
                                        <div class="story-shape-img-1">
                                            <img src="assets/images/story/s-shape3.png" alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-lg-6 col-12 text-holder">
                                    <span class="heart">
                                        <i class="fi flaticon-heart"></i>
                                    </span>
                                    <div class="wow fadeInRightSlow" data-wow-duration="1100ms">
                                        <div class="story-text">
                                            <span class="date">22 Feb, 2019</span>
                                            <h3>How we meet</h3>
                                            <p>Consectetur adipiscing elit. Fringilla at risus orci, tempus facilisi
                                                sed.
                                                Enim tortor, faucibus netus orci donec volutpat adipiscing.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col col-lg-6 col-12 order-lg-1 order-2 text-holder right-heart">
                                    <span class="heart">
                                        <i class="fi flaticon-heart"></i>
                                    </span>
                                    <div class="wow fadeInLeftSlow" data-wow-duration="1200ms">
                                        <div class="story-text right-align-text">
                                            <span class="date">02 Nov, 2020</span>
                                            <h3>He proposed, I said Yes</h3>
                                            <p>Consectetur adipiscing elit. Fringilla at risus orci, tempus facilisi
                                                sed.
                                                Enim tortor, faucibus netus orci donec volutpat adipiscing.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-lg-6 col-12 order-lg-2 order-1">
                                    <div class="img-holder right-align-img wow fadeInRightSlow"
                                        data-wow-duration="1300ms">
                                        <img src="assets/images/story/2.png" alt class="img img-responsive">
                                        <div class="story-shape-img-1">
                                            <img src="assets/images/story/s-shape4.png" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col col-lg-6 col-12">
                                    <div class="img-holder video-holder left-site wow fadeInLeftSlow"
                                        data-wow-duration="1400ms">
                                        <img src="assets/images/story/3.png" alt class="img img-responsive">
                                        <div class="story-shape-img-1">
                                            <img src="assets/images/story/s-shape5.png" alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-lg-6 col-12 text-holder">
                                    <span class="heart">
                                        <i class="fi flaticon-heart"></i>
                                    </span>
                                    <div class="wow fadeInRightSlow" data-wow-duration="1500ms">
                                        <div class="story-text">
                                            <span class="date"> 15 Apr, 2021</span>
                                            <h3>Our Engagement Day</h3>
                                            <p>Consectetur adipiscing elit. Fringilla at risus orci, tempus facilisi
                                                sed.
                                                Enim tortor, faucibus netus orci donec volutpat adipiscing.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col offset-lg-6 col-lg-6 col-12 text-holder">
                                    <div class="round-shape-2"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>
        <!-- end story-section -->
         
        <!-- start wpo-partners-section -->
        <section class="wpo-partners-section section-padding">
            <h2 class="hidden">Partners</h2>
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="partner-grids partners-slider owl-carousel">
                            <div class="grid">
                                <img src="assets/images/partners/1.png" alt>
                            </div>
                            <div class="grid">
                                <img src="assets/images/partners/2.png" alt>
                            </div>
                            <div class="grid">
                                <img src="assets/images/partners/3.png" alt>
                            </div>
                            <div class="grid">
                                <img src="assets/images/partners/4.png" alt>
                            </div>
                            <div class="grid">
                                <img src="assets/images/partners/5.png" alt>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end wpo-partners-section-->

        <!-- start of wpo-site-footer-section -->
        <?php include './partials/footer.php' ?>
        <!-- end of wpo-site-footer-section -->

    </div>
    <!-- end of page-wrapper -->

    <?php include './partials/script.php' ?>
</body>

</html>