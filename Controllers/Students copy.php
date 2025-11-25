<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\GradeModel;

class Students extends BaseController
{
    protected $studentModel;
    protected $gradeModel;

    public function __construct()
    {
        $this->studentModel = new StudentModel();
       // $this->gradeModel = new GradeModel();
    }

    public function index()
    {
        echo 'Hello World!';
       // $data['students'] = $this->studentModel->findAll();
       // return view('students/index', $data);
    }

    public function create()
    {
        return view('students/create');
    }

    public function store()
    {
        $data = [
            'student_id' => $this->request->getPost('student_id'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'email' => $this->request->getPost('email')
        ];

        if ($this->studentModel->save($data)) {
            return redirect()->to('/students')->with('success', 'Student added successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->studentModel->errors());
        }
    }

    public function edit($id)
    {
        $data['student'] = $this->studentModel->find($id);
        
        if (!$data['student']) {
            return redirect()->to('/students')->with('error', 'Student not found');
        }

        return view('students/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'id' => $id,
            'student_id' => $this->request->getPost('student_id'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'email' => $this->request->getPost('email')
        ];

        if ($this->studentModel->save($data)) {
            return redirect()->to('/students')->with('success', 'Student updated successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->studentModel->errors());
        }
    }

    public function delete($id)
    {
        if ($this->studentModel->delete($id)) {
            return redirect()->to('/students')->with('success', 'Student deleted successfully');
        } else {
            return redirect()->to('/students')->with('error', 'Failed to delete student');
        }
    }

    public function view($id)
    {
        $data['student'] = $this->studentModel->find($id);
        
        if (!$data['student']) {
            return redirect()->to('/students')->with('error', 'Student not found');
        }

        $data['grades'] = $this->gradeModel->getGradesByStudent($id);
        $data['average'] = $this->gradeModel->getAverageGrade($id);

        return view('students/view', $data);
    }

    public function search()
    {
        $keyword = $this->request->getGet('keyword');
        $data['students'] = $this->studentModel->searchStudents($keyword);
        $data['keyword'] = $keyword;
        
        return view('students/index', $data);
    }
}