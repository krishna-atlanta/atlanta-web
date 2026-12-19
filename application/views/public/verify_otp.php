<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify</title>
		
	<?php include("header.php")?>
	<style>
		.field-icon {
		  float: right;
			right: 10px;
		  top: -29px;
		  position: relative;
		  z-index: 2;
		}
		.form-box{
			box-shadow: 0px 1px 5px #606060;
			padding: 20px 30px;
			border-radius: 10px;
		}
	</style>
</head>
<body>
	<div class="about-area about-top-area counter-area pb-50 pt-50">
            <div class="container">
				<div class="heading-title">
					<h2>Verify OTP</h2>
				</div>
				<div class="row about-top pt-20">
					<div class="col-md-3"></div>
					<div class="col-md-6">
						<div class="form-box">
							<?=form_open("auth/verify_otp")?>
							<div class="row">
								<div class="col-md-12">
									 <label for="otp">Enter OTP:</label>
									<input type="number" name="otp" class="form-control" required>
									<input type="hidden" name="email" value="<?php echo $email; ?>">
								</div>
							</div>
							<br>
							<div class="row">
								<div class="col-md-12" align="center">
									<button type="submit" class="btn btn-primary">Verify</button>
								</div>
							</div>
							</form>
						</div>
					</div>
				</div>
            </div>
        </div>
<?php include("footer.php")?>