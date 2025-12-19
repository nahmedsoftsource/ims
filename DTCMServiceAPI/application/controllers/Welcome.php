<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {


    protected  $_data = array();
    function __construct()
    {
        // Construct the parent class
        parent::__construct();


    }



    public function index()
    {
        die("Access denied");
    }


}
