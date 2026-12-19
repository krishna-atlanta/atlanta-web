<!DOCTYPE html>
<html lang="zxx">
	<head>
		<title>Web Fota Files | Atlanta</title>
		<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
		<?=link_tag('assets/css/wiki_style.css')?>
		<?=link_tag('assets/css/fota.css')?>
		<style>
			.fota-img{
				width: 400px !important;
				border: 1px solid #ddd;
			}
			.fota-img1{
				width: 75% !important;
			}
		</style>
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
			<li><a href="#files">Files</a></li>
			<li><a href="#configuration">Configuration File Usage</a></li>
			<li><a href="#file-naming">File Naming Guidelines</a></li>
			<li><a href="#upload-configuration-file">Upload Configuration File</a></li>
      </ul>
    </aside>
 
  <section class="content">
			<div class="fota-section" id="files">
				<div class="container">
					<div class="fota-heading">
						<h1>Files</h1>
					</div>
					<div class="row align-items-center justify-items-center">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>The Files Page displays all configuration files uploaded by the user in a structured and organized manner. This section is specifically designed to manage files required for configuration-based tasks within the FOTA Web platform.</p>
								<div class="fota-img1">
									<img src="<?=base_url('assets/wiki/fota/fota-groups.webp')?>" alt="Fota Groups Table">
								</div>
							</div>
							<br>
							<div class="table-responsive">
								<table>
							    <thead>
							        <tr>
							            <th>Field Name</th>
							            <th>Value (Example)</th>
							            <th>Description</th>
							        </tr>
							    </thead>
							    <tbody>
							        <tr>
							            <td>S.No</td>
							            <td>1, 2, 3…</td>
							            <td>Serial number used to uniquely identify each file entry.</td>
							        </tr>
							        <tr>
							            <td>Description</td>
							            <td>Vehicle Config A</td>
							            <td>Brief description of the uploaded configuration file.</td>
							        </tr>
							        <tr>
							            <td>Name</td>
							            <td>CONFIG_A.atlc</td>
							            <td>Name of the uploaded file including its format.</td>
							        </tr>
							        <tr>
							            <td>Task Type</td>
							            <td>Update Configuration</td>
							            <td>Specifies the type of task in which the file is used.</td>
							        </tr>
							        <tr>
							            <td>Model</td>
							            <td>EC400MDP</td>
							            <td>Indicates the device model associated with the file.</td>
							        </tr>
							        <tr>
							            <td>File</td>
							            <td>Download</td>
							            <td>Option to download the uploaded file.</td>
							        </tr>
							        <tr>
							            <td>Version</td>
							            <td>v1.0</td>
							            <td>Represents the version of the uploaded configuration file.</td>
							        </tr>
							        <tr>
							            <td>Created At</td>
							            <td>10-04-2026 10:00 AM</td>
							            <td>Date and time when the file was uploaded.</td>
							        </tr>
							        <tr>
							            <td>Created By</td>
							            <td>Admin</td>
							            <td>Name of the user who uploaded the file.</td>
							        </tr>
							        <tr>
							            <td>Actions</td>
							            <td>Edit / Delete</td>
							            <td>Provides options to modify or remove the file entry.</td>
							        </tr>
							    </tbody>
							</table>
							</div>
						</div>
						</div>
					</div>
				</div>

				<div class="fota-section-two" id="configuration">
					<div class="container">
					<div class="fota-heading">
						<h2>Configuration File Usage</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>Configuration files are mandatory when creating Configuration Tasks. These files must be generated using the official configuration tool provided by the Atlanta team to ensure compatibility and proper execution.</p>
								<p>It is important to upload the file under the correct device model, as incorrect mapping may impact system functionality and lead to task failures.</p>
							</div>
								<div class="fota-img1">
									<img src="<?=base_url('assets/wiki/fota/fota-files.webp')?>" alt="Fota Files">
								</div>
								<br>
								<div class="table-responsive">
									<table>
								    <thead>
								        <tr>
								            <th>Field Name</th>
								            <th>Value (Example)</th>
								            <th>Description</th>
								        </tr>
								    </thead>
								    <tbody>
								        <tr>
								            <td>S.No</td>
								            <td>1, 2, 3…</td>
								            <td>Serial number used to uniquely identify each device entry in the group.</td>
								        </tr>
								        <tr>
								            <td>IMEI</td>
								            <td>xxxxxxxxxx3456</td>
								            <td>Unique identifier assigned to each device in the group.</td>
								        </tr>
								        <tr>
								            <td>CCID</td>
								            <td>xxxxxxxxxxxx2223</td>
								            <td>SIM card identification number used for device connectivity.</td>
								        </tr>
								        <tr>
								            <td>Model</td>
								            <td>EC400</td>
								            <td>Represents the model of the device.</td>
								        </tr>
								        <tr>
								            <td>Firmware</td>
								            <td>v2.1.0</td>
								            <td>Indicates the current firmware version installed on the device.</td>
								        </tr>
								        <tr>
								            <td>Configuration</td>
								            <td>Default / Custom Config</td>
								            <td>Shows the configuration profile applied to the device.</td>
								        </tr>
								        <tr>
								            <td>Last Contact</td>
								            <td>12-04-2026 10:09 AM</td>
								            <td>Displays the last time the device communicated with the server.</td>
								        </tr>
								    </tbody>
								</table>
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="file-naming">
					<div class="container">
					<div class="fota-heading">
						<h2>File Naming Guidelines</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>To maintain system consistency and avoid errors, users must follow these naming conventions:</p>
								<ul>
									<li>File name should be short (maximum 10 characters)</li>
									<li>File format must be .atlc</li>
								</ul>
								<p>Example:</p>
								<code>vgtst.atlc</code>
								<p><i>(Here, "vgtst" is the file name and ".atlc" is the required format)</i></p>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="upload-configuration-file">
					<div class="container">
					<div class="fota-heading">
						<h2>Upload Configuration File</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>To upload a configuration file, follow these steps:</p>
								<ol>
									<li>Select the Device Model to which the file belongs</li>
									<li>Enter a brief Description of the file</li>
									<li>Click on the Upload option</li>
								</ol>
								<p>This will open a popup window with the following required fields:</p>
								<ul>
									<li>Model Selection</li>
									<li>File Upload</li>
									<li>Version Entry</li>
									<li>Description</li>
								</ul>
								<p>After filling in all the necessary details, submit the form to complete the upload process.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-files-upload.webp')?>" alt="Fota Files Upload">
								</div>
								<p>Important Note</p>
								<ul>
									<li>Users are not permitted to upload firmware files</li>
									<li>Firmware uploads are strictly handled by the Atlanta Team only</li>
								</ul>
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
		