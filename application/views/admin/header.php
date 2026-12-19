<?php  $currentURL = current_url();?>

<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
<meta http-equiv="Pragma" content="no-cache" />
<meta http-equiv="Expires" content="0" />

<link href="https://fonts.googleapis.com/css?family=Play:400,700" rel="stylesheet">
    <!-- Bootstrap CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/bootstrap.min.css')?>">
    <!-- Bootstrap CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/font-awesome.min.css')?>">
<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
    <!-- owl.carousel CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/owl.carousel.css')?>">
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/owl.theme.css')?>">
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/owl.transitions.css')?>">
    <!-- animate CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/animate.css')?>">
    <!-- normalize CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/normalize.css')?>">

  <link rel="stylesheet" href="<?=base_url('admin-assets/css/meanmenu.min.css')?>">
    <!-- main CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/main.css')?>">
  <!-- educate icon CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/educate-custon-icon.css')?>">
    <!-- morrisjs CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/morrisjs/morris.css')?>">
    <!-- mCustomScrollbar CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/scrollbar/jquery.mCustomScrollbar.min.css')?>">
    <!-- metisMenu CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/metisMenu/metisMenu.min.css')?>">
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/metisMenu/metisMenu-vertical.css')?>">
    <!-- calendar CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/calendar/fullcalendar.min.css')?>">
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/calendar/fullcalendar.print.min.css')?>">
  <!-- x-editor CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/editor/select2.css')?>">
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/editor/datetimepicker.css')?>">
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/editor/bootstrap-editable.css')?>">
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/editor/x-editor-style.css')?>">
    <!-- normalize CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/data-table/bootstrap-table.css')?>">
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/data-table/bootstrap-editable.css')?>">
    <!-- forms CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/form/all-type-forms.css')?>">
  <!-- summernote CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/summernote/summernote.css')?>">
    <!-- style CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/style.css')?>">
  
  <link href="https://fonts.googleapis.com/css?family=Lato" rel="stylesheet">
    <!-- responsive CSS
    ============================================ -->
    <link rel="stylesheet" href="<?=base_url('admin-assets/css/responsive.css')?>">
    <!-- modernizr JS
    ============================================ -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap.min.css">
    <script src="<?=base_url('admin-assets/js/vendor/modernizr-2.8.3.min.js')?>"></script>
<style>
  html, body {
  height: 100%;
  margin: 0;
  padding: 0;
  overflow-x: hidden;
}

body {
  background-color: #f5f5f5;
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}
  .navbar-inverse {
      background-color: #1d2250;
      border-color: #1d2250;
  }
  .navbar-inverse .navbar-brand,
  .navbar-inverse .navbar-nav > li > a {
      color: #fff;
  }
  .navbar-inverse .navbar-nav > li > a:hover,
  .navbar-inverse .navbar-brand:hover {
      color: #ffd700;
  }
  /* Dropdown menu styling */
  .dropdown-menu {
      background-color: #2c3175;
      border: none;
      border-radius: 0;
      min-width: 180px;
  }

  .dropdown-menu > li > a {
      color: #fff !important;
      padding: 10px 15px;
  }

  .dropdown-menu > li > a:hover {
      background-color: #41468d !important;
  }
  .navbar-right .dropdown-menu {
      background: #fff;
      min-width: 200px;
  }
  .navbar-right .dropdown-menu > li > a {
      color: #333;
  }
  .navbar-right .dropdown-menu > li > a:hover {
      background-color: #f0f0f0;
  }
  .content {
      margin-top: 70px;
      padding: 20px;
  }
  .content-1 {
      margin-top: 50px;
      padding: 0px;
      margin-left: 0;
      margin-right: 0;
  }
  .navbar-brand {
      padding: 11px 15px;
  }
  @media screen and (min-width: 768px) {
      .jumbotron {
          padding-top: 20px;
          padding-bottom: 20px;
      }
  }
  .card_bx {
      background: #fefefe;
      border-radius: 10px;
      padding: 20px;
  }

  .card_bx h3 {
      font-size: 15px;
  }

  .card_bx a {
      font-size: 30px;
  }

  .footer {
      background: #1d2250;
      margin-top: 3%;
      padding: 20px;
      margin-top: auto;
      width: 100%;
  }

  .footer p {
      margin-bottom: 0;
      color: #fff;
      text-align: center;
  }
  .row.no-gutter {
      margin-left: 0;
      margin-right: 0;
  }
  .row.no-gutter > [class*="col-"] {
      padding-left: 5px;
      padding-right: 5px;
      padding-top: 5px;
      padding-bottom: 5px;
  }
  .col-space {
      margin-bottom: 15px; /* space between rows */
  }
  .col-space > [class*="col-"] {
      margin-bottom: 15px;
  }
  .form-control{
      height: 40px !important;
      font-size: 13px !important;
      border-radius: 0 !important;
  }
  .row-back{
      background: #fff;
      padding: 10px 30px 30px;
      border-radius: 20px;
  }
  .footer {
  margin-top: auto;
  background: #1d2250; /* optional - your footer background */
  color: #fff; /* optional */
  text-align: center;
  padding: 10px 0;
}

