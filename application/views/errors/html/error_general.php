<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php if (ENVIRONMENT === 'development'): ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Error</title>
</head>
<body>
	<h1><?php echo $heading; ?></h1>
	<?php echo $message; ?>
</body>
</html>
<?php return; ?>
<?php endif; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Error</title>
<style>
body{margin:40px;font:16px/1.5 Arial,sans-serif;color:#333;background:#fff}
.error-box{max-width:680px;margin:0 auto}
h1{font-size:24px;margin:0 0 12px}
p{margin:0}
</style>
</head>
<body>
<div class="error-box">
	<h1>Something went wrong</h1>
	<p>Please try again later.</p>
</div>
</body>
</html>
