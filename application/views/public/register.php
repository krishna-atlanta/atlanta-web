<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | Wiki</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
@import url('https://fonts.googleapis.com/css?family=Lato');

body{
    margin:0;
    font-family:'Lato',sans-serif;
    background:#fff;
}

.logo{
    width:200px;
}

/* Layout */
.register-wrapper{
    display:flex;
    min-height:100vh;
}

/* Left Panel */
.left-panel{
    width:50%;
    background:linear-gradient(135deg,#3a3ad8,#1e1e7a);
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:40px;
}

.overlay{
    max-width:420px;
}

.overlay h1{
    font-size:38px;
    margin-bottom:20px;
}

.overlay p{
    font-size:16px;
    line-height:1.6;
    opacity:0.9;
}

/* Right Panel */
.right-panel{
    width:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:40px 20px;
}

.form-container{
    width:100%;
    max-width:380px;
}

.h3{
    font-size:24px;
    margin-top:20px;
    margin-bottom:10px;
}

.sub-text{
    font-size:13px;
    margin-bottom:30px;
}

/* Inputs */
.input-group{
    position:relative;
    margin-bottom:25px;
    display:block;
}

.input-group input{
    width:100%;
    border:none;
    border-bottom:1px solid #ccc;
    padding:12px 35px 12px 0;
    outline:none;
    font-size:14px;
}

.input-group label{
    position:absolute;
    top:12px;
    left:0;
    font-size:13px;
    color:#777;
    transition:0.3s;
    pointer-events:none;
}

.input-group input:focus + label,
.input-group input:not(:placeholder-shown) + label{
    top:-10px;
    font-size:11px;
    color:#000;
}

.input-group input:focus{
    border-bottom:1px solid #000;
}

/* Buttons */
.register-btn{
    width:100%;
    padding:12px;
    background:#111;
    color:#fff;
    border:none;
    border-radius:6px;
    margin-top:10px;
    cursor:pointer;
    transition:0.3s;
}

.register-btn:hover{
    background:#000;
}

/* Error */
.error-text{
    color:red;
    font-size:12px;
    margin-top:4px;
    display:block;
}

/* Password Toggle */
.password-group{
    position:relative;
}

.field-icon{
    position:absolute;
    right:10px;
    top:14px;
    color:#777;
    cursor:pointer;
}

/* Responsive */
@media(max-width:768px){

    .register-wrapper{
        flex-direction:column;
    }

    .left-panel{
        width:100%;
        min-height:35vh;
        text-align:center;
    }

    .right-panel{
        width:100%;
    }

    .overlay h1{
        font-size:28px;
    }
}
.otp-box{
    display:flex;
    gap:10px;
    justify-content:flex-start;
    margin:20px 0;
}

.otp-input{
    width:45px;
    height:45px;
    border:1px solid #ccc;
    border-radius:6px;
    text-align:center;
    font-size:20px;
    outline:none;
}

.otp-input:focus{
    border-color:#000;
}

.success-card{
    text-align:center;
    padding:30px 20px;
    border:1px solid #eee;
    border-radius:10px;
    margin-top:20px;
    background:#fff;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.success-icon{
    font-size:60px;
    color:#28a745;
    margin-bottom:15px;
}

.success-card h3{
    margin-bottom:15px;
}

.success-card p{
    color:#666;
    line-height:1.7;
    font-size:14px;
}
</style>
</head>

<body>

<div class="register-wrapper">

    <!-- LEFT PANEL -->
    <div class="left-panel">
        <div class="overlay">
            <h1>Join Atlanta Wiki Portal 🚀</h1>

            <p>
                Create your account to access all Atlanta documentation,
                resources, and internal tools securely in one place.
            </p>
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">

        <div class="form-container">

            <img src="<?=base_url('assets/img/logo.svg')?>"
                 class="logo"
                 alt="Logo">

            <h3 class="h3">Create Account</h3>

            <p class="sub-text">
                Already have an account?
                <?=anchor("auth/index","Login here")?>
            </p>

            <div id="msg"></div>

            <form id="registerForm" action="javascript:void(0)" method="POST" novalidate>

                <!-- First Name -->
                <div class="input-group">
                    <input type="text" id="firstname" name="firstname" placeholder=" ">
                    <label>First Name</label>
                    <small class="error-text" id="firstnameError"></small>
                </div>

                <!-- Last Name -->
                <div class="input-group">
                    <input type="text" id="lastname" name="lastname" placeholder=" ">
                    <label>Last Name</label>
                    <small class="error-text" id="lastnameError"></small>
                </div>

                <!-- Email -->
                <div class="input-group">
                    <input type="email" id="email" name="email" placeholder=" ">
                    <label>Email Address</label>
                    <small class="error-text" id="emailError"></small>
                </div>

                <!-- Phone -->
                <div class="input-group">
                    <input type="text" id="phone" name="phone" placeholder=" ">
                    <label>Phone Number</label>
                    <small class="error-text" id="phoneError"></small>
                </div>

                <!-- Password -->
                <div class="input-group password-group">
                    <input type="password" id="password" name="password" placeholder=" ">
                    <label>Password</label>

                    <span toggle="#password"
                          class="fa fa-eye field-icon toggle-password"></span>

                    <small class="error-text" id="passwordError"></small>
                </div>

                <!-- Confirm Password -->
                <div class="input-group password-group">
                    <input type="password" id="confirm_password" name="confirm_password" placeholder=" ">
                    <label>Confirm Password</label>

                    <span toggle="#confirm_password"
                          class="fa fa-eye field-icon toggle-password"></span>

                    <small class="error-text" id="confirmPasswordError"></small>
                </div>

                <button type="submit" id="registerBtn" class="register-btn">
                    Create Account
                </button>

            </form>

			<!-- REGISTER OTP FORM -->
			<form id="registerOtpForm"  action="javascript:void(0)" method="POST" style="display:none;">

				<input type="hidden" id="verify_email" name="email">

				<label>Enter OTP</label>

				<div class="otp-box">
					<input type="text" maxlength="1" class="otp-input">
					<input type="text" maxlength="1" class="otp-input">
					<input type="text" maxlength="1" class="otp-input">
					<input type="text" maxlength="1" class="otp-input">
					<input type="text" maxlength="1" class="otp-input">
					<input type="text" maxlength="1" class="otp-input">
				</div>

				<input type="hidden" name="otp" id="registerFinalOtp">

				<br>

				<button type="submit" id="verifyRegisterOtpBtn" class="register-btn">
					Verify OTP
				</button>

				<br><br>

				<p align="center" id="registerResendTimer">
					Resend OTP in <span id="registerCountdown">30</span>s
				</p>

				<a href="#"
				id="registerResendOtp"
				class="google-btn"
				style="display:none;">
				Resend OTP
				</a>

			</form>

			<!-- SUCCESS SECTION -->
			<div id="registerSuccessBox" style="display:none;">

				<div class="success-card">

					<div class="success-icon">
						<i class="fa fa-check-circle"></i>
					</div>

					<h3>
						Account Created Successfully 🎉
					</h3>

					<p>
						Your account has been successfully created on
						<b>Atlanta Wiki Portal</b>.
					</p>

					<p>
						Kindly wait for admin approval to access the portal.
						You will be notified once your account gets approved.
					</p>

					<a href="<?=base_url('auth/login')?>"
					class="register-btn"
					style="display:block;text-align:center;text-decoration:none;">
						Go To Login
					</a>

				</div>

			</div>
        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

// PASSWORD TOGGLE
$(document).on("click", ".toggle-password", function () {

    $(this).toggleClass("fa-eye fa-eye-slash");

    let input = $($(this).attr("toggle"));

    if (input.attr("type") === "password") {
        input.attr("type", "text");
    } else {
        input.attr("type", "password");
    }

});

// VALIDATION
function validateRegister(){

    let valid = true;

    $(".error-text").text("");

    let firstname = $("#firstname").val().trim();
    let lastname = $("#lastname").val().trim();
    let email = $("#email").val().trim();
    let phone = $("#phone").val().trim();
    let password = $("#password").val().trim();
    let confirmPassword = $("#confirm_password").val().trim();

    if(firstname === ""){
        $("#firstnameError").text("First name required");
        valid = false;
    }

    if(lastname === ""){
        $("#lastnameError").text("Last name required");
        valid = false;
    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if(email === ""){
        $("#emailError").text("Email required");
        valid = false;
    }
    else if(!emailPattern.test(email)){
        $("#emailError").text("Invalid email");
        valid = false;
    }

    let phonePattern = /^[0-9]{10}$/;

    if(phone === ""){
        $("#phoneError").text("Phone required");
        valid = false;
    }
    else if(!phonePattern.test(phone)){
        $("#phoneError").text("Invalid phone number");
        valid = false;
    }

    let passwordPattern = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&]).{8,}$/;

    if(password === ""){
        $("#passwordError").text("Password required");
        valid = false;
    }
    else if(!passwordPattern.test(password)){
        $("#passwordError").text("Minimum 8 chars + special character");
        valid = false;
    }

    if(confirmPassword === ""){
        $("#confirmPasswordError").text("Confirm password required");
        valid = false;
    }
    else if(password !== confirmPassword){
        $("#confirmPasswordError").text("Passwords do not match");
        valid = false;
    }

    return valid;
}

