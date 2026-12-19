<!DOCTYPE html>
<html lang="zxx">
	<head>
		<title>Web Fota Tasks | Atlanta</title>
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
			<li><a href="#tasks">Tasks</a></li>
			<li><a href="#cancel-task">Cancel Task</a>
				<ul>
					<li><a href="#cancelled-task-list">Cancelled Task List</a></li>
				</ul>
			</li>
			<li><a href="#task-details">Task Details</a></li>
			<li><a href="#recreate-task">Recreate Task</a></li>
      </ul>
    </aside>
 
  <section class="content">
			<div class="fota-section" id="tasks">
				<div class="container">
					<div class="fota-heading">
						<h1>Tasks</h1>
					</div>
					<div class="row align-items-center justify-items-center">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>The Task page provides a comprehensive overview of all tasks created by users. Tasks are displayed in a structured tabular format, allowing easy monitoring and management. Each entry includes key details such as task status, task ID, task type, version, associated file, and creation date, ensuring clear visibility of task progress.</p>
								<div class="fota-img1">
									<img src="<?=base_url('assets/wiki/fota/fota-tasks.webp')?>" alt="Fota Tasks Table">
								</div>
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
								            <td>Serial number used to uniquely identify each row in the table.</td>
								        </tr>
								        <tr>
								            <td>Status</td>
								            <td>Pending / Done / Failed</td>
								            <td>Indicates the current state of the task (in progress, completed, or failed).</td>
								        </tr>
								        <tr>
								            <td>Task ID</td>
								            <td>TSK/2001</td>
								            <td>Unique identifier assigned to each task for tracking and reference.</td>
								        </tr>
								        <tr>
								            <td>Task Type</td>
								            <td>Custom Command / Firmware Update</td>
								            <td>Defines the type of operation or action assigned to the task.</td>
								        </tr>
								        <tr>
								            <td>Version</td>
								            <td>v1.2, v2.0</td>
								            <td>Represents the version of the file or configuration used in the task.</td>
								        </tr>
								        <tr>
								            <td>File</td>
								            <td>View / Download</td>
								            <td>Allows users to view or download the associated task file.</td>
								        </tr>
								        <tr>
								            <td>Task Creation Date</td>
								            <td>12-04-2026 10:00 AM</td>
								            <td>Date and time when the task was created in the system.</td>
								        </tr>
								        <tr>
								            <td>Created By</td>
								            <td>Rahul, Amit</td>
								            <td>Name of the user who created the task.</td>
								        </tr>
								    </tbody>
								</table>
							</div>
						</div>
						</div>
					</div>
				</div>

				<div class="fota-section-two" id="cancel-task">
					<div class="container">
					<div class="fota-heading">
						<h2>Cancel Task</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>The platform allows users to cancel tasks efficiently. To remove tasks from the active list, simply select the desired tasks using the available checkboxes and click on the Cancel Tasks option.</p>
								<div class="fota-img1">
									<img src="<?=base_url('assets/wiki/fota/fota-tasks-cancel.webp')?>" alt="Fota Task Cancelled">
								</div>
								<br>
								<h4 id="cancelled-task-list">Cancelled Task List</h4><br>
								<p>Once cancelled, these tasks are no longer active and can be accessed separately under the Cancelled Task List tab for reference and tracking.</p>
								<div class="fota-img1">
									<img src="<?=base_url('assets/wiki/fota/fota-tasks-cancelled-list.webp')?>" alt="Fota Tasks Cancelled List">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="task-details">
					<div class="container">
					<div class="fota-heading">
						<h2>Task Details</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>Clicking on a Task ID opens a detailed view of the selected task. This section presents all relevant information in a well-organized tabular format, including IMEI, CCID, model, current status, attempt count, completion date, and the last update time (last data received).</p>
							</div>
							<div class="fota-img1">
									<img src="<?=base_url('assets/wiki/fota/fota-task-details.webp')?>" alt="Fota Task Details">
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
									            <td>Serial number used to identify each record in the task details list.</td>
									        </tr>
									        <tr>
									            <td>IMEI</td>
									            <td>xxxxxxxxxx3456</td>
									            <td>Unique identifier of the device associated with the task.</td>
									        </tr>
									        <tr>
									            <td>CCID</td>
									            <td>xxxxxxxxxxxx2223</td>
									            <td>SIM card identifier used for communication in the device.</td>
									        </tr>
									        <tr>
									            <td>Model</td>
									            <td>EC400</td>
									            <td>Specifies the model of the device on which the task is executed.</td>
									        </tr>
									        <tr>
									            <td>Command Sent</td>
									            <td>$MSG,GSMVERSION</td>
									            <td>The command that is sent to the device for execution.</td>
									        </tr>
									        <tr>
									            <td>Custom Command Result</td>
									            <td>ATL V2.1 | GSM: MG2260-C_2.4.0</td>
									            <td>Displays the response or output received from the device after executing the command.</td>
									        </tr>
									        <tr>
									            <td>Status</td>
									            <td>Done / Failed / Pending</td>
									            <td>Indicates whether the task execution was successful, failed, or still in progress.</td>
									        </tr>
									        <tr>
									            <td>Attempt Count</td>
									            <td>1/3</td>
									            <td>Shows the number of attempts made versus the total allowed attempts for the task.</td>
									        </tr>
									        <tr>
									            <td>Task Completion Date</td>
									            <td>12-04-2026 10:10 AM</td>
									            <td>Date and time when the task execution was completed.</td>
									        </tr>
									        <tr>
									            <td>Last Updation</td>
									            <td>12-04-2026 10:09 AM</td>
									            <td>Displays the last time data was received or updated from the device.</td>
									        </tr>
									    </tbody>
									</table>
								</div>
								<br><br>
								<p>Users also have the option to download task details in Excel or CSV format for reporting and analysis purposes.</p>
							<div class="fota-img1">
									<img src="<?=base_url('assets/wiki/fota/fota-task-detail-download.webp')?>" alt="Fota Tasks Detail Download">
								</div>
						</div>
					</div>
				</div>
			</div>

			<div class="fota-section-two" id="recreate-task">
					<div class="container">
					<div class="fota-heading">
						<h2>Recreate Task</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="fota-subheading">
								<p>In case a task fails, it can be quickly recreated without navigating to the device page. Users can select the failed task, choose the required devices using checkboxes, and proceed by clicking the Recreate Task option for seamless task execution.</p>
							</div>
							<div class="fota-img1">
									<img src="<?=base_url('assets/wiki/fota/fota-task-recreate.webp')?>" alt="Fota Task Recreate">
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
		