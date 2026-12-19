<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>Add FAQs</title>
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
									<li><span class="bread-blod">Add FAQs</span>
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
	<div class="basic-form-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="sparkline8-list mt-b-30">
                            <div class="sparkline8-hd">
                                <div class="main-sparkline8-hd">
                                    <h1>Add FAQs Here</h1>
                                </div>
                            </div>
							<hr>
                            <div class="sparkline8-graph">
                                <div class="basic-login-form-ad">
                                    <?=form_open('crud/addfaq');?>
                                    	<div class="row">
											<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
												<div class="basic-login-inner">
													<div class="form-group-inner">
														<label>Question<span style="color: red">*</span></label>
														<?=form_input(['name'=>'question','class'=>'form-control','placeholder'=>'Enter Question','value'=>set_value('question')]);?>
														<span style="color: red"><?php echo form_error('question');?></span>
													</div>
												</div>
											</div>
										</div>
										<br>
										<div class="row">
											<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
												<div class="basic-login-inner">
													<div class="form-group-inner">
														<label>Answer<span style="color: red">*</span></label>
														<textarea class="form-control" name="answer" value="<?=set_value('answer')?>" placeholder="Enter Answer"></textarea>
														<span style="color: red"><?php echo form_error('question');?></span>
													</div>
												</div>
											</div>
										</div>
										
										<br>
										<div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="login-social-inner">
                                                <?= form_submit(['name'=>'submit','value'=>'Add FAQs','class'=>'button btn-social basic-ele-mg-b-10 facebook']);?>
												
                                            </div>
                                        </div>
                                    </div>
									<?=form_close();?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
	<?php include('footer.php')?>