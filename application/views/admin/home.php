<!DOCTYPE html>
<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta charset="utf-8">
  <title>Dashboard | Atlanta Systems</title>
  <?php include('header.php');?>
  <!-- Page Content -->
  <div class="content-1 container-fluid">
    <div class="jumbotron">
      <h2>Welcome to the Admin Dashboard</h2>
      <p>Manage your wiki, products, blogs, jobs, and more.</p>
    </div>
  </div>

  <div class="container">
    <div class="row no-gutter">
      <?php if ($this->session->userdata('role') == 'super_admin'): ?>
      <div class="col-md-3">
        <div class="card_bx">
          <h3>Total No. Of Product Categories</h3>
          <?=anchor("admin/page/view-product-category",$category)?>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card_bx">
          <h3>Total No. Of Products</h3>
          <?=anchor("admin/page/view-products",$product)?>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card_bx">
          <h3>Total No. Of Jobs Posted</h3>
          <?=anchor("admin/page/view-jobs",$job)?>
        </div>
      </div>
      <?php endif;?>
      <div class="col-md-3">
        <div class="card_bx">
          <h3>Jobs Application</h3>
          <?=anchor("admin/page/job_application",$career)?>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card_bx">
          <h3>Total No. Of Quotation Received</h3>
          <?=anchor("admin/page/quotation",$quotation)?>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card_bx">
          <h3>Total No. Of Wiki Posted</h3>
          <?=anchor("admin/page/view-wiki",$wiki)?>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card_bx">
          <h3>Cookie Consents Accepted</h3>
          <?=anchor("admin/page/view-cookie",$cookie)?>
        </div>
      </div>
    </div>
  </div>
<?php include('footer.php')?>
