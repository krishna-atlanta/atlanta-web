
<?php
	// if($this->session->flashdata('error')!=''){
	//	echo $this->session->flashdata('error');
	//}
?>
<?//=form_open('captcha/registerSubmit')?>
<?php //echo $captcha_image;?>
<!--	<input type="text" name="captchaa" required><br>
<in
		<br>
<input type="submit" name="submit">
</form>-->
<!Doctype>
<html>
	<head>
		<!-- jQuery library -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<!-- captcha refresh code -->
<script>
$(document).ready(function(){
    $('.refreshCaptcha').on('click', function(){
        $.get('<?php echo base_url().'captcha/refresh'; ?>', function(data){
            $('#captImg').html(data);
        });
    });
});
</script>
		
	</head>
	<body>
		<h4>Submit Captcha Code</h4>
<p id="captImg"><?php echo $captchaImg; ?></p>
<p>Can't read the image? click <a href="javascript:void(0);" class="refreshCaptcha">here</a> to refresh.</p>
<form method="post">
    Enter the code : 
    <input type="text" name="captcha" value=""/>
    <input type="submit" name="submit" value="SUBMIT"/>
</form>
		<!-- jQuery library -->
		

		
	</body>
</html>

