<?php
class Follow_model extends CI_Model
{
    function __construct() 
	{
		parent::__construct();	
	}

    public function GetFollow()
    {
		$this->db->select('*');
		$this->db->from('follow_us');
		$result=$this->db->get();
        return $result->row();
    }

    public function edit_home($id,$data)
    {
        if($id !="")
        {
            $this->db->where('id',$id);
            if($this->db->update('follow_us',$data))
            {
                return true;
            }
            else
            {
            return false;
            }
        } else {
            if($this->db->insert('follow_us',$data))
            {
                return true;
            }
            else
            {
            return false;
            }
        }
    }

}
?>