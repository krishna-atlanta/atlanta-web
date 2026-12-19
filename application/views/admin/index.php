<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#012b2d;
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
}

.login-wrapper{
    width:100%;
    max-width:1100px;
    min-height:600px;
    display:flex;
    background:#012b2d;
    border-radius:20px;
    overflow:hidden;
    padding:40px;
}

.left-panel{
    width:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    position:relative;
}

.left-panel::after{
    content:'';
    position:absolute;
    right:0;
    top:10%;
    height:80%;
    width:1px;
    background:rgba(255,255,255,0.2);
}

.logo-box{
    display:flex;
    align-items:center;
    gap:15px;
}

.logo-icon{
    width:55px;
    height:55px;
    background:linear-gradient(180deg,#ff8a00,#ffb347,#00c3ff);
    clip-path: polygon(50% 0%, 100% 100%, 50% 80%, 0 100%);
}

.logo-text{
    color:#fff;
    font-size:32px;
    font-weight:500;
}

.right-panel{
    width:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:40px;
}

.login-box{
    width:100%;
    max-width:340px;
}

.login-title{
    color:#fff;
    font-size:42px;
    font-weight:600;
    margin-bottom:10px;
}

.login-subtitle{
    color:#d8d8d8;
    font-size:12px;
    letter-spacing:2px;
    text-transform:uppercase;
    margin-bottom:40px;
}

.form-control{
    height:48px;
    border-radius:6px;
    border:none;
    margin-bottom:18px;
    background:#fff;
    padding-left:15px;
    font-size:14px;
}

.form-control:focus{
    box-shadow:none;
    border:none;
}

.login-btn{
    width:100%;
    height:48px;
    border:none;
    border-radius:6px;
    background:#ff7a1a;
    color:#fff;
    font-weight:600;
    letter-spacing:1px;
    margin-top:10px;
    transition:0.3s;
}

.login-btn:hover{
    background:#ff8f3a;
}

.forgot-link{
    display:block;
    text-align:center;
    margin-top:18px;
    color:#fff;
    text-decoration:none;
    font-size:12px;
    letter-spacing:1px;
}

.forgot-link:hover{
    color:#ff7a1a;
}

.error{
    color:#ff7b7b;
    font-size:13px;
    margin-top:-12px;
    margin-bottom:12px;
    display:block;
}

#loginMsg{
    margin-bottom:20px;
}

@media(max-width:768px){

    .login-wrapper{
        flex-direction:column;
        padding:20px;
    }

    .left-panel,
    .right-panel{
        width:100%;
    }

    .left-panel{
        margin-bottom:40px;
    }

    .left-panel::after{
        display:none;
    }

    .login-title{
        font-size:34px;
    }
}

</style>
</head>
<body>

<div class="login-wrapper">

    <!-- LEFT -->
    <div class="left-panel">

        <div class="logo-box">

            <div class="logo-text">
                <img src="<?=base_url('assets/img/logo-white.png')?>" alt="ATL Logo" style="width:200px;">
            </div>

        </div>

    </div>

    <!-- RIGHT -->
    <div class="right-panel">

        <div class="login-box">

            <h1 class="login-title">
                Welcome
            </h1>

            <p class="login-subtitle">
                Please login to admin dashboard.
            </p>

            <div id="loginMsg"></div>

            <form id="loginForm">

                <input type="text" name="username" class="form-control" placeholder="USERNAME">

                <span class="error" id="username_error"></span>

                <input type="password" name="password" class="form-control" placeholder="PASSWORD"                >

                <span class="error" id="password_error"></span>

                <button type="submit" class="login-btn" id="loginBtn">
                    LOGIN
                </button>

                <!-- <a href="#" class="forgot-link">
                    FORGOTTEN YOUR PASSWORD?
                </a> -->

            </form>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

$(document).ready(function(){

    $("#loginForm").submit(function(e){

        e.preventDefault();

        // clear errors
        $(".error").html('');
        $("#loginMsg").html('');

        // loading
        $("#loginBtn")
        .prop("disabled", true)
        .html("Logging in...");

        $.ajax({

            url:"<?=base_url('login/admin_login')?>",

            type:"POST",

            data:$(this).serialize(),

            success:function(res){

                let data = JSON.parse(res);

                $("#loginBtn")
                .prop("disabled", false)
                .html("LOGIN");

                // validation errors
                if(data.status === 'validation_error'){

                    if(data.errors.username){

                        $("#username_error")
                        .html(data.errors.username);
                    }

                    if(data.errors.password){

                        $("#password_error")
                        .html(data.errors.password);
                    }
                }

                // login error
                else if(data.status === 'error'){

                    $("#loginMsg").html(

                        '<div class="alert alert-danger">'+
                        data.message+
                        '</div>'
                    );
                }

                // success
                else if(data.status === 'success'){

                    window.location.replace(data.redirect);
                }
            },

            error:function(){

                $("#loginBtn")
                .prop("disabled", false)
                .html("LOGIN");

                $("#loginMsg").html(

                    '<div class="alert alert-danger">'+
                    'Something went wrong'+
                    '</div>'
                );
            }
        });
    });

});

</script>

</body>
</html>