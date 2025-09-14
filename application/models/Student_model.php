<?php defined('BASEPATH') or exit('No direct script access allowed');
class Student_model extends CI_Model
{
	public function insert_student($data)
	{
		$this->db->insert('students', $data);
		return $this->db->insert_id();
	}
	public function get_student($id)
	{
		return $this->db->get_where('students', ['id' => $id])->row();
	}
	public function update_student($id, $data)
	{
		return $this->db->where('id', $id)->update('students', $data);
	}
	public function delete_student($id)
	{
		return $this->db->delete('students', ['id' => $id]);
	}

	public function get_students($limit, $offset)
	{
		return $this->db->order_by('id', 'ASC')->limit($limit, $offset)->get('students')->result();
	}
	public function count_students()
	{
		return $this->db->count_all('students');
	}
	public function get_all_students()
	{
		return $this->db->order_by('id', 'ASC')->get('students')->result();
	}
}
