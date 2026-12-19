<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>View FAQs</title>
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
									<li><span class="bread-blod">View FAQs</span>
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
                                    <h1>View <span class="table-project-n">FAQs</span></h1>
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
                                                <th data-field="question" data-editable="true">Question</th>
                                                <th data-field="answer" data-editable="true">Answer</th>
                                                <th data-field="status" data-editable="true">Status</th>
                                                <th data-field="action">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php $ress = $this->fetch->fetch_all('faq');
												  if(count($ress)):
													$i=1;
													 foreach($ress as $row):
											?>
											
                                            <tr>
                                                <td></td>
                                                <td><?=$i++;?></td>
                                                <td><?=$row->question;?></td>
                                                <td><?=$row->answer;?></td> 
												<td>
													<?php $status = $row->status;
														if($status==="1"){
															echo "Active";
														}
														else{
															echo "Disable";
														}
													?>
												</td>
                                                <td>
													<?php $edit='<i class="fa fa-pencil-square-o" aria-hidden="true"></i>';
													
														  $trash='<i class="fa fa-trash-o" aria-hidden="true"></i>';
													
													?>
													<a href="javascript:;" class="pd-setting-ed edit"  data-toggle="modal" data-target="#edit" data-id="<?php echo $row->id?>" data-question="<?php echo $row->question?>" data-answer="<?php echo $row->answer?>" data-answer="<?php echo $row->status?>"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
													&nbsp;&nbsp;
													<?=anchor("crud/faq_delete/{$row->id}",$trash,['class'=>'pd-setting-ed','title'=>'Delete']);?>                                         
													
                                        		</td>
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
	<script>
		$(document).ready(function(){
			$(document).on('click', '.edit', function(){
				var id = $(this).data('id');      
				var question = $(this).data('question');      
				var answer = $(this).data('answer'); 
				var status = $(this).data('status');


				$('#edit').modal('show');
				$('input#id').val(id);  
				$('input#question').val(question);  
				$('input#answer').val(answer); 
				$('input#status').val(status);  
			});
		});
	 </script>
	
	<!-- Edit Modal-->
    <div class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <center><h4 class="modal-title" id="myModalLabel">Edit FAQs</h4></center>
                </div>
					<?=form_open("crud/faq_update")?>
                		<div class="modal-body">
							<div class="container-fluid">
								<div class="row" style="border: 1px solid #e5e6e7">
									<div class="col-md-5 col-lg-5 col-xs-5 col-sm-5" style="border-right: 1px solid #e5e6e7">
										<span class="input-group-addon" style="padding: 12px 0; border: none;white-space: break-spaces !important;">Question:</span>
									</div>
									<div class="col-md-7 col-lg-7 col-xs-7 col-sm-7">
										<input type="text" style="border: none" class="form-control" id="question" name="question">
									</div>
								</div>
								<br>
								<div class="row" style="border: 1px solid #e5e6e7">
									<div class="col-md-5 col-lg-5 col-xs-5 col-sm-5" style="border-right: 1px solid #e5e6e7">
										<span class="input-group-addon" style="padding: 12px 0; border: none;white-space: break-spaces !important;">Answer:</span>
									</div>
									<div class="col-md-7 col-lg-7 col-xs-7 col-sm-7">
										<input type="text" style="border: none" class="form-control" id="answer" name="answer">
									</div>
								</div>
								<br>
								<div class="row" style="border: 1px solid #e5e6e7">
									<div class="col-md-5 col-lg-5 col-xs-5 col-sm-5" style="border-right: 1px solid #e5e6e7">
										<span class="input-group-addon" style="padding: 12px 0; border: none;white-space: break-spaces !important;">Status:</span>
									</div>
									<div class="col-md-7 col-lg-7 col-xs-7 col-sm-7">
										<select name="status" style="border: none" class="form-control">
											<option value="1">Active</option>
											<option value="0">Disable</option>
										</select>
									</div>
								</div>
								<input type="hidden" name="id" id="id">
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> Cancel</button>
							<button type="submit" class="btn btn-success"><span class="glyphicon glyphicon-edit"></span> </i> Update</button>
						</div>
				<?=form_close()?>
            </div>
        </div>
    </div>
<!-- /.modal -->