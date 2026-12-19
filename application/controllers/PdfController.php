<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class PdfController extends CI_Controller {

    /**
     * Get All Data from this method.
     *
     * @return Response
     */
    public function __construct() {
        //load database in autoload libraries 
        parent::__construct();

        $this->load->helper('url');
    }

    function isrpdf() {
        $this->load->library('pdf');
        $this->pdf->load_view('public/kyc');
    }

}