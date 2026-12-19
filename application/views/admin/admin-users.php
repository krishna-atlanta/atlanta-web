<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Manage Admins</title>
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
	<style>
		.bg-primary{
			background-color: #1d2250 !important;
		}
	</style>
	<?php include('header.php')?>

	<div class="content container">
		<div class="row">
			<div class="col-md-6">
				<h4>
			<button type="button" class="btn btn-outline-secondary" onclick="window.history.back();"><i class="fa fa-arrow-left"></i>Back</button> Manage Admins</h4>
			</div>
			<div class="col-md-6">
				<p align="right">
					<?=anchor("admin/home","Home")?> / Manage Users / Manage Admins
				</p>
			</div>
		</div>
	</div>

	<!-- Static Table Start -->
        <div class="data-table-area mg-b-15">
            <div class="container">
                <div class="row row-back">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
						<div align="right" style="margin-bottom:10px;">
							<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addRoleModal">Add Role</button>
							<button type="button" class="btn btn-danger" id="deleteSelected">Delete Selected</button>
						</div>
                        <div class="sparkline13-list">
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                    <table id="table" class="table table-striped table-bordered">
										<thead>
                                            <tr>
                                               <th width="50"><input type="checkbox" id="select_all"></th>												
                                                <th data-field="real_id" data-visible="false">User ID</th>
                                                <th data-field="id">ID</th>
                                                <th data-field="fullname" data-editable="true">Full Name</th>
                                                <th data-field="username" data-editable="true">Username</th>
                                                <th data-field="role" data-editable="true">Role</th>
                                                <th data-field="action">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php $ress = $this->fetch->fetch_all('admin');
												  if(count($ress)):
													$i=1;
													 foreach($ress as $row):
											?>
                                            <tr id="row_<?=$row->id;?>">
												<td>
												 <?php if($row->role!="super_admin"){ ?>
													<input type="checkbox" class="checkbox" value="<?=$row->id;?>">
												 <?php } ?></td>
                                                <td><?=$row->id;?></td>
												<td><?=$i++;?></td>
                                                <td><?=$row->name;?></td>
                                                <td><?=$row->username;?></td>
                                                <td><?=$row->role;?></td>
                                                <td>
													<?php $edit='<i class="fas fa-pencil" aria-hidden="true"></i>';
													
														  $trash='<i class="fas fa-trash" aria-hidden="true"></i>';
													?>

													<button type="button" class="btn btn-primary btn-sm editRoleBtn" data-id="<?=$row->id;?>"><i class="fas fa-pencil-alt"></i></button>
													&nbsp;
													<?php 
														if($row->role!="super_admin"){
															echo anchor("crud/roles_delete/{$row->id}",$trash,['class'=>'pd-setting-ed','title'=>'Delete']);
														}
														else{
															
														}
													?>                    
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
	
		<!-- Add Role Modal -->
		<div class="modal fade" id="addRoleModal" tabindex="-1">
			<div class="modal-dialog modal-md">
				<div class="modal-content">
					<!-- HEADER -->
					<div class="modal-header bg-primary text-white">
						<h4 class="modal-title">Add New Role</h4>

						<!-- <button type="button" class="close text-white" data-dismiss="modal">&times;</button> -->
					</div>

					<!-- BODY -->
					<div class="modal-body">
						<form id="addRoleForm">
							<div class="row">
								<!-- NAME -->
								<div class="col-md-6">
									<div class="form-group">
										<label> Full Name </label>

										<input type="text" class="form-control" name="name" id="name" />

										<small class="text-danger" id="nameError"> </small>
									</div>
								</div>

								<!-- EMAIL -->
								<div class="col-md-6">
									<div class="form-group">
										<label> Email Address </label>

										<input type="email" class="form-control" name="email" id="email" />

										<small class="text-danger" id="emailError"> </small>
									</div>
								</div>

								<!-- PASSWORD -->
								<div class="col-md-6">
									<div class="form-group">
										<label> Password </label>
										<div class="position-relative">
											<input type="password" class="form-control pr-5" name="pwd" id="pwd" />
											<span class="togglePassword" data-target="#pwd" style="position:absolute;right:8%;top:55%;transform:translateY(-50%);cursor:pointer;z-index:5;"><i class="fa fa-eye"></i></span>
										</div>
										<small class="text-danger" id="pwdError"> </small>
									</div>
								</div>

								<!-- CONFIRM -->
								<div class="col-md-6">
									<div class="form-group">
										<label> Confirm Password </label>
										<div class="position-relative">
											<input type="password" class="form-control pr-5" name="cpwd" id="cpwd" />
											<span class="togglePassword" data-target="#cpwd" style="position:absolute;right:8%;top:55%;transform:translateY(-50%);cursor:pointer;z-index:5;"><i class="fa fa-eye"></i></span>
										</div>
										<small class="text-danger" id="cpwdError"> </small>
									</div>
								</div>

								<!-- ROLE -->
								<div class="col-md-12">
									<div class="form-group">
										<label> Assign Role </label>

										<select class="form-control" name="roles" id="roles">
											<option value="">Select Role</option>

											<option value="admin">Admin</option>
										</select>

										<small class="text-danger" id="rolesError"> </small>
									</div>
								</div>
							</div>
						</form>
					</div>

					<!-- FOOTER -->
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

						<button type="button" class="btn btn-primary" id="saveRoleBtn">Add Role</button>
					</div>
				</div>
			</div>
		</div>

		<!-- EDIT ROLE MODAL -->
		<div class="modal fade" id="editRoleModal" tabindex="-1">
			<div class="modal-dialog modal-md">
				<div class="modal-content">
					<!-- HEADER -->
					<div class="modal-header bg-primary text-white">
						<h4 class="modal-title">Edit Role</h4>

						<button type="button" class="close text-white" data-dismiss="modal">&times;</button>
					</div>

					<!-- BODY -->
					<div class="modal-body">
						<form id="editRoleForm">
							<input type="hidden" name="id" id="edit_id" />

							<div class="row">
								<!-- NAME -->
								<div class="col-md-6">
									<div class="form-group">
										<label> Full Name </label>

										<input type="text" class="form-control" name="name" id="edit_name" />

										<small class="text-danger" id="edit_nameError"> </small>
									</div>
								</div>

								<!-- EMAIL -->
								<div class="col-md-6">
									<div class="form-group">
										<label> Email </label>

										<input type="email" class="form-control" name="email" id="edit_email" />

										<small class="text-danger" id="edit_emailError"> </small>
									</div>
								</div>

								<!-- PASSWORD -->
								<div class="col-md-6">
									<div class="form-group">
										<label> New Password </label>
										<div class="position-relative">
											<input type="password" class="form-control pr-5" name="pwd" id="edit_pwd" />
											<span class="togglePassword" data-target="#edit_pwd" style="position:absolute;right:8%;top:55%;transform:translateY(-50%);cursor:pointer;z-index:5;"><i class="fa fa-eye"></i></span>
										</div>
										<small class="text-danger" id="edit_pwdError"> </small>
									</div>
								</div>

								<!-- CONFIRM -->
								<div class="col-md-6">
									<div class="form-group">
										<label> Confirm Password </label>
										<div class="position-relative">
											<input type="password" class="form-control pr-5" name="cpwd" id="edit_cpwd" />
											<span class="togglePassword" data-target="#edit_cpwd" style="position:absolute;right:8%;top:55%;transform:translateY(-50%);cursor:pointer;z-index:5;"><i class="fa fa-eye"></i></span>
										</div>
										<small class="text-danger" id="edit_cpwdError"> </small>
									</div>
								</div>
							</div>
						</form>
					</div>

					<!-- FOOTER -->
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

						<button type="button" class="btn btn-primary" id="updateRoleBtn">Update Role</button>
					</div>
				</div>
			</div>
		</div>
	
	<?php include('footer.php')?>
	<script>
		// =====================
		// TOGGLE PASSWORD
		// =====================

		$(document).on(
			'click',
			'.togglePassword',
			function(){

				let input = $(
					$(this).data('target')
				);

				let icon =
				$(this).find('i');

				if(
					input.attr('type') ==
					'password'
				){

					input.attr(
						'type',
						'text'
					);

					icon.removeClass(
						'fa-eye'
					);

					icon.addClass(
						'fa-eye-slash'
					);

				}else{

					input.attr(
						'type',
						'password'
					);

					icon.removeClass(
						'fa-eye-slash'
					);

					icon.addClass(
						'fa-eye'
					);
				}

			}
		);
	</script>

	<!--datatable-->
	<script>

		$(document).ready(function(){

			$('#table').DataTable({

				responsive:true,

				dom:'Bfrtip',

				buttons:[

					{

						extend:'csvHtml5',

						text:'Export CSV',

						className:
						'btn btn-info'

					}

				]

			});

		});
	</script>

	<script>

