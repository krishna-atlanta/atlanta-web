<!DOCTYPE html>
<html lang="zxx">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Wiki</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
		<style>
            @import url('https://fonts.googleapis.com/css?family=Lato');
            @import url('https://fonts.googleapis.com/css?family=Oswald');
            @import url(https://pro.fontawesome.com/releases/v5.10.0/css/all.css);
body {
  margin: 0;
  font-family: 'Lato', sans-serif;
}

.logo{
    width: 200px;
}

.h3{
    font-size: 20px;
    margin-top: 10px;
    margin-bottom: 15px;
}

/* Layout */
.login-wrapper {
  display: flex;
  height: 100vh;
}

/* LEFT PANEL */
.left-panel {
  width: 50%;
  background: linear-gradient(135deg, #3a3ad8, #1e1e7a);
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
}

.overlay {
  max-width: 400px;
}

.overlay h1 {
  font-size: 36px;
  margin-bottom: 20px;
}

.overlay p {
  font-size: 16px;
  opacity: 0.9;
}

/* RIGHT PANEL */
.right-panel {
  width: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.form-container {
  width: 350px;
}

.brand {
  font-weight: bold;
  margin-bottom: 20px;
}

.sub-text {
  font-size: 13px;
  margin-bottom: 50px;
}

/* Input */
.input-group {
  position: relative;
  margin-bottom: 20px;
}

.input-group input {
  width: 100%;
  border: none;
  border-bottom: 1px solid #ccc;
  padding: 10px 0;
  outline: none;
}

.input-group label {
  position: absolute;
  top: 10px;
  left: 0;
  font-size: 13px;
  color: #777;
  transition: 0.3s;
}

.input-group input:focus + label,
.input-group input:not(:placeholder-shown) + label {
  top: -10px;
  font-size: 11px;
  color: #000;
}

/* Buttons */
.login-btn {
  width: 100%;
  padding: 12px;
  background: #111;
  color: #fff;
  border: none;
  border-radius: 6px;
  margin-bottom: 10px;
  cursor: pointer;
}

.login-btn:hover {
  background: #000;
}

.google-btn {
      width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    background: white;
    border-radius: 6px;
    cursor: pointer;
    display: block;
    text-align: center;
    color: #000;
    text-decoration: none;
}

/* Forgot */
.forgot {
  font-size: 13px;
  text-align: center;
  margin-top: 10px;
}

/* Error */
.error-text {
  color: red;
  font-size: 12px;
}

/* ================= MOBILE RESPONSIVE ================= */
@media (max-width: 567px) {

  .login-wrapper {
    flex-direction: column;
  }

  .left-panel {
    width: 100%;
    height: 35vh;
    text-align: center;
    padding: 20px;
  }

  .overlay h1 {
    font-size: 26px;
  }

  .overlay p {
    font-size: 14px;
  }

  .right-panel {
    width: 100%;
    height: auto;
    padding: 20px;
  }

  .form-container {
    width: 100%;
    max-width: 100%;
  }

  .brand {
    text-align: center;
  }

  h3 {
    text-align: center;
  }

  .sub-text {
    text-align: center;
  }

  .login-btn,
  .google-btn {
    padding: 10px;
  }

  .input-group input {
    padding: 8px 0;
  }

}

.form-check{
    padding-left: 0 !important;
}

.field-icon{
                float: right;
            right: 10px;
            top: -29px;
            position: relative;
            z-index: 2;
            }
            .spinner {
              width: 25px;
              height: 25px;
              border: 3px solid #ccc;
              border-top: 3px solid #007bff;
              border-radius: 50%;
              animation: spin 0.7s linear infinite;
              margin: 10px auto;
            }

            @keyframes spin {
              100% { transform: rotate(360deg); }
            }

            .otp-box {
              display: flex;
              gap: 10px;
              justify-content: flex-start;
            }

            .otp-input {
              width: 40px;
              height: 45px;
              text-align: center;
              font-size: 20px;
              border: 1px solid #ccc;
              border-radius: 6px;
            }

            .otp-input:focus {
              border-color: #007bff;
              outline: none;
            }

            .error-text {
              color: red;
              font-size: 13px;
            }

            .input-error {
              border: 1px solid red;
            }

            .password-group{
                position: relative;
            }

            .field-icon{
                position: absolute;
                right: 10px;
                top: 14px;
                cursor: pointer;
                color: #777;
                z-index: 10;
            }
</style>
</head>
<body>		
		<div class="login-wrapper">

    <!-- LEFT SIDE -->
    <div class="left-panel">
        <div class="overlay">
            <h1>Welcome to Atlanta Wiki Portal! 👋</h1>
            <p>
                Access all Atlanta documentation in one place — organized, updated, and secure.
                Log in to explore the platform.
            </p>
        </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="right-panel">

        <div class="form-container">

            <img src="<?=base_url('assets/img/logo.svg')?>" class="logo" alt="Atlanta Systems Logo" loading="lazy" />

            <h3 class="h3">Welcome Back!</h3>
            <p class="sub-text">
                Don’t have an account? <?=anchor("register","Create here")?>
            </p>

            <div class="form-box">
                <!-- ERROR MESSAGE -->
                <div id="msg"></div>

                <!-- LOGIN FORM -->
                <form id="loginForm" novalidate>
                    <div class="login-section">
                        <div class="input-group">
                            <input type="email" id="email" name="email">
                            <label>Email</label>
                            <small class="error-text" id="emailError"></small>
                        </div>

                        <div class="input-group password-group">
                          <input type="password" id="password" name="password">
                          <label>Password</label>
                          <span toggle="#password" class="fa fa-eye field-icon toggle-password"></span>
                          <small class="error-text" id="passwordError"></small>
                        </div>

                        <button type="submit" id="loginBtn" class="login-btn">
                            Login Now
                        </button>

                        <p class="forgot">
                            Forgot password <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#forgotModal">Click here</a>
                        </p>
                    </div>
                </form>

                <!-- OTP FORM -->
                <form id="otpForm" style="display:none;">
                    <input type="hidden" name="otp_submit" value="1">

                    <label>Enter OTP</label>

                    <div class="otp-box">
                        <input type="text" maxlength="1" class="otp-input">
                        <input type="text" maxlength="1" class="otp-input">
                        <input type="text" maxlength="1" class="otp-input">
                        <input type="text" maxlength="1" class="otp-input">
                        <input type="text" maxlength="1" class="otp-input">
                        <input type="text" maxlength="1" class="otp-input">
                    </div>

                    <input type="hidden" name="otp" id="finalOtp">

                    <br>

                    <div class="form-check">
                        <input type="checkbox" name="remember_device">
                        Remember this device
                    </div>

                    <br>

                    <button type="submit" id="otpBtn" class="login-btn">Verify OTP</button>
                    <br>
                    <p align="center" id="resendTimer">Resend OTP in <span id="countdown">30</span>s</p>
                    <a href="#" id="resendOtp" class="google-btn" style="display:none;">Resend OTP</a>

                    <br>
                    <center><a href="#" id="backLogin">← Back</a></center>
                </form>

            </div>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- SWEETALERT2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
	document.getElementById("loginBtn").addEventListener("click", () => {
  	document.getElementById("loader").style.display = "block";
  });
</script>
	
<script>
	$(document).on("click", ".toggle-password", function () {

    $(this).toggleClass("fa-eye fa-eye-slash");

    let input = $($(this).attr("toggle"));

    if (input.attr("type") === "password") {
        input.attr("type", "text");
    } else {
        input.attr("type", "password");
    }

});
</script>

<!---VALIDATION JS--->
<script>
	function validateLogin() {

	    let valid = true;

	    let email = $("#email").val().trim();
	    let password = $("#password").val().trim();

	    $(".error-text").text("");
	    $(".form-control").removeClass("input-error");

	    if(email === ""){
	        $("#emailError").text("Email is required");
	        $("#email").addClass("input-error");
	        valid = false;
	    }

	    if(password === ""){
	        $("#passwordError").text("Password is required");
	        $("#password").addClass("input-error");
	        valid = false;
	    }

	    return valid;
	}
</script>

<!----Ajax Query-->
<script>
$(document).ready(function(){

    // -------------------
    // LOGIN SUBMIT
    // -------------------
    $("#loginForm").submit(function(e){
        e.preventDefault();

         if(!validateLogin()){
	        return;
	    }

        $("#loginBtn")
        .prop("disabled", true)
        .html('<span class="spinner-border spinner-border-sm"></span> Sending OTP...');

        $.ajax({
	        url: "<?= base_url('auth/login') ?>",
	        type: "POST",
	        data: $(this).serialize(),
	        success: function(res){

              console.log(res);
	            let data = JSON.parse(res);
              console.log(data);

	            $("#loginBtn")
	                .prop("disabled", false)
	                .text("Login");

	            if(data.status === "otp_sent"){
	                showOtpSection();
	            }

	            if(data.status === "success"){
                  window.location.href = data.redirect + '?t=' + new Date().getTime();
	            }

	            if(data.status === "error"){
	                $("#msg").html('<div class="alert alert-danger">'+data.message+'</div>');
	            }
	        }
	    });
    });

    // -------------------
    // OTP SUBMIT
    // -------------------
    $("#otpForm").submit(function(e){
        e.preventDefault();

         $("#otpBtn")
        .prop("disabled", true)
        .html('<span class="spinner-border spinner-border-sm"></span> Verifying...');

        $.ajax({
            url: "<?= base_url('auth/login') ?>",
            type: "POST",
            data: $(this).serialize(),
            success: function(res){

                let data = JSON.parse(res);

                $("#otpBtn")
                .prop("disabled", false)
                .text("Verify OTP");

                if(data.status === "success"){
                    window.location.href = data.redirect + '?t=' + new Date().getTime();
                }

                if(data.status === "error"){
                    $("#msg").html('<div class="alert alert-danger">'+data.message+'</div>');
                }
            },
            error: function(){
                $("#otpBtn")
                    .prop("disabled", false)
                    .text("Verify OTP");

                $("#msg").html('<div class="alert alert-danger">Something went wrong</div>');
            }
        });
    });

    // -------------------
    // BACK TO LOGIN
    // -------------------
    $("#backLogin").click(function(e){
        e.preventDefault();
        $("#otpForm").hide();
        $(".login-section").fadeIn();
    });

});
</script>

<!---- otp input-->
<script>
	$(".otp-input").on("input", function() {
	    if (this.value.length === 1) {
	        $(this).next(".otp-input").focus();
	    }
	});

	$(".otp-input").on("keydown", function(e) {
	    if (e.key === "Backspace" && this.value === "") {
	        $(this).prev(".otp-input").focus();
	    }
	});

	// Merge OTP before submit
	$("#otpForm").submit(function(){
	    let otp = "";
	    $(".otp-input").each(function(){
	        otp += $(this).val();
	    });
	    $("#finalOtp").val(otp);
	});
</script>

<!---RESEND OTP TIMER-->
<script>
	let timeLeft = 30;
	let timer = null;

	function startTimer() {

	    // ❗ Pehle old timer band karo
	    if (timer !== null) {
	        clearInterval(timer);
	    }

	    timeLeft = 30;
	    $("#countdown").text(timeLeft);

	    $("#resendOtp").hide();
	    $("#resendTimer").show();

	    timer = setInterval(() => {

	        timeLeft--;
	        $("#countdown").text(timeLeft);

	        if (timeLeft <= 0) {
	            clearInterval(timer);
	            timer = null;

	            $("#resendTimer").hide();
	            $("#resendOtp").fadeIn();
	        }

	    }, 1000);
	}

	function showOtpSection(){
	    $(".login-section").hide();
	    $("#otpForm").fadeIn();

	    startTimer(); // ✅ only here
	}
</script>

<!---- resend ajax--->
<script>
$("#resendOtp").click(function(e){
    e.preventDefault();

    $(this).hide(); // double click rokne ke liye

    $.ajax({
        url: "<?= base_url('auth/resend_otp') ?>",
        type: "POST",
        success: function(res){

            let data = JSON.parse(res);

            if(data.status === "success"){
                startTimer(); // ✅ restart timer
            }
        }
    });
});
</script>

<!---DEVICE DETECTION (JS → PHP) -->
<script>
function getDeviceInfo(){
    return navigator.userAgent;
}
</script>

<script>
window.addEventListener("pageshow", function (event) {

    // browser cache/back button detect
    if (event.persisted || window.performance.navigation.type === 2) {

        // reload page from server
        window.location.reload();
    }
});
</script>

<!-- =========================
MODERN FORGOT PASSWORD MODAL
========================= -->

<div class="modal fade"
id="forgotModal"
tabindex="-1"
aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content forgot-modal border-0">

            <!-- CLOSE -->
            <button
            type="button"
            class="btn-close forgot-close"
            data-bs-dismiss="modal">
            </button>

            <!-- TOP ICON -->
            <div class="forgot-top text-center">

                <div class="forgot-icon">
                    <i class="fas fa-lock"></i>
                </div>

                <h3>
                    Forgot Password?
                </h3>

                <p>
                    Enter your registered email address
                    and we’ll send you a password reset link.
                </p>

            </div>

            <!-- BODY -->
            <div class="modal-body px-4 pb-4">

                <!-- MESSAGE -->
                <div id="forgotMsg"></div>

                <!-- FORM -->
                <form id="forgotForm">

                    <!-- EMAIL -->
                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Email Address
                        </label>

                        <div class="input-wrapper">

                            <i class="fas fa-envelope"></i>

                            <input
                            type="email"
                            class="form-control forgot-input"
                            id="forgotEmail"
                            name="email"
                            placeholder="Enter your email">

                        </div>

                        <small
                        class="text-danger"
                        id="forgotEmailError">
                        </small>

                    </div>

                    <!-- BUTTON -->
                    <button
                    type="submit"
                    class="forgot-btn"
                    id="forgotBtn">

                        Send Reset Link

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>



<!-- =========================
MODAL CSS
========================= -->

<style>

.forgot-modal{

    border-radius:20px;
    overflow:hidden;
    background:#fff;
    position:relative;
}

.forgot-top{

    padding:35px 30px 20px;
    background:
    linear-gradient(
        135deg,
        #3a3ad8,
        #1e1e7a
    );

    color:#fff;
}

.forgot-icon{

    width:75px;
    height:75px;
    margin:auto;
    border-radius:50%;
    background:rgba(255,255,255,0.15);

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:30px;

    margin-bottom:20px;
}

.forgot-top h3{

    font-weight:700;
    margin-bottom:10px;
}

.forgot-top p{

    font-size:14px;
    opacity:0.9;
    margin-bottom:0;
}

.forgot-close{

    position:absolute;
    top:18px;
    right:18px;
    z-index:100;
    filter:invert(1);
}

.input-wrapper{

    position:relative;
}

.input-wrapper i{

    position:absolute;
    top:15px;
    left:15px;
    color:#777;
}

.forgot-input{

    height:50px;
    border-radius:12px;
    padding-left:45px;
    border:1px solid #ddd;
    box-shadow:none !important;
}

.forgot-input:focus{

    border-color:#3a3ad8;
}

.forgot-btn{

    width:100%;
    height:50px;
    border:none;
    border-radius:12px;

    background:
    linear-gradient(
        135deg,
        #3a3ad8,
        #1e1e7a
    );

    color:#fff;
    font-weight:600;
    transition:0.3s;
}

.forgot-btn:hover{

    transform:translateY(-2px);

    box-shadow:
    0 8px 20px
    rgba(58,58,216,0.25);
}

@media(max-width:567px){

    .forgot-top{

        padding:30px 20px 20px;
    }

    .forgot-top h3{

        font-size:24px;
    }

}

</style>



<!-- =========================
AJAX
========================= -->

<script>

$(document).ready(function(){

    $("#forgotForm")
    .submit(function(e){

        e.preventDefault();

        // clear errors
        $("#forgotEmailError")
        .html('');

        $("#forgotMsg")
        .html('');

        let email =
        $("#forgotEmail")
        .val()
        .trim();

        // validation
        if(email == ''){

            $("#forgotEmailError")
            .html(
                'Email is required'
            );

            return;
        }

        // email format
        let emailPattern =
        /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if(
            !emailPattern.test(email)
        ){

            $("#forgotEmailError")
            .html(
                'Invalid email address'
            );

            return;
        }

        // loading
        $("#forgotBtn")
        .prop("disabled", true)
        .html(

            '<span class="spinner-border spinner-border-sm"></span> Sending...'

        );

        // ajax
        $.ajax({

            url:
            "<?=base_url('auth/forgot_password')?>",

            type:"POST",

            headers:{
                'X-Requested-With':
                'XMLHttpRequest'
            },

            data:{
                email:email
            },

            dataType:"json",

            success:function(data){

                console.log(data);

                $("#forgotBtn")
                .prop("disabled", false)
                .html(
                    'Send Reset Link'
                );

                // validation error
                if(
                    data.status ==
                    'validation_error'
                ){

                    $("#forgotEmailError")
                    .html(
                        data.errors.email
                    );

                    return;
                }

                // success
                if(data.status == 'success'){

                    // reset form
                    $("#forgotForm")[0]
                    .reset();

                    // hide modal
                    let forgotModal =
                    bootstrap.Modal.getInstance(

                        document.getElementById(
                            'forgotModal'
                        )

                    );

                    forgotModal.hide();

                    // success alert
                    setTimeout(function(){

                        Swal.fire({

                            icon:'success',

                            title:'Reset Link Sent',

                            text:data.message,

                            confirmButtonColor:'#3a3ad8'

                        });

                    },300);

                    return;
                }

                // error
                Swal.fire({

                    icon:'error',

                    title:'Error',

                    text:data.message

                });

            },

            error:function(xhr){

                console.log(
                    xhr.responseText
                );

                $("#forgotBtn")
                .prop("disabled", false)
                .html(
                    'Send Reset Link'
                );

                Swal.fire({

                    icon:'error',

                    title:'Error',

                    text:
                    'Something went wrong'

                });
            }

        });

    });

});

</script>

</body>
</html>