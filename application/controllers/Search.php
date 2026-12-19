<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Search extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->model('Fetch_datas','fetch');
	}
	public function index()
	{
		
		$cat_num = $this->fetch->counts("product_categories");
		$asc = ceil($cat_num/2);
		$desc = floor($cat_num/2);
		$cat_asc = $this->fetch->latest_cond("ASC","status","1",$asc,"product_categories");
		$cat_des = $this->fetch->latest_cond("DESC","status","1",$desc,"product_categories");
		$all = $this->fetch->fetch_all("product_categories");
		$ais_140 = $this->fetch->fetch_details('products','pro_cat','AIS-140 (Vehicle Tracking Device)');

		$this->load->view('public/index',["cat"=>$all,"ais"=>$ais_140,"catasc"=>$cat_asc,"catdesc"=>$cat_des]);
	}

	public function ajax_search()
	{
	    $q = trim($this->input->get('q', TRUE));
	    if($q == '') return;

	    // save search history

	    $products = $this->fetch->search_priority(
	        'products',
	        ['pro_name','pro_cat'],
	        $q
	    );

	    $categories = $this->fetch->search_priority(
	        'product_categories',
	        ['title','name'],
	        $q
	    );

	    if(empty($products) && empty($categories)){
	        echo '<div>No results found</div>';
	        return;
	    }

	    if(!empty($products)){
	        echo '<b>Products</b>';
	        foreach($products as $p){
	            echo '<div class="search-item">'.html_escape($p->pro_name).'</div>';
	        }
	    }

	    if(!empty($categories)){
	        echo '<b>Categories</b>';
	        foreach($categories as $c){
	            echo '<div class="search-item">'.html_escape($c->title).'</div>';
	        }
	    }
	}

	
	public function product()
	{
	    $query = trim($this->input->post('search', TRUE));

	    // redirect to GET URL
	    redirect('search/results?q=' . urlencode($query));
	}

	public function results()
	{
	    $query = trim($this->input->get('q', TRUE));

	    if ($query == '') {
	        redirect(base_url());
	    }

	    // PRODUCTS
	    $search_data = $this->fetch->search_multi(
	        'products',
	        ['pro_name', 'pro_cat'],
	        $query
	    );

	    // CATEGORIES
	    $cat_search = $this->fetch->search_multi(
	        'product_categories',
	        ['title', 'name'],
	        $query
	    );

	    $this->load->view('public/search', [
	        "search"      => $search_data,
	        "cat_search"  => $cat_search,
	        "search_for" => html_escape($query)
	    ]);
	}



	public function suggest() {
	    $query = trim($this->input->post('query'));
	    $output = '';

	    if (!empty($query)) {
	        // Fetch matching results (adjust based on your model)
	        $arr = ['title' => $query, 'meta_description' => $query];
	        $results = $this->fetch->search_wiki("products", $arr);

	        if (!empty($results)) {
	            $output .= '<ul class="list-group list-group-flush">';
	            foreach ($results as $row) {
	                $output .= '<li class="list-group-item suggest-item" style="cursor:pointer;">'
	                         . htmlspecialchars($row['title']) . 
	                         '</li>';
	            }
	            $output .= '</ul>';
	        }
	    }

	    echo $output;
	}

	
	// public function wiki(){
	// 	$query = $this->input->post('search');
		
	// 	$ar = ['title'=>$query,'pro_name'=>$query,'pro_tech'=>$query,'type'=>$query,'description'=>$query,'meta_description'=>$query];
	// 	$pro_search = $this->fetch->search("products",$ar);

	// 	$this->load->view('public/wiki_search',["search"=>$pro_search,"search_for"=>$query]);
	// }

	public function wiki(){
    if($this->input->server('REQUEST_METHOD') === 'POST'){
        $query = trim($this->input->post('search', TRUE));
        // Redirect to GET method with query string
        redirect('search/wiki?query=' . urlencode($query));
    } else {
        $query = $this->input->get('query');
        if($query){
            $ar = [
                'title' => $query,
                'pro_name' => $query,
                'pro_tech' => $query,
                'type' => $query,
                'description' => $query,
                'meta_description' => $query
            ];
            $pro_search = $this->fetch->search("products", $ar);
            $this->load->view('public/wiki_search', ["search" => $pro_search, "search_for" => $query]);
        } else {
            // No query, show the normal wiki home page
            $this->load->view('public/wiki_home');
        }
    }
}

}