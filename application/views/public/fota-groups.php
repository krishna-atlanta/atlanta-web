<!DOCTYPE html>
<html lang="zxx">
	<head>
		<title>Web Fota Groups | Atlanta</title>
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
			<li><a href="#groups">Groups</a></li>
			<li><a href="#group-details">Group Details</a>
				<ul>
					<li><a href="#import-devices">Import Devices</a></li>
					<li><a href="#move-devices">Move Devices</a></li>
					<li><a href="#remove-devices">Remove Devices</a></li>
				</ul>
			</li>
			<li><a href="#create-group-task">Create Group Task</a></li>
			<li><a href="#import-group-data">Import Group Data</a></li>
      </ul>
    </aside>
 
  <section class="content">
			<div class="fota-section" id="groups">
				<div class="container">
					<div class="fota-heading">
						<h1>Groups</h1>
					</div>
					<div class="row align-items-center justify-items-center">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>The Group Page provides a centralized view of all groups created by the user. Groups can be created using the Create Group option and are displayed in a structured list format. Each group entry includes essential details such as the group name, creation date, and available actions.</p>
								<div class="fota-img1">
									<img src="<?=base_url('assets/wiki/fota/fota-groups.webp')?>" alt="Fota Groups Table">
								</div>
								<br>
								<p>Users can easily manage groups using intuitive controls:</p>
								<ul>
									<li>Edit: Modify the group name using the edit icon</li>
									<li>Delete: Remove a group using the delete icon</li>
								</ul>
							</div>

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
								            <td>Serial number used to uniquely identify each group entry.</td>
								        </tr>
								        <tr>
								            <td>Group Name</td>
								            <td>atl140, SenseEV Group</td>
								            <td>Name of the group created by the user to organize devices.</td>
								        </tr>
								        <tr>
								            <td>Creation Date</td>
								            <td>12-05-2025 11:42:53</td>
								            <td>Date and time when the group was created.</td>
								        </tr>
								        <tr>
								            <td>Created By</td>
								            <td>piyush</td>
								            <td>Name of the user who created the group.</td>
								        </tr>
								        <tr>
								            <td>Actions</td>
								            <td>Edit / Delete</td>
								            <td>Provides options to modify or remove the group using action icons.</td>
								        </tr>
								    </tbody>
								</table>
							</div>
						</div>
						</div>
					</div>
				</div>

				<div class="fota-section-two" id="group-details">
					<div class="container">
					<div class="fota-heading">
						<h2>Group Details</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>Clicking on a Group Name opens a detailed view of all devices associated with that group. The device list is presented in a tabular format, displaying key parameters such as IMEI, CCID, model, firmware version, configuration, and last contact time. This enables efficient monitoring and management of grouped devices.</p>
								<div class="fota-img1">
									<img src="<?=base_url('assets/wiki/fota/fota-group-details.webp')?>" alt="Fota Group Details">
								</div>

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
			</div>

			<div class="fota-section-two" id="import-devices">
					<div class="container">
					<div class="fota-heading">
						<h3>Import Devices</h3>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>Devices can be added to a selected group by uploading an Excel file. This feature allows bulk device onboarding, ensuring faster and more efficient group configuration.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-group-import.webp')?>" alt="Fota Group Import">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="move-devices">
					<div class="container">
					<div class="fota-heading">
						<h3>Move Devices</h3>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>The Move option allows users to transfer devices from one group to another. To perform this action, select the target group and upload an Excel file containing the list of devices to be moved.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-group-move-device.webp')?>" alt="Fota Group Move Devices">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="remove-devices">
					<div class="container">
					<div class="fota-heading">
						<h3>Remove Devices</h3>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>Devices can be removed from a group using the Remove option. This helps in maintaining accurate and updated group configurations.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-group-remove.webp')?>" alt="Fota Group Remove Devices">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="create-group-task">
					<div class="container">
					<div class="fota-heading">
						<h2>Create Group Task</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>The platform enables users to create tasks at the group level for streamlined operations. To create a group task:</p>
								<ul>
									<li>Select one or more groups using the checkboxes</li>
									<li>Click on the Create Group Task option</li>
								</ul>
								<p>This functionality allows users to execute tasks for multiple devices of the same model simultaneously, improving efficiency and reducing manual effort.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-group-create-task.webp')?>" alt="Fota Group Create Task">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="import-group-data">
					<div class="container">
					<div class="fota-heading">
						<h2>Import Group Data</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>The Import Group Data feature simplifies the process of adding devices to groups based on model and group name.</p>
								<p>Upon clicking this option, a popup window appears with the following fields:</p>
								<ul>
									<li><b>Group Name</b> – Enter or select the desired group</li>
									<li><b>Device Model</b> – Choose the model type</li>
									<li><b>Upload File</b> – Choose the model type</li>
								</ul>
								<p>A sample file download link is also provided within the popup to guide users in preparing the correct format for import.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-group-import-group.webp')?>" alt="Import Group Data">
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
		