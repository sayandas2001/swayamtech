<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Service extends CI_Controller{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('service_model');
        is_admin_logged_in();
        $this->load->helper('url', 'form');
        $this->load->library(['pagination','form_validation']);
        $this->upload_path = FCPATH . 'uploads/service/';

    }

    public function index()
    {
        $data['allservice'] = $this->service_model->service_listing(); 
        $this->load->view("admin/service/service_listing",$data);
    }

    public function add()
    {
        if (strtolower($_SERVER["REQUEST_METHOD"]) == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('title', 'Title', 'required|trim');
            $this->form_validation->set_rules('description', 'Description', 'required|trim');
    
            if ($this->form_validation->run() == TRUE) {

                $service_image = '';

                if (!empty($_FILES['service_image']['name'])) {
                    $config['upload_path']   = $this->upload_path;
                    $config['allowed_types'] = "jpg|jpeg|gif|png";
                    // $config['max_size']      = '1000000';
                    $config['max_size']      = 51200; // 50 MB

                    $this->upload->initialize($config);
                    
                    if (!$this->upload->do_upload('service_image')) {
                        $msg = $this->upload->display_errors();
                        $this->session->set_flashdata('error_msg', $msg);
                        redirect(admin_url() . 'service', 'refresh');
                    } else {
                        $image_data = $this->upload->data();
                        $service_image = $image_data['file_name'];
                    }
                }

                $post_data = array(
                    'title' => $this->input->post('title'),
                    'description' => $this->input->post('description'),
                    'service_image' => $service_image,
                    'created_at'=>date('Y-m-d H:i:s')
                );
    
                //print_r($post_data); die;
                $this->service_model->service_add($post_data);
    
                $msg = 'Service has been successfully added.';
                $this->session->set_flashdata('success_msg', $msg);
                redirect(admin_url() . 'service', 'refresh');
            } else {
                $msg = validation_errors();
                $this->session->set_flashdata('error_msg', $msg);
                header('Location: ' . $_SERVER['HTTP_REFERER']);
            }
        }
        else {
            $this->load->view('admin/service/addservice');
        }
    
    }

    public function update($service_id){
        $data['serviceInfo'] = $this->service_model->getserviceInfoById($service_id);
        $this->load->view("admin/service/editservice",$data);
    }

    public function editservice()
    {
        $this->load->library('form_validation');
        $service_id = $this->input->post('id');
        $this->form_validation->set_rules('title', 'Title', 'required|trim');
        $this->form_validation->set_rules('description', 'Description', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $msg = validation_errors();
            $this->session->set_flashdata('error_msg', $msg);
            redirect($_SERVER['HTTP_REFERER']);
        } else {

                // Fetch old image
          $serviceInfo = $this->service_model->getserviceInfoById($service_id);

           $filename = $serviceInfo->service_image; // <-- keep old image by default

            if ($_FILES['service_image']['name'] != "") {
             
            // Set preference 
            $config['upload_path'] = $this->upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|mp4|gif';
            // $config['max_size'] = '90000000'; // max_size in kb 
            $config['max_size']      = 51200; // 50 MB
            $config['file_name'] = $_FILES['service_image']['name'];

            // Load upload library 
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            // File upload
            if ($this->upload->do_upload('service_image')) {
                // Get data about the file
                $uploadData = $this->upload->data();
                $filename = $uploadData['file_name'];
            } else {
                $msg = $this->upload->display_errors();
                $this->session->set_flashdata('error_msg', $msg);
                redirect($_SERVER['HTTP_REFERER']);
            }
        }

            $post_data = array(
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'service_image' => $filename,
                'updated_at'=>date('Y-m-d H:i:s')
            );

            $result = $this->service_model->editservice($post_data, $service_id);

            if ($result == true) {
                $this->session->set_flashdata('success', 'Updated successfully');
            } else {
                $this->session->set_flashdata('error', 'Updation failed');
            }

            redirect(admin_url() . 'service', 'refresh');
        }
    }

    public function delete($service_id){
        $result = $this->service_model->delete($service_id);
        if ($result == true) {  
            $this->session->set_flashdata('success_msg', 'Data has been deleted successfully');
        } else {
            $this->session->set_flashdata('error_msg', 'Something wrong');
        }
        redirect(admin_url() . 'service', 'refresh');
    } 


}
?>