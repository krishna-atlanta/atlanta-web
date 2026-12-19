<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>View Quotation</title>

	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
	<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

	<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">	
	<?php include('header.php')?>

	<style>
		table.dataTable {
    width:100% !important;
}

.dataTables_wrapper {
    overflow-x:auto;
}

@media(max-width:768px){

    #quotationTable{
        display:block;
        overflow-x:auto;
        white-space:nowrap;
    }

    .dt-buttons{
        margin-bottom:10px;
    }

    .dt-buttons .btn{
        margin-bottom:5px;
    }

}
		table {
    width: 100%;
}

.email {
    max-width: 150px;
    word-break: break-all;
}

.message-box {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    max-width: 500px;
}

.message-box.expanded {
    -webkit-line-clamp: unset;
}

.read-more-btn {
    color: blue;
    cursor: pointer;
    font-size: 12px;
}

@media (max-width: 768px) {

    .email {
        max-width: 120px;
        font-size: 12px;
    }

    .message-box {
        max-width: 200px;
    }

    table {
        font-size: 12px;
    }

}
	</style>
	

	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4>View Quotation</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Quotation / View Quotation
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
                                    	<button type="button" class="btn btn-danger" id="deleteSelected">Delete Selected</button>
	                                    <table id="quotationTable" class="table table-striped table-bordered">
	                                        <thead>
	                                            <tr>
	                                                <th width="50"><input type="checkbox" id="select_all"></th>
													<th data-field="real_id" data-visible="false">Real ID</th>
													<th data-field="sr_no">ID</th>
	                                                <th data-field="full_name" data-editable="true">Full Name</th>
	                                                <th data-field="mobile_number" data-editable="true">Mobile Number</th>
	                                                <th data-field="email" data-editable="true">Email</th>
	                                                <th data-field="location" data-editable="true">Location</th>
	                                                <th data-field="company_name" data-editable="true">Company Name</th>
	                                                <th data-field="message" data-editable="true">Message</th>
	                                                <th data-field="product_name" data-editable="true">Product Name</th>
	                                                <th data-field="date" data-editable="true">Date</th>
													<th width="100">Action</th>
	                                            </tr>
	                                        </thead>
	                                        <tbody>
												<?php $ress = $this->fetch->fetch_all('quotation');
													  if(count($ress)):
														$i=1;
														 foreach($ress as $row):
												?>
	                                            <tr id="row_<?=$row->id;?>">
	                                                <td><input type="checkbox" class="checkbox" value="<?=$row->id;?>"></td>
                                                	<td><?=$row->id;?></td>
	                                                <td><?=$i++;?></td>
	                                                <td><?=$row->full_name;?></td>
	                                                <td><?=$row->mobile_no;?></td>
	                                                <td><?=$row->email;?></td>
	                                                <td><?=$row->location;?></td>
	                                                <td><?=$row->company_name;?></td>
	                                                <td> 
	                                                	<div class="message-box">
	                                                		<?=$row->message;?>
	                                                	</div>
	                                                </td>
	                                                <td><?=$row->product_name;?></td>
	                                                <td><?=$row->date;?></td>
													<td>
														<?php													
															$trash='<i class="fas fa-trash" aria-hidden="true"></i>';
														?>
														<a href="javascript:void(0)" class="pd-setting-ed delete_single" data-id="<?=$row->id;?>" title="Delete"><?=$trash;?></a>                     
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

	<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- Buttons (Export) -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

<!-- Required for export -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

	<script>

$(document).ready(function(){

    // =====================
    // DATATABLE
    // =====================

    let table =
    $('#quotationTable')
    .DataTable({

        dom: 'Bfrtip',

        buttons: [

            {

                extend:'excelHtml5',

                text:'Export Excel',

                className:
                'btn btn-success'

            },

            {

                extend:'csvHtml5',

                text:'Export CSV',

                className:
                'btn btn-info'

            }

        ],

        pageLength:10,

        responsive:{
			details:true
		},

        autoWidth:false

    });




    // =====================
    // SELECT ALL
    // =====================

   $(document).on(
    'click',
    '#select_all',
    function(){

        $('.checkbox')
        .prop(
            'checked',
            this.checked
        );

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

                title:'Are you sure?',

                text:
                'Record will be deleted',

                icon:'warning',

                showCancelButton:true,

                confirmButtonColor:'#d33',

                cancelButtonColor:'#3085d6',

                confirmButtonText:
                'Yes, delete it!'

            }).then((result)=>{

                if(result.isConfirmed){

                    $.ajax({

                        url:
                        "<?=base_url('crud/delete_single_record')?>",

                        type:"POST",

                        data:{

                            id:id,

                            table:'quotation'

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

                                    text:data.message

                                });
                            }
                        },

                        error:function(){

                            Swal.fire({

                                icon:'error',

                                title:'Error',

                                text:
                                'Something went wrong'

                            });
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

        // confirm
        Swal.fire({

            title:'Are you sure?',

            text:
            'Selected records will be deleted',

            icon:'warning',

            showCancelButton:true,

            confirmButtonColor:'#d33',

            cancelButtonColor:'#3085d6',

            confirmButtonText:
            'Yes, delete them!'

        }).then((result)=>{

            if(result.isConfirmed){

                $.ajax({

                    url:
                    "<?=base_url('crud/delete_multiple_records')?>",

                    type:"POST",

                    data:{

                        ids:ids,

                        table:'quotation'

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

                                text:data.message

                            });
                        }
                    },

                    error:function(){

                        Swal.fire({

                            icon:'error',

                            title:'Error',

                            text:
                            'Something went wrong'

                        });
                    }

                });

            }

        });

    });




    // =====================
    // READ MORE
    // =====================

    function applyReadMore(){

        $('.message-box')
        .each(function(){

            if(
                $(this)
                .next(
                    '.read-more-btn'
                )
                .length === 0
            ){

                if(
                    this.scrollHeight >
                    this.clientHeight
                ){

                    $(this).after(

                        '<span class="read-more-btn">'+
                        'Read More'+
                        '</span>'

                    );
                }
            }

        });

    }

    applyReadMore();




    $(document).on(
        'click',
        '.read-more-btn',
        function(){

            let box =
            $(this)
            .prev('.message-box');

            if(
                box.hasClass(
                    'expanded'
                )
            ){

                box.removeClass(
                    'expanded'
                );

                $(this).text(
                    'Read More'
                );

            }else{

                box.addClass(
                    'expanded'
                );

                $(this).text(
                    'Read Less'
                );
            }

        }
    );

});

</script>