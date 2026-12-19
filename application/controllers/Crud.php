<?php 
    defined('BASEPATH') OR exit('No direct script access allowed');
	class Crud extends CI_Controller
	{
		//Constructor Declaration
		public function __construct()
		{
		    parent::__construct();

		    $this->output->set_header("HTTP/1.1 200 OK");
		    $this->output->set_header("Last-Modified: ".gmdate('D, d M Y H:i:s')." GMT");
		    $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate");
		    $this->output->set_header("Cache-Control: post-check=0, pre-check=0", false);
		    $this->output->set_header("Pragma: no-cache");
    		$this->output->set_header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

		    $this->load->model('Fetch_datas','fetch');
		    $this->load->library(['session','form_validation','upload']);
			$this->load->helper(['url','form','auth']);

        	check_admin_session_timeout();

		    date_default_timezone_set("Asia/Kolkata");

		    // login check
		    if(!$this->session->userdata('admin_logged_in')){
		        redirect('login');
		    }
		}

		private function alert($msg,$type="success")
		{
		    $class = ($type=="success") ? "alert-success" : "alert-danger";

		    $this->session->set_flashdata('feedback',$msg);
		    $this->session->set_flashdata('feedback_class',$class);
		}
		
		public function index()
		{
			$this->load->view('admin/add-product');
		}
		
		// add product category
		public function addproductcategory()
		{
			header('Content-Type: application/json');

			// AJAX only
			if(!$this->input->is_ajax_request()){

				echo json_encode([
					'status' => 'error',
					'message' => 'Invalid request'
				]);

				return;
			}

			// validation
			$this->form_validation->set_rules(
				'title',
				'Meta Title',
				'required|trim|max_length[60]'
			);

			$this->form_validation->set_rules(
				'meta_description',
				'Meta Description',
				'required|trim|max_length[160]'
			);

			$this->form_validation->set_rules(
				'name',
				'Category Name',
				'required|trim'
			);

			$this->form_validation->set_rules(
				'short_description',
				'Short Description',
				'required|trim'
			);

			// validation fail
			if($this->form_validation->run() == FALSE){

				echo json_encode([

					'status' => 'validation_error',

					'errors' => [

						'title' => form_error('title'),

						'meta_description' =>
						form_error('meta_description'),

						'name' => form_error('name'),

						'short_description' =>
						form_error('short_description')

					]
				]);

				return;
			}

			// image upload
			$featuresimg = '';

			if(!empty($_FILES['features_img']['name'])){

				$config = [

					'upload_path' =>
					'assets/product_category/',

					'allowed_types' =>
					'jpg|jpeg|png|webp|svg',

					'encrypt_name' => TRUE

				];

				$this->upload->initialize($config);

				if(!$this->upload->do_upload('features_img')){

					echo json_encode([

						'status' => 'validation_error',

						'errors' => [

							'features_img' =>
							$this->upload->display_errors(
								'',
								''
							)
						]
					]);

					return;
				}

				$uploadData = $this->upload->data();

				$featuresimg = $uploadData['file_name'];
			}

			// insert data
			$data = [

				'title' => $this->input->post('title', TRUE),

				'meta_description' => $this->input->post('meta_description',TRUE),

				'name' => $this->input->post('name', TRUE),

				'short_description' => $this->input->post('short_description', TRUE),

				'features_img' => $featuresimg,

				'status' => 1,

				'row_created' => date("Y-m-d H:i:s")

			];

			// insert
			if($this->fetch->insert_data('product_categories',$data)){

				echo json_encode([

					'status' => 'success',

					'message' =>
					'Product Category Successfully Added',
				]);
				exit;

			}else{

				$db_error = $this->db->error();

				echo json_encode([

					'status' => 'error',

					'message' => $db_error['message']

				]);
				exit;
			}
		}
		
		// view product category page
		public function view_product_category()
		{
			$this->load->view('admin/view-product-category');
		}
		
		//product view
		public function product_category_view($id)
		{
			$res = $this->fetch->fetch_details('product_categories','id',$id);
			$this->load->view('admin/product_category_view',['ress'=>$res]);
		}
		
		//product category update
		public function product_category_update($id)
		{
			header('Content-Type: application/json');

			// AJAX only
			if(!$this->input->is_ajax_request()){

				echo json_encode([

					'status' => 'error',

					'message' => 'Invalid request'

				]);

				exit;
			}

			// validation
			$this->form_validation->set_rules(
				'title',
				'Meta Title',
				'required|trim|max_length[60]'
			);

			$this->form_validation->set_rules(
				'meta_description',
				'Meta Description',
				'required|trim|max_length[160]'
			);

			$this->form_validation->set_rules(
				'name',
				'Category Name',
				'required|trim'
			);

			$this->form_validation->set_rules(
				'short_description',
				'Short Description',
				'required|trim'
			);

			// validation fail
			if($this->form_validation->run() == FALSE){

				echo json_encode([

					'status' => 'validation_error',

					'errors' => [

						'title' =>
						form_error('title'),

						'meta_description' =>
						form_error('meta_description'),

						'name' =>
						form_error('name'),

						'short_description' =>
						form_error('short_description')

					]

				]);

				exit;
			}

			// old image
			$featuresimg =
			$this->input->post('featureimg');

			// upload new image
			if(!empty($_FILES['features_img']['name'])){

				$config = [

					'upload_path' =>
					'assets/product_category/',

					'allowed_types' =>
					'jpg|jpeg|png|webp|svg',

					'encrypt_name' => TRUE

				];

				$this->upload->initialize($config);

				if(!$this->upload->do_upload('features_img')){

					echo json_encode([

						'status' => 'validation_error',

						'errors' => [

							'features_img' =>
							$this->upload->display_errors(
							'',
								''
							)

						]

					]);

					exit;
				}

				// delete old image
				if(
					!empty($featuresimg)
					&&
					file_exists(
						FCPATH.
						'assets/product_category/'.
						$featuresimg
					)
				){

					unlink(
						FCPATH.
						'assets/product_category/'.
						$featuresimg
					);
				}

				$uploadData =
				$this->upload->data();

				$featuresimg =
				$uploadData['file_name'];
			}

			// update data
			$data = [

				'title' =>
				$this->input->post('title',TRUE),

				'meta_description' =>
				$this->input->post(
					'meta_description',
					TRUE
				),

				'name' =>
				$this->input->post('name',TRUE),

				'short_description' =>
				$this->input->post(
					'short_description',
					TRUE
				),

				'features_img' =>
				$featuresimg,

				'status' =>
				$this->input->post('status')

			];

			// update
			$this->db
			->where('id',$id)
			->update(
				'product_categories',
				$data
			);

			echo json_encode([

				'status' => 'success',

				'message' =>
				'Product Category Updated Successfully'

			]);

			exit;
		}
		
		// common delete function
		public function delete_single_record()
		{
			header('Content-Type: application/json');

			$id = $this->input->post('id');

			$table = $this->input->post('table');

			$image_column =
			$this->input->post('image_column');

			$image_path =
			$this->input->post('image_path');

			if(
				empty($id)
				||
				empty($table)
			){

				echo json_encode([

					'status' => 'error',

					'message' => 'Invalid request'

				]);

				exit;
			}

			// get row
			$row = $this->db
			->where('id',$id)
			->get($table)
			->row();

			// image delete
			if(
				!empty($image_column)
				&&
				!empty($image_path)
				&&
				!empty($row->$image_column)
			){

				$file =
				FCPATH.
				$image_path.
				$row->$image_column;

				if(file_exists($file)){

					unlink($file);
				}
			}

			// delete row
			$this->db
			->where('id',$id)
			->delete($table);

			echo json_encode([

				'status' => 'success'

			]);

			exit;
		}

		// common multiple delete function
		public function delete_multiple_records()
		{
			header('Content-Type: application/json');

			// ids
			$ids = $this->input->post('ids');

			// table
			$table = $this->input->post('table');

			// image column optional
			$image_column =
			$this->input->post('image_column');

			// image path optional
			$image_path =
			$this->input->post('image_path');

			// validation
			if(
				empty($ids)
				||
				empty($table)
			){

				echo json_encode([

					'status' => 'error',

					'message' => 'Invalid request'

				]);

				exit;
			}

			// loop ids
			foreach($ids as $id){

				// row
				$row = $this->db
				->where('id',$id)
				->get($table)
				->row();

				// delete image if exists
				if(
					!empty($image_column)
					&&
					!empty($image_path)
					&&
					!empty($row->$image_column)
				){

					$file =
					FCPATH.
					$image_path.
					$row->$image_column;

					if(file_exists($file)){

						unlink($file);
					}
				}

				// delete row
				$this->db
				->where('id',$id)
				->delete($table);
			}

			echo json_encode([

				'status' => 'success'

			]);

			exit;
		}
		
		// add specification category
		public function addspecificationcategory()
		{
			header('Content-Type: application/json');

			// AJAX only
			if(!$this->input->is_ajax_request()){

				echo json_encode([

					'status' => 'error',

					'message' => 'Invalid request'

				]);

				exit;
			}

			// validation
			$this->form_validation->set_rules(

				'name',

				'Specification Category Name',

				'required|trim'

			);

			// validation fail
			if($this->form_validation->run() == FALSE){

				echo json_encode([

					'status' => 'validation_error',

					'errors' => [

						'name' =>
						form_error('name')

					]

				]);

				exit;
			}

			// duplicate check
			$name = trim(
				$this->input->post('name')
			);

			$exists = $this->db
			->where('name',$name)
			->get('specification_category')
			->row();

			if($exists){

				echo json_encode([

					'status' => 'validation_error',

					'errors' => [

						'name' =>
						'Specification Category already exists'

					]

				]);

				exit;
			}

			// insert data
			$data = [

				'name' =>
				$this->input->post('name',TRUE),

				'status' => 1,

				'row_created' =>
				date("Y-m-d H:i:s")

			];

			// insert
			if(
				$this->fetch->insert_data(
					'specification_category',
					$data
				)
			){

				echo json_encode([

					'status' => 'success',

					'message' =>
					'Specification Category Successfully Added'

				]);

			}else{

				echo json_encode([

					'status' => 'error',

					'message' =>
					'Something went wrong'

				]);
			}

			exit;
		}
		
		// view specification category page
		public function view_specification_category()
		{
			$this->load->view('admin/view-specification-category');
		}
		
		//specification view
		public function specification_category_view($id)
		{
			$res = $this->fetch->fetch_details('specification_category','id',$id);
			$this->load->view('admin/specification_category_view',['ress'=>$res]);
		}
		
		//specification category update
		public function specification_category_update($id)
		{
			header('Content-Type: application/json');

			// AJAX only
			if(!$this->input->is_ajax_request()){

				echo json_encode([

					'status' => 'error',

					'message' => 'Invalid request'

				]);

				exit;
			}

			// validation
			$this->form_validation->set_rules(

				'name',

				'Specification Category Name',

				'required|trim'

			);

			// validation fail
			if($this->form_validation->run() == FALSE){

				echo json_encode([

					'status' => 'validation_error',

					'errors' => [

						'name' =>
						form_error('name')

					]

				]);

				exit;
			}

			// duplicate check
			$name = trim(
				$this->input->post('name')
			);

			$exists = $this->db
			->where('name',$name)
			->where('id !=',$id)
			->get('specification_category')
			->row();

			if($exists){

				echo json_encode([

					'status' => 'validation_error',

					'errors' => [

						'name' =>
						'Specification Category already exists'

					]

				]);

				exit;
			}

			// update data
			$data = [

				'name' =>
				$this->input->post('name',TRUE),

				'status' =>
				$this->input->post('status')

			];

			// update
			if(
				$this->fetch->update_condition(
					'specification_category',
					$data,
					'id',
					$id
				)
			){

				echo json_encode([

					'status' => 'success',

					'message' =>
					'Specification Category Successfully Updated'

				]);

			}else{

				echo json_encode([

					'status' => 'error',

					'message' =>
					'Specification Category Not Updated'

				]);
			}

			exit;
		}
		
		// delete specification category
		public function specification_category_delete($id)
		{
			if($this->fetch->delete('id',$id,'specification_category'))
			{
				$this->load->view('admin/view-specification-category');
			}
			else{
				$this->load->view('admin/view-specification-category');
			}
		}
		
		//add product
		public function addproduct()
{

    // AJAX request check
    if(!$this->input->is_ajax_request()){

        return show_404();

    }


    // VALIDATION
    if(!$this->form_validation->run('product')){


        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([

                'status'  => false,

                'message' => validation_errors()

            ]));

    }


    // START TRANSACTION
    $this->db->trans_begin();


    try {


        /* ================= FILE UPLOAD FUNCTION ================= */

        function uploadFile(
            $field,
            $path,
            $types,
            $max_size = 1024
        ){


            if(
                empty($_FILES[$field]['name'])
            ){

                return null;

            }


            $CI =& get_instance();


            $config = [

                'upload_path'   => $path,

                'allowed_types' => $types,

                'max_size'      => $max_size,

                'encrypt_name'  => TRUE

            ];


            $CI->upload->initialize($config);


            // upload fail
            if(
                !$CI->upload
                ->do_upload($field)
            ){


                throw new Exception(

                    strip_tags(

                        $CI->upload
                        ->display_errors()

                    )
                );

            }


            return $CI->upload
            ->data('file_name');

        }



        /* ================= MAIN IMAGE VALIDATION ================= */

        if(
            !empty($_FILES['main_img']['name'])
        ){


            // 100 KB
            if(
                $_FILES['main_img']['size']
                > 102400
            ){


                throw new Exception(

                    'Main image must be under 100 KB'

                );

            }

        }



        /* ================= PRODUCT IMAGE VALIDATION ================= */

        if(
            !empty($_FILES['pro_img']['name'][0])
        ){


            foreach(
                $_FILES['pro_img']['size']
                as $size
            ){


                // 5 MB
                if(
                    $size >
                    5242880
                ){


                    throw new Exception(

                        'Product images must be under 5 MB'

                    );

                }

            }

        }



        /* ================= FILES ================= */

        // MAIN IMAGE
        $mainimg =

        uploadFile(

            'main_img',

            './assets/product_img/',

            'jpg|jpeg|png|webp',

            100 // 100 KB

        ) ?? "default.webp";



        // BROCHURE PDF ONLY
        $brochure =

        uploadFile(

            'brochure',

            './assets/brochure/',

            'pdf',

            1024 // 1 MB

        );



        // USER MANUAL PDF ONLY
        $user_manual =

        uploadFile(

            'user_manual',

            './assets/manual/',

            'pdf',

            1024 // 1 MB

        );



        // WIRING PDF ONLY
        $wiring =

        uploadFile(

            'wiring',

            './assets/wiring/',

            'pdf',

            1024 // 1 MB

        );



        // DRIVER PDF ONLY
        $driver =

        uploadFile(

            'driver',

            './assets/driver/',

            'pdf',

            1024 // 1 MB

        );



        /* ================= VIDEO ================= */

        $video = "";


        if(
            $this->input
            ->post('video_url')
        ){


            $video =

            "https://www.youtube.com/embed/" .

            $this->input
            ->post('video_url');

        }



        /* ================= PRODUCT INSERT ================= */

        $productData = [

            'title' =>

            $this->input
            ->post('title', TRUE),

            'meta_description' =>

            $this->input
            ->post(
                'meta_description',
                TRUE
            ),

            'pro_name' =>

            $this->input
            ->post(
                'pro_name',
                TRUE
            ),

            'pro_cat' =>

            $this->input
            ->post(
                'pro_cat',
                TRUE
            ),

            'pro_tech' =>

            $this->input
            ->post(
                'pro_tech',
                TRUE
            ),

            'type' =>

            $this->input
            ->post(
                'type',
                TRUE
            ),

            'description' =>

            $this->input
            ->post(
                'description',
                FALSE
            ),

            'image' => $mainimg,

            'brochure' => $brochure,

            'user_manual' => $user_manual,

            'wiring_scheme' => $wiring,

            'driver' => $driver,

            'video_url' => $video,

            'status' => 1,

            'position' =>

            $this->input
            ->post(
                'position',
                TRUE
            ),

            'row_created' =>

            date("Y-m-d H:i:s")
        ];


        // insert product
        if(
            !$this->db
            ->insert(
                'products',
                $productData
            )
        ){


            throw new Exception(

                "Product insert failed"

            );

        }


        $product_id =

        $this->db
        ->insert_id();



        /* ================= FEATURES ================= */

        $feature_name =

        $this->input
        ->post('feature_name');


        $feature_desc =

        $this->input
        ->post(
            'feature_description'
        );


        if(!empty($feature_name)){


            for(
                $i=0;

                $i<count($feature_name);

                $i++
            ){


                if(
                    empty(
                        $feature_name[$i]
                    )
                ){

                    continue;

                }


                $img = "default.webp";


                if(
                    !empty(
                        $_FILES['image']['name'][$i]
                    )
                ){


                    $_FILES['file']['name'] =

                    $_FILES['image']['name'][$i];


                    $_FILES['file']['type'] =

                    $_FILES['image']['type'][$i];


                    $_FILES['file']['tmp_name'] =

                    $_FILES['image']['tmp_name'][$i];


                    $_FILES['file']['error'] =

                    $_FILES['image']['error'][$i];


                    $_FILES['file']['size'] =

                    $_FILES['image']['size'][$i];


                    $config = [

                        'upload_path' =>

                        './assets/product_feature/',

                        'allowed_types' =>

                        'jpg|jpeg|png|webp',

                        'max_size' => 5120,

                        'encrypt_name' => TRUE

                    ];


                    $this->upload
                    ->initialize($config);


                    if(
                        $this->upload
                        ->do_upload('file')
                    ){


                        $img =

                        $this->upload
                        ->data('file_name');

                    }

                }


                $this->db->insert(

                    'product_feature',

                    [

                        'feature_name' =>

                        $feature_name[$i],

                        'feature_description' =>

                        $feature_desc[$i],

                        'pro_id' =>

                        $product_id,

                        'image' =>

                        $img,

                        'status' => 1,

                        'row_created' =>

                        date("Y-m-d H:i:s")

                    ]
                );

            }

        }



        /* ================= SPECIFICATIONS ================= */

        $specs =

        $this->input
        ->post('spec');


        if(!empty($specs)){


            foreach($specs as $group){


                if(
                    empty(
                        $group['spec_id']
                    )
                ){

                    continue;

                }


                for(
                    $i=0;

                    $i<count($group['name']);

                    $i++
                ){


                    if(
                        empty(
                            $group['name'][$i]
                        )
                    ){

                        continue;

                    }


                    $this->db->insert(

                        'product_specification',

                        [

                            'product_id' =>
                            $product_id,

                            'cat_id' =>
                            $this->input
                            ->post('pro_cat'),

                            'spec_id' =>
                            $group['spec_id'],

                            'filter_id' =>
                            $group['filter_id'][$i],

                            'name' =>
                            $group['name'][$i],

                            'value' =>
                            $group['value'][$i],

                            'ordering' =>
                            $i,

                            'globally' =>
                            $this->input
                            ->post('global'),

                            'status' => 1,

                            'row_created' =>
                            date("Y-m-d H:i:s")

                        ]
                    );

                }

            }

        }



        /* ================= PRODUCT IMAGES ================= */

        if(
            !empty(
                $_FILES['pro_img']['name'][0]
            )
        ){


            foreach(
                $_FILES['pro_img']['name']
                as $key => $img
            ){


                $name =

                "ATL-".
                time().
                rand(111,999).
                $img;


                move_uploaded_file(

                    $_FILES['pro_img']
                    ['tmp_name'][$key],

                    "assets/product_img/".
                    $name
                );


                $this->db->insert(

                    'pro_image',

                    [

                        'pro_id' =>
                        $product_id,

                        'image' =>
                        $name

                    ]
                );

            }

        }



        // COMMIT
        if(
            $this->db
            ->trans_status()
            === FALSE
        ){


            throw new Exception(

                "Transaction Failed"

            );

        }


        $this->db
        ->trans_commit();



        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([

                'status' => true,

                'message' =>
                'Product Added Successfully'

            ]));


    }
 catch (Exception $e){


        $this->db
        ->trans_rollback();


        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([

                'status' => false,

                'message' =>
                $e->getMessage()

            ]));

    }

}


		public function delete_feature_ajax()
		{
		    $id = $this->input->post('id');

		    if ($this->fetch->delete('id',$id,'product_feature')) {
		        echo "success";
		    } else {
		        echo "error";
		    }
		}

		public function delete_spec_ajax()
		{
		    $id = $this->input->post('id');

		    if ($this->fetch->delete('id',$id,'product_specification')) {
		        echo "success";
		    } else {
		        echo "error";
		    }
		}
		
		public function view_product()
		{
			$this->load->view('admin/view-products');
		}

		public function view_user()
		{
			$this->load->view('admin/users');
		}
		
		//product view
		public function product_view($id)
		{
			$res = $this->fetch->fetch_details('products','id',$id);
			$use_case = $this->fetch->fetch_detail('product_usecase','product_id',$id);
			$feature = $this->fetch->fetch_detail('product_feature','pro_id',$id);
			$pro_img = $this->fetch->fetch_detail('pro_image','pro_id',$id);
			$pro_spec = $this->fetch->fetch_detail('product_specification','product_id',$id);
			$this->load->view('admin/product_view',['ress'=>$res,"features"=>$feature,'use_cases'=>$use_case,'img'=>$pro_img, 'spec'=>$pro_spec]);
		}
		
		//product update redirection
		public function product_update($id)
		{
			$res = $this->fetch->fetch_details('products','id',$id);
		
			$this->load->view('admin/product_edit',['ress'=>$res]);
		}
		
		//product update
		public function editproduct($id)
		{
			if(!$this->input->is_ajax_request()){
				show_404();
			}

			$this->db->trans_begin();

			try{

				/* ================= PRODUCT UPDATE ================= */

				$data = [
					'title'            => $this->input->post('title'),
					'meta_description' => $this->input->post('meta_description'),
					'pro_name'         => $this->input->post('pro_name'),
					'pro_cat'          => $this->input->post('pro_cat'),
					'pro_tech'         => $this->input->post('pro_tech'),
					'type'             => $this->input->post('type'),
					'description'      => $this->input->post('description'),
					'video_url'        => $this->input->post('video_url'),
					'status'           => $this->input->post('status'),
					'position'         => $this->input->post('position')
				];

				$this->db->where('id',$id)->update('products',$data);


				/* ================= FEATURES (FIXED) ================= */

				$feature_ids  = $this->input->post('feature_id');
				$names        = $this->input->post('feature_name');
				$descs        = $this->input->post('feature_descriptions');

				if(!empty($names)){
					for($i=0;$i<count($names);$i++){

						if(empty($names[$i])) continue;

						$img = $_POST['image_value'][$i] ?? "default.webp";

						// FIXED FILE ARRAY NAME
						if(!empty($_FILES['fimage']['name'][$i])){

							$_FILES['file']['name']     = $_FILES['fimage']['name'][$i];
							$_FILES['file']['type']     = $_FILES['fimage']['type'][$i];
							$_FILES['file']['tmp_name'] = $_FILES['fimage']['tmp_name'][$i];
							$_FILES['file']['error']    = $_FILES['fimage']['error'][$i];
							$_FILES['file']['size']     = $_FILES['fimage']['size'][$i];

							$config = [
								'upload_path'   => 'assets/product_feature/',
								'allowed_types' => 'jpg|jpeg|png|webp',
								'encrypt_name'  => TRUE
							];

							$this->upload->initialize($config);

							if($this->upload->do_upload('file')){
								$img = $this->upload->data('file_name');
							}
						}

						// UPDATE OR INSERT
						if(!empty($feature_ids[$i])){
							$this->db->where('id',$feature_ids[$i])->update('product_feature',[
								'feature_name'        => $names[$i],
								'feature_description' => $descs[$i],
								'image'               => $img
							]);
						} else {
							$this->db->insert('product_feature',[
								'pro_id'              => $id,
								'feature_name'        => $names[$i],
								'feature_description' => $descs[$i],
								'image'               => $img,
								'status'              => 1,
								'row_created'         => date("Y-m-d H:i:s")
							]);
						}
					}
				}


				/* ================= SPEC UPDATE (DRAG FIXED) ================= */

				$spec_ids   = $this->input->post('specs_id');
				$ordering   = $this->input->post('ordering');
				$cat        = $this->input->post('spec_cat_id');
				$filter     = $this->input->post('spec_filter_id');
				$name       = $this->input->post('specs_name');
				$value      = $this->input->post('specs_value');

				if(!empty($spec_ids)){
					for($i=0;$i<count($spec_ids);$i++){

						if(empty($spec_ids[$i])) continue;

						$this->db->where('id',$spec_ids[$i])->update('product_specification',[
							'cat_id'   => $this->input->post('pro_cat'),
							'spec_id'   => $cat[$i],
							'filter_id' => $filter[$i],
							'name'      => $name[$i],
							'value'     => $value[$i],
							'ordering'  => $ordering[$i] ?? $i,
							'globally'  => $this->input->post('global'),
							'status'    => 1
						]);
					}
				}


				/* ================= NEW SPEC INSERT (GROUP FIXED) ================= */

				$specs = $this->input->post('spec');

				if(!empty($specs)){
					foreach($specs as $group){

						if(empty($group['spec_id'])) continue;

						for($i=0;$i<count($group['name']);$i++){

							if(empty($group['name'][$i])) continue;

							$this->db->insert('product_specification',[
								'product_id' => $id,
								'cat_id'     => $this->input->post('pro_cat'),
								'spec_id'    => $group['spec_id'],
								'filter_id'  => $group['filter_id'][$i],
								'name'       => $group['name'][$i],
								'value'      => $group['value'][$i],
								'ordering'   => $i,
								'globally'   => $this->input->post('global'),
								'status'     => 1,
								'row_created'=> date("Y-m-d H:i:s")
							]);
						}
					}
				}


				/* ================= COMMIT ================= */

				if ($this->db->trans_status() === FALSE){
					throw new Exception("Update Failed");
				}

				$this->db->trans_commit();

				echo json_encode([
					'status' => true,
					'message' => 'Product Updated Successfully'
				]);

			} catch (Exception $e){

				$this->db->trans_rollback();

				echo json_encode([
					'status' => false,
					'message' => $e->getMessage()
				]);
			}
		}
				
		public function product_case_update($id)
		{

		    $ids  = $this->input->post('case_id');
		    $name = $this->input->post('name');

		    $upload_path = FCPATH.'assets/use_cases/';

		    $config = [
		        'upload_path'   => $upload_path,
		        'allowed_types' => 'jpg|jpeg|png|webp',
		        'max_size'      => 50
		    ];

		    $success = true;

		    if(!empty($ids))
		    {

		        for($i=0;$i<count($ids);$i++)
		        {

		            $img = $this->input->post('use_case_img_name')[$i];

		            if(!empty($_FILES['use_case_img']['name'][$i]))
		            {

		                $_FILES['file']['name']     = $_FILES['use_case_img']['name'][$i];
		                $_FILES['file']['type']     = $_FILES['use_case_img']['type'][$i];
		                $_FILES['file']['tmp_name'] = $_FILES['use_case_img']['tmp_name'][$i];
		                $_FILES['file']['error']    = $_FILES['use_case_img']['error'][$i];
		                $_FILES['file']['size']     = $_FILES['use_case_img']['size'][$i];

		                $hash = md5_file($_FILES['file']['tmp_name']);
		                $ext  = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
		                $new_name = $hash.'.'.$ext;

		                $config['file_name'] = $new_name;

		                $this->upload->initialize($config);

		                if(!file_exists($upload_path.$new_name))
		                {
		                    if(!$this->upload->do_upload('file'))
		                    {
		                        log_message('error',$this->upload->display_errors());
		                        $success = false;
		                        continue;
		                    }
		                }

		                /* delete old image */
		                if(!empty($img) && file_exists($upload_path.$img))
		                {
		                    unlink($upload_path.$img);
		                }

		                $img = $new_name;
		            }

		            $update = $this->db->where('id',$ids[$i])->update('product_use_cases',[

		                'pro_id' => $id,
		                'name'   => $name[$i],
		                'img'    => $img

		            ]);

		            if(!$update){
		                $success = false;
		            }
		        }
		    }

		    if($success)
		    {
		        $this->alert("Product Cases Successfully Updated");
		    }
		    else
		    {
		        $this->alert("Product Cases Not Updated","error");
		    }

		    return redirect("crud/product_view/$id");
		}

		
		public function addusecase()
		{
			header('Content-Type: application/json');

			// AJAX only
			if(!$this->input->is_ajax_request()){

				echo json_encode([

					'status' => 'error',

					'message' => 'Invalid request'

				]);

				exit;
			}

			// validation rules
			$fields = [

				'title',
				'meta_description',
				'pro_name',
				'name',
				'category',
				'introduction',
				'challenge',
				'solution',
				'benefits',
				'why'

			];

			foreach($fields as $field){

				$this->form_validation->set_rules(

					$field,

					ucfirst($field),

					'required|trim'

				);
			}

			// validation fail
			if($this->form_validation->run() == FALSE){

				$errors = [];

				foreach($fields as $field){

					$errors[$field] =
					form_error($field);
				}

				echo json_encode([

					'status' => 'validation_error',

					'errors' => $errors

				]);

				exit;
			}

			// upload path
			$upload_path =
			FCPATH.'assets/use_cases/';

			$config = [

				'upload_path' =>
				$upload_path,

				'allowed_types' =>
				'jpg|jpeg|png|webp|svg',

				'max_size' => 100,

				'encrypt_name' => TRUE

			];

			// default images
			$img = 'default2.jpg';

			$banner_img = 'default.jpg';

			// =========================
			// MAIN IMAGE
			// =========================

			if(!empty($_FILES['img']['name'])){

				if(
					$_FILES['img']['size']
					> 102400
				){

					echo json_encode([

						'status' =>
						'validation_error',

						'errors' => [

							'img' =>
							'Image must be under 100 KB'

						]

					]);

					exit;
				}

				$this->upload
				->initialize($config);

				if(
					!$this->upload
					->do_upload('img')
				){

					echo json_encode([

						'status' =>
						'validation_error',

						'errors' => [

							'img' =>
							$this->upload
							->display_errors(
								'',
								''
							)

						]

					]);

					exit;
				}

				$img = $this->upload
				->data('file_name');
			}

			// =========================
			// BANNER IMAGE
			// =========================

			if(
				!empty(
					$_FILES['banner_img']['name']
				)
			){

				if(
					$_FILES['banner_img']['size']
					> 102400
				){

					echo json_encode([

						'status' =>
						'validation_error',

						'errors' => [

							'banner_img' =>
							'Banner image must be under 100 KB'

						]

					]);

					exit;
				}

				$this->upload
				->initialize($config);

				if(
					!$this->upload
					->do_upload('banner_img')
				){

					echo json_encode([

						'status' =>
						'validation_error',

						'errors' => [

							'banner_img' =>
							$this->upload
							->display_errors(
								'',
								''
							)

						]

					]);

					exit;
				}

				$banner_img = $this->upload
				->data('file_name');
			}

			// insert data
			$data = [

				'title' =>
				$this->input->post(
					'title',
					TRUE
				),

				'meta_description' =>
				$this->input->post(
					'meta_description',
					TRUE
				),

				'product_id' =>
				$this->input->post(
					'pro_name',
					TRUE
				),

				'name' =>
				$this->input->post(
					'name',
					TRUE
				),

				'category' =>
				$this->input->post(
					'category',
					TRUE
				),

				'introduction' =>
				$this->input->post(
					'introduction'
				),

				'challenge' =>
				$this->input->post(
					'challenge'
				),

				'solution' =>
				$this->input->post(
					'solution'
				),

				'benefits' =>
				$this->input->post(
					'benefits'
				),

				'why' =>
				$this->input->post(
					'why'
				),

				'img' => $img,

				'banner_img' =>
				$banner_img,

				'status' => 1,

				'row_created' =>
				date("Y-m-d H:i:s")

			];

			// insert
			if(
				$this->fetch->insert_data(
					'product_usecase',
					$data
				)
			){

				echo json_encode([

					'status' => 'success',

					'message' =>
					'Product Use Case Successfully Added'

				]);

			}else{

				echo json_encode([

					'status' => 'error',

					'message' =>
					'Something went wrong'

				]);
			}

			exit;
		}
		
		// view use case page
		public function view_usecase()
		{
			$this->load->view('admin/view-usecase');
		}
		
		public function usecase_view($id){
			$res = $this->fetch->fetch_details('product_usecase','id',$id);
			$this->load->view('admin/usecase_view',['ress'=>$res]);		
		}
		
		public function editusecase($id)
		{
			header('Content-Type: application/json');

			// ajax only
			if(!$this->input->is_ajax_request()){

				echo json_encode([

					'status' => 'error',

					'message' => 'Invalid request'

				]);

				exit;
			}

			// validation
			$fields = [

				'title',
				'meta_description',
				'pro_name',
				'name',
				'category',
				'introduction',
				'challenge',
				'solution',
				'benefits',
				'why'

			];

			foreach($fields as $field){

				$this->form_validation->set_rules(

					$field,

					ucfirst($field),

					'required|trim'

				);
			}

			// validation fail
			if($this->form_validation->run() == FALSE){

				$errors = [];

				foreach($fields as $field){

					$errors[$field] =
					form_error($field);
				}

				echo json_encode([

					'status' => 'validation_error',

					'errors' => $errors

				]);

				exit;
			}

			// upload path
			$upload_path =
			FCPATH.'assets/use_cases/';

			$config = [

				'upload_path' =>
				$upload_path,

				'allowed_types' =>
				'jpg|jpeg|png|webp|svg',

				'max_size' => 100,

				'encrypt_name' => TRUE

			];

			// old images
			$img =
			$this->input->post('img2');

			$banner_img =
			$this->input->post('bimg');

			// =====================
			// MAIN IMAGE
			// =====================

			if(!empty($_FILES['img']['name'])){

				$this->upload
				->initialize($config);

				if(
					!$this->upload
					->do_upload('img')
				){

					echo json_encode([

						'status' =>
						'validation_error',

						'errors' => [

							'img' =>
							$this->upload
							->display_errors(
								'',
								''
							)

						]

					]);

					exit;
				}

				$new_img =
				$this->upload
				->data('file_name');

				// delete old
				if(
					!empty($img)
					&&
					$img != 'default2.jpg'
					&&
					file_exists(
						$upload_path.$img
					)
				){

					unlink(
						$upload_path.$img
					);
				}

				$img = $new_img;
			}

			// =====================
			// BANNER IMAGE
			// =====================

			if(
				!empty(
					$_FILES['banner_img']['name']
				)
			){

				$this->upload
				->initialize($config);

				if(
					!$this->upload
					->do_upload(
						'banner_img'
					)
				){

					echo json_encode([

						'status' =>
						'validation_error',

						'errors' => [

							'banner_img' =>
							$this->upload
							->display_errors(
								'',
								''
							)

						]

					]);

					exit;
				}

				$new_banner =
				$this->upload
				->data('file_name');

				// delete old
				if(
					!empty($banner_img)
					&&
					$banner_img != 'default.jpg'
					&&
					file_exists(
						$upload_path.
						$banner_img
					)
				){

					unlink(
						$upload_path.
						$banner_img
					);
				}

				$banner_img =
				$new_banner;
			}

			// update data
			$data = [

				'title' =>
				$this->input->post(
					'title',
					TRUE
				),

				'meta_description' =>
				$this->input->post(
					'meta_description',
					TRUE
				),

				'product_id' =>
				$this->input->post(
					'pro_name',
					TRUE
				),

				'name' =>
				$this->input->post(
					'name',
					TRUE
				),

				'category' =>
				$this->input->post(
					'category',
					TRUE
				),

				'introduction' =>
				$this->input->post(
					'introduction'
				),

				'challenge' =>
				$this->input->post(
					'challenge'
				),

				'solution' =>
				$this->input->post(
					'solution'
				),

				'benefits' =>
				$this->input->post(
					'benefits'
				),

				'why' =>
				$this->input->post(
					'why'
				),

				'img' => $img,

				'banner_img' =>
				$banner_img,

				'status' =>
				$this->input->post(
					'status'
				)

			];

			// update
			if(
				$this->fetch
				->update_condition(
					'product_usecase',
					$data,
					'id',
					$id
				)
			){

				echo json_encode([

					'status' => 'success',

					'message' =>
					'Use Case Successfully Updated'

				]);

			}else{

				echo json_encode([

					'status' => 'error',

					'message' =>
					'Use Case Not Updated'

				]);
			}

			exit;
		}
		
		public function delete_usecase_ajax()
		{
			header('Content-Type: application/json');

			// multiple ids
			$ids = $this->input->post('ids');

			// single id
			if(empty($ids)){

				$single_id =
				$this->input->post('id');

				$ids = [$single_id];
			}

			// validation
			if(empty($ids)){

				echo json_encode([

					'status' => 'error',

					'message' => 'Invalid request'

				]);

				exit;
			}

			foreach($ids as $id){

				// row
				$row = $this->db
				->where('id',$id)
				->get('product_usecase')
				->row();

				if(!$row){
					continue;
				}

				// main image
				if(
					!empty($row->img)
					&&
					$row->img != 'default2.jpg'
					&&
					file_exists(
						FCPATH.
						'assets/use_cases/'.
						$row->img
					)
				){

					unlink(
						FCPATH.
						'assets/use_cases/'.
						$row->img
					);
				}

				// banner image
				if(
					!empty($row->banner_img)
					&&
					$row->banner_img != 'default.jpg'
					&&
					file_exists(
						FCPATH.
						'assets/use_cases/'.
						$row->banner_img
					)
				){

					unlink(
						FCPATH.
						'assets/use_cases/'.
						$row->banner_img
					);
				}

				// delete db row
				$this->db
				->where('id',$id)
				->delete('product_usecase');
			}

			echo json_encode([

				'status' => 'success',

				'message' =>
				'Use Case deleted successfully'

			]);

			exit;
		}
		
		public function product_image_update($id)
		{

		    $pro_img_id = $this->input->post('pro_img_id');

		    if(empty($pro_img_id))
		    {
		        $this->alert("No image selected","error");
		        return redirect("crud/product_view/$id");
		    }

		    $upload_path = FCPATH.'assets/product_img/';

		    $config = [
		        'upload_path'   => $upload_path,
		        'allowed_types' => 'jpg|jpeg|png|webp|svg',
		        'max_size'      => 100,
		        'encrypt_name'  => TRUE
		    ];

		    $success = true;

		    for($i=0;$i<count($pro_img_id);$i++)
		    {

		        $img = $this->input->post('pro_img2')[$i];

		        if(!empty($_FILES['pro_img']['name'][$i]))
		        {

		            if($_FILES['pro_img']['size'][$i] > 102400)
		            {
		                $this->alert("Each image must be under 100 KB","error");
		                return redirect("crud/product_view/$id");
		            }

		            $_FILES['file']['name']     = $_FILES['pro_img']['name'][$i];
		            $_FILES['file']['type']     = $_FILES['pro_img']['type'][$i];
		            $_FILES['file']['tmp_name'] = $_FILES['pro_img']['tmp_name'][$i];
		            $_FILES['file']['error']    = $_FILES['pro_img']['error'][$i];
		            $_FILES['file']['size']     = $_FILES['pro_img']['size'][$i];

		            $this->upload->initialize($config);

		            if($this->upload->do_upload('file'))
		            {

		                $new_img = $this->upload->data('file_name');

		                /* delete old image safely */
		                if(!empty($img) && $img != "default.png" && file_exists($upload_path.$img))
		                {
		                    unlink($upload_path.$img);
		                }

		                $img = $new_img;
		            }
		            else
		            {
		                log_message('error',$this->upload->display_errors());
		                $success = false;
		            }
		        }

		        $update = $this->db->where('id',$pro_img_id[$i])->update('product_img',[

		            'pro_id' => $id,
		            'img'    => $img

		        ]);

		        if(!$update){
		            $success = false;
		        }
		    }

		    if($success)
		    {
		        $this->alert("Product Image Successfully Updated");
		    }
		    else
		    {
		        $this->alert("Some images could not be updated","error");
		    }

		    return redirect("crud/product_view/$id");

		}

		public function product_img($id)
		{

		    if(empty($_FILES['pro_img']['name'][0]))
		    {
		        $this->alert("No image selected","error");
		        return redirect("crud/product_view/$id");
		    }

		    $upload_path = FCPATH.'assets/product_img/';

		    $config = [
		        'upload_path'   => $upload_path,
		        'allowed_types' => 'jpg|jpeg|png|webp|svg',
		        'max_size'      => 100,
		        'encrypt_name'  => TRUE
		    ];

		    $success = true;

		    $total_files = count($_FILES['pro_img']['name']);

		    for($i=0;$i<$total_files;$i++)
		    {

		        $_FILES['file']['name']     = $_FILES['pro_img']['name'][$i];
		        $_FILES['file']['type']     = $_FILES['pro_img']['type'][$i];
		        $_FILES['file']['tmp_name'] = $_FILES['pro_img']['tmp_name'][$i];
		        $_FILES['file']['error']    = $_FILES['pro_img']['error'][$i];
		        $_FILES['file']['size']     = $_FILES['pro_img']['size'][$i];

		        $this->upload->initialize($config);

		        if($this->upload->do_upload('file'))
		        {

		            $img = $this->upload->data('file_name');

		            $insert = $this->fetch->insert_separate('product_img',$id,$img);

		            if(!$insert){
		                $success = false;
		            }

		        }
		        else
		        {
		            log_message('error',$this->upload->display_errors());
		            $success = false;
		        }
		    }

		    if($success)
		    {
		        $this->alert("Product Image Successfully Added");
		    }
		    else
		    {
		        $this->alert("Some images could not be uploaded","error");
		    }

		    return redirect("crud/product_view/$id");

		}

		public function delete_product_ajax()
		{
			header('Content-Type: application/json');

			$ids = $this->input->post('ids');

			// single delete support
			if(empty($ids)){

				$single_id =
				$this->input->post('id');

				$ids = [$single_id];
			}

			// validation
			if(empty($ids)){

				echo json_encode([

					'status' => 'error',

					'message' => 'Invalid request'

				]);

				exit;
			}

			foreach($ids as $id){

				// images
				$img_id = $this->fetch
				->fetch_detail(
					"pro_image",
					"pro_id",
					$id
				);

				// main files
				$main_img = $this->fetch
				->get_username(
					$id,
					"products",
					"image"
				);

				$manual = $this->fetch
				->get_username(
					$id,
					"products",
					"user_manual"
				);

				$wiring_scheme = $this->fetch
				->get_username(
					$id,
					"products",
					"wiring_scheme"
				);

				$brochure = $this->fetch
				->get_username(
					$id,
					"products",
					"brochure"
				);

				$driver = $this->fetch
				->get_username(
					$id,
					"products",
					"driver"
				);

				// relations
				$feature = $this->fetch
				->fetch_detail(
					"product_feature",
					"pro_id",
					$id
				);

				$specification = $this->fetch
				->fetch_detail(
					"product_specification",
					"product_id",
					$id
				);

				// delete product
				$this->db
				->where('id',$id)
				->delete('products');

				// main image
				if(
					!empty($main_img)
					&&
					$main_img != "default.png"
					&&
					file_exists(
						FCPATH.
						"assets/product_img/".
						$main_img
					)
				){

					unlink(
						FCPATH.
						"assets/product_img/".
						$main_img
					);
				}

				// manual
				if(
					!empty($manual)
					&&
					file_exists(
						FCPATH.
						"assets/manual/".
						$manual
					)
				){

					unlink(
						FCPATH.
						"assets/manual/".
						$manual
					);
				}

				// wiring
				if(
					!empty($wiring_scheme)
					&&
					file_exists(
						FCPATH.
						"assets/wiring/".
						$wiring_scheme
					)
				){

					unlink(
						FCPATH.
						"assets/wiring/".
						$wiring_scheme
					);
				}

				// brochure
				if(
					!empty($brochure)
					&&
					file_exists(
						FCPATH.
						"assets/brochure/".
						$brochure
					)
				){

					unlink(
						FCPATH.
						"assets/brochure/".
						$brochure
					);
				}

				// driver
				if(
					!empty($driver)
					&&
					file_exists(
						FCPATH.
						"assets/driver/".
						$driver
					)
				){

					unlink(
						FCPATH.
						"assets/driver/".
						$driver
					);
				}

				// gallery images
				if(!empty($img_id)){

					foreach($img_id as $img){

						$this->db->delete(
							'pro_image',
							['id'=>$img->id]
						);

						if(
							!empty($img->pro_img)
							&&
							$img->pro_img != "default.png"
							&&
							file_exists(
								FCPATH.
								"assets/product_img/".
								$img->pro_img
							)
						){

							unlink(
								FCPATH.
								"assets/product_img/".
								$img->pro_img
							);
						}
					}
				}

				// features
				if(!empty($feature)){

					foreach($feature as $f){

						$this->db->delete(
							'product_feature',
							['id'=>$f->id]
						);

						if(
							!empty($f->image)
							&&
							$f->image != "default.webp"
							&&
							file_exists(
								FCPATH.
								"assets/product_feature/".
								$f->image
							)
						){

							unlink(
								FCPATH.
								"assets/product_feature/".
								$f->image
							);
						}
					}
				}

				// specification
				if(!empty($specification)){

					foreach($specification as $s){

						$this->db->delete(
							'product_specification',
							['id'=>$s->id]
						);
					}
				}
			}

			echo json_encode([

				'status' => 'success',

				'message' =>
				'Product deleted successfully'

			]);

			exit;
		}

		public function user_delete($id)
		{

		    $delete = $this->fetch->delete('id',$id,'users');

		    if($delete)
		    {
		        $this->alert("User Deleted");
		    }
		    else
		    {
		        $this->alert("User Not Deleted","error");
		    }

		    return redirect("crud/view_user");

		}

		public function delete_blog_ajax()
		{
			header('Content-Type: application/json');

			// ajax only
			if(
				!$this->input
				->is_ajax_request()
			){

				echo json_encode([

					'status'=>'error',

					'message'=>'Invalid request'

				]);

				exit;
			}

			// id
			$id =

			(int)$this->input
			->post('id');

			// invalid
			if(empty($id)){

				echo json_encode([

					'status'=>'error',

					'message'=>'Invalid blog id'

				]);

				exit;
			}

			// fetch blog
			$blog =

			$this->db
			->get_where(
				'blog',
				['id'=>$id]
			)
			->row();

			// not found
			if(!$blog){

				echo json_encode([

					'status'=>'error',

					'message'=>'Blog not found'

				]);

				exit;
			}

			// delete blog
			$delete =

			$this->db
			->delete(
				'blog',
				['id'=>$id]
			);

			// success
			if($delete){

				// image delete
				if(
					!empty($blog->img)
					&&
					file_exists(
						'./assets/img/blog/'.
						$blog->img
					)
				){

					unlink(
						'./assets/img/blog/'.
						$blog->img
					);
				}

				// banner delete
				if(
					!empty(
						$blog->banner_img
					)
					&&
					file_exists(
						'./assets/img/blog/'.
						$blog->banner_img
					)
				){

					unlink(
						'./assets/img/blog/'.
						$blog->banner_img
					);
				}

				echo json_encode([

					'status'=>'success'

				]);

			}else{

				echo json_encode([

					'status'=>'error',

					'message'=>'Blog not deleted'

				]);
			}

			exit;
		}

		public function delete_multiple_blog_ajax()
		{
			header('Content-Type: application/json');

			// ajax only
			if(
				!$this->input
				->is_ajax_request()
			){

				echo json_encode([

					'status'=>'error',

					'message'=>'Invalid request'

				]);

				exit;
			}

			// ids
			$ids =

			$this->input
			->post('ids');

			// invalid
			if(
				empty($ids)
				||
				!is_array($ids)
			){

				echo json_encode([

					'status'=>'error',

					'message'=>'No records selected'

				]);

				exit;
			}

			// loop delete
			foreach($ids as $id){

				$blog =

				$this->db
				->get_where(
					'blog',
					['id'=>$id]
				)
				->row();

				if($blog){

					// delete db
					$this->db
					->delete(
						'blog',
						['id'=>$id]
					);

					// image delete
					if(
						!empty($blog->img)
						&&
						file_exists(
							'./assets/img/blog/'.
							$blog->img
						)
					){

						unlink(
							'./assets/img/blog/'.
							$blog->img
						);
					}

					// banner delete
					if(
						!empty(
							$blog->banner_img
						)
						&&
						file_exists(
							'./assets/img/blog/'.
							$blog->banner_img
						)
					){

						unlink(
							'./assets/img/blog/'.
							$blog->banner_img
						);
					}
				}
			}

			echo json_encode([

				'status'=>'success'

			]);

			exit;
		}
				
		//add blog
		public function addblog()
{
    header('Content-Type: application/json');

    // =====================
    // AJAX ONLY
    // =====================

    if(
        !$this->input
        ->is_ajax_request()
    ){

        echo json_encode([

            'status'=>'error',

            'message'=>'Invalid request'

        ]);

        exit;
    }

    // =====================
    // VALIDATION RULES
    // =====================

    $this->form_validation
    ->set_rules(
        'title',
        'Title',
        'required|trim|max_length[60]'
    );

    $this->form_validation
    ->set_rules(
        'meta_description',
        'Meta Description',
        'required|trim|max_length[160]'
    );

    $this->form_validation
    ->set_rules(
        'heading',
        'Heading',
        'required|trim'
    );

    $this->form_validation
    ->set_rules(
        'category',
        'Category',
        'required|trim'
    );

    $this->form_validation
    ->set_rules(
        'short_description',
        'Short Description',
        'required|trim|max_length[160]'
    );

    $this->form_validation
    ->set_rules(
        'table_of_content',
        'Table Of Content',
        'required'
    );

    $this->form_validation
    ->set_rules(
        'description',
        'Description',
        'required'
    );

    $this->form_validation
    ->set_rules(
        'benefits',
        'Benefits',
        'required'
    );

    $this->form_validation
    ->set_rules(
        'why_atlanta',
        'Why Atlanta',
        'required'
    );

    // =====================
    // COLLECT ERRORS
    // =====================

    $errors = [];

    // form validation errors
    if(
        $this->form_validation
        ->run() == FALSE
    ){

        $errors = [

            'title'=>
            form_error('title'),

            'meta_description'=>
            form_error('meta_description'),

            'heading'=>
            form_error('heading'),

            'category'=>
            form_error('category'),

            'short_description'=>
            form_error('short_description'),

            'table_of_content'=>
            form_error('table_of_content'),

            'description'=>
            form_error('description'),

            'benefits'=>
            form_error('benefits'),

            'why_atlanta'=>
            form_error('why_atlanta')

        ];
    }

    // =====================
    // IMAGE VALIDATION
    // =====================

    // blog image required
    if(
        empty($_FILES['img']['name'])
    ){

        $errors['img'] =
        'Blog image is required';
    }

    // banner image required
    if(
        empty(
            $_FILES['banner_img']['name']
        )
    ){

        $errors['banner_img'] =
        'Banner image is required';
    }

    // =====================
    // RETURN VALIDATION
    // =====================

    if(!empty($errors)){

        echo json_encode([

            'status'=>
            'validation_error',

            'errors'=>$errors

        ]);

        exit;
    }

    // =====================
    // UPLOAD CONFIG
    // =====================

   // =====================
// UPLOAD CONFIG
// =====================

$config = [

    'upload_path' =>
    './assets/img/blog/',

    'allowed_types' =>
    'jpg|jpeg|png|webp',

    'max_size' =>
    100,

    'encrypt_name' =>
    TRUE

];

$this->upload
->initialize($config);

    $this->load
    ->library(
        'upload',
        $config
    );

    // =====================
    // BLOG IMAGE UPLOAD
    // =====================

    $img = null;

    if(
        !empty(
            $_FILES['img']['name']
        )
    ){

        // size validation
        if(
            $_FILES['img']['size']
            > 102400
        ){

            echo json_encode([

                'status'=>
                'validation_error',

                'errors'=>[

                    'img'=>
                    'Image must be under 100 KB'

                ]

            ]);

            exit;
        }

        // upload image
        if(
            !$this->upload
            ->do_upload('img')
        ){

            echo json_encode([

                'status'=>
                'validation_error',

                'errors'=>[

                    'img'=>
                    strip_tags(
                        $this->upload
                        ->display_errors()
                    )

                ]

            ]);

            exit;
        }

        $img =
        $this->upload
        ->data('file_name');
    }

    // =====================
    // BANNER IMAGE UPLOAD
    // =====================

    $banner_img = null;

    if(
        !empty(
            $_FILES['banner_img']['name']
        )
    ){

        // size validation
        if(
            $_FILES['banner_img']['size']
            > 102400
        ){

            echo json_encode([

                'status'=>
                'validation_error',

                'errors'=>[

                    'banner_img'=>
                    'Banner image must be under 100 KB'

                ]

            ]);

            exit;
        }

        // reinitialize upload
        $this->upload
        ->initialize($config);

        // upload banner
        if(
            !$this->upload
            ->do_upload('banner_img')
        ){

            echo json_encode([

                'status'=>
                'validation_error',

                'errors'=>[

                    'banner_img'=>
                    strip_tags(
                        $this->upload
                        ->display_errors()
                    )

                ]

            ]);

            exit;
        }

        $banner_img =
        $this->upload
        ->data('file_name');
    }

    // =====================
    // INSERT DATA
    // =====================

    $data = [

        'title'=>
        htmlspecialchars(
            $this->input
            ->post('title',TRUE)
        ),

        'meta_description'=>
        htmlspecialchars(
            $this->input
            ->post(
                'meta_description',
                TRUE
            )
        ),

        'category'=>
        htmlspecialchars(
            $this->input
            ->post('category',TRUE)
        ),

        'heading'=>
        htmlspecialchars(
            $this->input
            ->post('heading',TRUE)
        ),

        'short_description'=>
        htmlspecialchars(
            $this->input
            ->post(
                'short_description',
                TRUE
            )
        ),

        // rich text
        'table_of_content'=>
        $this->input
        ->post(
            'table_of_content',
            FALSE
        ),

        'description'=>
        $this->input
        ->post(
            'description',
            FALSE
        ),

        'benefits'=>
        $this->input
        ->post(
            'benefits',
            FALSE
        ),

        'why_atlanta'=>
        $this->input
        ->post(
            'why_atlanta',
            FALSE
        ),

        'img'=>$img,

        'banner_img'=>$banner_img,

        'date'=>date("d F Y"),

        'status'=>1
    ];

    // =====================
    // INSERT BLOG
    // =====================

    $insert =

    $this->fetch
    ->insert_data(
        'blog',
        $data
    );

    // =====================
    // SUCCESS
    // =====================

    if($insert){

        echo json_encode([

            'status'=>'success',

            'message'=>
            'Blog added successfully'

        ]);

    }else{

        // delete uploaded image
        if(
            !empty($img)
            &&
            file_exists(
                $upload_path.$img
            )
        ){

            unlink(
                $upload_path.$img
            );
        }

        // delete banner image
        if(
            !empty($banner_img)
            &&
            file_exists(
                $upload_path.$banner_img
            )
        ){

            unlink(
                $upload_path.$banner_img
            );
        }

        echo json_encode([

            'status'=>'error',

            'message'=>
            'Blog not added'

        ]);
    }

    exit;
}
	
		public function view_blog()
		{
			$this->load->view('admin/view-blog');
		}
		
		//blog view
		public function blog_view($id)
		{
			$res = $this->fetch->fetch_details('blog','id',$id);
			$this->load->view('admin/blog_view',['ress'=>$res]);
		}
		
		//blog update redirection
		/*public function blog_update($id)
		{
			$res = $this->fetch->fetch_details('blog','id',$id);
		
			$this->load->view('admin/blog_edit',['ress'=>$res]);
		}*/
		
		//blog update
		public function editblog($id)
		{
			header('Content-Type: application/json');

			// ajax only
			if(
				!$this->input
				->is_ajax_request()
			){

				echo json_encode([

					'status'=>'error',

					'message'=>'Invalid request'

				]);

				exit;
			}

			// =====================
			// VALIDATION RULES
			// =====================

			$this->form_validation
			->set_rules(
				'title',
				'Title',
				'required|trim|max_length[60]'
			);

			$this->form_validation
			->set_rules(
				'meta_description',
				'Meta Description',
				'required|trim|max_length[160]'
			);

			$this->form_validation
			->set_rules(
				'heading',
				'Heading',
				'required|trim'
			);

			$this->form_validation
			->set_rules(
				'category',
				'Category',
				'required|trim'
			);

			$this->form_validation
			->set_rules(
				'short_description',
				'Short Description',
				'required|trim|max_length[160]'
			);

			$this->form_validation
			->set_rules(
				'table_of_content',
				'Table Of Content',
				'required'
			);

			$this->form_validation
			->set_rules(
				'description',
				'Description',
				'required'
			);

			// =====================
			// VALIDATION ERRORS
			// =====================

			if(
				$this->form_validation
				->run() == FALSE
			){

				echo json_encode([

					'status'=>
					'validation_error',

					'errors'=>[

						'title'=>
						form_error('title'),

						'meta_description'=>
						form_error('meta_description'),

						'heading'=>
						form_error('heading'),

						'category'=>
						form_error('category'),

						'short_description'=>
						form_error('short_description'),

						'table_of_content'=>
						form_error('table_of_content'),

						'description'=>
						form_error('description')

					]

				]);

				exit;
			}

			// =====================
			// UPLOAD CONFIG
			// =====================

			$config = [

				'upload_path' =>
				'./assets/img/blog/',

				'allowed_types' =>
				'jpg|jpeg|png|webp',

				'max_size' =>
				100,

				'encrypt_name' =>
				TRUE

			];

			$this->upload
			->initialize($config);

			// =====================
			// BLOG IMAGE
			// =====================

			$blog =

			$this->input
			->post('img2');

			if(
				!empty(
					$_FILES['img']['name']
				)
			){

				// upload image
				if(
					!$this->upload
					->do_upload('img')
				){

					echo json_encode([

						'status'=>
						'validation_error',

						'errors'=>[

							'img'=>
							strip_tags(
								$this->upload
								->display_errors()
							)

						]

					]);

					exit;
				}

				$new_img =

				$this->upload
				->data('file_name');

				// delete old image
				if(
					!empty($blog)
					&&
					file_exists(
						'./assets/img/blog/'.
						$blog
					)
				){

					unlink(
						'./assets/img/blog/'.
						$blog
					);
				}

				$blog = $new_img;
			}

			// =====================
			// BANNER IMAGE
			// =====================

			$banner_img =

			$this->input
			->post('bimg');

			if(
				!empty(
					$_FILES['banner_img']['name']
				)
			){

				// reinitialize
				$this->upload
				->initialize($config);

				// upload banner
				if(
					!$this->upload
					->do_upload(
						'banner_img'
					)
				){

					echo json_encode([

						'status'=>
						'validation_error',

						'errors'=>[

							'banner_img'=>
							strip_tags(
								$this->upload
								->display_errors()
							)

						]

					]);

					exit;
				}

				$new_banner =

				$this->upload
				->data('file_name');

				// delete old banner
				if(
					!empty($banner_img)
					&&
					file_exists(
						'./assets/img/blog/'.
						$banner_img
					)
				){

					unlink(
						'./assets/img/blog/'.
						$banner_img
					);
				}

				$banner_img =
				$new_banner;
			}

			// =====================
			// UPDATE DATA
			// =====================

			$data = [

				'title'=>
				htmlspecialchars(
					$this->input
					->post('title',TRUE)
				),

				'meta_description'=>
				htmlspecialchars(
					$this->input
					->post(
						'meta_description',
						TRUE
					)
				),

				'category'=>
				htmlspecialchars(
					$this->input
					->post('category',TRUE)
				),

				'heading'=>
				htmlspecialchars(
					$this->input
					->post('heading',TRUE)
				),

				'short_description'=>
				htmlspecialchars(
					$this->input
					->post(
						'short_description',
						TRUE
					)
				),

				'table_of_content'=>
				$this->input
				->post(
					'table_of_content',
					FALSE
				),

				'description'=>
				$this->input
				->post(
					'description',
					FALSE
				),

				'benefits'=>
				$this->input
				->post(
					'benefits',
					FALSE
				),

				'why_atlanta'=>
				$this->input
				->post(
					'why_atlanta',
					FALSE
				),

				'img'=>$blog,

				'banner_img'=>
				$banner_img,

				'status'=>
				$this->input
				->post('status')

			];

			// update
			$update =

			$this->fetch
			->update_condition(
				'blog',
				$data,
				'id',
				$id
			);

			// success
			if($update){

				echo json_encode([

					'status'=>'success',

					'message'=>
					'Blog updated successfully'

				]);

			}else{

				echo json_encode([

					'status'=>'error',

					'message'=>
					'Blog not updated'

				]);
			}

			exit;
		}
		
		public function blog_delete($id)
		{

		    $img = $this->fetch->get_username($id,"blog","img");

		    $delete = $this->fetch->delete('id',$id,'blog');

		    if($delete)
		    {

		        if(!empty($img) && $img != "default.jpg" && file_exists("assets/img/blog/".$img))
		        {
		            unlink("assets/img/blog/".$img);
		        }

		        $this->alert("Blog Deleted");
		    }
		    else
		    {
		        $this->alert("Blog Not Deleted","error");
		    }

		    return redirect("crud/view_blog");

		}
		
		
		public function addwikicategory()
		{
		    if (!$this->input->is_ajax_request()) {
		        show_404();
		    }

		    $this->form_validation->set_rules('name', 'Wiki Category Name', 'required|trim');

		    if ($this->form_validation->run() == FALSE) {

		        echo json_encode([
		            'status'  => false,
		            'message' => strip_tags(validation_errors())
		        ]);
		        return;
		    }

		    $lastOrder = $this->db->select_max('sort_order')->get('wiki_category')->row();
			$nextOrder = ($lastOrder->sort_order ?? 0) + 1;
			$name = $this->security->xss_clean($this->input->post('name', true));

			$data = [
			    'name'       => $name,
			    'status'     => 1,
			    'sort_order' => $nextOrder,
			    'created_on' => date('d F Y')
			];

		    $this->fetch->insert_data('wiki_category', $data);

		    if ($this->db->affected_rows() > 0) {
				    echo json_encode([
				        'status'  => true,
				        'message' => 'Wiki Category Successfully Added'
				    ]);
				} else {
				    echo json_encode([
				        'status'  => false,
				        'message' => 'Wiki Category Not Added'
				    ]);
				}
		}
		
		
		public function view_wiki_category()
		{
			$this->load->view('admin/view-wiki-category');
		}

		public function updateWikiCategoryOrder()
		{
		    $id = (int)$this->input->post('id');
		    $direction = $this->input->post('direction', true);

		    $current = $this->db
		        ->where('id', $id)
		        ->get('wiki_category')
		        ->row();

		    if (!$current) {
		        echo json_encode([
		            'status' => false,
		            'message' => 'Category not found'
		        ]);
		        exit;
		    }

		    if ($direction == 'up') {

		        $swap = $this->db
		            ->where('sort_order <', $current->sort_order)
		            ->order_by('sort_order', 'DESC')
		            ->limit(1)
		            ->get('wiki_category')
		            ->row();

		    } else {

		        $swap = $this->db
		            ->where('sort_order >', $current->sort_order)
		            ->order_by('sort_order', 'ASC')
		            ->limit(1)
		            ->get('wiki_category')
		            ->row();
		    }

		    if (!$swap) {
		        echo json_encode([
		            'status' => false,
		            'message' => 'No more rows available'
		        ]);
		    }

		    $this->db->where('id', $current->id)->update('wiki_category', [
		        'sort_order' => $swap->sort_order
		    ]);

		    $this->db->where('id', $swap->id)->update('wiki_category', [
		        'sort_order' => $current->sort_order
		    ]);

		    echo json_encode([
		        'status' => true
		    ]);
		}
		
		public function wiki_cat_view($id)
		{
			$res = $this->fetch->fetch_details('wiki_category','id',$id);
			$this->load->view('admin/wiki_cat_view',['ress'=>$res]);
		}
		
		public function editwikicat($id)
		{
		    if (!$this->input->is_ajax_request()) {
		        show_404();
		    }

		    $this->form_validation->set_rules('name', 'Wiki Category Name', 'required|trim');
		    $this->form_validation->set_rules('status', 'Status', 'required');

		    if ($this->form_validation->run() == FALSE) {
		        echo json_encode([
		            'status'  => false,
		            'message' => strip_tags(validation_errors())
		        ]);
		        return;
		    }

		    $name   = trim($this->input->post('name', true));
		    $status = $this->input->post('status', true);

		    $exists = $this->db
		        ->where('LOWER(name)', strtolower($name))
		        ->where('id !=', $id)
		        ->get('wiki_category')
		        ->row();

		    if ($exists) {
		        echo json_encode([
		            'status'  => false,
		            'message' => 'Wiki Category already exists'
		        ]);
		        return;
		    }

		    $data = [
		        'name'   => $name,
		        'status' => $status
		    ];

		    $this->fetch->update_condition('wiki_category', $data, 'id', $id);

		    if ($this->db->affected_rows() > 0) {
		        echo json_encode([
		            'status'  => true,
		            'message' => 'Wiki Category Successfully Updated'
		        ]);
		    } else {
		        echo json_encode([
		            'status'  => false,
		            'message' => 'No changes were made'
		        ]);
		    }
		}

		public function wiki_cat_delete()
		{
		    if (!$this->input->is_ajax_request()) {
		        show_404();
		    }

		    $id = (int)$this->input->post('id');

		    if (!$id) {
		        echo json_encode([
		            'status' => false,
		            'message' => 'Invalid category id'
		        ]);
		        exit;
		    }

		    $check = $this->db
		        ->where('id', $id)
		        ->get('wiki_category')
		        ->row();

		    if (!$check) {
		        echo json_encode([
		            'status' => false,
		            'message' => 'Wiki Category not found'
		        ]);
		        exit;
		    }

		    $delete = $this->fetch->delete('id', $id, 'wiki_category');

		    if ($delete) {
		        echo json_encode([
		            'status' => true,
		            'message' => 'Wiki Category Deleted Successfully'
		        ]);
		    } else {
		        echo json_encode([
		            'status' => false,
		            'message' => 'Wiki Category Not Deleted'
		        ]);
		    }
		    exit;
		}
		
		public function addwikisubcategory()
		{

		    $product      = $this->input->post('product');
		    $category     = $this->input->post('category');
		    $subcategory  = $this->input->post('name');

		    if(empty($product))
		    {
		        $this->alert("No data submitted","error");
		        return redirect("crud/view_wiki_subcategory");
		    }

		    $current_date = date("d F Y");

		    $success = true;

		    for($i=0; $i<count($product); $i++)
		    {

		        $data = [

		            'pid'            => $product[$i],
		            'wiki_category'  => $category[$i],
		            'subcategory'    => $subcategory[$i],
		            'status'         => 1,
		            'created_on'     => $current_date

		        ];

		        $insert = $this->fetch->insert_data('wiki_subcategory',$data);

		        if(!$insert){
		            $success = false;
		        }
		    }

		    if($success)
		    {
		        $this->alert("Wiki Sub Category Successfully Added");
		    }
		    else
		    {
		        $this->alert("Some records could not be inserted","error");
		    }

		    return redirect("crud/view_wiki_subcategory");

		}

		public function addWikiSubcategoryBulk()
	{
		if (!$this->input->is_ajax_request()) {
			show_404();
		}

		$product_id       = (int)$this->input->post('product_id');
		$wiki_category_id = (int)$this->input->post('wiki_category_id');
		$subcategory_name = $this->input->post('subcategory_name');

		if (!$product_id) {
			echo json_encode([
				'status' => false,
				'message' => 'Please select product'
			]);
			exit;
		}

		if (!$wiki_category_id) {
			echo json_encode([
				'status' => false,
				'message' => 'Please select wiki category'
			]);
			exit;
		}

		if (empty($subcategory_name)) {
			echo json_encode([
				'status' => false,
				'message' => 'Please enter at least one subcategory'
			]);
			exit;
		}

		$current_date = date("d F Y");
		$inserted = 0;
		$duplicate = 0;

		$lastOrder = $this->db->select_max('sort_order')->get('wiki_subcategory')->row();
		$nextOrder = (!empty($lastOrder->sort_order)) ? $lastOrder->sort_order + 1 : 1;

		foreach ($subcategory_name as $name) {

			$name = trim($name);

			if ($name == '') {
				continue;
			}

			$exists = $this->db
				->where('pid', $product_id)
				->where('wiki_category', $wiki_category_id)
				->where('LOWER(subcategory)', strtolower($name))
				->get('wiki_subcategory')
				->row();

			if ($exists) {
				$duplicate++;
				continue;
			}

			$data = [
				'pid'            => $product_id,
				'wiki_category'  => $wiki_category_id,
				'subcategory'    => $name,
				'status'         => 1,
				'sort_order'     => $nextOrder,
				'created_on'     => $current_date
			];

			$this->db->insert('wiki_subcategory', $data);

			if ($this->db->affected_rows() > 0) {
				$inserted++;
				$nextOrder++;
			}
		}

		if ($inserted > 0) {

			$message = $inserted . ' Wiki Sub Category Successfully Added';

			if ($duplicate > 0) {
				$message .= ' and ' . $duplicate . ' duplicate skipped';
			}

			echo json_encode([
				'status' => true,
				'message' => $message
			]);
		} else {

			echo json_encode([
				'status' => false,
				'message' => 'No new subcategory added. All entries may already exist.'
			]);
		}

		exit;
	}

