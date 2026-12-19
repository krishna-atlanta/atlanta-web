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
			<li><a href="#dashboard">Dashboard</a></li>
			<li><a href="#devicestatus">Device Status</a></li>
			<li><a href="#devices">Devices</a></li>
			<li><a href="#tasks">Tasks</a></li>
			<li><a href="#files">Files</a></li>
			<li><a href="#groups">Groups</a></li>
			<li><a href="#model">Model</a></li>
			<li><a href="#firmware">Firmware</a></li>
			<li><a href="#configuration">Configuration</a></li>
      </ul>
    </aside>
 
  <section class="content">
			<div class="fota-section" id="dashboard">
				<div class="container">
					<div class="fota-heading">
						<h1>Dashboard</h1>
					</div>
					<div class="row align-items-center justify-items-center">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>Dashboard is the initial window of the FOTA WEB page upon successful login. It includes various useful general information about the solution or your current devices' status.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-dashboard-2.webp')?>" alt="Dashboard" >
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="fota-section" id="devicestatus">
				<div class="container">
					<div class="fota-heading">
						<h1>Device Status</h1>
					</div>
					<div class="row align-items-center justify-items-center">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>This statistic shows information to the user on how many devices are Online , Offline or Inactive:</p>
								<ul>
									<li><span style="color: #0a73a2; font-weight: 600;">Online</span> – Device connected within last 24 hours</li>
									<li><span style="color: #ff8c00; font-weight: 600;">Offline</span> – No connection in last 24 hours</li>
									<li><span style="color: #ff0000; font-weight: 600;">Inactive</span> – Device never connected</li>
								</ul>
								<p>By clicking on one of the device statuses, you will be directed to a list of devices with the corresponding status.</p>
								<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-dashboard-device-status.webp')?>" alt="Device Status">
								</div>
							</div>
						</div>
					</div>
				</div>

<div class="fota-section-two" id="devices">
					<div class="container">
					<div class="fota-heading">
						<h2>Devices</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>This widget displays the total number of devices registered in the system, providing a quick overview of the device inventory. It helps users understand the scale of operations and track the number of active assets being monitored.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-dashboard-devices.webp')?>" alt="Devices">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="tasks">
					<div class="container">
					<div class="fota-heading">
						<h2>Tasks</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>The Tasks widget shows the total number of tasks created, helping users keep track of ongoing and completed activities. It ensures better workflow management by giving a clear idea of operational workload and task distribution.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-dashboard-tasks.webp')?>" alt="Tasks">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="files">
					<div class="container">
					<div class="fota-heading">
						<h2>Files</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>This section provides information about all uploaded and stored files within the system for easy access and management. It helps users maintain proper documentation and ensures important data is securely organized.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-dashboard-files.webp')?>" alt="Files">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="groups">
					<div class="container">
					<div class="fota-heading">
						<h2>Groups</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>The Groups widget indicates how devices or tasks are organized into different groups for better management. It allows users to categorize data efficiently, making monitoring and control more structured and scalable.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-dashboard-groups.webp')?>" alt="Groups">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="model">
					<div class="container">
					<div class="fota-heading">
						<h2>Model</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>The Model section categorizes devices based on their respective models, helping users understand device distribution across different categories. It also highlights devices with missing model information, ensuring better data accuracy and tracking.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-dashboard-model.webp')?>" alt="Model">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="firmware">
					<div class="container">
					<div class="fota-heading">
						<h2>Firmware</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>This widget displays the firmware versions installed on devices, allowing users to monitor system updates and compatibility. It helps in identifying outdated or undefined firmware, ensuring timely upgrades and consistent performance.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-dashboard-firmware.webp')?>" alt="Firmware">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="configuration">
					<div class="container">
					<div class="fota-heading">
						<h2>Configuration</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>The Configuration section shows the configuration profiles assigned to devices, ensuring proper setup and functionality. It helps users verify whether devices are correctly configured and aligned with operational requirements.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-dashboard-configuration.webp')?>" alt="Configuration">
								</div>
						</div>
					</div>
				</div>
			</div>

</section>

<div class="sidebar-toggle" onclick="toggleSidebar()" id="toggleBtn">⟨</div>
</main>
<script>
const items = document.querySelectorAll(".accordion-items");
const previewImage = document.getElementById("previewImage");

// Image mapping
const images = {
  img1: "<?=base_url('assets/wiki/fota/device-information.avif')?>",
  img2: "https://via.placeholder.com/500x300?text=Task+Groups",
  img3: "https://via.placeholder.com/500x300?text=Company+Selector",
  img4: "https://via.placeholder.com/500x300?text=TCT+Web+Access"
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
		