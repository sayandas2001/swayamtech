<?php
if(!defined('BASEPATH')) exit('No direct script access allowed');

class Banner extends CI_Controller{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('banner_model');
        is_admin_logged_in();
        $this->load->helper('url', 'form');
        $this->load->library("pagination");
        $this->upload_path = FCPATH . 'uploads/banner/';
		$this->load->library(array('upload','image_lib'));
    }
    function index(){
        $data['allbanner']= $this->banner_model->banner_listing();
        $this->load->view('admin/banner/banner_list',$data);
    }

    function add(){
           if (strtolower($_SERVER["REQUEST_METHOD"]) == 'post'){
            $this->load->library('form_validation');
            //$this->form_validation->set_rules('title', 'Title', 'required|trim');
            
            //if ($this->form_validation->run() == TRUE) {
                $banner_image = '';

                if (!empty($_FILES['banner_image']['name'])) {
                    $config['upload_path']   = $this->upload_path;
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    // $config['max_size']      = 90008844; 
                    $config['max_size']      = 51200; // 50 MB
                    $this->upload->initialize($config);

                    if (!$this->upload->do_upload('banner_image')) {
                        $msg = $this->upload->display_errors();
                        $this->session->set_flashdata('error_msg', $msg);
                        redirect(admin_url().'banner','refresh');
                    } else {
                        $image_data   = $this->upload->data();
                        $banner_image = $image_data['file_name'];
                    }
                }

                $post_data = array(
                    'title' => $this->input->post('title'),
                    'description' => $this->input->post('description'),
                    'banner_image' => $banner_image,
                    'created_at'=>date('Y-m-d H:i:s')
                );
                 //print_r($post_data); die;

                $this->banner_model->banner_add($post_data);

                $this->session->set_flashdata('success_msg', 'Banner has been successfully added.');
                redirect(admin_url() . 'banner', 'refresh');
            // } else {
            //     $msg = validation_errors();
            //     $this->session->set_flashdata('error_msg', $msg);
            //     redirect($_SERVER['HTTP_REFERER']);
            // }
        } else {

        $this->load->view('admin/banner/banner_add');
    }

    }

    function update($banner_id){
      $data['bannerInfo'] = $this->banner_model->getbannerInfoById($banner_id);
        $this->load->view('admin/banner/banner_edit',$data);
    }

    function editbanner(){
        $this->load->library('form_validation');
        $banner_id = $this->input->post('id');
        //$this->form_validation->set_rules('title', 'Title', 'trim|required');

        // if ($this->form_validation->run() == FALSE) {
        //     $msg = validation_errors();
        //     $this->session->set_flashdata('error_msg', $msg);
        //     redirect($_SERVER['HTTP_REFERER']);
        // } else {

            $bannerInfo = $this->banner_model->getbannerInfoById($banner_id);
            $filename = $bannerInfo->banner_image; // old image

            if (!empty($_FILES['banner_image']['name'])) {

                $config['upload_path']   = $this->upload_path;
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                // $config['max_size']      = 6144; // 6 MB
                $config['max_size']      = 51200; // 50 MB
                $this->upload->initialize($config);

                if ($this->upload->do_upload('banner_image')) {

                    if (!empty($bannerInfo->banner_image)) {
                        $old_image = $this->upload_path . $bannerInfo->banner_image;
                        if (file_exists($old_image)) {
                            unlink($old_image);
                        }
                    }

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
                'banner_image' => $filename,
                'updated_at' => date('Y-m-d H:i:s')
            );

            $result = $this->banner_model->editbanner($post_data, $banner_id);

            if ($result == true) {
                $this->session->set_flashdata('success', 'Updated successfully');
            } else {
                $this->session->set_flashdata('error', 'Updation failed');
            }

            redirect(admin_url() . 'banner', 'refresh');
        //}

    }

    function delete($banner_id){
        $result = $this->banner_model->delete($banner_id);
        if ($result == true) {  
            $this->session->set_flashdata('success_msg', 'Data has been deleted successfully');
        } else {
            $this->session->set_flashdata('error_msg', 'Something wrong');
        }
        redirect(admin_url() . 'banner', 'refresh');
    } 
}

?>