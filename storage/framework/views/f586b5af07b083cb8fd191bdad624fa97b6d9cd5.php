<?php
$routeName = request()->route()->getName();
?>
<!--=====================================-->
<!--=        Footer Area Start       	=-->
<!--=====================================-->
<footer class="footer-wrap footer-dashboard">
    <?php if($routeName === 'user.community' || $routeName === 'user.contact'): ?>
    <ul class="footer-top-image">
        <li data-sal="slide-up" data-sal-duration="500" data-sal-delay="400"><img src="<?php echo e(asset('assets/user/media/figure/man_5.png')); ?>"
                alt="Man"></li>
        <li data-sal="slide-up" data-sal-duration="500" data-sal-delay="500"><img src="<?php echo e(asset('assets/user/media/figure/man_6.png')); ?>"
                alt="Man"></li>
        <li data-sal="slide-up" data-sal-duration="500" data-sal-delay="300"><img src="<?php echo e(asset('assets/user/media/figure/man_4.png')); ?>"
                alt="Man"></li>
        <li data-sal="slide-up" data-sal-duration="500" data-sal-delay="600"><img src="<?php echo e(asset('assets/user/media/figure/man_7.png')); ?>"
                alt="Man"></li>
        <li data-sal="slide-up" data-sal-duration="500" data-sal-delay="200"><img src="<?php echo e(asset('assets/user/media/figure/man_3.png')); ?>"
                alt="Man"></li>
        <li data-sal="slide-up" data-sal-duration="500" data-sal-delay="700"><img src="<?php echo e(asset('assets/user/media/figure/man_8.png')); ?>"
                alt="Man"></li>
        <li data-sal="slide-up" data-sal-duration="500" data-sal-delay="100"><img src="<?php echo e(asset('assets/user/media/figure/man_2.png')); ?>"
                alt="Man"></li>
        <li data-sal="slide-up" data-sal-duration="500" data-sal-delay="800"><img src="<?php echo e(asset('assets/user/media/figure/man_9.png')); ?>"
                alt="Man"></li>
        <li data-sal="slide-up" data-sal-duration="500"><img src="<?php echo e(asset('assets/user/media/figure/man_1.png')); ?>" alt="Man"></li>
    </ul>
    <?php endif; ?>
    <div class="main-footer">
        <div class="container-fluid">
            <div class="row row-cols-lg-4 row-cols-sm-2 row-cols-1">
                <div class="col">
                    <div class="footer-box">
                        <div class="footer-logo"> 
                            <a href="index.html"><img src="<?php echo e(asset('assets/user/media/logo.jpg')); ?>" alt="Logo"></a>
                        </div>
                        <p style="color:#fff";>BrandingWall is a Hyper Local Marketing Promotion and Communication Platform through which Brands and Businesses can pin pointedly target specific local areas and audiences, and increase responses for their Brand Updates, Offers, and Marketing Messages day in and day out, and on specific occasions. Our standard and custom marketing strategies and plans come in handy to enhance your reach and results.</p>
                    </div>
                </div>
                <div class="col d-flex justify-content-lg-center">
                    <div class="footer-box">
                        <h3 class="footer-title">
                            Important Links
                        </h3>
                        <div class="footer-link">
                            <ul>
                                <li><a href="<?php echo e(route('user.home')); ?>">Home</a></li>
                                <li><a href="<?php echo e(route('user.about')); ?>">About us</a></li>
                                <li><a href="<?php echo e(URL::to('emart_flash_sale')); ?>">Emart Flash Sale</a></li>
                                <li><a href="<?php echo e(route('user.contact')); ?>">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col d-flex justify-content-lg-center">
                    <div class="footer-box">
                        <h3 class="footer-title">
                            Community
                        </h3>
                        <div class="footer-link">
                            <ul>
                                <li><a href="<?php echo e(route('user.news-feed')); ?>">NewsFeed</a></li>
                                <li><a href="<?php echo e(route('user.dashboard.profile')); ?>">Profile</a></li>
                                <li><a href="javascript:">Friends</a></li>
                                <li><a href="javascript:">Groups</a></li>
                                <!-- <li><a href="javascript:">Forums</a></li> -->
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col d-flex justify-content-lg-center">
                    <div class="footer-box">
                        <h3 class="footer-title">
                            Follow Us on
                        </h3>
                        <div class="footer-link">
                            <ul>
                                <li><a href="https://www.facebook.com/">Facebook</a></li>
                                <li><a href="https://www.instagram.com/">Instagram</a></li>
                                <li><a href="https://www.youtube.com/">Youtube</a></li>
                                <li><a href="https://www.skype.com/">Skype</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="footer-copyright">Copy © <span class="font-weight-bold">BrandingWall</span> 2025. All Rights Reserved</div>
    </div>
</footer>
<?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/user/layouts/footer.blade.php ENDPATH**/ ?>