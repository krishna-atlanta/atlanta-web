<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Cookie Consents</title>
	<?php include('header.php')?>

	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4>
			<button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> Manage Cookie Consents</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Cookie / Cookie Consent
				</p>
			</div>
		</div>
	</div>
	
	<!-- Static Table Start -->
        <div class="data-table-area mg-b-15">
            <div class="container">
                <div class="row row-back">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                	
                        <div class="sparkline13-list">
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                    <button type="button" class="btn btn-danger" id="deleteSelected"> Delete Selected</button>
	                                    <table id="table" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-show-export="true" data-export-types='["csv", "excel"]' class="table table-striped">
	                                        <thead>
	                                            <tr>
	                                                <th width="50"><input type="checkbox" id="select_all"></th>
	                                                <th data-field="id">S.NO</th>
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
													<th>Action</th>
	                                            </tr>
	                                        </thead>
	                                        <tbody>
												<?php $ress = $this->fetch->fetch_all('cookie_consents');
													  if(count($ress)):
														$i=1;
														 foreach($ress as $row):
												?>
	                                            <tr id="row_<?=$row->id;?>">
	                                                <td><input type="checkbox" value="<?php echo $row->id ?>" class="checkbox" /></td>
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
													<td><button type="button" class="btn btn-danger btn-sm delete_single" data-id="<?=$row->id;?>"><i class="fa fa-trash"></i></button></td>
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

$(document).ready(function(){

    // =====================
    // SELECT ALL
    // =====================

    $(document).on(
        'change',
        '#select_all',
        function(){

            $('.checkbox').prop(

                'checked',

                $(this).prop('checked')

            );

        }
    );



    // =====================
    // UNCHECK
    // =====================

    $(document).on(
        'change',
        '.checkbox',
        function(){

            if(
                !$(this).prop('checked')
            ){

                $('#select_all')
                .prop(
                    'checked',
                    false
                );
            }

        }
    );



    // =====================
    // SINGLE DELETE
    // =====================

    $(document).on(
        'click',
        '.delete_single',
        function(){

            let id =
            $(this).data('id');

            Swal.fire({

                title:'Delete record?',

                text:
                'This action cannot be undone.',

                icon:'warning',

                showCancelButton:true,

                confirmButtonColor:'#d33',

                confirmButtonText:'Delete'

            }).then((result)=>{

                if(result.isConfirmed){

                    $.ajax({

                        url:
                        "<?=base_url(
                        'crud/delete_single_record'
                        );?>",

                        type:"POST",

                        data:{

                            id:id,

                            table:
                            'cookie_consents'

                        },

                        dataType:"json",

                        success:function(data){

                            if(
                                data.status ==
                                'success'
                            ){

                                $("#row_"+id)
                                .fadeOut();

                                Swal.fire({

                                    icon:'success',

                                    title:'Deleted',

                                    text:
                                    'Record deleted successfully',

                                    timer:1500,

                                    showConfirmButton:false

                                });

                            }else{

                                Swal.fire({

                                    icon:'error',

                                    title:'Error',

                                    text:
                                    data.message

                                });

                            }

                        }

                    });

                }

            });

        }
    );



    // =====================
    // MULTIPLE DELETE
    // =====================

    $("#deleteSelected").click(function(){

        let ids = [];

        $(".checkbox:checked")
        .each(function(){

            ids.push($(this).val());

        });

        // no selection
        if(ids.length <= 0){

            Swal.fire({

                icon:'warning',

                title:'Warning',

                text:
                'Please select records'

            });

            return;
        }

        Swal.fire({

            title:'Delete selected records?',

            text:
            'This action cannot be undone.',

            icon:'warning',

            showCancelButton:true,

            confirmButtonColor:'#d33',

            confirmButtonText:'Delete'

        }).then((result)=>{

            if(result.isConfirmed){

                $.ajax({

                    url:
                    "<?=base_url(
                    'crud/delete_multiple_records'
                    );?>",

                    type:"POST",

                    data:{

                        ids:ids,

                        table:
                        'cookie_consents'

                    },

                    dataType:"json",

                    success:function(data){

                        if(
                            data.status ==
                            'success'
                        ){

                            $.each(

                                ids,

                                function(key,id){

                                    $("#row_"+id)
                                    .fadeOut();

                                }

                            );

                            Swal.fire({

                                icon:'success',

                                title:'Deleted',

                                text:
                                'Selected records deleted successfully',

                                timer:1500,

                                showConfirmButton:false

                            });

                        }else{

                            Swal.fire({

                                icon:'error',

                                title:'Error',

                                text:
                                data.message

                            });

                        }

                    }

                });

            }

        });

    });

});

</script>