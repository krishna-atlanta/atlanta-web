<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>View Partner Application</title>
	<?php include('header.php')?>
	<?php include('sidebar.php')?>
	
	<div class="breadcome-area">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="breadcome-list">
						<div class="row">
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
								<ul class="breadcome-menu">
									<li><a href="#">Home</a> <span class="bread-slash">/</span>
									</li>
									<li><span class="bread-blod">View Partner Application</span>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
    </div>
	<?php $for_err = $this->session->flashdata('feedback');
		  $for_class = $this->session->flashdata('feedback_class');
		  if($for_err):
	?>
	<div class="alert alert-dismissible <?=$for_class?>">
	  <button type="button" class="close" data-dismiss="alert">&times;</button>
	  <?=$for_err;?>
	</div>
	<?php endif;?>
	
	<!-- Static Table Start -->
        <div class="data-table-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="sparkline13-list">
                            <div class="sparkline13-hd">
                                <div class="main-sparkline13-hd">
                                    <h1>View <span class="table-project-n">Partner Application</span></h1>
                                </div>
                            </div>
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                    <div id="toolbar">
                                        <select class="form-control dt-tb">
											<option value="">Export Basic</option>
											<option value="all">Export All</option>
											<option value="selected">Export Selected</option>
										</select>
                                    </div>
                                    <table id="table" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true"
                                        data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar">
                                        <thead>
                                            <tr>
                                                <th data-field="state" data-checkbox="true"></th>
                                                <th data-field="id">ID</th>
                                                <th data-field="enquiry" data-editable="true">Enquiry</th>
                                                <th data-field="name" data-editable="true">Name</th>
                                                <th data-field="email" data-editable="true">Email</th>
                                                <th data-field="contact" data-editable="true">Contact</th>
                                                <th data-field="company" data-editable="true">Company</th>
                                                <th data-field="subject" data-editable="true">Subject</th>
                                                <th data-field="message" data-editable="true">Message</th>
                                                <th data-field="date" data-editable="true">Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php $ress = $this->fetch->fetch_all_latest('partner');
												  if(count($ress)):
													$i=1;
													 foreach($ress as $row):
											?>
                                            <tr>
                                                <td></td>
                                                <td><?=$i++;?></td>
                                                <td><?=$row->enquiry;?></td>
                                                <td><?=$row->name;?></td>
                                                <td><?=$row->email;?></td>
                                                <td><?=$row->contact;?></td>
                                                <td><?=$row->company;?></td>
                                                <td><?=$row->subject;?></td>
                                                <td><?=$row->message;?></td>
                                                <td><?=$row->datetime;?></td>
                                            </tr>
											<?php endforeach;endif;?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Static Table End -->
	
	
	
	<?php include('footer.php')?>
	<script>
		$(document).ready(function() {
		  var table = $('#table').DataTable({
			language: {
			  searchPlaceholder: "Search Results",
			},
			"lengthMenu": [
			  [5, 10, 25, 50, 100, -1],
			  [5, 10, 25, 50, 100, "All"]
			],
			"autoWidth": true,
			"responsive": true,
			"lengthChange": true,
			"ordering": true,
			columnDefs: [{
			  targets: [1, 4],
			  createdCell: function(cell) {
				var $cell = $(cell);


				$(cell).contents().wrapAll("<div class='content'></div>");
				var $content = $cell.find(".content");

				$(cell).append($("<button>Read more</button>"));
				$btn = $(cell).find("button");

				$content.css({
				  "height": "50px",
				  "overflow": "hidden"
				})
				$cell.data("isLess", true);

				$btn.click(function() {
				  var isLess = $cell.data("isLess");
				  $content.css("height", isLess ? "auto" : "50px")
				  $(this).text(isLess ? "Read less" : "Read more")
				  $cell.data("isLess", !isLess)

				})
			  }
			}]
		  });

		  //Moving Table Filtering Search Bar To A Table Header.
		  $('#tableSearch').html($('.dataTables_filter'));
		  //Moving Results Per Page DropDown Menu To A Table Header.
		  $('#tablePerPage').html($('#table_length'));
		});
	</script>
	