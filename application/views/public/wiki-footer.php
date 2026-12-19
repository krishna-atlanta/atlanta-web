 <footer class="footer-area footer-bg">
            <div class="container">
                <div class="footer-top pt-50 pb-10">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="footer-widget">
                                <div class="footer-logo">
                                    <a href="<?=base_url()?>">
										<img src="<?=base_url('assets/img/logo-white.svg')?>" style="width: 90%;"  alt="Atlanta Systems logo">
                                    </a>
                                </div>
								<div class="social-link">
									<h4>Follow Us</h4>
									<ul>
										<li><a href="https://www.linkedin.com/company/atlanta-systems-pvt-ltd/?originalSubdomain=in" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a></li>
										
										<li><a href="https://www.facebook.com/atlantasys/?ref=page_internal" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a></li>
										
										<li><a href="https://www.youtube.com/@atlantasystems" target="_blank" rel="noopener"><i class="fab fa-youtube"></i></a></li>
										
										<li><a href="https://www.instagram.com/atlanta_gps" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a></li>
									</ul>
								</div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="footer-widget pl-2">
                                <h3>Important Links</h3>
                                <ul class="footer-list">
                                    <li>
										<?=anchor("privacy-policy","<i class='far fa-chevron-right'></i> Privacy & Policy")?>
                                    </li>
                                    <li>
                                        <?=anchor("terms-and-condition","<i class='far fa-chevron-right'></i> Terms & Conditions")?>
                                    </li>
                                    <li>
                                        <?=anchor("warranty-and-repairs","<i class='far fa-chevron-right'></i> Warranty & Repairs")?>
                                    </li>
                                    <li>
                                        <?=anchor("contact","<i class='far fa-chevron-right'></i> Reach Us")?>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="footer-widget pl-5">
                                <h3>Contact Us</h3>
                                <ul class="footer-list">
                                    <li>
                                        <a href="mailto:enquiry@atlantasys.com"><i class='far fa-envelope'></i> enquiry@atlantasys.com</a>
                                    </li>
                                    <li>
                                        <a href="tel:01149039700"><i class='far fa-phone-office'></i> +91 11 49039700 (100 Lines)</a>
                                    </li>
                                    <li>
                                        <a href="tel:+919990333888"><i class='far fa-phone-alt'></i>Enquiry: +91 9990333888</a>
                                    </li>
                                    <li>
                                        <a href="tel:01149039798"><i class='far fa-phone-office'></i>Support: +91 11 49039798/799</a>
                                    </li>
                                    <li>
                                        <a href="https://maps.app.goo.gl/mPcLDXyJwTtpMXn49" target="_blank"><i class='far fa-map-marker-alt'></i> M-135, 2nd Floor, Outer Circle, Connaught Place, New Delhi - 110001, India</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="footer-widget pl-5">
                                <h3>SIGN UP FOR OUR NEWSLETTER <i class='far fa-arrow-right'></i></h3>
								<a class="newsletter-a"></a>
								
								<div class="newsletter-area">
									<div class="row">
                                        <?=form_open("home/newsletter",["class"=>""])?>
                                            <div class="col-md-12">
                                                <input type="email" class="form-control" placeholder="Enter Your Email" name="email">
                                            </div>
                                            <br>
                                            <div class="col-md-12">
                                                <div class="g-recaptcha" id="recaptcha_form3"></div>
                                            </div>
                                            <br>
                                            <div class="col-md-12">
                                                <button class="btn btn-info" type="submit" id="subscribe_btn">SUBSCRIBE NOW</button>
                                            </div>
                                        <?=form_close()?>
                                    </div>
								</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="copy-right-area">
                    <div class="copy-right-text">
                        <p>
                            Copyright ©
                            <script>
                                document.write(new Date().getFullYear());
                            </script>
                            Atlanta Systems Pvt. Ltd. All Rights Reserved
                        </p>
                    </div>
                </div>
            </div>
        </footer>

        <script src="https://www.google.com/recaptcha/api.js" async defer></script>

<script>
var captchaWidgets = {};

function onloadCallback() {

    // Contact form 1
    if (document.getElementById('recaptcha_form1')) {
        captchaWidgets.form1 = grecaptcha.render('recaptcha_form1', {
            sitekey: '6LcmqdgrAAAAAGlNj0UTxEbdUr6PONu_iiPFrXLw'
        });
    }

    // Contact form 2
    if (document.getElementById('recaptcha_form2')) {
        captchaWidgets.form2 = grecaptcha.render('recaptcha_form2', {
            sitekey: '6LcmqdgrAAAAAGlNj0UTxEbdUr6PONu_iiPFrXLw'
        });
    }

    // Newsletter form
    if (document.getElementById('recaptcha_form3')) {
        captchaWidgets.form3 = grecaptcha.render('recaptcha_form3', {
            sitekey: '6LcmqdgrAAAAAGlNj0UTxEbdUr6PONu_iiPFrXLw'
        });
    }

    // Catalogue
    if (document.getElementById('recaptcha_form4')) {
        captchaWidgets.form4 = grecaptcha.render('recaptcha_form4', {
            sitekey: '6LcmqdgrAAAAAGlNj0UTxEbdUr6PONu_iiPFrXLw'
        });
    }

    // Partner with us form
    if (document.getElementById('recaptcha_form5')) {
        captchaWidgets.form5 = grecaptcha.render('recaptcha_form5', {
            sitekey: '6LcmqdgrAAAAAGlNj0UTxEbdUr6PONu_iiPFrXLw'
        });
    }

    // Career form
    if (document.getElementById('recaptcha_form6')) {
        captchaWidgets.form6 = grecaptcha.render('recaptcha_form6', {
            sitekey: '6LcmqdgrAAAAAGlNj0UTxEbdUr6PONu_iiPFrXLw'
        });
    }
}
</script>


