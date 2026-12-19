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

<!-- Cookie Consent Start-->
<div id="cookie-banner" class="cookie-banner">
  <div class="cookie-inner">
    <div class="cookie-text">
      We use cookies to improve your browsing experience, analyze site traffic, and personalize content. By continuing to use our site, you consent to our use of cookies. To learn more, please review our <?=anchor('cookie-policy',"Cookie Policy")?>.
    </div>
    <div class="cookie-actions">
      <button id="cc-customize" class="cookie-btn customize">Customize</button>
      <button id="cc-necessary" class="cookie-btn reject">Necessary Only</button>
      <button id="cc-accept" class="cookie-btn accept">Accept All</button>
    </div>
  </div>
</div>

        <div id="cookie-modal" class="cookie-modal">
  <div class="cookie-modal-content">
    <div class="cookie-modal-header">Manage Cookie Preferences</div>
    
    <div class="cookie-option">
      <div class="text">
        <span>Essential</span>
        <p>These cookies enable core functionality such as security, verification of identity and network management. These cookies can’t be disabled.</p>
      </div>
      <label class="switch">
        <input type="checkbox" disabled checked>
        <span class="slider"></span>
      </label>
    </div>
    
    <div class="cookie-option">
      <div class="text">
        <span>Analytics</span>
        <p>These cookies help us to understand how visitors interact with our website, discover errors and provide a better overall analytics.</p>
      </div>
      <label class="switch">
        <input type="checkbox" id="cc-analytics">
        <span class="slider"></span>
      </label>
    </div>
    
    <div class="cookie-option">
      <div class="text">
        <span>Marketing</span>
        <p>These cookies are used to track advertising effectiveness to provide a more relevant service and deliver better ads to suit your interests.</p>
      </div>
      <label class="switch">
        <input type="checkbox" id="cc-marketing">
        <span class="slider"></span>
      </label>
    </div>
    
    <div class="cookie-option">
      <div class="text">
        <span>Functional</span>
        <p>These cookies allow enhanced functionality and personalization, such as remembering your preferences or enabling chat support.</p>
      </div>
      <label class="switch">
        <input type="checkbox" id="cc-functional">
        <span class="slider"></span>
      </label>
    </div>

    <div class="cookie-actions">
      <button class="cookie-btn accept" id="cc-accept-all">Accept All</button>
      <button class="cookie-btn save" id="cc-save">Save Preferences</button>
    </div>
  </div>
