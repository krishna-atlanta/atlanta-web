<meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<?=link_tag("assets/css/style.css")?>

		<link rel="icon" href="assets/img/favicon-32x32.png" sizes="32x32" />
		<link rel="icon" href="assets/img/favicon-64x64.png" sizes="64x64" />
		<link rel="icon" href="assets/img/favicon-128x128.png" sizes="128x128" />
		<link rel="icon" href="assets/img/favicon-512x512.png" sizes="512x512" />
		<link rel="apple-touch-icon" href="assets/img/favicon-128x128.png" />
	<style>
		.sticky-nav .main-nav nav .navbar-nav .nav-item a, .sticky-nav .main-nav nav .navbar-nav .nav-item a i,.sticky-nav .main-nav .nav-side .nav-side-item .search-box i{
			color: #FFFFFF !important;
		}

	</style>
    </head>
    <body>
    	<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container-fluid d-flex justify-content-between align-items-center">

      <!-- Left: Logo -->
      <a href="<?=base_url()?>" class="navbar-brand">
        <img src="<?=base_url('assets/img/logo-white.svg')?>" class="logo-one" alt="Logo" />
    </a>

      <!-- Center: Desktop Search -->
      <?=form_open("search/wiki",["class"=>"d-none d-lg-block desktop-search mx-auto"])?>  
        <div class="input-group search">
          <input type="text" class="form-control" placeholder="Search wiki here..." name="search" id="wikiSearch" autocomplete="off">
          <button class="btn btn-light" type="submit"><i class="fas fa-search"></i></button>
        </div>
      </form>

      <!-- Right: Home, Login, and Mobile Search -->
      <div class="d-flex align-items-center">
      	 <?=anchor("wiki","Wiki Dashboard",["class"=>"nav-link text-white"])?>

          <?php //echo $this->session->userdata('logged_in');?>
      	 <?php


          $CI =& get_instance();

          if($CI->session->userdata('logged_in')){
          ?>
          <a href="<?=base_url('auth/wiki_logout')?>"
            class="nav-link text-white">
            Logout
          </a>
          <?php
    		}
    		else{
    			echo anchor("auth/index","Login",["class"=>"nav-link text-white"]);
    		}
    	?>

        <button class="btn text-white mobile-icons ms-2" id="searchIcon">
          <i class="fas fa-search"></i>
        </button>
      </div>
    </div>
  </nav>

  <!-- Search Overlay (Mobile) -->
  <div class="search-overlay" id="searchOverlay">
    <div class="search-box">
      <button class="close-btn" id="closeSearch"><i class="fas fa-window-close"></i></button>
      <input type="text" placeholder="Type to search..." autofocus>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const searchIcon = document.getElementById('searchIcon');
      const searchOverlay = document.getElementById('searchOverlay');
      const closeSearch = document.getElementById('closeSearch');

      searchIcon.addEventListener('click', () => {
        searchOverlay.classList.add('active');
      });

      closeSearch.addEventListener('click', () => {
        searchOverlay.classList.remove('active');
      });

      // Also close overlay if user clicks outside the box
      searchOverlay.addEventListener('click', (e) => {
        if (e.target === searchOverlay) {
          searchOverlay.classList.remove('active');
        }
      });
    });
  </script>

        