<!--side contact code-->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const form = document.querySelector("#contact_form form");
    const submitBtn = document.getElementById("submitBtn");

    function clearErrors() {
        document.querySelectorAll(".error-text").forEach(el => el.remove());
    }

    function showError(input, message) {
        const error = document.createElement("div");
        error.className = "error-text";
        error.innerText = message;
        input.parentElement.appendChild(error);
    }

    function validEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function validPhone(phone) {
        return /^[0-9]{10}$/.test(phone); // 10 digit only
    }

    form.addEventListener("submit", function (e) {

        clearErrors();
        let valid = true;

        const name    = form.querySelector('[name="name"]');
        const phone   = form.querySelector('[name="contact"]');
        const email   = form.querySelector('[name="email"]');
        const message = form.querySelector('[name="message"]');
        const captchaBox = document.getElementById("recaptcha_form1");

        if (name.value.trim().length < 2) {
            showError(name, "Full Name must be at least 2 characters");
            valid = false;
        }

        if (!validPhone(phone.value.trim())) {
            showError(phone, "Enter valid 10 digit mobile number");
            valid = false;
        }

        if (!validEmail(email.value.trim())) {
            showError(email, "Enter valid email address");
            valid = false;
        }

        if (message.value.trim().length < 5) {
            showError(message, "Message must be at least 5 characters");
            valid = false;
        }

        // CAPTCHA ERROR BELOW CAPTCHA
        if (grecaptcha.getResponse(captchaWidgets.form1) === "") {
            const error = document.createElement("div");
            error.className = "error-text";
            error.innerText = "Please verify captcha";
            captchaBox.appendChild(error);
            valid = false;
        }
        if (!valid) {
            e.preventDefault(); // ❌ controller will NOT hit
            return false;
        }

        // ✅ valid → allow submit + loader
        submitBtn.classList.add("btn-loading");
        submitBtn.innerHTML = '<span class="btn-spinner"></span> Submitting...';
    });
});
</script>

<!---newsletter script-->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const subscribeForm = document.querySelector("#subscribe_form form");
    if (!subscribeForm) return;

    const submitBtn = document.getElementById("subscribe_btn");

    function clearErrors() {
        subscribeForm.querySelectorAll(".form-error").forEach(el => el.remove());
    }

    function showError(input, message) {
        const error = document.createElement("div");
        error.className = "form-error";
        error.innerText = message;
        input.parentElement.appendChild(error);
    }

    function validEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    subscribeForm.addEventListener("submit", function (e) {

        clearErrors();
        let valid = true;

        const email = subscribeForm.querySelector('[name="email"]');
        const captchaBox = document.getElementById("recaptcha_form3");

        // Email validation
        if (!email.value.trim()) {
            showError(email, "Email is required");
            valid = false;
        } else if (!validEmail(email.value.trim())) {
            showError(email, "Please enter a valid email address");
            valid = false;
        }

        // Captcha validation
        if (typeof grecaptcha !== "undefined") {
            if (grecaptcha.getResponse(captchaWidgets.form3) === "") {
                const captchaError = document.createElement("div");
                captchaError.className = "form-error";
                captchaError.innerText = "Please verify captcha";
                captchaBox.appendChild(captchaError);
                valid = false;
            }
        }

        if (!valid) {
            e.preventDefault(); // ❌ page refresh block
            return false;
        }

        // ✅ Valid → loader
        submitBtn.innerHTML = "Submitting...";
        submitBtn.disabled = true;
    });
});
</script>


<div class="modal fade" id="responseModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Message</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="modalMessage"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
          OK
        </button>
      </div>
    </div>
  </div>
</div>



        <script src="<?=base_url('assets/js/jquery.min.js')?>"></script>

        <script src="<?=base_url('assets/js/bootstrap.bundle.min.js')?>"></script>

        <script src="<?=base_url('assets/js/owl.carousel.min.js')?>"></script>

        <script src="<?=base_url('assets/js/owl.carousel.min.js')?>"></script>

        <script src="<?=base_url('assets/js/jquery.nice-select.min.js')?>"></script>

        <script src="<?=base_url('assets/js/wow.min.js')?>"></script>

        <script src="<?=base_url('assets/js/meanmenu.js')?>"></script>

        <script src="<?=base_url('assets/js/jquery.ajaxchimp.min.js')?>"></script>

        <script src="<?=base_url('assets/js/form-validator.min.js')?>"></script>

        <script src="<?=base_url('assets/js/contact-form-script.js')?>"></script>

        <script src="<?=base_url('assets/js/custom.js')?>"></script>


<!----ajax search--->
<script>
$(document).ready(function(){

    // 🔥 STOP form submit on Enter while typing
    

    // 🔍 Live AJAX search
    $('#searchBox').on('keyup', function(){
        let q = $(this).val();

        if(q.length < 2){
            $('#liveResults').hide();
            return;
        }

        $.ajax({
            url: "<?= base_url('search/ajax_search') ?>",
            type: "GET",
            data: { q:q },
            success:function(res){
                $('#liveResults').html(res).show();
            }
        });
    });

    // ✅ Click suggestion → submit form
    $(document).on('click','.search-item',function(){
        $('#searchBox').val($(this).text());
        $('#searchForm').submit(); // ✔ normal submit
    });

});
</script>

<!--mobile menu-->
<script>
function openDrawer() {
    document.getElementById("mobileDrawer").classList.add("active");
    document.getElementById("drawerOverlay").classList.add("active");
}

function closeDrawer() {
    document.getElementById("mobileDrawer").classList.remove("active");
    document.getElementById("drawerOverlay").classList.remove("active");
}
</script>



    </body>
</html>