// REGISTER SUBMIT
$("#registerForm").submit(function(e){

    e.preventDefault();

    if(!validateRegister()){
        return;
    }

    $("#registerBtn")
    .prop("disabled", true)
    .html('<span class="spinner-border spinner-border-sm"></span> Creating Account...');

    $.ajax({

        url: "<?=base_url('auth/register')?>",
        type: "POST",
        data: $(this).serialize(),

        success:function(data){

    console.log(data);

    $("#registerBtn")
    .prop("disabled", false)
    .text("Create Account");

    if(data.status === "otp_sent"){

        $("#msg").html("");

        $("#registerForm").hide();

        $("#registerOtpForm").fadeIn();

        $("#verify_email").val(data.email);

        startRegisterTimer();
    }

    if(data.status === "error"){

        $("#msg").html(
            '<div class="alert alert-danger">'+data.message+'</div>'
        );
    }
},

        error:function(){

            $("#registerBtn")
            .prop("disabled", false)
            .text("Create Account");

            $("#msg").html(
                '<div class="alert alert-danger">Something went wrong</div>'
            );
        }
    });
});

// OTP INPUT AUTO
$(document).on("input", ".otp-input", function(){

    if(this.value.length === 1){
        $(this).next(".otp-input").focus();
    }

});

$(document).on("keydown", ".otp-input", function(e){

    if(e.key === "Backspace" && this.value === ""){
        $(this).prev(".otp-input").focus();
    }

});

