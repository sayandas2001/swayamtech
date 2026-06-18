<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

class Home_model extends CI_Model
{
    function banner_listing(){
        $this->db->select('*');
        $this->db->from('banner');
        $query=$this->db->get();
        $result = $query->result();
        return $result;
    }

    function service_listing(){
        $this->db->select('*');
        $this->db->from('service');
        $query=$this->db->get();
        $result = $query->result();
        return $result;
    }

     public function GetAboutDetails() {
        return $this->db->get('about')->row();
    }

    function GetContactDetails()
    {
		$this->db->select('*');
		$this->db->from('contact');
		$result=$this->db->get();
        return $result->row();
    }

     public function GetFollow()
    {
		$this->db->select('*');
		$this->db->from('follow_us');
		$result=$this->db->get();
        return $result->row();
    }

    public function achievement_listing()
    {
        $this->db->select('*');
        $this->db->from(' achievement');
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }
}    
