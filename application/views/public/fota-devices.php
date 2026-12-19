<!DOCTYPE html>
<html lang="zxx">
	<head>
		<title>Web Fota Devices | Atlanta</title>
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
			<li><a href="#devices">Devices</a></li>
			<li><a href="#tasks">Create Tasks</a>
				<ul>
					<li><a href="#tasksetup">Task Setup Process</a></li>
					<li><a href="#additional-task">Advanced Task Settings</a></li>
					<li><a href="#trigger-point">Trigger Points</a></li>
					<li><a href="#attempt-count">Attempt Count</a></li>
					<li><a href="#attempt-gap">Attempt Gap</a></li>
					<li><a href="#best-practice">Best Practice</a></li>
				</ul>
			</li>
			<li><a href="#more-options">More Options</a>
				<ul>
					<li><a href="#import-data">Import Data</a></li>
					<li><a href="#add-group">Add Group</a></li>
					<li><a href="#create-group">Create Group</a></li>
					<li><a href="#create-bulk-task">Create Bulk Task</a></li>
					<li><a href="#bulk-delete">Bulk Delete</a></li>
				</ul>
			</li>
			<li><a href="#search">Search</a></li>
      </ul>
    </aside>
 
  <section class="content">
			<div class="fota-section" id="devices">
				<div class="container">
					<div class="fota-heading">
						<h1>Devices</h1>
					</div>
					<div class="row align-items-center justify-items-center">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>There are the following columns in the general Device area.</p>
								<div class="fota-img1">
									<img src="<?=base_url('assets/wiki/fota/fota-devices.webp')?>" alt="Fota Device Table">
								</div>
							</div>

							<div class="table-responsive">
								<table>
        <thead>
            <tr>
                <th>Field Name</th>
                <th>Value</th>
                <th>Description</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>Username</td>
                <td>john_doe</td>
                <td>User account assigned to the device</td>
            </tr>

            <tr>
                <td>IMEI</td>
                <td>356789012345678</td>
                <td>Unique device identifier</td>
            </tr>

            <tr>
                <td>Status</td>
                <td><span class="status active">Active</span></td>
                <td>Current operational status of the device</td>
            </tr>

            <tr>
                <td>CCID</td>
                <td>8991101200003204512</td>
                <td>SIM card identifier</td>
            </tr>

            <tr>
                <td>Model</td>
                <td>STC-500</td>
                <td>Device model name</td>
            </tr>

            <tr>
                <td>Firmware</td>
                <td>v1.2.5</td>
                <td>Installed firmware version</td>
            </tr>

            <tr>
                <td>Configuration</td>
                <td>Config_v3</td>
                <td>Applied configuration profile</td>
            </tr>

            <tr>
                <td>OBD Configuration</td>
                <td>OBD_v2</td>
                <td>Vehicle diagnostic configuration</td>
            </tr>

            <tr>
                <td>Raw Packet</td>
                <td>HEX Data</td>
                <td>Latest unprocessed device data</td>
            </tr>

            <tr>
                <td>Last Contact</td>
                <td>2026-04-10 10:45 AM</td>
                <td>Last communication time</td>
            </tr>

            <tr>
                <td>Created At</td>
                <td>2025-12-01</td>
                <td>Device registration date</td>
            </tr>
        </tbody>
    </table>
							</div>
						</div>
						</div>
					</div>
				</div>

