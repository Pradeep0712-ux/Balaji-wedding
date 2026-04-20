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

        <!-- start wpo-story-section -->
        <section class="wpo-story-section-s6 section-padding pb-0" id="story">
            <div class="container">
                <div class="wpo-section-title">
                    <span>Our Story</span>
                    <h2>How It Happened</h2>
                </div>
                <div class="wpo-story-wrap">
                    <div class="row">
                        <div class="col col-lg-4 col-md-6 col-12">
                            <div class="wpo-story-item wow fadeInUp" data-wow-duration="1000ms">
                                <div class="wpo-story-img">
                                    <div class="wpo-story-img-inner">
                                        <img src="assets/images/story/4.png" alt="">
                                    </div>
                                    <div class="flower-shape">
                                        <img src="assets/images/story/story-shape.png" alt="">
                                    </div>
                                </div>
                                <div class="wpo-story-content">
                                    <span>15 June, 2014</span>
                                    <h2>How we meet</h2>
                                    <p>Consectetur adipiscing elit. Fringilla at risus orci, tempus facilisi sed. Enim
                                        tortor, faucibus netus orci donec volutpat adipiscing.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col col-lg-4 col-md-6 col-12">
                            <div class="wpo-story-item wow fadeInUp" data-wow-duration="1200ms">
                                <div class="wpo-story-img">
                                    <div class="wpo-story-img-inner">
                                        <img src="assets/images/story/5.png" alt="">
                                    </div>
                                    <div class="flower-shape">
                                        <img src="assets/images/story/story-shape.png" alt="">
                                    </div>
                                </div>
                                <div class="wpo-story-content">
                                    <span>02 Nov, 2020</span>
                                    <h2>He proposed, I said yes</h2>
                                    <p>Consectetur adipiscing elit. Fringilla at risus orci, tempus facilisi sed. Enim
                                        tortor, faucibus netus orci donec volutpat adipiscing.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col col-lg-4 col-md-6 col-12">
                            <div class="wpo-story-item wow fadeInUp" data-wow-duration="1400ms">
                                <div class="wpo-story-img">
                                    <div class="wpo-story-img-inner">
                                        <img src="assets/images/story/6.png" alt="">
                                    </div>
                                    <div class="flower-shape">
                                        <img src="assets/images/story/story-shape.png" alt="">
                                    </div>
                                </div>
                                <div class="wpo-story-content">
                                    <span> 15 Apr, 2025</span>
                                    <h2>Our Engagement Day</h2>
                                    <p>Consectetur adipiscing elit. Fringilla at risus orci, tempus facilisi sed. Enim
                                        tortor, faucibus netus orci donec volutpat adipiscing.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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