<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Achievement extends CI_Controller{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('achievement_model');
        is_admin_logged_in();
        $this->load->helper('url', 'form');
        $this->load->library(['pagination','form_validation']);
        $this->upload_path = FCPATH . 'uploads/achievement/';

    }

    public function index()
    {
        $data['allachievement'] = $this->achievement_model->achievement_listing(); 
        $this->load->view("admin/achievement/achievement_listing",$data);
    }

    public function add()
    {
        if (strtolower($_SERVER["REQUEST_METHOD"]) == 'post'){
            $this->load->library('form_validation');
            $this->form_validation->set_rules('title', 'Title', 'required|trim');
            $this->form_validation->set_rules('name', 'Name', 'required|trim');
            $this->form_validation->set_rules('description', 'Description', 'required|trim');

    
            if ($this->form_validation->run() == TRUE) {

                $image = '';

                $image2 = '';


                if (!empty($_FILES['image']['name'])) {
                    $config['upload_path']   = $this->upload_path;
                    $config['allowed_types'] = "jpg|jpeg|gif|png";
                    // $config['max_size']      = '1000000';
                    $config['max_size']      = 51200; // 50 MB

                    $this->upload->initialize($config);
                    
                    if (!$this->upload->do_upload('image')) {
                        $msg = $this->upload->display_errors();
                        $this->session->set_flashdata('error_msg', $msg);
                        redirect(admin_url() . 'achievement', 'refresh');
                    } else {
                        $image_data = $this->upload->data();
                        $image = $image_data['file_name'];
                    }
                }


                if (!empty($_FILES['image2']['name'])) {
                    $config['upload_path']   = $this->upload_path;
                    $config['allowed_types'] = "jpg|jpeg|gif|png";
                    // $config['max_size']      = '1000000';
                    $config['max_size']      = 51200; // 50 MB

                    $this->upload->initialize($config);
                    
                    if (!$this->upload->do_upload('image2')) {
                        $msg = $this->upload->display_errors();
                        $this->session->set_flashdata('error_msg', $msg);
                        redirect(admin_url() . 'achievement', 'refresh');
                    } else {
                        $image_data = $this->upload->data();
                        $image2 = $image_data['file_name'];
                    }
                }

                $post_data = array(
                    'title' => $this->input->post('title'),
                    'name' => $this->input->post('name'),
                    'description' => $this->input->post('description'),
                    'image' => $image,
                    'image2' => $image2,
                    'created_at'=>date('Y-m-d H:i:s')
                );
    
                //print_r($post_data); die;
                $this->achievement_model->achievement_add($post_data);
    
                $msg = 'Achievement has been successfully added.';
                $this->session->set_flashdata('success_msg', $msg);
                redirect(admin_url() . 'achievement', 'refresh');
            } else {
                $msg = validation_errors();
                $this->session->set_flashdata('error_msg', $msg);
                header('Location: ' . $_SERVER['HTTP_REFERER']);
            }
        }
        else {
            $this->load->view('admin/achievement/addachievement');
        }
    
    }

    public function update($achievement_id){
        $data['achievementInfo'] = $this->achievement_model->getachievementInfoById($achievement_id);
        $this->load->view("admin/achievement/editachievement",$data);
    }

    public function editachievement()
    {
        $this->load->library('form_validation');
        $achievement_id = $this->input->post('id');
        $this->form_validation->set_rules('title', 'Title', 'required|trim');
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('description', 'Description', 'required|trim');


        if ($this->form_validation->run() == FALSE) {
            $msg = validation_errors();
            $this->session->set_flashdata('error_msg', $msg);
            redirect($_SERVER['HTTP_REFERER']);
        } else {

                // Fetch old image
          $achievementInfo = $this->achievement_model->getachievementInfoById($achievement_id);

           $filename = $achievementInfo->image; // <-- keep old image by default
           $filename2 = $achievementInfo->image2;

            if ($_FILES['image']['name'] != "") {
             
            // Set preference 
            $config['upload_path'] = $this->upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            // $config['max_size'] = '90000000'; // max_size in kb 
            $config['max_size']      = 51200; // 50 MB
            $config['file_name'] = $_FILES['image']['name'];

            // Load upload library 
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            // File upload
            if ($this->upload->do_upload('image')) {
                // Get data about the file
                $uploadData = $this->upload->data();
                $filename = $uploadData['file_name'];
            } else {
                $msg = $this->upload->display_errors();
                $this->session->set_flashdata('error_msg', $msg);
                redirect($_SERVER['HTTP_REFERER']);
            }
            }

        // Fetch old image2

            if ($_FILES['image2']['name'] != "") {
             
            // Set preference 
            $config['upload_path'] = $this->upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            // $config['max_size'] = '90000000'; // max_size in kb 
            $config['max_size']      = 51200; // 50 MB
            $config['file_name'] = $_FILES['image2']['name'];

            // Load upload library 
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            // File upload
            if ($this->upload->do_upload('image2')) {
                // Get data about the file
                $uploadData = $this->upload->data();
                $filename2 = $uploadData['file_name'];
            } else {
                $msg = $this->upload->display_errors();
                $this->session->set_flashdata('error_msg', $msg);
                redirect($_SERVER['HTTP_REFERER']);
            }
            }


            $post_data = array(
                'title' => $this->input->post('title'),
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'image' => $filename,
                'image2' => $filename2,
                'updated_at'=>date('Y-m-d H:i:s')
            );


            $result = $this->achievement_model->editachievement($post_data, $achievement_id);

            if ($result == true) {
                $this->session->set_flashdata('success', 'Updated successfully');
            } else {
                $this->session->set_flashdata('error', 'Updation failed');
            }

            redirect(admin_url() . 'achievement', 'refresh');
        }
    }

    public function delete($achievement_id){
        $result = $this->achievement_model->delete($achievement_id);
        if ($result == true) {  
            $this->session->set_flashdata('success_msg', 'Data has been deleted successfully');
        } else {
            $this->session->set_flashdata('error_msg', 'Something wrong');
        }
        redirect(admin_url() . 'achievement', 'refresh');
    } 


}
?>