<div class="fota-section-two" id="tasks">
					<div class="container">
					<div class="fota-heading">
						<h2>1. Create Tasks</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>This option is used to create tasks for the devices available in the account. Before clicking the Create Task tab, select the desired device(s) by checking the corresponding checkbox in the table. Once the devices are selected, you can proceed to create tasks.<br></p>
								<div class="fota-img1">
									<img src="<?=base_url('assets/wiki/fota/fota-device-create-task-open.webp')?>" alt="Fota Device Create Task">
								</div>
								<p>Multiple task options are available, such as:</p>
								<ul>
									<li><b>Update Firmware:</b> Upgrade the device firmware to the latest or required version.</li>
									<li><b>Update Configuration:</b> Apply a new configuration profile to modify device behavior.</li>
									<li><b>Get Configuration:</b> Retrieve the current configuration settings from the device.</li>
									<li><b>Custom Command:</b> Send specific commands directly to the device for custom operations.</li>
									<li><b>OBD Configuration:</b> Configure vehicle diagnostics-related parameters.</li>
									<li><b>Modbus Configuration:</b> Manage industrial communication settings for Modbus-enabled devices.</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="tasksetup">
					<div class="container">
					<div class="fota-heading">
						<h3>1.1 Task Setup Process</h3>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>Creating a task involves a simple step-by-step workflow:</p>
							</div>
							<p><b>1. Select Task Type:</b> Choose the type of operation you want to perform.</p>
							<div class="fota-img1">
									<img src="<?=base_url('assets/wiki/fota/fota-devices-task-type.webp')?>" alt="Task Type">
								</div>
								<br>
								<p><b>2. Choose Device Model:</b> Select the appropriate device model (required for compatibility).</p>
							<div class="fota-img1">
									<img src="<?=base_url('assets/wiki/fota/fota-device-select-model.webp')?>" alt="Device Model">
								</div>
								<br>
								<p><b>3. Configure Additional Settings:</b> Customize execution behavior using advanced options.</p>
							<div class="fota-img1">
									<img src="<?=base_url('assets/wiki/fota/fota-device-advance-setting.webp')?>" alt="Advance Settings" style="width: 400px;"> 
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="additional-task">
					<div class="container">
					<div class="fota-heading">
						<h3>1.2 Advanced Task Settings</h3>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>These settings provide fine control over how and when tasks are executed.</p>
							</div>
							<h5>Schedule Time</h5><br>
							<ul>
								<li>Define the time window for task execution (00:00 – 23:59)</li>
								<li>The task will only execute if the device connects within this timeframe</li>
								<li>Useful for controlling execution during specific operational hours</li>
							</ul>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-device-schedule-time.webp')?>" alt="Schedule Time">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="trigger-point">
					<div class="container">
					<div class="fota-heading">
						<h3>1.3 Trigger Points</h3>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>Trigger points define when the task should be executed, based on device activity or conditions:</p>
								<ul>
									<li><b>Ignition ON</b> → Task runs when the vehicle/device starts</li>
									<li><b>Ignition OFF</b> → Task runs when the device stops</li>
									<li><b>Main Power ON</b> → Triggered when power is restored</li>
									<li><b>Main Power OFF</b> → Triggered when power is disconnected</li>
									<li><b>Signal Strength</b> → Executes based on network signal conditions</li>
								</ul>
								<p>If the selected trigger condition is not met, the task will not execute.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-device-trigger-point.webp')?>" alt="Trigger Point">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="attempt-count">
					<div class="container">
					<div class="fota-heading">
						<h3>1.4 Attempt Count</h3>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<ul>
									<li>Defines how many times the system will retry if the task fails</li>
									<li>Ensures reliability in unstable network conditions</li>
									<li><b>Default value</b> → 3 attempts</li>
								</ul>
								<p>Example: If set to 5 → system will retry the task up to 5 times until success</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-device-attempt-count.webp')?>" alt="Attempt Count">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="attempt-gap">
					<div class="container">
					<div class="fota-heading">
						<h3>1.5 Attempt Gap</h3>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>Controls the time interval between retry attempts:</p>
								<ul>
									<li>Default Mode
											<ul>
												<li>Based on device packet interval</li>
												<li>Example: If device sends data every 4 hours, retry happens every 4 hours</li>
											</ul>
									</li>
									<li>Immediate Mode
											<ul>
												<li>Task is executed whenever the device connects/pings</li>
												<li>Faster execution compared to default mode</li>
											</ul>
									</li>
								</ul>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-device-attempt-gap.webp')?>" alt="Attempt Gap">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="best-practice">
					<div class="container">
					<div class="fota-heading">
						<h3>1.6 Best Practice</h3>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<ul>
									<li>Use Immediate mode for urgent tasks</li>
									<li>Use Trigger Points for event-based execution</li>
									<li>Keep Attempt Count optimized (3–5) to avoid overload</li>
									<li>Ensure correct model + file compatibility before execution</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="more-options">
					<div class="container">
					<div class="fota-heading">
						<h2>2. More Options</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>The More Options section provides advanced utilities to efficiently manage devices in bulk. It is designed to simplify large-scale operations such as device onboarding, grouping, task execution, and deletion.</p>
							</div>
							<div class="fota-img1">
									<img src="<?=base_url('assets/wiki/fota/fota-device-more-options.webp')?>" alt="More Options">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="import-data">
					<div class="container">
					<div class="fota-heading">
						<h3>2.1 Import Data</h3>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>The Import Data feature allows users to add multiple devices to their account using an Excel file, saving time compared to manual entry.</p>
								<br>
								<p><b>How it works:</b></p>
								<ul>
									<li>Select the Device Model</li>
									<li>Upload the Excel file containing device details</li>
									<li>Submit to import devices into the system</li>
								</ul>
								<br>
								<p><b>Key Points:</b></p>
								<ul>
									<li>A sample Excel file is available for download</li>
									<li>Ensure the format matches the sample to avoid errors</li>
									<li>All required fields must be correctly filled before upload</li>
								</ul>
								<br>
								<p><b>Group Management:</b></p>
								<p>Grouping helps in organizing devices for easier management and bulk operations.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-device-import-data.webp')?>" alt="Import Data">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="add-group">
					<div class="container">
					<div class="fota-heading">
						<h3>2.2 Add Group</h3>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>This option is used to assign selected devices to an existing group.</p>
								<br>
								<p><b>Steps:</b></p>
								<ul>
									<li>Select devices using checkboxes</li>
									<li>Choose an existing group</li>
									<li>Add devices to the group</li>
								</ul>
								<br>
								<p>Useful for quickly categorizing devices without creating new groups.</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-device-add-group.webp')?>" alt="Add Groups">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="create-group">
					<div class="container">
					<div class="fota-heading">
						<h3>2.3 Create Group</h3>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>This option allows users to create a new group for organizing devices.</p>
								<br>
								<p><b>Steps:</b></p>
								<ul>
									<li>Enter a Group Name</li>
									<li>Submit to create the group</li>
								</ul>
								<br>
								<p><b>Benefits:</b></p>
								<ul>
									<li>Organize devices by model, region, or project</li>
									<li>Simplifies bulk actions and monitoring</li>
									<li>Improves overall device management efficiency</li>
								</ul>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-device-create-group.webp')?>" alt="Create Groups">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="create-bulk-task">
					<div class="container">
					<div class="fota-heading">
						<h3>2.4 Create Bulk Task</h3>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>This feature allows users to execute tasks on multiple devices at once using an Excel file.</p>
								<p><b>Process:</b></p>
								<ul>
									<li>Upload Excel file with device list</li>
									<li>Select the Task Type</li>
									<li>Choose model (if required)</li>
									<li>Execute the task</li>
								</ul>
								<br>
								<p><b>Supported Task Types:</b></p>
								<ul>
									<li>Firmware Update</li>
									<li>Configuration Update</li>
									<li>Get Configuration</li>
									<li>Custom Command</li>
								</ul>
								<br>
								<p>⚠️ <b>Important Notes:</b></p>
								<ul>
									<li>Firmware Update and Configuration Update require all devices to be of the same model</li>
									<li>Get Configuration and Custom Command support multiple models in a single file</li>
									<li>System will show an error/alert if model mismatch is detected</li>
								</ul>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-device-bulk-task.webp')?>" alt="Bulk Task">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="bulk-delete">
					<div class="container">
					<div class="fota-heading">
						<h3>2.5 Bulk Delete</h3>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>The Bulk Delete feature allows users to remove multiple devices at once using an Excel file.</p>
								<p><b>Steps:</b></p>
								<ul>
									<li>UUpload Excel file containing device list</li>
									<li>Verify the data</li>
									<li>Submit to delete devices</li>
								</ul>
								<br>
								<p><b>Caution:</b></p>
								<ul>
									<li>This action is permanent and irreversible</li>
									<li>Ensure correct devices are selected before proceeding</li>
								</ul>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-device-bulk-delete.webp')?>" alt="Bulk Delete">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="search">
					<div class="container">
					<div class="fota-heading">
						<h2>3. Search</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>A search section is provided next to the More Options button, allowing you to search for devices using the IMEI number</p>
							</div>
							<div class="fota-img">
									<img src="<?=base_url('assets/wiki/fota/fota-device-search.webp')?>" alt="Search">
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
		