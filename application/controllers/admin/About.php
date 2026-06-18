<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class About extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('about_model');
        is_admin_logged_in();
        $this->load->helper(['url', 'form']);
        $this->load->library(['pagination', 'upload', 'form_validation']);
        $this->upload_path = FCPATH . 'uploads/about/';
    }

    public function index() {
        $data['about'] = $this->about_model->GetAboutDetails();
        $this->load->view('admin/about/fixed_about', $data);
    }

    public function do_edit_about()
    {
    if ($_SERVER["REQUEST_METHOD"] == 'POST') {

        $id = $this->input->post('id');

        // Validation
        $this->form_validation->set_rules('short_description', 'Short Description', 'trim|required');
        $this->form_validation->set_rules('about_details', 'About Details', 'trim|required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error_msg', validation_errors());
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Existing data
        $aboutInfo = $this->about_model->GetAboutDetails();

        $old_about_image         = $aboutInfo->about_image;
        $old_banner_image        = $aboutInfo->about_banner_image;
        $old_details_image       = $aboutInfo->about_details_image;

        // Upload config
        $config['upload_path']   = $this->upload_path;
        $config['allowed_types'] = "jpg|jpeg|png|gif";
        // $config['max_size']      = 8048;
        $config['max_size']      = 51200; // 50 MB

        $this->upload->initialize($config);

        // Default values
        $about_image        = $old_about_image;
        $about_banner_image = $old_banner_image;
        $about_details_image= $old_details_image;

        /* ===== ABOUT IMAGE ===== */
        if (!empty($_FILES['about_image']['name'])) {
            if ($this->upload->do_upload('about_image')) {
                if ($old_about_image && file_exists($this->upload_path.$old_about_image)) {
                    unlink($this->upload_path.$old_about_image);
                }
                $about_image = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error_msg', $this->upload->display_errors());
                redirect($_SERVER['HTTP_REFERER']);
            }
        }

        /* ===== BANNER IMAGE ===== */
        if (!empty($_FILES['about_banner_image']['name'])) {
            if ($this->upload->do_upload('about_banner_image')) {
                if ($old_banner_image && file_exists($this->upload_path.$old_banner_image)) {
                    unlink($this->upload_path.$old_banner_image);
                }
                $about_banner_image = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error_msg', $this->upload->display_errors());
                redirect($_SERVER['HTTP_REFERER']);
            }
        }

        /* ===== DETAILS IMAGE ===== */
        if (!empty($_FILES['about_details_image']['name'])) {
            if ($this->upload->do_upload('about_details_image')) {
                if ($old_details_image && file_exists($this->upload_path.$old_details_image)) {
                    unlink($this->upload_path.$old_details_image);
                }
                $about_details_image = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error_msg', $this->upload->display_errors());
                redirect($_SERVER['HTTP_REFERER']);
            }
        }

        // Update data
        $post_data = [
            'short_description'     => $this->input->post('short_description'),
            'about_image'           => $about_image,
            'about_banner_title'  => $this->input->post('about_banner_title'),
            'about_banner_text'  => $this->input->post('about_banner_text'),
            'about_details'  => $this->input->post('about_details'),
            'about_banner_image'    => $about_banner_image,
            'about_details_image'   => $about_details_image,
            'updated_at'            => date('Y-m-d H:i:s')
        ];

        $result = $this->about_model->update_about($id, $post_data);

        if ($result) {
            $this->session->set_flashdata('success_msg', 'About section updated successfully.');
        } else {
            $this->session->set_flashdata('error_msg', 'Update failed.');
        }

        redirect(admin_url().'about', 'refresh');
    }
}

 
}