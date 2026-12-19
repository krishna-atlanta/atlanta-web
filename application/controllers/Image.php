<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Image extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form', 'webp']);
        $this->load->library('upload');
    }

    public function index()
    {
        $this->load->view('image_upload');
    }

    public function upload_multiple()
{
    $files = $_FILES['images'];
    $count = count($files['name']);

    $results = [];

    for ($i = 0; $i < $count; $i++) {

        $_FILES['image']['name']     = $files['name'][$i];
        $_FILES['image']['type']     = $files['type'][$i];
        $_FILES['image']['tmp_name'] = $files['tmp_name'][$i];
        $_FILES['image']['error']    = $files['error'][$i];
        $_FILES['image']['size']     = $files['size'][$i];

        $config['upload_path']   = FCPATH . 'uploads/original/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size']      = 512000;
        $config['overwrite']     = false; // prevent overwrite

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('image')) {
            $results[] = ['error' => $this->upload->display_errors('', '')];
            continue;
        }

        $data = $this->upload->data();

        // ORIGINAL NAME → abc.webp
        $webpName = $data['raw_name'] . '.webp';
        $webpPath = FCPATH . 'uploads/webp/' . $webpName;

        // If WebP already exists → rename
        if (file_exists($webpPath)) {
            $webpName = $data['raw_name'] . '-' . time() . '.webp';
            $webpPath = FCPATH . 'uploads/webp/' . $webpName;
        }

        $convert = convert_to_webp($data['full_path'], $webpPath, 70);

        if ($convert === true) {
            $results[] = [
                'original' => base_url('uploads/original/' . $data['file_name']),
                'webp'     => base_url('uploads/webp/' . $webpName)
            ];
        } else {
            $results[] = ['error' => $convert];
        }
    }

    $this->load->view('image_upload', ['results' => $results]);
}

}