.fixed-table-toolbar .dropdown-menu{
  color: #fff;
}
</style>

<!-- <script>
window.history.forward();
function noBack() {
    window.history.forward();
}
</script> -->

</head>
<!-- <body onload="noBack();" onpageshow="if (event.persisted) noBack();" onunload=""> -->
    <body>

  <!-- Navbar -->
  <nav class="navbar navbar-inverse navbar-fixed-top">
      <div class="container-fluid">
          <!-- Brand and toggle for mobile -->
          <div class="navbar-header">
              <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#adminNavbar">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
              <?php 
          $header_logo = base_url("assets/img/logo-white.svg");
          $logo_img = "<img class='main-logo' src='$header_logo' alt='' style='width:115px'/>";
          
          echo anchor("admin/home",$logo_img,["class"=>"navbar-brand"]);
          ?>
          </div>

          <!-- Navbar links -->
          <div class="collapse navbar-collapse" id="adminNavbar">
              <ul class="nav navbar-nav">
                  <li class="<?php if($currentURL==base_url('admin/home')){ echo 'active';} ?>">
                      <?=anchor("admin/home","Dashboard")?>
                  </li>
                  <?php if ($this->session->userdata('role') == 'super_admin'): ?>
                  <li class="dropdown <?php if($currentURL==base_url('admin/page/add-product-category') || $currentURL==base_url('admin/page/view-product-category') || $currentURL==base_url('admin/page/add-specification-category') || $currentURL==base_url('admin/page/view-specification-category') || $currentURL==base_url('admin/page/add-product') || $currentURL==base_url('admin/page/view-products') || $currentURL==base_url('admin/page/add-usecase') || $currentURL==base_url('admin/page/view-usecase')){ echo 'active';} ?>">
                      <a href="#" class="dropdown-toggle" data-toggle="dropdown">Manage Products <span class="caret"></span></a>
                      <ul class="dropdown-menu">
                          <li>
                              <?=anchor("admin/page/add-product-category","Add Product Category")?>
                          </li>
                          <li>
                              <?=anchor("admin/page/view-product-category?refresh=".time(),"View Product Category")?>
                          </li>
                          <li>
                              <hr>
                          </li>
                          <li>
                              <?=anchor("admin/page/add-specification-category","Add Product Specification Category")?>
                          </li>
                          <li>
                              <?=anchor("admin/page/view-specification-category?refresh=".time(),"View Product Specification Category")?>
                          </li>
                          <li>
                              <hr>
                          </li>
                          <li>
                              <?=anchor("admin/page/add-product","Add Product")?>
                          </li>
                          <li>
                              <?=anchor("admin/page/view-products?refresh=".time(),"View Product")?>
                          </li>
                          <li>
                              <hr>
                          </li>
                          <li>
                              <?=anchor("admin/page/add-usecase","Add Usecase")?>
                          </li>
                          <li>
                              <?=anchor("admin/page/view-usecase?refresh=".time(),"View Usecase")?>
                          </li>
                      </ul>
                  </li>
                  <li class="dropdown <?php if($currentURL==base_url('admin/page/add_wiki_category') || $currentURL==base_url('admin/page/view-wiki-category') || $currentURL==base_url('add_wiki_subcategory') || $currentURL==base_url('admin/page/view-wiki-subcategory') || $currentURL==base_url('admin/page/add-wiki') || $currentURL==base_url('admin/page/view-wiki')){ echo 'active';} ?>">
                      <a href="#" class="dropdown-toggle" data-toggle="dropdown">Manage Wiki <span class="caret"></span></a>
                      <ul class="dropdown-menu">
                          <li>
                              <?=anchor("admin/page/add_wiki_category","Add Wiki Category")?>
                          </li>
                          <li>
                              <?=anchor("admin/page/view-wiki-category?refresh=".time(),"View Wiki Category")?>
                          </li>
                          <li>
                              <hr>
                          </li>
                          <li>
                              <?=anchor("admin/page/add_wiki_subcategory","Add Wiki Sub Category")?>
                          </li>
                          <li>
                              <?=anchor("admin/page/view-wiki-subcategory?refresh=".time(),"View Wiki Sub Category")?>
                          </li>
                          <li>
                              <hr>
                          </li>
                          <li>
                              <?=anchor("admin/page/add-wiki","Add Wiki")?>
                          </li>
                          <li>
                              <?=anchor("admin/page/view-wiki?refresh=".time(),"View Wiki")?>
                          </li>
                      </ul>
                  </li>
                  <li class="dropdown <?php if($currentURL==base_url('admin/page/add-blog') || $currentURL==base_url('admin/page/view-blog')){ echo 'active';} ?>">
                      <a href="#" class="dropdown-toggle" data-toggle="dropdown">Manage Blogs <span class="caret"></span></a>
                      <ul class="dropdown-menu">
                          <li>
                              <?=anchor("admin/page/add-blog","Add Blog")?>
                          </li>
                          <li>
                              <?=anchor("admin/page/view-blog?refresh=".time(),"View Blog")?>
                          </li>
                      </ul>
                  </li>

                  <li class="dropdown <?php if($currentURL==base_url('admin/page/add-jobs') || $currentURL==base_url('admin/page/view-jobs')  || $currentURL==base_url('admin/page/job_application')){ echo 'active';} ?>">
                      <a href="#" class="dropdown-toggle" data-toggle="dropdown">Manage Jobs <span class="caret"></span></a>
                      <ul class="dropdown-menu">
                          <li>
                              <?=anchor("admin/page/add-jobs","Add Job")?>
                          </li>
                          <li>
                              <?=anchor("admin/page/view-jobs?refresh=".time(),"View Jobs")?>
                          </li>
                          <li>
                              <?=anchor("admin/page/job_application?refresh=".time(),"Job Application")?>
                          </li>
                      </ul>
                  </li>
                  <?php endif;?>
                  <li class="dropdown <?php if($currentURL==base_url('admin/page/users') || $currentURL==base_url('admin/page/admin-users')){ echo 'active';} ?>">
                      <a href="#" class="dropdown-toggle" data-toggle="dropdown">Manage Users <span class="caret"></span></a>
                      <ul class="dropdown-menu">
                          <li>
                              <?=anchor("admin/page/users","Users")?>
                          </li>
                          <?php if ($this->session->userdata('role') == 'super_admin'): ?>
                          <li>
                              <?=anchor("admin/page/admin-users","Manage Admin")?>
                          </li>
                          <?php endif; ?>
                      </ul>
                  </li>

                  <li class="dropdown <?php if($currentURL==base_url('admin/page/cookie')){ echo 'active';} ?>">
                      <a href="#" class="dropdown-toggle" data-toggle="dropdown">Manage Cookie <span class="caret"></span></a>
                      <ul class="dropdown-menu">
                          <li>
                              <?=anchor("admin/page/cookie","Cookie Consent")?>
                          </li>
                      </ul>
                  </li>

              </ul>

              <ul class="nav navbar-nav navbar-right">
                  <li class="dropdown">
                      <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                          <?php $logged = $this->session->userdata('user_id'); ?>
                          <span class="glyphicon glyphicon-user"></span>
                          <?=$this->fetch->get_username($logged,'admin','name')?>
                              <span class="caret"></span>
                      </a>
                      <ul class="dropdown-menu">
                          <!-- <li>
                              <?=anchor("admin/page/settings",'<span class="glyphicon glyphicon-cog"></span> Settings',["style"=>"color:#000 !important"]);?></li> -->
                          <li>
                              <?=anchor("login/logout",'<span class="glyphicon glyphicon-log-out"></span> Log Out',["style"=>"color:#000 !important"])?></li>
                      </ul>
                  </li>
              </ul>
          </div>
      </div>
  </nav>