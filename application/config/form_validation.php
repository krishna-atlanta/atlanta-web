<?php
	$config = [
		
				'login'	=>	[
										[
											'field'	=>	'username',
											'label'	=>	'Username',
											'rules'	=>	'required|trim'
										],
							
										[
											'field'	=>	'password',
											'label'	=>	'Password',
											'rules'	=>	'required'
										]
				],
		
				'product_category'	=> [
										[
											'field'	=>	'title',
											'label'	=>	'Meta Title',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'short_description',
											'label'	=>	'Meta Description',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'name',
											'label'	=>	'Product Category Name',
											'rules'	=>	'required|trim'
										]
				],
		
				'specification_category' => [
										[
											'field'	=>	'name',
											'label'	=>	'Specification Category',
											'rules'	=>	'required|trim'
										]
				],
		
				'product'	=>	[
										[
											'field'	=>	'title',
											'label'	=>	'Title',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'meta_description',
											'label'	=>	'Meta Description',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'pro_name',
											'label'	=>	'Product Name',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'pro_cat',
											'label'	=>	'Product Category',
											'rules'	=>	'required'
										],
										[
											'field'	=>	'type',
											'label'	=>	'Product Category Type',
											'rules'	=>	'required'
										],
										[
											'field'	=>	'description',
											'label'	=>	'Short Description',
											'rules'	=>	'required'
										]
				],
		
				'usecase'	=>	[
										[
											'field'	=>	'pro_name',
											'label'	=>	'Product',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'name',
											'label'	=>	'Use Case Name',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'category',
											'label'	=>	'Use Case Category',
											'rules'	=>	'required'
										],
										[
											'field'	=>	'introduction',
											'label'	=>	'Introduction',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'challenge',
											'label'	=>	'Challenge',
											'rules'	=>	'required'
										],
										[
											'field'	=>	'solution',
											'label'	=>	'Solution',
											'rules'	=>	'required'
										],
										[
											'field'	=>	'benefits',
											'label'	=>	'Benefits',
											'rules'	=>	'required'
										],
										[
											'field'	=>	'why',
											'label'	=>	'Why Atlanta',
											'rules'	=>	'required'
										]
					],
		
				'wiki'	=>	[
										[
											'field'	=>	'title',
											'label'	=>	'Wiki Title',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'meta_description',
											'label'	=>	'Wiki Meta Description',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'description',
											'label'	=>	'Wiki Description',
											'rules'	=>	'required'
										],
					],

					'wiki_category'	=>	[
										[
											'field'	=>	'name',
											'label'	=>	'Wiki Category Name',
											'rules'	=>	'required|trim'
										],
					],
			
				'blog'	=>	[
										[
											'field'	=>	'title',
											'label'	=>	'Blog Title',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'short_description',
											'label'	=>	'Short Description',
											'rules'	=>	'required'
										],
										[
											'field'	=>	'description',
											'label'	=>	'Blog Description',
											'rules'	=>	'required'
										],
					],
				
				'jobs'	=>	[
										[
											'field'	=>	'job_position',
											'label'	=>	'Job position',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'location',
											'label'	=>	'Job location',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'work_experience',
											'label'	=>	'Work experience',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'qualification',
											'label'	=>	'Qualification',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'openings',
											'label'	=>	'Openings',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'roles',
											'label'	=>	'Roles & responsibilities',
											'rules'	=>	'required|trim'
										],
										[
											'field'	=>	'requirements',
											'label'	=>	'Requirements',
											'rules'	=>	'required|trim'
										],
				],
		
				'tvprogram'	=>	[
										[
											'field'	=>	'url',
											'label'	=>	'TV Program Url',
											'rules'	=>	'required|trim'
										],
				],
		
				'faq'	=>	[
										[
											'field'	=>	'question',
											'label'	=>	'Question',
											'rules'	=>	'required|trim'
										],
					
										[
											'field'	=>	'answer',
											'label'	=>	'Answer',
											'rules'	=>	'required|trim'
										],
					
				],
		
				'contact'	=>	[
										[
											'field'	=>	'name',
											'label'	=>	'Name',
											'rules'	=>	'required|trim'
										],
					
										[
											'field'	=>	'email',
											'label'	=>	'Email Address',
											'rules'	=>	'required|trim'
										],
					
										[
											'field'	=>	'phone',
											'label'	=>	'Mobile Number',
											'rules'	=>	'required|trim'
										],
					
										[
											'field'	=>	'message',
											'label'	=>	'Query',
											'rules'	=>	'required|trim'
										],
					
				],
		
	]
?>