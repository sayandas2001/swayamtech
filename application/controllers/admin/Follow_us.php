<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Follow_us extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('follow_model');
        is_admin_logged_in();
        $this->load->helper(['url','form']);
        $this->load->library(['pagination','form_validation']);
    }

    public function index()
    {
        $data['follow'] = $this->follow_model->GetFollow();
        $this->load->view('admin/follow/fixed_follow', $data);
    }

    public function do_fixed_edit()
    {
        if ($this->input->post()) {

            $id = $this->input->post('follow_id');

            $this->form_validation->set_rules('title', 'Title', 'required|trim');
            $this->form_validation->set_rules('twitter_link', 'Twitter', 'required|trim');
            $this->form_validation->set_rules('fb_link', 'Facebook', 'required|trim');
            $this->form_validation->set_rules('linkedin_link', 'LinkedIn', 'required|trim');
            $this->form_validation->set_rules('insta_link', 'Instagram', 'required|trim');

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('error_msg', validation_errors());
                redirect($_SERVER['HTTP_REFERER']);
            }

            $post_data = [
                'title'  => $this->input->post('title'),
                'twitter_link'  => $this->input->post('twitter_link'),
                'fb_link' => $this->input->post('fb_link'),
                'linkedin_link' => $this->input->post('linkedin_link'),
                'insta_link'    => $this->input->post('insta_link'),
                'updated_at'    => date('Y-m-d H:i:s')
            ];

            $result = $this->follow_model->edit_home($id, $post_data);

            if ($result) {
                $this->session->set_flashdata('success_msg', 'Contact updated successfully.');
            } else {
                $this->session->set_flashdata('error_msg', 'Update failed.');
            }

            redirect(admin_url('follow_us'));
        }
    }
}