// =====================
// SELECT ALL
// =====================

$(document).on(
    'change',
    '#select_all',
    function(){

        $('.checkbox')
        .prop(

            'checked',

            $(this)
            .prop('checked')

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

</script>
	
	<!--- add role ajax --->
	<script>

$(document).ready(function(){

    // =====================
    // ADD ROLE AJAX
    // =====================

    $("#saveRoleBtn").click(function(){

        // clear errors
        $(".text-danger").html('');

        // ajax
        $.ajax({

            url:
            "<?=base_url(
            'crud/addroles'
            );?>",

            type:"POST",

            data:
            $("#addRoleForm")
            .serialize(),

            dataType:"json",

            success:function(data){

                // validation
                if(
                    data.status ==
                    'validation_error'
                ){

                    if(data.errors.name){

                        $("#nameError")
                        .html(
                            data.errors.name
                        );
                    }

                    if(data.errors.email){

                        $("#emailError")
                        .html(
                            data.errors.email
                        );
                    }

                    if(data.errors.pwd){

                        $("#pwdError")
                        .html(
                            data.errors.pwd
                        );
                    }

                    if(data.errors.cpwd){

                        $("#cpwdError")
                        .html(
                            data.errors.cpwd
                        );
                    }

                    if(data.errors.roles){

                        $("#rolesError")
                        .html(
                            data.errors.roles
                        );
                    }

                    return;
                }

                // success
                if(
                    data.status ==
                    'success'
                ){

                    Swal.fire({

                        icon:'success',

                        title:'Success',

                        text:data.message,

                        timer:1500,

                        showConfirmButton:false

                    });

                    $("#addRoleForm")[0]
                    .reset();

                    $("#addRoleModal")
                    .modal('hide');

                    setTimeout(function(){

                        location.reload();

                    },1500);

                    return;
                }

                // error
                Swal.fire({

                    icon:'error',

                    title:'Error',

                    text:data.message

                });

            }

        });

    });

});
</script>

<script>

// =====================
// OPEN EDIT MODAL
// =====================

$(document).on(
    'click',
    '.editRoleBtn',
    function(){

        let id =
        $(this).data('id');

        $.ajax({

            url:
            "<?=base_url(
            'crud/get_role_ajax'
            );?>",

            type:"POST",

            data:{id:id},

            dataType:"json",

            success:function(data){

                if(
                    data.status ==
                    'success'
                ){

                    $("#edit_id")
                    .val(data.data.id);

                    $("#edit_name")
                    .val(data.data.name);

                    $("#edit_email")
                    .val(data.data.username);

                    $("#editRoleModal")
                    .modal('show');

                }

            }

        });

    }
);




// =====================
// UPDATE ROLE AJAX
// =====================

$("#updateRoleBtn").click(function(){

    // clear errors
    $("#editRoleModal .text-danger")
    .html('');

    $.ajax({

        url:
        "<?=base_url(
        'crud/update_role_ajax'
        );?>",

        type:"POST",

        data:
        $("#editRoleForm")
        .serialize(),

        dataType:"json",

        success:function(data){

            // validation
            if(
                data.status ==
                'validation_error'
            ){

                if(data.errors.name){

                    $("#edit_nameError")
                    .html(
                        data.errors.name
                    );
                }

                if(data.errors.email){

                    $("#edit_emailError")
                    .html(
                        data.errors.email
                    );
                }

				if(data.errors.pwd){
					$("#edit_pwdError")
					.html(
						data.errors.pwd
					);
				}

				if(data.errors.cpwd){
					$("#edit_cpwdError")
					.html(
						data.errors.cpwd
					);
				}

                return;
            }

            // success
            if(
                data.status ==
                'success'
            ){

                Swal.fire({

                    icon:'success',

                    title:'Success',

                    text:data.message,

                    timer:1500,

                    showConfirmButton:false

                });

                $("#editRoleModal")
                .modal('hide');

                setTimeout(function(){

                    location.reload();

                },1500);

                return;
            }

            // error
            Swal.fire({

                icon:'error',

                title:'Error',

                text:data.message

            });

        }

    });

});

</script>