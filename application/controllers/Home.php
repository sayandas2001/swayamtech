<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
    public function __construct()
    {   
    parent::__construct();
    $this->load->helper('url');
    $this->load->library('session');
    $this->load->model(array('home_model'));
    }

    public function index()
    {
        $data['allbanner'] = $this->home_model->banner_listing();
        $data['allservice'] = $this->home_model->service_listing(); 
        $data['about'] = $this->home_model->GetAboutDetails();
        $data['contactInfo'] = $this->home_model->GetContactDetails();
        $data['follow'] = $this->home_model->GetFollow();
        $data['allachievement'] = $this->home_model->achievement_listing(); 

        $this->load->view('front/index',$data);
    }

    // public function send_feedback_mail()
    // {
        
    //     $name    = $this->input->post('name');
    //     $email   = $this->input->post('email');
    //     $message = $this->input->post('message');

    //     $this->load->library('email');

    //     $config = array(
    //         'protocol'     => 'smtp',
    //         'smtp_host'    => 'sandbox.smtp.mailtrap.io',
    //         'smtp_port'    => 2525,
    //         'smtp_user'    => '22c42e7eb3e0d2',
    //         'smtp_pass'    => '67e328bc9df272',
    //         'smtp_crypto'  => 'tls',
    //         'mailtype'     => 'html',
    //         'charset'      => 'utf-8',
    //         'newline'      => "\r\n",
    //         'crlf'         => "\r\n",
    //         'wordwrap'     => TRUE
    //     );

        
    //     $this->email->initialize($config);

    //     $this->email->from($email, $name);
    //     $this->email->to('sayanmsd2001@gmail.com');
    //     $this->email->subject('Team Markoo');


    //     $email_body = "
    //         <p><strong>Name:</strong> $name</p>
    //         <p><strong>Email:</strong> $email</p>
    //         <p><strong>Message:</strong><br>$message</p>
    //     ";

    //     $this->email->message($email_body);
    //     $this->email->send();

    //     $this->session->set_flashdata('success', 'Feedback sent successfully!');
    //     redirect(base_url());
    
    // }



    public function send_feedback_mail()
        {
            // Get POST data safely
            $name    = $this->input->post('name', TRUE);
            $email   = $this->input->post('email', TRUE);
            $message = $this->input->post('message', TRUE);

            // SMTP Configuration (Hostinger - SSL)
            $config = array(
                'protocol'     => 'smtp',
                'smtp_host'    => 'smtp.hostinger.com',
                'smtp_port'    => 465,
                'smtp_user'    => 'binod@swayamtech.in',
                'smtp_pass'    => 'Swayam#2810', 
                'smtp_crypto'  => 'ssl',   //  REQUIRED
                'mailtype'     => 'html',
                'charset'      => 'utf-8',
                'newline'      => "\r\n",
                'crlf'         => "\r\n",
                'wordwrap'     => TRUE
            );

            // Initialize email
            $this->email->initialize($config);
            $this->email->clear(TRUE);

            // Email headers
            $this->email->from('binod@swayamtech.in', 'Website Feedback');
            $this->email->reply_to($email, $name);
            $this->email->to('swayamtech2024@gmail.com');
            $this->email->subject('Feedback from ' . $name);

            // Email body
            $email_body = "
                <p><strong>Name:</strong> {$name}</p>
                <p><strong>Email:</strong> {$email}</p>
                <p><strong>Message:</strong><br>{$message}</p>
            ";

            $this->email->message($email_body);

            // Send email
            if ($this->email->send()) {
                $this->session->set_flashdata('success', 'Feedback sent successfully!');
                redirect(base_url());
            } else {
                echo $this->email->print_debugger();
                exit;
            }
    }
}
