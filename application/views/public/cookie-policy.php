<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
		
		<?php include("header.php")?>
		<style>
			.partner-table tr td{
				border: none !important;
				vertical-align: middle;
				padding-bottom: 50px;
			}
		</style>
		
		<div class="container-fluid top-section">
			<div class="container">
				<div class="heading-title">
					<h2>Cookie Policy</h2>
				</div><br><br>
				<div class="row partner-icon justify-content-center">
					<div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
						<p>This Cookie Policy explains how [Atlanta Systems Pvt. Ltd.] ("we," "our," or "us") uses cookies and similar technologies to recognize you when you visit our website [www.atlantasys.com]. It explains what these technologies are, why we use them, and your rights to control their use.</p>
					</div>
				</div>
			</div>
		</div>
		
		<div class="faq-area pb-50">
			<div class="container">
				<div align="right">
					<button id="collapseAll" onclick="toggleAllAccordions()" class="btn btn-primary mb-3">
					Show all</button>
				</div>
				
				<div class="accordion" id="accordionExample">
					<div class="accordion-item">
						<h2 class="accordion-header" id="heading1">
							<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false">
								1. What Are Cookies?
							</button>
						</h2>
						<div id="collapse1" class="accordion-collapse collapse" aria-labelledby="headingTwo">
							<div class="accordion-body">
								<div class="row align-items-center justify-content-center">
									<div class="col-md-12">
										<p>Cookies are small text files that are stored on your device (computer, tablet, or mobile) when you visit a website. They help websites function efficiently and provide information to the site owners.</p>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="accordion-item">
						<h2 class="accordion-header" id="heading2">
							<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false">
								2. How We Use Cookies
							</button>
						</h2>
						<div id="collapse2" class="accordion-collapse collapse" aria-labelledby="headingTwo">
							<div class="accordion-body">
								<div class="row align-items-center justify-content-center">
									<div class="col-md-12">
										<p>We use cookies for several purposes, including:</p>
										<ul>
											<li><b>Essential Cookies:</b> These cookies enable core functionality such as security, verification of identity and network management. These cookies can’t be disabled.</li>
											<li><b>Analytics Cookies:</b> These cookies help us to understand how visitors interact with our website, discover errors and provide a better overall analytics.</li>
											<li><b>Marketing Cookies:</b> These cookies are used to track advertising effectiveness to provide a more relevant service and deliver better ads to suit your interests.</li>
											<li><b>Functional Cookies:</b> These cookies allow enhanced functionality and personalization, such as remembering your preferences or enabling chat support.</li>
										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="accordion-item">
						<h2 class="accordion-header" id="heading3">
							<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false">
								3. Third-Party Cookies
							</button>
						</h2>
						<div id="collapse3" class="accordion-collapse collapse" aria-labelledby="headingTwo">
							<div class="accordion-body">
								<div class="row align-items-center justify-content-center">
									<div class="col-md-12">
										<p>Some cookies may be placed by third-party services we use, such as analytics tools (e.g., Google Analytics) or advertising networks. These third parties may use cookies to collect information about your online activities across different websites.</p>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="accordion-item">
						<h2 class="accordion-header" id="heading4">
							<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false">
								4. Managing Cookies
							</button>
						</h2>
						<div id="collapse4" class="accordion-collapse collapse" aria-labelledby="headingTwo">
							<div class="accordion-body">
								<div class="row align-items-center justify-content-center">
									<div class="col-md-12">
										<p>You can control and manage cookies in various ways:</p>
										<ul>
											<li>Adjust your browser settings to block or delete cookies.</li>
											<li>Use the cookie consent banner on our website to manage your preferences.</li>
											<li>Opt out of third-party cookies via their own settings.</li>
										</ul>
										<p>Please note that disabling certain cookies may affect the functionality of our website.</p>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="accordion-item">
						<h2 class="accordion-header" id="heading5">
							<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false">
								5. Updates to This Policy
							</button>
						</h2>
						<div id="collapse5" class="accordion-collapse collapse" aria-labelledby="headingTwo">
							<div class="accordion-body">
								<div class="row align-items-center justify-content-center">
									<div class="col-md-12">
										<p>We may update this Cookie Policy from time to time to reflect changes in technology, law, or our practices. Any updates will be posted on this page with a revised "Last updated" date.</p>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="accordion-item">
						<h2 class="accordion-header" id="heading6">
							<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false">
								6. Contact Us
							</button>
						</h2>
						<div id="collapse6" class="accordion-collapse collapse" aria-labelledby="headingTwo">
							<div class="accordion-body">
								<div class="row align-items-center justify-content-center">
									<div class="col-md-12">
										<p>If you have questions about our use of cookies or this policy, please contact us at:<br>
											<b>Atlanta Systems Pvt. Ltd.</b><br>
											Email: enquiry@atlantasys.com<br>
											Address:  M-135, 2nd Floor, Outer Circle, Connaught Place, New Delhi - 110001, India</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

       <?php include("footer.php")?>
		
		<script>
		function toggleAllAccordions() {
  var button = document.getElementById("collapseAll");
  var accordionHeaders = document.querySelectorAll(".accordion-header button");
  var accordionCollapses = document.querySelectorAll(".accordion-collapse");

  var isCollapsed = Array.from(accordionHeaders).some(function (header) {
    return !header.classList.contains("collapsed");
  });

  if (isCollapsed) {
    console.log("isCollapsed");
    button.innerHTML = "Show all";
    accordionHeaders.forEach(function (header) {
      header.classList.add("collapsed");
    });
    accordionCollapses.forEach(function (collapse) {
      collapse.classList.remove("show");
    });
  } else {
    button.innerHTML = "Close all";
    accordionHeaders.forEach(function (header) {
      header.classList.remove("collapsed");
    });
    accordionCollapses.forEach(function (collapse) {
      collapse.classList.add("show");
    });
  }
}

	</script>