<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

class Achievement_model extends CI_Model
{
    public function achievement_listing()
    {
        $this->db->select('*');
        $this->db->from('achievement');
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    public function achievement_add($data)
    {
        if($this->db->insert('achievement',$data))
        {
            return $this->db->insert_id();
        }
        else
        {
            return false;
        }
    }

    public function getachievementInfoById($achievement_id)
    {
        $this->db->select('*');
        $this->db->from('achievement');
        $this->db->where('id', $achievement_id);
        $query= $this->db->get();
        return $query->row();
    }

    public function editachievement($achievementInfo, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('achievement', $achievementInfo);
        
        return TRUE;
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        $this->db->delete("achievement");
        return true;             
    }

}
?>    