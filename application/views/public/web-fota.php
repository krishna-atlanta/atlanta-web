<?php if(!$this->session->userdata('logged_in')){ ?>
<script>
window.location.href = "<?= base_url('auth/index') ?>";
</script>
<?php exit; } ?>
<!DOCTYPE html>
<html lang="zxx">
	<head>
		<title>Web Fota | Atlanta</title>
		<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
		<?=link_tag('assets/css/wiki_style.css')?>
		<?=link_tag('assets/css/fota.css')?>

		<?php include("wiki_header.php")?>
		<header class="topbar">
	    <div class="topbar-inner">

	      <div class="top-actions">
	        <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
	      </div>
	    </div>
	  </header>
	  <main class="page" id="page">
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-title">Topic Overview</div>
      <ul class="nav-list">
			<li><a href="#intro">Introduction</a></li>
			<li><a href="#features">Features</a></li>
			<li><a href="#interface">Interface</a>
					<ul>
						<li><a href="#login">Login</a></li>
						<li><a href="#dashboard">Dashboard</a></li>
						<li><a href="#devices">Devices</a></li>
						<li><a href="#tasks">Tasks</a></li>
						<li><a href="#groups">Groups</a></li>
						<li><a href="#files">Files</a></li>
					</ul>
			</li>
			<li><a href="#faq">FAQ</a></li>
      </ul>
    </aside>
 
  <section class="content">
			<div class="fota-section" id="info">
				<div class="container">
					<div class="fota-heading">
						<h1>Web Fota</h1>
					</div>
					<div class="row align-items-center justify-items-center">
						<div class="col-md-7">
							<div class="fota-subheading">
								<p>The FOTA Web Portal is a comprehensive platform designed to manage and monitor the status of multiple devices. It allows users to update firmware, configure settings, perform custom commands, and understand the current configuration of devices.<br>User should be register to the portal (<a href="https://fotaweb.atlantasys.in/" target="_blank">https://fotaweb.atlantasys.in/</a>) to get the login credentials to view and manage devices. Contact <a href="mailto:support@atlantasys.com">support@atlantasys.com</a> for registration.</p>
							</div>
						</div>
						<div class="col-md-5">
							<img src="<?=base_url('assets/wiki/fota/fota-dashboard.webp')?>" alt="Dashboard Portal Fota Web" style="width: 100%">
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="features">
					<div class="container">
					<div class="fota-heading">
						<h2>Features</h2>
					</div>
					<br>
					<div class="row">
  <!-- LEFT -->
  <div class="left">

    <div class="accordion-items active" data-img="img1">
      <div class="accordion-headers active">Device Information</div>
      <div class="accordion-contents">
        <p>Detailed information about all devices present in the account which includes-</p>
					<ul>
						<li>Status: Real-time status of the device (e.g., online, offline, updating).</li>
						<li>Model: The specific model of the device.</li>
						<li>IMEI &amp; SIM Details- Display the devices IMEI and the sim card numbers.</li>
						<li>Current Configuration: Display the current configuration present in the device.</li>
						<li>FW Version: Display the current firmware version present in the device.</li>
					</ul>
      </div>
    </div>

    <div class="accordion-items" data-img="img2">
      <div class="accordion-headers">Firmware Update</div>
      <div class="accordion-contents">
        <p>The FOTA Web Portal allows users to update the firmware of connected devices. To update the firmware we have to create the task of update firmware in device page.</p>
      </div>
    </div>

    <div class="accordion-items" data-img="img3">
      <div class="accordion-headers">Device Configuration</div>
      <div class="accordion-contents">
        <p>Users can configure various settings of their devices through the portal. In this the configuration files are uploaded by the user and then an update configuration task can be created.</p>
      </div>
    </div>

    <div class="accordion-items" data-img="img4">
      <div class="accordion-headers">Custom Commands</div>
      <div class="accordion-contents">
        <p>The portal enables users to execute custom commands on their multiple devices. It follows a specific command format, i.e.<br>$MSG,COMMAND&lt;6906&gt;&amp;</p>
      </div>
    </div>

    <div class="accordion-items" data-img="img5">
      <div class="accordion-headers">Get Configuration</div>
      <div class="accordion-contents">
        <p>Users can get the current configuration of the device and also download the same as a configuration file from the portal.</p>
      </div>
    </div>

    <div class="accordion-items" data-img="img6">
      <div class="accordion-headers">Update server</div>
      <div class="accordion-contents">
        <p>this option is used to update the device default server to Karnataka CDAC server. (Note- Only applicable for Karnataka CDAC )</p>
      </div>
    </div>

  </div>

  <!-- RIGHT -->
  <div class="right">
  	<img id="previewImage" src="<?=base_url('assets/wiki/fota/fota-devices.webp')?>" alt="Device Information">
  </div>
</div>
</div>
</div>

<div class="fota-section-two" id="interface">
					<div class="container">
					<div class="fota-heading">
						<h2>Interface</h2>
					</div>
					<br>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>From this account user can operate multiple tasks for the devices. In which we can update firmware, configure settings, perform custom commands, and observe the current configuration of devices. This account also provides detailed information about each device, including status, status of tasks and device informations.</p>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<div class="subtopic-heading">
								<h2>Login</h2>
								<p>Users can log in using credentials provided by the Atlanta team. After login, the dashboard opens with all device insights.</p>
								<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/login2.webp')?>" alt="Login Portal Fota Web" >
								</div>
							</div>
						</div>
					</div>
					<br>
					<div class="row" id="dashboard">
						<div class="col-md-12">
							<div class="subtopic-heading">
								<h2>Dashboard</h2>
								<p>Dashboard is the initial window of the FOTA WEB page upon successful login. It includes various useful general information about the solution or your current devices' status.</p>
								<?=anchor("wiki/fota/fota-dashboard","View More");?>
								<br><br>
								<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/dashboard.webp')?>" alt="Dashboard">
								</div>
							</div>
						</div>
					</div>
					<br>
					<div class="row" id="devices">
						<div class="col-md-12">
							<div class="subtopic-heading">
								<h2>Devices</h2>
								<p>The Device Page provides a comprehensive overview of each device, presenting its status and detailed information in a structured tabular format. It also displays the latest packet data for real-time insights.</p>
								<?=anchor("wiki/fota/fota-devices","View More");?>
								<br><br>
								<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/devices.webp')?>" alt="Devices">
								</div>
							</div>
						</div>
					</div>
					<br>
					<div class="row" id="tasks">
						<div class="col-md-12">
							<div class="subtopic-heading">
								<h2>Tasks</h2>
								<p>The Task Page provides a centralized view of all user-created tasks, presented in a well-structured tabular format for easy tracking and management.</p>
								<?=anchor("wiki/fota/fota-tasks","View More");?>
								<br><br>
								<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/tasks.webp')?>" alt="Tasks">
								</div>
							</div>
						</div>
					</div>

					<br>
					<div class="row" id="tasks">
						<div class="col-md-12">
							<div class="subtopic-heading">
								<h2>Groups</h2>
								<p>The Group Page provides a structured view of all groups created by the user through the “Create Group” feature, enabling easy organization and management.</p>
								<?=anchor("wiki/fota/fota-groups","View More");?>
								<br><br>
								<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/groups.webp')?>" alt="Groups">
								</div>
							</div>
						</div>
					</div>
					<br>
					<div class="row" id="tasks">
						<div class="col-md-12">
							<div class="subtopic-heading">
								<h2>Files</h2>
								<p>The Files Page displays a dedicated list of all files uploaded by the user, ensuring easy access and organized file management. It provides a clear and focused view of user-specific uploads, allowing users to quickly locate and manage their files efficiently.</p>
								<?=anchor("wiki/fota/fota-files","View More");?>
								<br><br>
								<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/files.webp')?>" alt="Files">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

<section class="faq-section">
    <div class="container">
    	<div class="fota-heading">
						<h2>Frequently Asked Questions</h2>
					</div>
					<br>

        <div class="faq-item">
            <button class="faq-question">
                How is an FTP account created?
                <span class="icon">⌄</span>
            </button>
            <div class="faq-answer">
                <p>To create an FTP account for your FOTA account, contact the Atlanta Support Team and request the creation of an FTP account.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                My device is not showing in the FOTA account. What should I do?
                <span class="icon">⌄</span>
            </button>
            <div class="faq-answer">
                <p>If your device is not visible in your FOTA account, go to the Device section, click on More Options, and add the device manually.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                What is the format for a custom command?
                <span class="icon">⌄</span>
            </button>
            <div class="faq-answer">
                <p>Use the following format:<br>$MSG,COMMAND<6906></p>
							<ul>
								<li>Replace COMMAND with the specific command you want to send to the device.</li>
								<li>6906 is the default password.</li>
								<li>If you have changed the password, use your current device password instead.</li>
							</ul>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                I want to update the firmware, but the file is not showing in my account.
                <span class="icon">⌄</span>
            </button>
            <div class="faq-answer">
                <p>Firmware files do not appear directly in the Files section.<br>To access them:</p>
                <ol>
									<li>Go to Create Task.</li>
									<li>Select the Task Type and Model.</li>
									<li>The firmware file will then be available for selection.</li>
								</ol>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                What are the reasons for task failure?
                <span class="icon">⌄</span>
            </button>
            <div class="faq-answer">
                <p>A task may fail due to several reasons, including:</p>
                <ol>
									<li>Slow GPRS service or poor network connection of the SIM card.</li>
									<li>FTP account not created.</li>
									<li>File not currently available in the account.</li>
									<li>Device suddenly disconnected from power during the update process.</li>
								</ol>
            </div>
        </div>

    </div>
</section>
</section>

<div class="sidebar-toggle" onclick="toggleSidebar()" id="toggleBtn">⟨</div>
</main>
<script>
const items = document.querySelectorAll(".accordion-items");
const previewImage = document.getElementById("previewImage");

// Image mapping
const images = {
  img1: "<?=base_url('assets/wiki/fota/fota-devices.webp')?>",
  img2: "<?=base_url('assets/wiki/fota/fota-update-firmware.webp')?>",
  img3: "<?=base_url('assets/wiki/fota/fota-device-configuration.webp')?>",
  img4: "<?=base_url('assets/wiki/fota/fota-custom-command.webp')?>",
  img5: "<?=base_url('assets/wiki/fota/fota-get-configuration.webp')?>",
  img6: "<?=base_url('assets/wiki/fota/fota-update-server.webp')?>"
};

items.forEach(item => {
  const header = item.querySelector(".accordion-headers");

  header.addEventListener("click", () => {

    // remove active from all
    items.forEach(i => {
      i.classList.remove("active");
      i.querySelector(".accordion-headers").classList.remove("active");
    });

    // activate current
    item.classList.add("active");
    header.classList.add("active");

    // change image
    const imgKey = item.getAttribute("data-img");
    previewImage.src = images[imgKey];
  });
});
</script>

<script>
    function toggleSidebar(){
  const sidebar = document.querySelector(".sidebar");

  if(window.innerWidth <= 768){
    // MOBILE
    sidebar.classList.toggle("open");
  } else {
    // DESKTOP (old behavior)
    const page = document.getElementById("page");
    const btn = document.getElementById("toggleBtn");

    page.classList.toggle("sidebar-hidden");

    if(page.classList.contains("sidebar-hidden")){
      btn.innerHTML = "⟩";
      btn.style.left = "10px";
    } else {
      btn.innerHTML = "⟨";
      btn.style.left = "260px";
    }
  }
}

document.querySelectorAll(".nav-list a").forEach(link => {
  link.addEventListener("click", () => {

    if(window.innerWidth <= 768){
      const sidebar = document.querySelector(".sidebar");

      setTimeout(() => {
        sidebar.classList.remove("open");
      }, 150); // smooth feel
    }

  });
});

window.addEventListener("scroll", function () {
  const btn = document.querySelector(".sidebar-toggle");
  const footer = document.querySelector("footer");

  const footerTop = footer.getBoundingClientRect().top;
  const windowHeight = window.innerHeight;

  if (footerTop < windowHeight) {
    btn.style.position = "absolute";
    btn.style.top = (window.scrollY + footerTop - 60) + "px";
  } else {
    btn.style.position = "fixed";
    btn.style.top = "300px";
  }
});
  </script>

  <script>
    const faqs = document.querySelectorAll(".faq-item");

    faqs.forEach(faq => {
        faq.querySelector(".faq-question").addEventListener("click", () => {
            
            // Close all
            faqs.forEach(item => {
                if(item !== faq) item.classList.remove("active");
            });

            // Toggle current
            faq.classList.toggle("active");
        });
    });
</script>
		<?php include("wiki-footer.php")?>

		<script>
		window.addEventListener("pageshow", function (event) {

			// browser cache/back button detect
			if (event.persisted || window.performance.navigation.type === 2) {

				// reload page from server
				window.location.reload();
			}
		});
		</script>
		