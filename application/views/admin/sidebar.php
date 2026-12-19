<body>
	<div class="left-sidebar-pro">
        <nav id="sidebar" class="">
            <div class="sidebar-header">
				<?php 
				$header_logo = base_url("assets/img/logo-white.svg");
				$logo_img = "<img class='main-logo' src='$header_logo' alt=''/>";
				
				echo anchor("admin/home",$logo_img);
				
				$small_logo = base_url("assets/img/favicon-32x32.png");
				$smalllogo_img = "<img class='main-logo' src='".base_url('assets/img/favicon-32x32.png')."' alt=''/>";
				?>
				
				
                <strong><?=anchor("admin/home",$smalllogo_img)?></strong>
            </div>
            <?php if ($this->session->userdata('role') == 'super_admin'): ?>
            <div class="left-custom-menu-adp-wrap comment-scrollbar">
                <nav class="sidebar-nav left-sidebar-menu-pro">
                    <ul class="metismenu" id="menu1">
						<li>
                            <a class="has-arrow" href="#" aria-expanded="false"><span class="educate-icon educate-professor icon-wrap"></span> <span class="mini-click-non">Product Category</span></a>
                            <ul class="submenu-angle" aria-expanded="false">
								<li><?= anchor('admin/page/add-product-category','Add Category',['title'=>'Add Product Category'])?></li>
                                <li><?= anchor('admin/page/view-product-category','View Category',['title'=>'View Product Category'])?></li>
                            </ul>
                        </li>
						<li>
                            <a class="has-arrow" href="#" aria-expanded="false"><span class="educate-icon educate-professor icon-wrap"></span> <span class="mini-click-non">Specification Category</span></a>
                            <ul class="submenu-angle" aria-expanded="false">
								<li><?= anchor('admin/page/add-specification-category','Add Specification Category',['title'=>'Add Specification Category'])?></li>
                                <li><?= anchor('admin/page/view-specification-category','View Specification Category',['title'=>'View Specification Category'])?></li>
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="#" aria-expanded="false"><span class="educate-icon educate-professor icon-wrap"></span> <span class="mini-click-non">Manage Products</span></a>
                            <ul class="submenu-angle" aria-expanded="false">
								<li><?= anchor('admin/page/add-product','Add Products',['title'=>'Add Products'])?></li>
                                <li><?= anchor('admin/page/view-products','View Products',['title'=>'View Products'])?></li>
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="#" aria-expanded="false"><span class="educate-icon educate-professor icon-wrap"></span> <span class="mini-click-non">Manage Usecase</span></a>
                            <ul class="submenu-angle" aria-expanded="false">
								<li><?= anchor('admin/page/add-usecase','Add Use Case',['title'=>'Add Use Case'])?></li>
                                <li><?= anchor('admin/page/view-usecase','View Use Case',['title'=>'View Use Case'])?></li>
                            </ul>
                        </li>
						<li>
                            <a class="has-arrow" href="#" aria-expanded="false"><span class="educate-icon educate-professor icon-wrap"></span> <span class="mini-click-non">Manage Wiki</span></a>
                            <ul class="submenu-angle" aria-expanded="false">
								<li><?= anchor('admin/page/add_wiki_category','Add Wiki Category',['title'=>'Add Wiki Category'])?></li>
                                <li><?= anchor('admin/page/view-wiki-category','View Wiki Category',['title'=>'View Wiki Category'])?></li>
								<li><?= anchor('admin/page/add_wiki_subcategory','Add Wiki Sub Category',['title'=>'Add Wiki Sub Category'])?></li>
                                <li><?= anchor('admin/page/view-wiki-subcategory','View Wiki Sub Category',['title'=>'View Wiki Sub Category'])?></li>
								<li><?= anchor('admin/page/add-wiki','Add Wiki',['title'=>'Add Wiki'])?></li>
                                <li><?= anchor('admin/page/view-wiki','View Wiki',['title'=>'View Wiki'])?></li>
                            </ul>
                        </li>
						<li>
                            <a class="has-arrow" href="#" aria-expanded="false"><span class="educate-icon educate-professor icon-wrap"></span> <span class="mini-click-non">Manage Blogs</span></a>
                            <ul class="submenu-angle" aria-expanded="false">
								<li><?= anchor('admin/page/add-blog','Add Blogs',['title'=>'Add Blogs'])?></li>
                                <li><?= anchor('admin/page/view-blog','View Blogs',['title'=>'View Blogs'])?></li>
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="all-students.html" aria-expanded="false"><span class="educate-icon educate-student icon-wrap"></span> <span class="mini-click-non">Manage Jobs</span></a>
                            <ul class="submenu-angle" aria-expanded="false">
                                <li><?= anchor('admin/page/add-jobs','Add Jobs',['title'=>'Add Jobs'])?></li>
                                <li><?= anchor('admin/page/view-jobs','View Jobs',['title'=>'View Jobs'])?></li>
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="all-courses.html" aria-expanded="false"><span class="educate-icon educate-course icon-wrap"></span> <span class="mini-click-non">Manage FAQ's</span></a>
                            <ul class="submenu-angle" aria-expanded="false">
                                <li><?= anchor('admin/page/add-faq','Add FAQs',['title'=>'Add FAQs'])?></li>
                                <li><?= anchor('admin/page/view-faq','View FAQs',['title'=>'View FAQs'])?></li>
                            </ul>
                        </li>
                        <li>
                            <a class="has-arrow" href="all-courses.html" aria-expanded="false"><span class="educate-icon educate-library icon-wrap"></span> <span class="mini-click-non">Job Application</span></a>
                            <ul class="submenu-angle" aria-expanded="false">
                                <li><?= anchor('admin/page/job_application','View Application',['title'=>'View Job Application'])?></li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
            <?php endif; ?>
        </nav>
    </div>
    <!-- End Left menu area -->
    <!-- Start Welcome area -->
    <div class="all-content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="logo-pro">
                       
                    </div>
                </div>
            </div>
        </div>
        <div class="header-advance-area">
            <div class="header-top-area">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="header-top-wraper">
                                <div class="row">
                                    <div class="col-lg-1 col-md-0 col-sm-1 col-xs-12">
                                        <div class="menu-switcher-pro">
                                            <button type="button" id="sidebarCollapse" class="btn bar-button-pro header-drl-controller-btn btn-info navbar-btn">
													<i class="educate-icon educate-nav"></i>
												</button>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-7 col-sm-6 col-xs-12">
                                        <div class="header-top-menu tabl-d-n">
                                            <ul class="nav navbar-nav mai-top-nav">
												 <li class="nav-item">
													<?=anchor("admin/home","Dashboard",["class"=>"nav-link"])?>
                                                </li>
                                                <li class="nav-item"><a href="<?=base_url()?>" class="nav-link">Go to Website</a>
                                                </li>
											</ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
                                        <div class="header-right-info">
                                            <ul class="nav navbar-nav mai-top-nav header-right-menu">
                                                
                                                <li class="nav-item">
                                                    <a href="#" style="font-size: 15px;">
															<?php $logged	=	$this->session->userdata('user_id');
														?>
														<span class="admin-name">
															<?=$this->fetch->get_username($logged,'admin','name')?>
														</span>
													</a>
												</li>
												<li class="nav-item">
													<?=anchor("login/logout",'Log Out',['title'=>'Log Out','style'=>'font-size:15px'])?> 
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
            <!-- Mobile Menu start -->
            <div class="mobile-menu-area">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="mobile-menu">
                                <nav id="dropdown">
                                    <ul class="mobile-menu-nav">
                                        <li><a data-toggle="collapse" data-target="#demoevent" href="#">Product <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul id="demoevent" class="collapse dropdown-header-top">
                                                <li><a href="add-product">Add Product</a>
                                                </li>
                                                <li><a href="view-product">View Product</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#demopro" href="#">TV Program <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul id="demopro" class="collapse dropdown-header-top">
                                                <li><a href="add-tv-program">Add TV Program</a>
                                                </li>
                                                <li><a href="view-tv-program">View TV Program</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#democrou" href="#">Testimonial <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul id="democrou" class="collapse dropdown-header-top">
                                                <li><a href="add-testimonial">Add Testimonial</a>
                                                </li>
                                                <li><a href="view-testimonial">View Testimonial</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li><a data-toggle="collapse" data-target="#demolibra" href="#">Orders <span class="admin-project-icon edu-icon edu-down-arrow"></span></a>
                                            <ul id="demolibra" class="collapse dropdown-header-top">
                                                <li><a href="orders">Orders</a>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile Menu end -->
            
	