public function updateWikiSubcategoryOrder()
{
    if (!$this->input->is_ajax_request()) {
        show_404();
    }

    $id = (int)$this->input->post('id');
    $direction = $this->input->post('direction', true);

    $current = $this->db
        ->where('id', $id)
        ->get('wiki_subcategory')
        ->row();

    if (!$current) {
        echo json_encode([
            'status' => false,
            'message' => 'Subcategory not found'
        ]);
        exit;
    }

    if ($direction == 'up') {

        $swap = $this->db
            ->where('sort_order <', $current->sort_order)
            ->order_by('sort_order', 'DESC')
            ->limit(1)
            ->get('wiki_subcategory')
            ->row();

    } else {

        $swap = $this->db
            ->where('sort_order >', $current->sort_order)
            ->order_by('sort_order', 'ASC')
            ->limit(1)
            ->get('wiki_subcategory')
            ->row();
    }

    if (!$swap) {
        echo json_encode([
            'status' => false,
            'message' => 'No more rows available'
        ]);
        exit;
    }

    $this->db->where('id', $current->id)->update('wiki_subcategory', [
        'sort_order' => $swap->sort_order
    ]);

    $this->db->where('id', $swap->id)->update('wiki_subcategory', [
        'sort_order' => $current->sort_order
    ]);

    echo json_encode([
        'status' => true,
        'message' => 'Order updated successfully'
    ]);
    exit;
}
		
		public function view_wiki_subcategory()
		{
			$this->load->view('admin/view-wiki-subcategory');
		}
		
		public function wiki_subcat_delete()
		{
		    if (!$this->input->is_ajax_request()) {
		        show_404();
		    }

		    $id = (int)$this->input->post('id');

		    if (!$id) {
		        echo json_encode([
		            'status' => false,
		            'message' => 'Invalid category id'
		        ]);
		        exit;
		    }

		    $check = $this->db
		        ->where('id', $id)
		        ->get('wiki_subcategory')
		        ->row();

		    if (!$check) {
		        echo json_encode([
		            'status' => false,
		            'message' => 'Wiki Sub Category not found'
		        ]);
		        exit;
		    }

		    $this->db->where('id', $id);
			$this->db->delete('wiki_subcategory');

			if ($this->db->affected_rows() > 0) {
			    echo json_encode([
			        'status' => true,
			        'message' => 'Wiki Sub Category Deleted Successfully'
			    ]);
			} else {
			    echo json_encode([
			        'status' => false,
			        'message' => 'Wiki Sub Category Not Deleted'
			    ]);
			}

			exit;
		}

		public function wiki_subcat_view($id)
		{
			$res = $this->fetch->fetch_details('wiki_subcategory','id',$id);
			$this->load->view('admin/wiki_subcat_view',['ress'=>$res]);
		}

		public function editwikisubcat($id)
{
    if (!$this->input->is_ajax_request()) {
        show_404();
    }

    $this->form_validation->set_rules('name', 'Wiki Sub Category Name', 'required|trim');
    $this->form_validation->set_rules('product_id', 'Product', 'required');
    $this->form_validation->set_rules('wiki_category_id', 'Wiki Category', 'required');
    $this->form_validation->set_rules('status', 'Status', 'required');

    if ($this->form_validation->run() == FALSE) {
        echo json_encode([
            'status'  => false,
            'message' => strip_tags(validation_errors())
        ]);
        exit;
    }

    $pid               = (int)$this->input->post('product_id', true);
    $wiki_category_id  = (int)$this->input->post('wiki_category_id', true);
    $subcategory_name  = trim($this->input->post('name', true));
    $status            = (int)$this->input->post('status', true);

    $exists = $this->db
        ->where('pid', $pid)
        ->where('wiki_category', $wiki_category_id)
        ->where('LOWER(subcategory)', strtolower($subcategory_name))
        ->where('id !=', $id)
        ->get('wiki_subcategory')
        ->row();

    if ($exists) {
        echo json_encode([
            'status'  => false,
            'message' => 'Wiki Sub Category already exists'
        ]);
        exit;
    }

    $data = [
        'pid'           => $pid,
        'wiki_category' => $wiki_category_id,
        'subcategory'   => $subcategory_name,
        'status'        => $status
    ];

    $this->db->where('id', $id);
    $this->db->update('wiki_subcategory', $data);

    if ($this->db->affected_rows() > 0) {
        echo json_encode([
            'status'  => true,
            'message' => 'Wiki Sub Category Successfully Updated'
        ]);
    } else {
        echo json_encode([
            'status'  => false,
            'message' => 'No changes were made'
        ]);
    }

    exit;
}
		
		public function getWikiCategoryByProduct()
		{
		    if (!$this->input->is_ajax_request()) {
		        show_404();
		    }

		    $product_id = (int)$this->input->post('product_id');

		    $this->db->select('wiki_category.id, wiki_category.name');
		    $this->db->from('wiki_subcategory');
		    $this->db->join('wiki_category', 'wiki_category.id = wiki_subcategory.wiki_category');
		    $this->db->where('wiki_subcategory.pid', $product_id);
		    $this->db->group_by('wiki_category.id');

		    $result = $this->db->get()->result();

		    echo json_encode($result);
		    exit;
		}

		public function getWikiSubcategoryByProductCategory()
		{
		    if (!$this->input->is_ajax_request()) {
		        show_404();
		    }

		    $product_id = (int)$this->input->post('product_id');
		    $category_id = (int)$this->input->post('category_id');

		    $result = $this->db
		        ->where('pid', $product_id)
		        ->where('wiki_category', $category_id)
		        ->where('status', 1)
		        ->order_by('subcategory', 'ASC')
		        ->get('wiki_subcategory')
		        ->result();

		    echo json_encode($result);
		    exit;
		}

		
		public function addwiki()
		{
		    if (!$this->input->is_ajax_request()) {
		        show_404();
		    }

		    $this->form_validation->set_rules('title', 'Meta Title', 'required|trim');
		    $this->form_validation->set_rules('meta_description', 'Meta Description', 'required|trim');
		    $this->form_validation->set_rules('product', 'Product', 'required');
		    $this->form_validation->set_rules('category', 'Wiki Category', 'required');
		    $this->form_validation->set_rules('subcategory', 'Wiki Sub Category', 'required');
		    $this->form_validation->set_rules('description', 'Description', 'required|trim');

		    if ($this->form_validation->run() == FALSE) {
		        echo json_encode([
		            'status'  => false,
		            'message' => strip_tags(validation_errors())
		        ]);
		        exit;
		    }

		    $lastOrder = $this->db->select_max('sort_order')->get('wiki_content')->row();
			$nextOrder = (!empty($lastOrder->sort_order)) ? $lastOrder->sort_order + 1 : 1;

		    $data = [
			    'title'            => $this->input->post('title', true),
			    'meta_description' => $this->input->post('meta_description', true),
			    'pid'              => $this->input->post('product', true),
			    'wiki_category'    => $this->input->post('category', true),
			    'wiki_subcategory' => $this->input->post('subcategory', true),
			    'discription'      => $this->input->post('description'),
			    'status'           => 1,
			    'sort_order'       => $nextOrder,
			    'created_on'       => date("d F Y")
			];

		    $exists = $this->db
		        ->where('title', $data['title'])
		        ->where('pid', $data['pid'])
		        ->where('wiki_category', $data['wiki_category'])
		        ->where('wiki_subcategory', $data['wiki_subcategory'])
		        ->get('wiki_content')
		        ->row();

		    if ($exists) {
		        echo json_encode([
		            'status'  => false,
		            'message' => 'Wiki already exists with same title and category'
		        ]);
		        exit;
		    }

		    $this->db->insert('wiki_content', $data);

		    if ($this->db->affected_rows() > 0) {
		        echo json_encode([
		            'status'  => true,
		            'message' => 'Wiki Successfully Added'
		        ]);
		    } else {
		        echo json_encode([
		            'status'  => false,
		            'message' => 'Wiki Not Added'
		        ]);
		    }

		    exit;
		}
		
		public function view_wiki()
		{
			$this->load->view('admin/view-wiki');
		}

		public function updateWikiOrder()
		{
		    if (!$this->input->is_ajax_request()) {
		        show_404();
		    }

		    $id = (int)$this->input->post('id');
		    $direction = $this->input->post('direction', true);

		    $current = $this->db
		        ->where('id', $id)
		        ->get('wiki_content')
		        ->row();

		    if (!$current) {
		        echo json_encode([
		            'status' => false,
		            'message' => 'Wiki not found'
		        ]);
		        exit;
		    }

		    if ($direction == 'up') {

		        $swap = $this->db
		            ->where('sort_order <', $current->sort_order)
		            ->order_by('sort_order', 'DESC')
		            ->limit(1)
		            ->get('wiki_content')
		            ->row();

		    } else {

		        $swap = $this->db
		            ->where('sort_order >', $current->sort_order)
		            ->order_by('sort_order', 'ASC')
		            ->limit(1)
		            ->get('wiki_content')
		            ->row();
		    }

		    if (!$swap) {
		        echo json_encode([
		            'status' => false,
		            'message' => 'No more rows available'
		        ]);
		        exit;
		    }

		    $this->db->where('id', $current->id)->update('wiki_content', [
		        'sort_order' => $swap->sort_order
		    ]);

		    $this->db->where('id', $swap->id)->update('wiki_content', [
		        'sort_order' => $current->sort_order
		    ]);

		    echo json_encode([
		        'status' => true,
		        'message' => 'Order updated successfully'
		    ]);
		    exit;
		}

		public function wiki_delete()
		{
		    error_reporting(E_ALL);
		    ini_set('display_errors', 1);

		    if (!$this->input->is_ajax_request()) {
		        show_404();
		    }

		    $id = (int)$this->input->post('id');

		    if (!$id) {
		        echo json_encode([
		            'status' => false,
		            'message' => 'Invalid wiki id'
		        ]);
		        exit;
		    }

		    $check = $this->db
		        ->where('id', $id)
		        ->get('wiki_content')
		        ->row();

		    if (!$check) {
		        echo json_encode([
		            'status' => false,
		            'message' => 'Wiki not found'
		        ]);
		        exit;
		    }

		    $this->db->where('id', $id);
		    $this->db->delete('wiki_content');

		    if ($this->db->affected_rows() > 0) {
		        echo json_encode([
		            'status' => true,
		            'message' => 'Wiki Deleted Successfully'
		        ]);
		    } else {
		        echo json_encode([
		            'status' => false,
		            'message' => 'Wiki Not Deleted'
		        ]);
		    }

		    exit;
		}
		
		public function wiki_view($id)
		{
			$res = $this->fetch->fetch_details('wiki_content','id',$id);
			$this->load->view('admin/wiki_view',['ress'=>$res]);
		}
		
		public function editwiki($id)
		{
		    if (!$this->input->is_ajax_request()) {
		        show_404();
		    }

		    $this->form_validation->set_rules('title', 'Meta Title', 'required|trim');
		    $this->form_validation->set_rules('meta_description', 'Meta Description', 'required|trim');
		    $this->form_validation->set_rules('product', 'Product', 'required');
		    $this->form_validation->set_rules('category', 'Wiki Category', 'required');
		    $this->form_validation->set_rules('subcategory', 'Wiki Sub Category', 'required');
		    $this->form_validation->set_rules('description', 'Description', 'required|trim');

		    if ($this->form_validation->run() == FALSE) {
		        echo json_encode([
		            'status'  => false,
		            'message' => strip_tags(validation_errors())
		        ]);
		        exit;
		    }

		    $data = [
		        'title'            => $this->input->post('title', true),
		        'meta_description' => $this->input->post('meta_description', true),
		        'pid'              => $this->input->post('product', true),
		        'wiki_category'    => $this->input->post('category', true),
		        'wiki_subcategory' => $this->input->post('subcategory', true),
		        'discription'      => $this->input->post('description'),
		        'status'           => $this->input->post('status', true)
		    ];

		    $exists = $this->db
		        ->where('title', $data['title'])
		        ->where('pid', $data['pid'])
		        ->where('wiki_category', $data['wiki_category'])
		        ->where('wiki_subcategory', $data['wiki_subcategory'])
		        ->where('id !=', $id)
		        ->get('wiki_content')
		        ->row();

		    if ($exists) {
		        echo json_encode([
		            'status'  => false,
		            'message' => 'Wiki already exists with same title and category'
		        ]);
		        exit;
		    }

		    $this->db->where('id', $id);
		    $this->db->update('wiki_content', $data);

		    if ($this->db->affected_rows() >= 0) {
		        echo json_encode([
		            'status'  => true,
		            'message' => 'Wiki Successfully Updated'
		        ]);
		    } else {
		        echo json_encode([
		            'status'  => false,
		            'message' => 'Wiki Not Updated'
		        ]);
		    }

		    exit;
		}
		
				
		// add jobs
		public function addjobs()
		{
			header('Content-Type: application/json');

			// ajax only
			if(!$this->input->is_ajax_request()){

				echo json_encode([

					'status' => 'error',

					'message' => 'Invalid request'

				]);

				exit;
			}

			// validation rules
			$fields = [

				'job_position',
				'location',
				'work_experience',
				'qualification',
				'openings',
				'roles',
				'requirements'

			];

			foreach($fields as $field){

				$this->form_validation->set_rules(

					$field,

					ucfirst(
						str_replace(
							'_',
							' ',
							$field
						)
					),

					'required|trim'

				);
			}

			// validation fail
			if($this->form_validation->run() == FALSE){

				$errors = [];

				foreach($fields as $field){

					$errors[$field] =
					form_error($field);
				}

				echo json_encode([

					'status' => 'validation_error',

					'errors' => $errors

				]);

				exit;
			}

			// insert data
			$data = [

				'job_position' =>
				$this->input->post(
					'job_position',
					TRUE
				),

				'location' =>
				$this->input->post(
					'location',
					TRUE
				),

				'work_experience' =>
				$this->input->post(
					'work_experience',
					TRUE
				),

				'qualification' =>
				$this->input->post(
					'qualification',
					TRUE
				),

				'openings' =>
				$this->input->post(
					'openings',
					TRUE
				),

				'roles' =>
				$this->input->post(
					'roles'
				),

				'requirements' =>
				$this->input->post(
					'requirements'
				),

				'status' => 1

			];

			// insert
			$insert =
			$this->fetch->insert_data(
				'career',
				$data
			);

			if($insert){

				echo json_encode([

					'status' => 'success',

					'message' =>
					'Job Successfully Added'

				]);

			}else{

				echo json_encode([

					'status' => 'error',

					'message' =>
					'Job Not Added'

				]);
			}

			exit;
		}
		
		// view jobs category page
		public function view_jobs()
		{
			$this->load->view('admin/view-jobs');
		}
		
		//job edit view
		public function job_update($id)
		{
			$res = $this->fetch->fetch_details('career','id',$id);
		
			$this->load->view('admin/job_edit',['ress'=>$res]);
		}
		
		//job update
		public function editjobs($id)
		{
			header('Content-Type: application/json');

			// ajax only
			if(!$this->input->is_ajax_request()){

				echo json_encode([

					'status' => 'error',

					'message' => 'Invalid request'

				]);

				exit;
			}

			// validation fields
			$fields = [

				'job_position',
				'location',
				'work_experience',
				'qualification',
				'openings',
				'roles',
				'requirements'

			];

			foreach($fields as $field){

				$this->form_validation->set_rules(

					$field,

					ucfirst(
						str_replace(
							'_',
							' ',
							$field
						)
					),

					'required|trim'

				);
			}

			// validation fail
			if($this->form_validation->run() == FALSE){

				$errors = [];

				foreach($fields as $field){

					$errors[$field] =
					form_error($field);
				}

				echo json_encode([

					'status' => 'validation_error',

					'errors' => $errors

				]);

				exit;
			}

			// update data
			$data = [

				'job_position' =>
				$this->input->post(
					'job_position',
					TRUE
				),

				'location' =>
				$this->input->post(
					'location',
					TRUE
				),

				'work_experience' =>
				$this->input->post(
					'work_experience',
					TRUE
				),

				'qualification' =>
				$this->input->post(
					'qualification',
					TRUE
				),

				'openings' =>
				$this->input->post(
					'openings',
					TRUE
				),

				'roles' =>
				$this->input->post(
					'roles'
				),

				'requirements' =>
				$this->input->post(
					'requirements'
				),

				'status' =>
				$this->input->post(
					'status'
				)

			];

			// update
			$update =
			$this->fetch
			->update_condition(
				'career',
				$data,
				'id',
				$id
			);

			if($update){

				echo json_encode([

					'status' => 'success',

					'message' =>
					'Job Successfully Updated'

				]);

			}else{

				echo json_encode([

					'status' => 'error',

					'message' =>
					'Job Not Updated'

				]);
			}

			exit;
		}

		//Add Roles
		public function addroles()
		{
			header(
				'Content-Type: application/json'
			);

			// ajax only
			if(
				!$this->input
				->is_ajax_request()
			){

				echo json_encode([

					'status'=>'error',

					'message'=>'Invalid request'

				]);

				exit;
			}

			// validation
			$this->form_validation
			->set_rules(

				'name',

				'Full Name',

				'required|trim'
			);

			$this->form_validation
			->set_rules(

				'email',

				'Email',

				'required|trim|valid_email|is_unique[admin.username]'
			);

			$this->form_validation
			->set_rules(

				'pwd',

				'Password',

				'required|min_length[6]'
			);

			$this->form_validation
			->set_rules(

				'cpwd',

				'Confirm Password',

				'required|matches[pwd]'
			);

			$this->form_validation
			->set_rules(

				'roles',

				'Role',

				'required'
			);

			// validation fail
			if(
				$this->form_validation
				->run() == FALSE
			){

				echo json_encode([

					'status'=>
					'validation_error',

					'errors'=>[

						'name'=>
						form_error('name'),

						'email'=>
						form_error('email'),

						'pwd'=>
						form_error('pwd'),

						'cpwd'=>
						form_error('cpwd'),

						'roles'=>
						form_error('roles')

					]

				]);

				exit;
			}

			// insert data
			$data = [

				'name'=>
				htmlspecialchars(
					$this->input
					->post('name',TRUE)
				),

				'username'=>
				htmlspecialchars(
					$this->input
					->post('email',TRUE)
				),

				'password'=>
				password_hash(

					$this->input
					->post('pwd'),

					PASSWORD_DEFAULT
				),

				'role'=>
				htmlspecialchars(
					$this->input
					->post('roles',TRUE)
				)
			];

			// insert
			$insert =

			$this->fetch
			->insert_data(
				'admin',
				$data
			);

			// success
			if($insert){

				echo json_encode([

					'status'=>'success',

					'message'=>
					'Role added successfully'

				]);

			}else{

				echo json_encode([

					'status'=>'error',

					'message'=>
					'Role not added'

				]);
			}

			exit;
		}

		public function get_role_ajax()
		{
			header('Content-Type: application/json');

			$id =
			$this->input->post('id');

			$role =

			$this->db
			->where('id',$id)
			->get('admin')
			->row();

			if($role){

				echo json_encode([

					'status'=>'success',

					'data'=>$role

				]);

			}else{

				echo json_encode([

					'status'=>'error'

				]);
			}

			exit;
		}

		public function update_role_ajax()
		{
			header('Content-Type: application/json');

			$id =
			$this->input->post('id');

			// validation
			$this->form_validation
			->set_rules(
				'name',
				'Name',
				'required|trim'
			);

			$this->form_validation
			->set_rules(
				'email',
				'Email',
				'required|trim|valid_email'
			);

			// password validation only if entered

			if(
				!empty(
					$this->input->post('pwd')
				)
			){

				$this->form_validation
				->set_rules(
					'pwd',
					'Password',
					'min_length[6]'
				);

				$this->form_validation
				->set_rules(
					'cpwd',
					'Confirm Password',
					'matches[pwd]'
				);
			}

			// validation fail
			if(
				$this->form_validation
				->run() == FALSE
			){

				echo json_encode([

					'status'=>
					'validation_error',

					'errors'=>[

						'name'=>
						form_error('name'),

						'email'=>
						form_error('email'),

						'pwd'=>
						form_error('pwd'),

						'cpwd'=>
						form_error('cpwd')

					]

				]);

				exit;
			}

			// update data
			$data = [

				'name'=>
				htmlspecialchars(
					$this->input
					->post('name',TRUE)
				),

				'username'=>
				htmlspecialchars(
					$this->input
					->post('email',TRUE)
				)
			];

			// password update optional
			if(
				!empty(
					$this->input
					->post('pwd')
				)
			){

				$data['password'] =

				password_hash(

					$this->input
					->post('pwd'),

					PASSWORD_DEFAULT
				);
			}

			// update
			$update =

			$this->fetch
			->update_condition(
				'admin',
				$data,
				'id',
				$id
			);

			if($update){

				echo json_encode([

					'status'=>'success',

					'message'=>
					'Role updated successfully'

				]);

			}else{

				echo json_encode([

					'status'=>'error',

					'message'=>
					'Role not updated'

				]);
			}

			exit;
		}
		
		//Add FAQ
		public function addfaq()
		{

		    if($this->form_validation->run('faq'))
		    {

		        $data = [

		            'question' => $this->input->post('question'),
		            'answer'   => $this->input->post('answer'),
		            'status'   => 1

		        ];

		        $insert = $this->fetch->insert_data('faq',$data);

		        if($insert)
		        {
		            $this->alert("FAQ Successfully Added");
		        }
		        else
		        {
		            $this->alert("FAQ Not Added","error");
		        }

		        return redirect("crud/view_faq");

		    }

		    $this->load->view('admin/add-faq');

		}
		
		public function view_faq()
		{
			$this->load->view('admin/view-faq');
		}
		
		public function faq_update()
		{

		    if($this->form_validation->run('faq'))
		    {

		        $id = $this->input->post('id');

		        $data = [

		            'question' => $this->input->post('question'),
		            'answer'   => $this->input->post('answer'),
		            'status'   => $this->input->post('status')

		        ];

		        $update = $this->fetch->update_condition('faq',$data,'id',$id);

		        if($update)
		        {
		            $this->alert("FAQ Successfully Updated");
		        }
		        else
		        {
		            $this->alert("FAQ Not Updated","error");
		        }

		        return redirect("crud/view_faq");

		    }

		    $this->load->view("admin/view-faq");

		}
		
		public function faq_delete($id)
		{

		    $delete = $this->fetch->delete('id',$id,'faq');

		    if($delete)
		    {
		        $this->alert("FAQ Deleted");
		    }
		    else
		    {
		        $this->alert("FAQ Not Deleted","error");
		    }

		    return redirect("crud/view_faq");

		}
		
		public function delete_job_application_ajax()
		{
			header('Content-Type: application/json');

			// multiple ids
			$ids = $this->input->post('ids');

			// single id
			if(empty($ids)){

				$single_id =
				$this->input->post('id');

				$ids = [$single_id];
			}

			// validation
			if(empty($ids)){

				echo json_encode([

					'status' => 'error',

					'message' => 'Invalid request'

				]);

				exit;
			}

			foreach($ids as $id){

				// fetch row
				$row = $this->db
				->where('id',$id)
				->get('career_form')
				->row();

				if(!$row){
					continue;
				}

				// delete resume
				if(
					!empty($row->resume)
					&&
					file_exists(
						FCPATH.
						'uploads/'.
						$row->resume
					)
				){

					unlink(
						FCPATH.
						'uploads/'.
						$row->resume
					);
				}

				// delete db row
				$this->db
				->where('id',$id)
				->delete('career_form');
			}

			echo json_encode([

				'status' => 'success',

				'message' =>
				'Application deleted successfully'

			]);

			exit;
		}

		public function multiple_quotation_delete()
		{

		    $ids = $this->input->post('checked_id');

		    if(empty($ids))
		    {
		        $this->alert("Select at least one record to delete","error");
		        return redirect("admin/page/quotation");
		    }

		    $delete = $this->fetch->delete_multiple($ids,"quotation");

		    if($delete)
		    {
		        $this->alert("Quotation Successfully Deleted");
		    }
		    else
		    {
		        $this->alert("Some error occurred","error");
		    }

		    return redirect("admin/page/quotation");

		}

		public function multiple_cookie_delete()
		{

		    $ids = $this->input->post('checked_id');

		    if(empty($ids))
		    {
		        $this->alert("Select at least one record to delete","error");
		        return redirect("admin/page/cookie");
		    }

		    // Sanitize IDs
		    $ids = array_filter($ids,'is_numeric');

		    $delete = $this->fetch->delete_multiple($ids,"cookie_consents");

		    if($delete)
		    {
		        $this->alert("Cookie Consents Successfully Deleted");
		    }
		    else
		    {
		        $this->alert("Some error occurred","error");
		    }

		    return redirect("admin/page/cookie");

		}
		
	}
?>