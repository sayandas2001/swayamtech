<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Contact extends CI_Controller{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('contact_model');
        is_admin_logged_in();
        $this->load->helper('url', 'form');
        $this->load->library(array('pagination', 'form_validation'));

    }

   function index()
    {
        $data = array();
        $data['contactInfo'] = $this->contact_model->GetContactDetails();
        $this->load->view('admin/contact/fixed_contact', $data);
    }

    function do_fixed_edit()
    {
    if ($_SERVER["REQUEST_METHOD"] == 'POST') {
        $id = $this->input->post('contact_id');

        $this->form_validation->set_rules('title', 'Title', 'trim|required');

        if ($this->form_validation->run() == FALSE) {
            $msg = validation_errors();
            $this->session->set_flashdata('error_msg', $msg);
            redirect($_SERVER['HTTP_REFERER']);
        } else {
            $contactInfo = $this->contact_model->GetContactDetails();

            $post_data = array(
                'title' => $this->input->post('title'),
                'email' => $this->input->post('email'),
                'phone_no' => $this->input->post('phone_no'),
                'address' => $this->input->post('address'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            //print_r($post_data); die;

            $result = $this->contact_model->edit_home($id, $post_data);

            if ($result) {
                $this->session->set_flashdata('success_msg', 'Contact updated successfully.');
            } else {
                $this->session->set_flashdata('error_msg', 'Update failed.');
            }

            redirect(admin_url() . 'contact', 'refresh');
        }
    }
    } 
   

}


?>