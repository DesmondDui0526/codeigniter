<?php defined("BASEPATH") or exit("No direct script access allowed");

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Form_validation $form_validation
 * @property CI_Pagination $pagination
 * @property Student_model $Student_model
 * @property CI_URI $uri
 */

class Students extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Student_model");
        $this->load->library(["form_validation", "pagination"]);
        if (!$this->session->userdata("logged_in")) {
            redirect("auth/login");
        }
    }

    public function index()
    {
        $limit = 5;
        $config["base_url"] = base_url("index.php/students/index");
        $config["total_rows"] = $this->Student_model->count_students();
        $config["per_page"] = $limit;
        $config["uri_segment"] = 3;
        $config["use_page_numbers"] = true;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = "</ul>";

        $config["first_link"] = "First";
        $config["first_tag_open"] = '<li class="page-item">';
        $config["first_tag_close"] = "</li>";

        $config["last_link"] = "Last";
        $config["last_tag_open"] = '<li class="page-item">';
        $config["last_tag_close"] = "</li>";

        $config["next_link"] = "Next";
        $config["next_tag_open"] = '<li class="page-item">';
        $config["next_tag_close"] = "</li>";

        $config["prev_link"] = "Prev";
        $config["prev_tag_open"] = '<li class="page-item">';
        $config["prev_tag_close"] = "</li>";

        $config["cur_tag_open"] =
            '<li class="page-item active"><span class="page-link">';
        $config["cur_tag_close"] = "</span></li>";

        $config["num_tag_open"] =
            '<li class="page-item"><span class="page-link">';
        $config["num_tag_close"] = "</span></li>";

        $config["attributes"] = ["class" => "page-link"];

        $this->pagination->initialize($config);

        $page = $this->uri->segment(3) ? $this->uri->segment(3) : 1;
        $offset = ($page - 1) * $limit;

        $data["students"] = $this->Student_model->get_students($limit, $offset);
        $data["pagination"] = $this->pagination->create_links();
        $this->load->view("students/index", $data);
    }

    public function create()
    {
        $this->form_validation->set_rules(
            "first_name",
            "First Name",
            "required",
        );
        if ($this->form_validation->run() == false) {
            $this->load->view("students/create");
        } else {
            $data = [
                "first_name" => $this->input->post("first_name", true),
                "last_name" => $this->input->post("last_name", true),
                "email" => $this->input->post("email", true),
                "course" => $this->input->post("course", true),
                "grade" => $this->input->post("grade", true),
            ];
            $this->Student_model->insert_student($data);
            $this->session->set_flashdata("success", "Student added.");
            redirect("students");
        }
    }

    public function edit($id)
    {
        $student = $this->Student_model->get_student($id);
        if (!$student) {
            show_404();
        }
        $this->form_validation->set_rules(
            "first_name",
            "First Name",
            "required",
        );
        if ($this->form_validation->run() == false) {
            $data["student"] = $student;
            $this->load->view("students/edit", $data);
        } else {
            $update = [
                "first_name" => $this->input->post("first_name", true),
                "last_name" => $this->input->post("last_name", true),
                "email" => $this->input->post("email", true),
                "course" => $this->input->post("course", true),
                "grade" => $this->input->post("grade", true),
            ];
            $this->Student_model->update_student($id, $update);
            $this->session->set_flashdata("success", "Student updated.");
            redirect("students");
        }
    }

    public function delete($id)
    {
        $this->Student_model->delete_student($id);
        $this->session->set_flashdata("success", "Student deleted.");
        redirect("students");
    }

    public function export_excel()
    {
        require_once FCPATH . "vendor/autoload.php";
        $students = $this->Student_model->get_all_students();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet
            ->setCellValue("A1", "ID")
            ->setCellValue("B1", "First Name")
            ->setCellValue("C1", "Last Name")
            ->setCellValue("D1", "Email")
            ->setCellValue("E1", "Course")
            ->setCellValue("G1", "Grade");
        $row = 2;
        foreach ($students as $s) {
            $sheet
                ->setCellValue("A" . $row, $s->id)
                ->setCellValue("B" . $row, $s->first_name)
                ->setCellValue("C" . $row, $s->last_name)
                ->setCellValue("D" . $row, $s->email)
                ->setCellValue("F" . $row, $s->course)
                ->setCellValue("G" . $row, $s->grade);
            $row++;
        }
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        header(
            "Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
        );
        header(
            'Content-Disposition: attachment;filename="students_' .
                date("Ymd") .
                '.xlsx"',
        );
        header("Cache-Control: max-age=0");
        $writer->save("php://output");
        exit();
    }
}