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
        $mainTitle = 'Portfolio Masonry';
        $Title = 'Home';
        $Title2 = 'Portfolio';
        ?>
        <?php include './partials/page-header.php' ?>
        <!-- end of hero slider -->

        <!-- start wpo-portfolio-section -->
        <section class="wpo-portfolio-section-s3 section-bg section-padding">
            <div class="container-fluid">
                <div class="wpo-section-title">
                    <span>Our Amazing Work</span>
                    <h2>Featured Wedding Story</h2>
                </div>
                <div class="sortable-gallery">
                    <div class="gallery-filters"></div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="portfolio-grids gallery-container clearfix">
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/images/portfolio/12.jpg" alt="">
                                        <div class="portfolio-content">
                                            <h4><a href="portfolio-single.php">Jack & Rose</a></h4>
                                            <span>Chaina - Sep 2019</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/images/portfolio/13.jpg" alt="">
                                        <div class="portfolio-content">
                                            <h4><a href="portfolio-single.php">Jenifer & Harry</a></h4>
                                            <span>Austria- Jan 2019</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/images/portfolio/14.jpg" alt="">
                                        <div class="portfolio-content">
                                            <h4><a href="portfolio-single.php">Miller & Aiyana</a></h4>
                                            <span>Japan - Oct 2020</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/images/portfolio/17.jpg" alt="">
                                        <div class="portfolio-content">
                                            <h4><a href="portfolio-single.php">James & Amelia</a></h4>
                                            <span>Canada - May 2022</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/images/portfolio/16.jpg" alt="">
                                        <div class="portfolio-content">
                                            <h4><a href="portfolio-single.php">Lucas & Mia</a></h4>
                                            <span>Singapore - May 2022</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/images/portfolio/15.jpg" alt="">
                                        <div class="portfolio-content">
                                            <h4><a href="portfolio-single.php">Jane & Peter</a></h4>
                                            <span>Singapore - 16 May 2022</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- end container -->
        </section>
        <!-- end wpo-portfolio-section -->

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