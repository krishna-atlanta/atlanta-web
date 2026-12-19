<?php if($this->session->flashdata('feedback')){ ?>

<div class="alert <?php echo $this->session->flashdata('feedback_class'); ?> alert-dismissible fade show">

<?php echo $this->session->flashdata('feedback'); ?>

<button type="button" class="close" data-dismiss="alert">&times;</button>

</div>

<?php } ?>