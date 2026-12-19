<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title><?=$pro_cat->title;?></title>
	<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
	<style>
		.filter_data {
			padding-right: 40px;
		}
		.filter-hide{
			background: #fafafa;
		}
		.accordion-item:first-of-type .accordion-button {
		    border-top-left-radius: 0 !important;
		    border-top-right-radius: 0 !important;
		}
		.accordion-item:first-of-type {
		    border-top-left-radius: 0 !important;
		    border-top-right-radius: 0 !important;
		}
		.accordion-item{
			border-radius: 0 !important;
			box-shadow: none !important;
		}
		.accordion button {
		    padding: 10px 20px 20px;
		}
        .custom-tabs {
            border-bottom: 1px solid #dee2e6;
        }
        
        .tab-button {
            color: #6c757d;
            border: none;
            background: none;
            padding: 12px 20px;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .tab-button:hover {
            color: #0d6efd;
            border-bottom-color: rgba(13, 110, 253, 0.3);
            background-color: rgba(13, 110, 253, 0.05);
        }
        
        .tab-button.active {
            color: #0d6efd;
            border-bottom-color: #0d6efd;
            font-weight: 600;
            background-color: rgba(13, 110, 253, 0.1);
        }
        
        .tab-content-panel {
            display: none;
            animation: fadeIn 0.3s ease-in;
        }
        
        .tab-content-panel.active {
            display: block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
       /* Desktop sticky filter sidebar */
		@media (min-width: 992px) {
		    .product-area .filter-hide {
		        position: sticky;
		        top: 90px; /* adjust based on your header height */
		        align-self: flex-start;
		        background: #fafafa;
		        border-left: 1px solid #eee;
		    }
		}
    </style>
    
		<?php include("header.php")?>
        <div class="about-area about-top-area pt-50 pb-50">
			<div class="container">
				<div class="heading-title">
					<button id="custom-back-btn" class="btn btn-outline-secondary mb-3">
    ← Back
</button>
					<h2>Our Products</h2>
				</div>
			</div>
			<style>
				.cata-sub-nav li.active a{
				    color: #fff !important;
				    background: #1d2250;
				    padding: 1px 20px;
				    border-radius: 5px;
				}
				.list-group-item label{
					font-size: 15px;
				}
				.list-group-item label input{
					width: 12px;
				}
				.accordion-body{
					padding: 5px;
				}
			</style>
			<br>
			<div class="list-design">
				<div class="cata-sub-nav" align="center">
					<div class="nav-prev arrow" style="display: none;"><i class="fas fa-chevron-left"></i></div>
					<ul>
						<?php
							if(isset($categ)){
								foreach($categ as $catt){
									$cuname = strtolower($catt->name);
									$quot = ["-"," "];
									$val2 = [".","-"];
									$cat_slug = str_replace($quot, $val2, $cuname);
						?>
							<li data-cat-id="<?= $catt->id ?>" class="<?= ($catt->id == $active) ? 'active' : '' ?>">
							    <a href="<?= base_url('trackers/'.$cat_slug) ?>"
							       class="category-link"
							       data-slug="<?= $cat_slug ?>">
							        <?= $catt->name ?>
							    </a>
							</li>
						<?php }}?>


					</ul>
					<div class="nav-next next-arrow" style=""><i class="fas fa-chevron-right"></i></div>
				</div>
			</div>
		</div>
		
		<!-- ================= DYNAMIC CATEGORY CONTENT ================= -->
		<div id="category-section">
		    <?php
		    /**
		     * First load (normal page refresh)
		     * This renders products + filters for current $active
		     */
		    $data['slug'] = $para;
			$this->load->view('public/category_section', $data);
		    ?>
		</div>
		
		<style>
			#loading
			{
				text-align:center; 
				background: url('<?php echo base_url(); ?>assets/img/loader.gif') no-repeat center; 
				height: 150px;
			}
		</style>

		<div id="chatbutton">
			<button class="chat"><a href="javascript:;" class="edit" data-toggle="modal" data-target=".edits"><i class="fas fa-filter"></i></a></button>
		</div>
		
		<script>
		$(document).ready(function(){
			$(document).on('click', '.edit', function(){    
				$('.edits').modal('show'); 
			});

			$(".close").click(function(){
				$(".modal").modal('hide');
			});
		});
	</script>
	<div class="modal fade edits" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog" style="max-width: 700px;">
		<div class="modal-content" style="padding: 10px 25px">
			<p align="right" style="margin-bottom: 0">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true" style="border: none;font-size: 26px;">&times;</button></p>
			<div class="heading-title">
				<h2 style="text-align: left;">Filters</h2>
			</div><br>

			<?php
			$grouped = [];

			if (!empty($filters)) {
			    foreach($filters as $f){
			        $grouped[$f->filter_name][] = $f->value;
			    }
			}
			?>

			<?php foreach($grouped as $name=>$values): ?>

			<div class="list-group">

			<h5><?=$name?></h5>

			<?php foreach(array_unique($values) as $value): ?>

			<div class="list-group-item checkbox">

			<label>
			<input type="checkbox"
			class="common_selector <?= strtolower(str_replace(' ','',$name)) ?>"
			value="<?=$value?>">

			<?=$value?>
			</label>

			</div>

			<?php endforeach; ?>

			</div>

			<?php endforeach; ?>
			<center><button type="button" class="close apply-close" data-dismiss="modal" aria-hidden="true">APPLY</button></center>
		</div>
	</div>
</div>


<script>

(function(){
    var CATEGORY_CACHE_PREFIX = 'atl_category_section_v2_';
    var PRODUCT_CACHE_PREFIX = 'atl_product_list_v2_';
    var CACHE_VERSION = '<?= isset($cache_version) ? $cache_version : date('YmdH') ?>';
    var CATEGORY_TTL = 7 * 24 * 60 * 60 * 1000;
    var PRODUCT_TTL = 7 * 24 * 60 * 60 * 1000;
    var categoryRequests = {};
    var productRequests = {};
    var filterNames = [
        <?php
        $filter_rows = $this->fetch->fetch_all_cond("filter_table","1");
        $filter_names = [];
        if (!empty($filter_rows)) {
            foreach ($filter_rows as $filter_row) {
                $filter_names[] = strtolower(str_replace(' ','',$filter_row->name));
            }
        }
        echo implode(',', array_map('json_encode', $filter_names));
        ?>
    ];

    window.categoryCache = window.categoryCache || {};
    window.productCache = window.productCache || {};
    window.currentCategory = <?= (int)$active ?>;

    function storageGet(key, ttl) {
        try {
            var raw = localStorage.getItem(key);
            if (!raw) {
                return null;
            }

            var item = JSON.parse(raw);
            if (!item || item.version !== CACHE_VERSION || (Date.now() - item.savedAt) > ttl) {
                localStorage.removeItem(key);
                return null;
            }

            return item.value;
        } catch (e) {
            localStorage.removeItem(key);
            return null;
        }
    }

    function storageSet(key, value) {
        try {
            localStorage.setItem(key, JSON.stringify({
                version: CACHE_VERSION,
                savedAt: Date.now(),
                value: value
            }));
        } catch (e) {
            pruneCategoryCache();
        }
    }

    function pruneCategoryCache() {
        try {
            Object.keys(localStorage).forEach(function(key) {
                if (key.indexOf(CATEGORY_CACHE_PREFIX) === 0 || key.indexOf(PRODUCT_CACHE_PREFIX) === 0) {
                    var raw = localStorage.getItem(key);
                    var item = raw ? JSON.parse(raw) : null;
                    if (!item || item.version !== CACHE_VERSION) {
                        localStorage.removeItem(key);
                    }
                }
            });
        } catch (e) {}
    }

    function categoryKey(slug) {
        return CATEGORY_CACHE_PREFIX + CACHE_VERSION + '_' + slug;
    }

    function productKey(categoryId, page, filters) {
        return PRODUCT_CACHE_PREFIX + CACHE_VERSION + '_' + categoryId + '_page_' + page + '_' + encodeURIComponent(JSON.stringify(filters));
    }

    function currentSlug() {
        return decodeURIComponent(location.pathname.split('/').filter(Boolean).pop() || '');
    }

    function setActiveCategory(slug) {
        $('.cata-sub-nav li').removeClass('active');
        $('.category-link').filter(function() {
            return $(this).data('slug') === slug;
        }).closest('li').addClass('active');
    }

    function renderCategory(html, slug, shouldLoadProducts) {
        $('#category-section').html(html);

        var categoryId = parseInt($('#category-section .product-area').data('category-id'), 10);
        if (categoryId) {
            window.currentCategory = categoryId;
        }

        setActiveCategory(slug);

        if (shouldLoadProducts !== false) {
            filter_data(1);
        }
    }

    function getCategoryFromCache(slug) {
        if (window.categoryCache[slug]) {
            return window.categoryCache[slug];
        }

        var stored = storageGet(categoryKey(slug), CATEGORY_TTL);
        if (stored) {
            window.categoryCache[slug] = stored;
        }

        return stored;
    }

    function saveCategoryCache(slug, html) {
        window.categoryCache[slug] = html;
        storageSet(categoryKey(slug), html);
    }

    function loadCategory(slug, url, pushUrl) {
        var cached = getCategoryFromCache(slug);

        if (pushUrl) {
            history.pushState({ slug: slug }, '', url);
        }

        if (cached) {
            renderCategory(cached, slug, true);
            return;
        }

        if (categoryRequests[slug]) {
            return;
        }

        setActiveCategory(slug);
        $('#category-section').html('<div id="loading"></div>');

        categoryRequests[slug] = $.ajax({
            url: '<?= base_url("home/category_section_ajax/") ?>' + slug,
            type: 'GET',
            cache: true,
            success: function(html){
                if ($.trim(html) === '') {
                    $('#category-section').html('<div style="padding:20px;color:red;">No category content returned</div>');
                    return;
                }

                saveCategoryCache(slug, html);
                renderCategory(html, slug, true);
            },
            error: function(xhr){
                console.log(xhr.responseText);
                $('#category-section').html('<div style="padding:20px;color:red;">Failed to load category</div>');
            },
            complete: function(){
                delete categoryRequests[slug];
            }
        });
    }

    function getFilters() {
        var filters = {};

        filterNames.forEach(function(name) {
            filters[name] = get_filter(name);
        });

        return filters;
    }

    function getCachedProduct(cacheKey) {
        if (window.productCache[cacheKey]) {
            return window.productCache[cacheKey];
        }

        var stored = storageGet(cacheKey, PRODUCT_TTL);
        if (stored) {
            window.productCache[cacheKey] = stored;
        }

        return stored;
    }

    function renderProducts(response) {
        $('.filter_data').html(response && response.product_list ? response.product_list : '<h3>No Product Found!!!</h3>');
        $('#pagination_link').html(response && response.pagination_link ? response.pagination_link : '');
    }

    window.get_filter = function(class_name) {
        var filter = [];

        $('.' + class_name + ':checked').each(function () {
            filter.push($(this).val());
        });

        return filter;
    };

    window.filter_data = function(page) {
        page = page || 1;

        var defaultt = window.currentCategory;
        var filters = getFilters();
        var cacheKey = productKey(defaultt, page, filters);
        var cached = getCachedProduct(cacheKey);

        if (cached) {
            renderProducts(cached);
            return;
        }

        if (productRequests[cacheKey]) {
            return;
        }

        $('.filter_data').html('<div id="loading"></div>');

        var data = $.extend({ action: 'fetch_data', defaultt: defaultt }, filters);

        productRequests[cacheKey] = $.ajax({
            url: "<?= base_url(); ?>home/fetch_data/" + page,
            method: "POST",
            dataType: "json",
            data: data,
            success: function(response) {
                window.productCache[cacheKey] = response;
                storageSet(cacheKey, response);
                renderProducts(response);
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                $('.filter_data').html('<div style="padding:20px;color:red;">Products failed to load</div>');
            },
            complete: function() {
                delete productRequests[cacheKey];
            }
        });
    };

    window.showTab = function(tabId, button) {
        var $container = $(button).closest('.custom-tabs').next('.tab-content-container');
        $(button).closest('.custom-tabs').find('.tab-button').removeClass('active');
        $(button).addClass('active');
        $container.find('.tab-content-panel').removeClass('active');
        $container.find('#' + tabId).addClass('active');
    };

    $(document)
        .off('click.categoryCache', '.category-link')
        .on('click.categoryCache', '.category-link', function(e){
            if (e.ctrlKey || e.metaKey || e.shiftKey || e.which === 2) {
                return;
            }

            e.preventDefault();
            loadCategory($(this).data('slug'), $(this).attr('href'), true);
        })
        .off('change.productFilter', '.common_selector')
        .on('change.productFilter', '.common_selector', function () {
            filter_data(1);
        })
        .off('click.productPagination', '.pagination li a')
        .on('click.productPagination', '.pagination li a', function(e){
            e.preventDefault();
            var page = $(this).attr('href').split('/').pop() || 1;
            filter_data(page);
        })
        .off('click.filterToggle', '#toggle-all-filters')
        .on('click.filterToggle', '#toggle-all-filters', function() {
            var expand = $(this).text().trim() === 'Expand all';
            $('#accordionStayOpen .accordion-collapse').toggleClass('show', expand);
            $('#accordionStayOpen .accordion-button').toggleClass('collapsed', !expand);
            $(this).text(expand ? 'Collapse all' : 'Expand all');
        });

    window.addEventListener('popstate', function(){
        var slug = currentSlug();
        loadCategory(slug, location.href, false);
    });

    $(document).ready(function(){
        var slug = currentSlug();
        var initialHtml = $('#category-section').html();

        if (initialHtml && $.trim(initialHtml) !== '') {
            saveCategoryCache(slug, initialHtml);
        }

        setActiveCategory(slug);
        filter_data(1);
    });
})();

</script>



       <?php include("footer.php")?>
		
