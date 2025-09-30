<?php defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property CI_Session $session
 * @property User_model $User_model
 */
class Auth extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
		$this->load->library(['form_validation', 'session']);
	}

	public function index()
	{
		redirect('auth/login');
	}

	public function register()
	{
		$this->form_validation->set_rules('name', 'Name', 'required');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('auth/register');
		} else {
			$data = [
				'name' => $this->input->post('name', TRUE),
				'email' => $this->input->post('email', TRUE),
				'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT)
			];
			$this->User_model->create_user($data);
			$this->session->set_flashdata('success', 'Registered. Please login.');
			redirect('auth/login');
		}
	}

	public function login()
	{
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('auth/login');
		} else {
			$email = htmlspecialchars($this->input->post('email', TRUE));
			$password = $this->input->post('password');

			$user = $this->User_model->get_by_email($email);

			if ($user && password_verify($password, $user->password)) {
				$this->session->set_userdata([
					'user_id' => $user->id,
					'user_name' => $user->name,
					'user_email' => $user->email,
					'logged_in' => TRUE
				]);
				$this->session->set_flashdata('success', 'Welcome back, ' . $user->name . '!');
				redirect('students');
			} else {
				$this->session->set_flashdata('error', 'Invalid email or password.');
				redirect('auth/login');
			}
		}
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('auth/login');
	}
}
