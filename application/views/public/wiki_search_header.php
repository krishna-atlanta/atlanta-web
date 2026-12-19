<style>
	#suggestion-box ul {
    list-style: none;
    padding: 0;
    margin: 0;
}
#suggestion-box li:hover {
    background-color: #f1f1f1;
}
</style>
<div class=" about-top-area" style="padding-top: 10px">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-md-8">
				<p style="font-size: 19px"><strong>Welcome to Atlanta Telematics Wiki!</strong><br>Here you will find all technical information resources related to Atlanta products.</p>
			</div>
			<div class="col-md-4">
					<p>Welcome User &nbsp; | &nbsp; Logout</p>
				<div class='search-boxs'>
					<!--<?=form_open("search/wiki",["class"=>"search-forms"])?>
					<input class='form-control' placeholder='search wiki here' type='text' name="search">
					<button class='btn btn-link search-btns'><i class='fas fa-search'></i></button>
					<?=form_close();?>-->
					<?= form_open("search/wiki", ["class" => "search-forms", "id" => "wikiSearchForm"]) ?>
					    <div style="position: relative;">
					        <input class="form-control" placeholder="Search wiki here..." type="text" name="search" id="wikiSearch" autocomplete="off">
					        <button class="btn btn-link search-btns"><i class="fas fa-search"></i></button>

					        <!-- Suggestion box -->
					        <div id="suggestion-box" style="position: absolute; top: 100%; left: 0; right: 0; background: #fff; border: 1px solid #ddd; z-index: 9999; display: none; max-height: 250px; overflow-y: auto;">
					        </div>
					    </div>
					<?= form_close(); ?>

			  </div>
			</div>
		</div>
		<hr>
	</div>
</div>

<section class="wiki-search-banner">
    <div class="banner-top">
      <h1>Welcome to <span>Atlanta Telematics Wiki</span>!</h1>
      <div class="user-section">
        <p>Welcome, <strong><?= $this->session->userdata('name'); ?></strong> &nbsp; <a href="<?= base_url('logout'); ?>" class="logout-btn">Logout</a></p>
        
      </div>
    </div>

    <p>Find setup guides, manuals, and documentation for all Atlanta products.</p>

    <div class="wiki-searchbar">
      <?= form_open("search/wiki", ["class" => "search-forms"]) ?>
        <input class="form-control" placeholder="Search for a product, document, or topic..." type="text" name="search">
        <button class="btn-search"><i class="fas fa-search"></i></button>
      <?= form_close(); ?>
    </div>
  </section>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){
    $("#wikiSearch").keyup(function(){
        let query = $(this).val().trim();

        if(query.length >= 2){  // start searching after 2 characters
            $.ajax({
                url: "<?= base_url('search/suggest'); ?>",
                method: "POST",
                data: {query: query},
                success: function(data){
                    if(data.trim() !== ""){
                        $("#suggestion-box").html(data).show();
                    } else {
                        $("#suggestion-box").hide();
                    }
                }
            });
        } else {
            $("#suggestion-box").hide();
        }
    });

    // Fill search box when suggestion is clicked
    $(document).on("click", ".suggest-item", function(){
        let text = $(this).text();
        $("#wikiSearch").val(text);
        $("#suggestion-box").hide();
        $("#wikiSearchForm").submit(); // auto-submit on click
    });
});
</script>
