<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <?php include("header.php") ?>
    <style>
        .form-box {
            background: #fff;
            box-shadow: 0px 3px 10px 0px #19171A1A;
            margin-bottom: 24px;
            padding: 32px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="about-area about-top-area counter-area pb-50 pt-50">
        <div class="container">
            <div class="heading-title">
                <h2>Forgot Password</h2>
            </div>
            <div class="row about-top pt-20">
                <div class="col-md-3"></div>
                <div class="col-md-6">
                    <?php
                        $message = $this->session->flashdata('l_err');
                        if (isset($message)): ?>
                        <div class="alert <?=$this->session->flashdata('l_err_class')?> alert-dismissible fade show">
                            <?= $message ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="form-box">
                        <?= form_open("auth/forgot_password") ?>
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="email">Enter your registered email<span class="text-danger">*</span>:</label><br>
                                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-12" align="center">
                                    <button type="submit" class="btn btn-primary">Send Reset Link</button>
                                    <br><br>
                                    <p><a href="<?= base_url('auth/login') ?>">← Back to Login</a></p>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php include("footer.php") ?>
</body>
</html>
