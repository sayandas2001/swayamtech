<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class About extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('about_model');
        $this->load->model('achievement_model'); 
        $this->load->model('home_model'); 

    }

    public function index() {
        $data['about'] = $this->about_model->GetAboutDetails();
        $data['allachievement'] = $this->achievement_model->achievement_listing(); 
        $data['contactInfo'] = $this->home_model->GetContactDetails();
        $data['follow'] = $this->home_model->GetFollow();

        $this->load->view('front/about', $data);
    }

}