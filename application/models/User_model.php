<?php defined('BASEPATH') or exit('No direct script access allowed');
class User_model extends CI_Model
{
	public function create_user($data)
	{
		$this->db->insert('users', $data);
		return $this->db->insert_id();
	}
	public function get_by_email($email)
	{
		return $this->db->get_where('users', ['email' => $email])->row();
	}
}
