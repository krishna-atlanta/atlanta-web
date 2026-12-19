<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Cookie Consents</title>
	<?php include('header.php')?>

	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4>Cookie Consents</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Cookie / Cookie Consent
				</p>
			</div>
		</div>
	</div>

	<div class="container">
		<?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
    	<button type="button" class="close" data-dismiss="alert">&times;</button>
        <?= $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">
    	<button type="button" class="close" data-dismiss="alert">&times;</button>
        <?= $this->session->flashdata('error'); ?>
    </div>
<?php endif; ?>


		<?php $for_err = $this->session->flashdata('feedback');
			$for_class = $this->session->flashdata('feedback_class');
			if($for_err):
		?>
				<div class="alert alert-dismissible <?=$for_class?>">
	  			<button type="button" class="close" data-dismiss="alert">&times;</button>
	  		<?=$for_err;?>
				</div>
		<?php endif;?>
	</div>
	
	<!-- Static Table Start -->
        <div class="data-table-area mg-b-15">
            <div class="container">
                <div class="row row-back">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="sparkline13-list">
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                    <!-- <div id="toolbar">
                                        <select class="form-control dt-tb">
											<option value="">Export Basic</option>
											<option value="all">Export All</option>
											<option value="selected">Export Selected</option>
										</select>
                                    </div> -->
                                    <?=form_open("crud/multiple_cookie_delete",["name"=>"bulk_action_form","onSubmit"=>"return delete_confirm();"])?>
                                    	<input type="submit" class="btn btn-danger" name="bulk_delete_submit" value="DELETE"/>
	                                    <table id="table" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-show-export="true" data-export-types='["csv", "excel"]' class="table table-striped">
	                                        <thead>
	                                            <tr>
	                                                <th data-field="state"><input type="checkbox" id="select_all" value="" /></th>
	                                                <th data-field="id">ID</th>
	                                                <th data-field="consent_id" data-editable="true">Consent ID</th>
	                                                <th data-field="necessary" data-editable="true">Necessary</th>
	                                                <th data-field="analytics" data-editable="true">Analytics</th>
	                                                <th data-field="marketing" data-editable="true">Marketing</th>
	                                                <th data-field="functional" data-editable="true">Functional</th>
	                                                <th data-field="url" data-editable="true">URL</th>
	                                                <th data-field="ip" data-editable="true">IP Address</th>
	                                                <th data-field="accepted_at" data-editable="true">Accepted At</th>
	                                                <th data-field="latitude" data-editable="true">Latitude</th>
	                                                <th data-field="longitude" data-editable="true">Longitude</th>
	                                                <th data-field="location" data-editable="true">Location</th>
	                                            </tr>
	                                        </thead>
	                                        <tbody>
												<?php $ress = $this->fetch->fetch_all('cookie_consents');
													  if(count($ress)):
														$i=1;
														 foreach($ress as $row):
												?>
	                                            <tr>
	                                                <td><input type="checkbox" name="checked_id[]" value="<?php echo $row->id ?>" class="checkbox" /></td>
	                                                <td><?=$i++;?></td>
	                                                <td><?=$row->consent_id;?></td>
	                                                <td><?php if($row->necessary=='1'){echo "Accepted";} else{echo "Declined";}?></td>
	                                                <td><?php if($row->analytics=='1'){echo "Accepted";} else{echo "Declined";}?></td>
	                                                <td><?php if($row->marketing=='1'){echo "Accepted";} else{echo "Declined";}?></td>
	                                                <td><?php if($row->functional=='1'){echo "Accepted";} else{echo "Declined";}?></td>
	                                                <td><?=$row->url;?></td>
	                                                <td><?=$row->user_ip;?></td>
	                                                <td><?=$row->accepted_at;?></td>
	                                                <td><?=$row->latitude;?></td>
	                                                <td><?=$row->longitude;?></td>
	                                                <td><?=$row->address;?></td>
	                                            </tr>
												<?php endforeach;endif;?>
	                                        </tbody>
	                                    </table>
                                    <?=form_close();?>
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
		function delete_confirm(){
		    if($('.checkbox:checked').length > 0){
		        var result = confirm("Are you sure to delete selected users?");
		        if(result){
		            return true;
		        }else{
		            return false;
		        }
		    }else{
		        alert('Select at least 1 record to delete.');
		        return false;
		    }
		}

		$(document).ready(function(){
		    $('#select_all').on('click',function(){
		        if(this.checked){
		            $('.checkbox').each(function(){
		                this.checked = true;
		            });
		        }else{
		             $('.checkbox').each(function(){
		                this.checked = false;
		            });
		        }
		    });
			
		    $('.checkbox').on('click',function(){
		        if($('.checkbox:checked').length == $('.checkbox').length){
		            $('#select_all').prop('checked',true);
		        }else{
		            $('#select_all').prop('checked',false);
		        }
		    });
		});
	</script>