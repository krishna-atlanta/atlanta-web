<!DOCTYPE html>
<html lang="zxx">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Wiki</title>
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

.back-link{

            text-align:center;
            margin-top:20px;
        }

        .back-link a{

            text-decoration:none;
            color:#3a3ad8;
            font-weight:600;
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

            <h3 class="h3">Reset Your Password</h3>
            <p class="sub-text">
                Create a strong new password for your account.
            </p>

            <div class="form-box">
                <?php if(isset($token) && $token): ?>
                <!-- ERROR MESSAGE -->
                <div id="msg"></div>

                <form id="resetForm">
                    <input type="hidden" name="token" value="<?=$token;?>">

                    <div class="login-section">
                        <div class="input-group password-group">
                          <input type="password" id="password" name="password" placeholder=" ">
                          <label>New Password</label>
                          <span toggle="#password" class="fa fa-eye field-icon toggle-password"></span>
                          <small class="error-text" id="passwordError"></small>
                        </div>

                        <div class="input-group password-group">
                          <input type="password" id="confirm_password" name="confirm_password" placeholder=" ">
                          <label>Confirm Password</label>
                          <span toggle="#confirm_password" class="fa fa-eye field-icon toggle-password"></span>
                          <small class="error-text" id="confirmPasswordError"></small>
                        </div>

                        <button type="submit" id="resetBtn" class="login-btn">
                           Reset Password
                        </button>
                    </div>
                </form>

                <div class="back-link">
                    <a href="<?=base_url('auth')?>"> ← Back to Login</a>
                </div>

                <?php else: ?>

                <div class="alert alert-danger">Invalid or expired token.</div>
                <?php endif; ?>
            </div>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- SWEETALERT2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	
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

<!-- AJAX RESET PASSWORD -->

<script>

$(document).ready(function(){

    $("#resetForm")
    .submit(function(e){

        e.preventDefault();

        // clear errors
        $(".error-text").html('');

        $("#msg").html('');

        // values
        let password =
        $("#password")
        .val()
        .trim();

        let confirm_password =
        $("#confirm_password")
        .val()
        .trim();

        let valid = true;

        // password validation
        if(password == ''){

            $("#passwordError")
            .html(
                'Password is required'
            );

            valid = false;
        }

        // minimum length
        if(
            password.length < 6
        ){

            $("#passwordError")
            .html(
                'Minimum 6 characters required'
            );

            valid = false;
        }

        // confirm password
        if(confirm_password == ''){

            $("#confirmPasswordError")
            .html(
                'Confirm password is required'
            );

            valid = false;
        }

        // password match
        if(
            password != confirm_password
        ){

            $("#confirmPasswordError")
            .html(
                'Passwords do not match'
            );

            valid = false;
        }

        if(!valid){
            return;
        }

        // loading
        $("#resetBtn")
        .prop("disabled", true)
        .html(

            '<span class="spinner-border spinner-border-sm"></span> Updating...'

        );

        // ajax
        $.ajax({

            url:
            "<?=base_url('auth/reset_password')?>?token=<?=$token;?>",

            type:"POST",

            headers:{
                'X-Requested-With':
                'XMLHttpRequest'
            },

            data:
            $("#resetForm")
            .serialize(),

            dataType:"json",

            success:function(data){

                console.log(data);

                $("#resetBtn")
                .prop("disabled", false)
                .html(
                    'Reset Password'
                );

                // validation error
                if(
                    data.status ==
                    'validation_error'
                ){

                    if(
                        data.errors.password
                    ){

                        $("#passwordError")
                        .html(
                            data.errors.password
                        );
                    }

                    if(
                        data.errors.confirm_password
                    ){

                        $("#confirmPasswordError")
                        .html(
                            data.errors.confirm_password
                        );
                    }

                    return;
                }

                // success
                if(data.status == 'success'){

                    Swal.fire({

                        icon:'success',

                        title:'Password Updated',

                        text:data.message,

                        confirmButtonColor:'#3a3ad8'

                    }).then((result)=>{

                        if(result.isConfirmed){

                            window.location.href =
                            "<?=base_url('auth/index')?>";

                        }

                    });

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

                $("#resetBtn")
                .prop("disabled", false)
                .html(
                    'Reset Password'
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