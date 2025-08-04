
    <div class="footer">
    <div class="container-fluid">
        <div class="row align-items-end">
            <div class="col-sm-12 col-md-4">
                <div class="ft_left">
                    <div class="ft_header">
                        <h4>We’d Love To Hear From You</h4>
                        <p>Fill out the form below, and we’ll get back to you at the earliest possible.</p>
                    </div>
                    <div class="ft_form">
                        <?php include 'includes/mainForm.php' ?>
                    </div>
                    <p>
                        © The Web Smiths 2025. All Rights Reserved.
                    </p>
                </div>
            </div>
            <div class="col-sm-12 col-md-8 col-lg-8">
                <div class="ft_right">
                    <div class="ft_menu">
                        <div class="row">
                            <div class="col-sm-12 col-md-5 col-lg-3">
                                <div class="ft_menu_lft">
                                    <h5>Contact Us</h5>
                                    <ul>
                                        <li>
                                            <a href="tel:+1-716-293-1469"><i class="fa-solid fa-phone-volume"></i>
                                                +1-716-293-1469</a>
                                        </li>
                                        <li>
                                            <a href="#"><i class="fa-regular fa-envelope-open"></i> Email Us Now!</a>
                                        </li>
                                        <li>
                                            <a href="javascript:;"><i class="fa-solid fa-location-crosshairs"></i>
                                                One World Trade Center, Suite 8500, New York,
                                                <br>
                                                New York, 10007, United States
                                            </a>
                                        </li>
                                        <li>
                                            <a class="support-btnn" href="javascript:;"><i class="fa-solid fa-headset"></i> Customer Support</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-2 col-lg-2">
                                <div class="ft_menu_rgt">
                                    <h5>Links</h5>
                                    <ul>
                                        <li><a href="index.php">Home</a></li>
                                        <li><a href="portfolio.php">Portfolio</a></li>
                                        <li><a href="contact-us.php">Contact us</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-7">
                                <div class="ft_menu_rgt footer_menu">
                                    <h5>Services</h5>
                                    <ul>
                                        <li><a href="logo-design-agency.php">Logo Design</a></li>
                                        <li><a href="website-design-services.php">Website Design</a></li>
                                        <li><a href="branding-services.php">Branding Design</a></li>
                                        <li><a href="search-engine-optimization-services.php">SEO</a></li>
                                        <li><a href="e-commerce-website-design.php">E-commerce</a></li>
                                        <li><a href="website-development-services.php">Website Development</a></li>
                                        <li><a href="ecommerce-website-development-services.php">eCommerce
                                                Solution</a></li>
                                        <li><a href="digital-marketing-services.php">Digital Marketing</a></li>
                                        <li><a href="web-application-development.php">Web Application</a></li>
                                        <li><a href="mobile-application-development.php">Mobile Application</a>
                                        </li>
                                        <li><a href="video-animation-services.php">Video Animation</a></li>
                                        <li><a href="website-maintenance-services.php">Web Maintenance</a></li>
                                        <li><a href="domain-hosting-services.php">Domain & Hosting</a></li>
                                        <li><a href="grant-writing-services.php">Grant Writing</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ft_logo">
                        <div class="row align-items-center">
                            <div class="col-sm-12 col-md-3">
                                <div class="ft__left">
                                    <a href="index.php">
                                        <img loading="lazy" src="assets/images/smith-logo.png" alt="Loading Image...">
                                    </a>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-8">
                                <div class="ft__right">
                                    <p>
                                        Catering to your business transition needs with a systematic and strategic
                                        plan
                                        that guarantees a significant return on investment.
                                    </p>
                                    <ul>
                                        <li><a href="terms-and-conditions.php">Terms & Conditions</a></li>
                                        <li>|</li>
                                        <li><a href="privacy-policy.php">Privacy Policy</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ft_pay">
                        <img loading="lazy" src="assets/images/payment-methods.webp" alt="Loading Images...">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="assets/js/jquery-3.6.2.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/slick.js"></script>
<script src="assets/js/slick.min.js"></script>
<script src="assets/js/fancybox.js"></script>
<script src="assets/js/custom.js"></script>

<?php include 'includes/modalFormOne.php' ?>
<?php include 'includes/modalFormTwo.php' ?>


<script>
    $(".close").click(function() {
        $(".modal-two").hide()
    })
    $(".support-btnn").click(function() {
        $(".modal-two").show()
    })
</script>
<script>
    var swiperEffect = new Swiper(".swiperEffect", {
        loop: true,
        effect: "cards",
        grabCursor: true,
    });
</script>
</body>
</html>