</div>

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

    // Support form
    if (document.getElementById('recaptcha_form_support')) {
        captchaWidgets.form_support = grecaptcha.render('recaptcha_form_support', {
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



<script>
const BASE_URL = "<?= base_url() ?>"; 

document.addEventListener("DOMContentLoaded", function () {
    const banner = document.getElementById("cookie-banner");
    const modal  = document.getElementById("cookie-modal");

    const btnNecessary = document.getElementById("cc-necessary");
    const btnAccept    = document.getElementById("cc-accept");
    const btnCustomize = document.getElementById("cc-customize");
    const btnAcceptAll = document.getElementById("cc-accept-all");
    const btnSave      = document.getElementById("cc-save");

    const chkAnalytics = document.getElementById("cc-analytics");
    const chkMarketing = document.getElementById("cc-marketing");
    const chkFunctional= document.getElementById("cc-functional");

    // Show banner if no consent saved
    if (!localStorage.getItem("cookieConsent")) {
        banner.style.display = "block";
        modal.style.display = "none";
    } else {
        banner.style.display = "none";
        modal.style.display = "none";
    }

    btnNecessary.addEventListener("click", () => {
        saveConsent({analytics: 0, marketing: 0, functional: 0});
    });

    btnAccept.addEventListener("click", () => {
        saveConsent({analytics: 1, marketing: 1, functional: 1});
    });

    btnCustomize.addEventListener("click", () => {
        modal.style.display = "flex";
    });

    modal.addEventListener("click", (e) => {
        if (e.target === modal) modal.style.display = "none";
    });

    btnAcceptAll.addEventListener("click", () => {
        saveConsent({analytics: 1, marketing: 1, functional: 1});
    });

    btnSave.addEventListener("click", () => {
        saveConsent({
            analytics: chkAnalytics.checked ? 1 : 0,
            marketing: chkMarketing.checked ? 1 : 0,
            functional: chkFunctional.checked ? 1 : 0
        });
    });

    // ✅ Save consent with permissions + geolocation
    async function saveConsent(preferences) {
    let permissions = {};
    let locationData = { latitude: null, longitude: null, address: null };

    // --- Handle Geolocation ---
    try {
        let geoPerm = await navigator.permissions.query({ name: "geolocation" });
        permissions['geolocation'] = geoPerm.state;

        if (geoPerm.state === "granted" || geoPerm.state === "prompt") {
            // Request location actively
            await new Promise((resolve, reject) => {
                navigator.geolocation.getCurrentPosition(async pos => {
                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;
                    locationData.latitude = lat;
                    locationData.longitude = lng;

                    try {
                        // Reverse geocode to get address
                        const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`;
                        const res = await fetch(url, {
                            headers: { "User-Agent": "CookieConsent/1.0 (contact@yourdomain.com)" }
                        });
                        const data = await res.json();
                        locationData.address = data.display_name || null;
                    } catch (e) {
                        console.error("Reverse geocode failed", e);
                    }
                    resolve();
                }, err => {
                    console.warn("Geolocation denied or failed", err);
                    resolve(); // continue even if user denies
                }, { enableHighAccuracy: true });
            });
        }
    } catch (e) {
        permissions['geolocation'] = "not supported";
    }

    // --- Handle Notifications ---
    try {
        let notifPerm = await navigator.permissions.query({ name: "notifications" });
        permissions['notifications'] = notifPerm.state;
    } catch (e) {
        permissions['notifications'] = "not supported";
    }

    // --- Send to backend ---
    await fetch(BASE_URL + "cookieconsent/save", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({
            consentId: Date.now(),
            url: window.location.href,
            referrer: document.referrer,
            necessary: 1,
            analytics: preferences.analytics,
            marketing: preferences.marketing,
            functional: preferences.functional,
            permissions: permissions,
            location: locationData
        })
    });

    localStorage.setItem("cookieConsent", "true");
    document.getElementById("cookie-banner").style.display = "none";
    document.getElementById("cookie-modal").style.display = "none";
    console.log("Consent saved with permissions + location");
}

});
</script>





<script>
(function () {
    let startTime = Date.now();

    // Generate anonymous visitor ID
    let visitorId = localStorage.getItem("visitor_id");
    if (!visitorId) {
        visitorId = crypto.randomUUID();
        localStorage.setItem("visitor_id", visitorId);
    }

    function sendAnalytics(action = "page_view") {
        let duration = Math.round((Date.now() - startTime) / 1000);

        let formData = new FormData();
        formData.append("visitor_id", visitorId);
        formData.append("page_url", window.location.href);
        formData.append("duration", duration);
        formData.append("action", action);

        if (navigator.sendBeacon) {
            navigator.sendBeacon("<?= site_url('analytics/track'); ?>", formData);
        } else {
            fetch("<?= site_url('analytics/track'); ?>", {
                method: "POST",
                body: formData,
                keepalive: true
            });
        }
    }

    sendAnalytics("page_view");

    window.addEventListener("beforeunload", function () {
        sendAnalytics("page_exit");
    });
})();
</script>



<script>
function setCookie(cname, cvalue, exdays) {
    const d = new Date();
    d.setTime(d.getTime() + (exdays*24*60*60*1000));
    let expires = "expires="+ d.toUTCString();
    document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
}

function deleteCookie(cname) {
    const d = new Date();
    d.setTime(d.getTime() + (24*60*60*1000));
    let expires = "expires="+ d.toUTCString();
    document.cookie = cname + "=;" + expires + ";path=/";
}

function getCookie(cname) {
    let name = cname + "=";
    let decodedCookie = decodeURIComponent(document.cookie);
    let ca = decodedCookie.split(';');
    for(let i = 0; i <ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) == ' ') {
            c = c.substring(1);
        }
        if (c.indexOf(name) == 0) {
            return c.substring(name.length, c.length);
        }
    }
    return "";
}

function acceptCookieConsent(){
    deleteCookie('user_cookie_consent');
    setCookie('user_cookie_consent', 1, 60);
    document.getElementById("cookieNotice").style.display = "none";
	
	$.ajax({
        url: '<?php echo base_url(); ?>home/set_cookie',
        method: 'post',
        data: {},
        success: function(response) {
        }
    });
	
}
	
	let cookie_consent = getCookie("user_cookie_consent");
if(cookie_consent != ""){
    document.getElementById("cookieNotice").style.display = "none";
}else{
    document.getElementById("cookieNotice").style.display = "block";
}
</script>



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

		<script type="text/javascript">
$(document).ready(function(){ 

	var _scroll = true, _timer = false, _floatbox = $("#contact_form"), _floatbox_opener = $(".contact-opener") ;
	_floatbox.css("right", "-300px"); //initial contact form position
	
	//Contact form Opener button
	_floatbox_opener.click(function(){
		if (_floatbox.hasClass('visiable')){
            _floatbox.animate({"right":"-300px"}, {duration: 300}).removeClass('visiable');
        }else{
           _floatbox.animate({"right":"0px"},  {duration: 300}).addClass('visiable');
        }
	});
	
	//Effect on Scroll
	$(window).scroll(function(){
		if(_scroll){
			_floatbox.animate({"top": "100px"},{duration: 300});
			_scroll = false;
		}
		if(_timer !== false){ clearTimeout(_timer); }           
			_timer = setTimeout(function(){_scroll = true; 
			_floatbox.animate({"top": "100px"},{easing: "linear"}, {duration: 500});}, 400); 
	});
	
	
	//Ajax form submit
    $("#submit_btn").click(function() { 
        var proceed = true;
        //simple validation at client's end
        //loop through each field and we simply change border color to red for invalid fields       
        $("#contact_form input[required=true], #contact_form textarea[required=true]").each(function(){
            $(this).css('border-color',''); 
            if(!$.trim($(this).val())){ //if this field is empty 
                $(this).css('border-color','red'); //change border color to red   
                proceed = false; //set do not proceed flag
            }
            //check invalid email
            var email_reg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/; 
            if($(this).attr("type")=="email" && !email_reg.test($.trim($(this).val()))){
                $(this).css('border-color','red'); //change border color to red   
                proceed = false; //set do not proceed flag              
            }   
        });
       
        if(proceed) //everything looks good! proceed...
        {
            //get input field values data to be sent to server
            post_data = {
                'user_name'     : $('input[name=name]').val(), 
                'user_email'    : $('input[name=email]').val(), 
                'country_code'  : $('input[name=phone1]').val(), 
                'phone_number'  : $('input[name=phone2]').val(), 
                'subject'       : $('select[name=subject]').val(), 
                'msg'           : $('textarea[name=message]').val()
            };
            
            //Ajax post data to server
            $.post('contact_me.php', post_data, function(response){  
                if(response.type == 'error'){ //load json data from server and output message     
                    output = '<div class="error">'+response.text+'</div>';
                }else{
                    output = '<div class="success">'+response.text+'</div>';
                    //reset values in all input fields
                    $("#contact_form  input[required=true], #contact_form textarea[required=true]").val(''); 
                }
                $("#contact_form #contact_results").hide().html(output).slideDown();
            }, 'json');
        }
    });
    
    //reset previously set border colors and hide all message on .keyup()
    $("#contact_form  input[required=true], #contact_form textarea[required=true]").keyup(function() { 
        $(this).css('border-color',''); 
        $("#result").slideUp();
    });
	
});
</script>
		
		<script>
			function asd() {
	"use strict";
	var i=1;

	if(i==1){
	function count($this){
	var current = parseInt($this.html(), 10);
	current = current + 1; /* Where 50 is increment */	
	$this.html(++current);
		if(current > $this.data('count')){
			$this.html($this.data('count'));
		} else {    
			setTimeout(function(){count($this)}, 200);
		}
	}        	
	$(".stat-count").each(function() {
	  $(this).data('count', parseInt($(this).html(), 10));
	  $(this).html('0');
	  count($(this));
	});}
  };

$(document).ready(function(){
	var tester = document.getElementById('counter');
	
	var p;
	var n = 0;

	window.onscroll = function() {
		p = checkVisible(tester);

		if(p == true && n == 0){

			asd();
			n = 1;
		}
	};
});

function checkVisible(elm) {
     if (!elm) return;
  var rect = elm.getBoundingClientRect();
  var viewHeight = Math.max(document.documentElement.clientHeight, window.innerHeight);
  return !(rect.bottom < 0 || rect.top - viewHeight >= 0);
};


		</script>

<script>
(function () {
    'use strict';

    /* ==============================
       HARD GUARDS – EXIT IF NOT NEEDED
    =============================== */
    var tabsContainer = document.querySelector('.tabs__toggle-group');
    var tabs = document.querySelectorAll('.tabs__toggle');
    var btnScrollLeft = document.querySelector('.js-action--scroll-left');
    var btnScrollRight = document.querySelector('.js-action--scroll-right');

    // ❌ Tabs not present → stop script
    if (!tabsContainer || !tabs.length) {
        return;
    }

    /* ==============================
       VARIABLES
    =============================== */
    var selectedTabIndex = 0;
    var scrollIndex = 0;
    var scrollLeft = 0;
    var scrollWidth = tabs[0].clientWidth + 5;

    var tabsContainerWidth = tabsContainer.clientWidth;
    var tabsScrollableWidth = tabsContainer.scrollWidth;

    var $tabs = $(".tabs__toggle");
    var $tabContents = $(".tabs__tab");
    var $activeTab = $(".tabs__toggle--active");

    /* ==============================
       INITIAL STATE
    =============================== */
    $tabContents.hide();

    if ($activeTab.length) {
        $tabContents.eq($tabs.index($activeTab)).show();
    } else {
        $tabs.first().addClass('tabs__toggle--active');
        $tabContents.first().show();
    }

    /* ==============================
       TAB CLICK HANDLER
    =============================== */
    $tabs.on("click", function () {

        var $tab = $(this);
        var tabIndex = $tabs.index($tab);
        var tab = $tab[0];

        if (!tab) return;

        selectedTabIndex = tabIndex;

        $tabs.removeClass("tabs__toggle--active");
        $tab.addClass("tabs__toggle--active");

        $tabContents.hide().eq(tabIndex).show();

        var tabWidth = tab.clientWidth;
        var tabLeft = tab.offsetLeft;
        var tabRight = tabLeft + tabWidth;

        if (tabLeft < tabsContainer.scrollLeft) {
            smoothScroll(tabsContainer, {
                to: tabLeft,
                callback: checkScrollButtonState
            });
        }

        if (tabRight > (tabsContainer.scrollLeft + tabsContainerWidth)) {
            smoothScroll(tabsContainer, {
                to: (tabRight - tabsContainerWidth),
                callback: checkScrollButtonState
            });
        }
    });

    /* ==============================
       SCROLL BUTTON STATE
    =============================== */
    function checkScrollButtonState() {

        if (!btnScrollLeft || !btnScrollRight) return;

        if (tabsContainer.scrollLeft <= 0) {
            btnScrollLeft.setAttribute("disabled", true);
        } else {
            btnScrollLeft.removeAttribute("disabled");
        }

        if (tabsContainer.scrollLeft + tabsContainer.clientWidth >= tabsContainer.scrollWidth) {
            btnScrollRight.setAttribute("disabled", true);
        } else {
            btnScrollRight.removeAttribute("disabled");
        }
    }

    /* ==============================
       SCROLL LEFT BUTTON
    =============================== */
    if (btnScrollLeft) {
        btnScrollLeft.addEventListener('click', function () {

            if (scrollIndex <= 0 || !tabs[scrollIndex - 1]) return;

            scrollIndex--;
            scrollLeft -= tabs[scrollIndex].clientWidth + 7;

            smoothScroll(tabsContainer, {
                to: scrollLeft,
                callback: checkScrollButtonState
            });
        });
    }

    /* ==============================
       SCROLL RIGHT BUTTON
    =============================== */
    if (btnScrollRight) {
        btnScrollRight.addEventListener('click', function () {

            if (!tabs[scrollIndex]) return;

            scrollLeft += tabs[scrollIndex].clientWidth + 7;
            scrollIndex++;

            smoothScroll(tabsContainer, {
                to: scrollLeft,
                callback: checkScrollButtonState
            });
        });
    }

    checkScrollButtonState();

    /* ==============================
       SMOOTH SCROLL FUNCTION
    =============================== */
    function smoothScroll(element, options) {

        if (!element) return;

        var requestAnimFrame =
            window.requestAnimationFrame ||
            window.webkitRequestAnimationFrame ||
            window.mozRequestAnimationFrame ||
            function (callback) { window.setTimeout(callback, 1000 / 60); };

        var defaults = {
            to: 0,
            duration: 250,
            axis: "horizontal",
            easing: "easeInOutQuad"
        };

        var settings = Object.assign({}, defaults, options);
        var direction = settings.axis === "horizontal" ? "scrollLeft" : "scrollTop";

        var start = element[direction];
        var change = settings.to - start;
        var startTime = Date.now();

        function animate() {
            var currentTime = Date.now() - startTime;
            var val = Easing[settings.easing](currentTime, start, change, settings.duration);
            element[direction] = val;

            if (currentTime < settings.duration) {
                requestAnimFrame(animate);
            } else {
                element[direction] = settings.to;
                if (settings.callback) settings.callback();
            }
        }

        animate();
    }

    /* ==============================
       EASING FUNCTIONS
    =============================== */
    var Easing = {
        linear: function (t, b, c, d) {
            return c * t / d + b;
        },
        easeInOutQuad: function (t, b, c, d) {
            t /= d / 2;
            if (t < 1) return c / 2 * t * t + b;
            t--;
            return -c / 2 * (t * (t - 2) - 1) + b;
        }
    };

})();
</script>

<script>
	$(document).ready(function(){
		$('#carouselExampleCaptions').carousel({
		  interval: 3000,
		  cycle: true
		}); 
	});
</script>

<script>
	$(document).ready(function(){
    tippy('.tippy', {
      theme: 'light',
      size: 'big',
      arrow: true
    })
});
</script>
<script>
	document.addEventListener('DOMContentLoaded', () => {
    const radios = document.querySelectorAll('input[name="options"]');
    const contents = document.querySelectorAll('.contents');

    radios.forEach(radio => {
        radio.addEventListener('change', () => {
            contents.forEach(content => content.style.display = 'none');
            const contentId = 'contents' + radio.value;
            document.getElementById(contentId).style.display = 'block';
        });
    });
});
</script>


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
