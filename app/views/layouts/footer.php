<footer class="app-footer">
    <!-- Main Footer Content -->
    <div class="footer-main-content py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-5 mb-lg-0">
                    <h6 class="footer-title mb-3">THÔNG TIN LIÊN HỆ</h6>
                    <div class="footer-contact">
                        <p class="footer-company-name mb-3">Dịch vụ Agenbee</p>
                        
                        <p class="footer-text mb-2">
                            <i class="bi bi-geo-alt"></i>
                            194 TX21, Phường Thạnh Xuân, Quận 12, TP.HCM
                        </p>
                        
                        <p class="footer-text mb-2">
                            <i class="bi bi-envelope"></i>
                            <a href="mailto:<?php echo _HOST_MAIL; ?>"><?php echo _HOST_MAIL; ?></a>
                        </p>
                        
                        <p class="footer-text mb-3">
                            <i class="bi bi-telephone"></i>
                            <a href="tel:<?php echo _PHONE; ?>"><?php echo _PHONE; ?></a>
                        </p>

                        <p class="footer-text mb-3">
                            <i class="bi bi-person-lines-fill"></i>
                            <a href="<?php echo _HOST_URL; ?>/contact">Liên hệ</a>
                        </p>

                        <p class="footer-text footer-hours">
                            <i class="bi bi-clock"></i>
                            Giờ làm việc: 8:00 - 17:00 các ngày trong tuần
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-5 mb-lg-0">
                    <h6 class="footer-title mb-3">Dịch vụ</h6>
                    <ul class="list-unstyled footer-links">
                        <li><a href="<?php echo _HOST_URL; ?>/package/detail?id=45">Starter</a></li>
                        <li><a href="<?php echo _HOST_URL; ?>/package/detail?id=46">Bussiness</a></li>
                        <li><a href="<?php echo _HOST_URL; ?>/package/detail?id=47">Brand Pro</a></li>
                        <li><a href="<?php echo _HOST_URL; ?>/package/detail?id=48">Re-Start</a></li>
                        <li><a href="<?php echo _HOST_URL; ?>/package">AddOns</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h6 class="footer-title mb-3">FANPAGE</h6>
                    <div class="footer-facebook-widget">
                        <div class="fb-iframe-wrapper">
                            <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fprofile.php%3Fid%3D61575480643824%26locale%3Dvi_VN&tabs=timeline%2C%20events&width=340&height=400&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId" width="100%" height="400" style="border:none;overflow:hidden;display:block;" scrolling="no" frameborder="0" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright -->
    <div class="footer-bottom py-3">
        <div class="container">
            <p class="mb-0 text-center footer-copyright">Copyright © 2026 Agenbee. All rights reserved.</p>
        </div>
    </div>
</footer>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="<?php echo _HOST_URL_PUBLIC; ?>/js/script.js?v=<?php echo filemtime(ROOT_PATH . '/public/js/script.js'); ?>"></script>
</body>

</html>