// VERIFY OTP
$("#registerOtpForm").submit(function(e){

    e.preventDefault();

    let otp = "";

    $("#registerOtpForm .otp-input").each(function(){
        otp += $(this).val();
    });

    $("#registerFinalOtp").val(otp);

    $("#verifyRegisterOtpBtn")
    .prop("disabled", true)
    .html('<span class="spinner-border spinner-border-sm"></span> Verifying...');

    $.ajax({

		url: "<?=base_url('auth/verify_otp')?>",

		type: "POST",

		data: $(this).serialize(),

		dataType: 'json',

		success:function(data){

			console.log(data);

			$("#verifyRegisterOtpBtn")
			.prop("disabled", false)
			.text("Verify OTP");

			if(data.status === "success"){

				$("#msg").html("");

				$("#registerOtpForm").hide();

				$("#registerSuccessBox").fadeIn();
			}

			if(data.status === "error"){

				$("#msg").html(
					'<div class="alert alert-danger">'+data.message+'</div>'
				);
			}
		},

		error:function(xhr){

			console.log(xhr.responseText);

			$("#verifyRegisterOtpBtn")
			.prop("disabled", false)
			.text("Verify OTP");

			$("#msg").html(
				'<div class="alert alert-danger">Something went wrong</div>'
			);
		}

	});
});

// TIMER
let registerTimeLeft = 30;
let registerTimer = null;

function startRegisterTimer(){

    if(registerTimer){
        clearInterval(registerTimer);
    }

    registerTimeLeft = 30;

    $("#registerCountdown").text(registerTimeLeft);

    $("#registerResendOtp").hide();
    $("#registerResendTimer").show();

    registerTimer = setInterval(()=>{

        registerTimeLeft--;

        $("#registerCountdown").text(registerTimeLeft);

        if(registerTimeLeft <= 0){

            clearInterval(registerTimer);

            $("#registerResendTimer").hide();
            $("#registerResendOtp").fadeIn();
        }

    },1000);
}

// RESEND OTP
$("#registerResendOtp").click(function(e){

    e.preventDefault();

    $.ajax({

        url: "<?=base_url('auth/resend_register_otp')?>",
        type: "POST",

        data:{
            email: $("#verify_email").val()
        },

        success:function(res){

            let data = JSON.parse(res);

            if(data.status === "success"){

                startRegisterTimer();

                $("#msg").html(
                    '<div class="alert alert-success">OTP resent successfully</div>'
                );
            }
        }
    });
});

</script>

</body>
</html>