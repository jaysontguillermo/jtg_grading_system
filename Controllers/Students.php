<?php

namespace App\Controllers;

use App\Models\StudentModel;
class Students extends BaseController
{
    protected $studentModel;

    public function __construct()
    {
        $this->studentModel = new StudentModel();
    }

    public function index()
    {
        $selectedSection = $this->request->getGet('section');
            // Get list of all sections for dropdown
        $sections = [0 =>['id'=> '3a', 'name' => 'BSIT 3A'], 1 => ['id' => '3b', 'name'=>'BSIT 3B']];
        $data['sections'] = $sections;
        $data['students'] = $this->studentModel->findAll();
        return view('students/index', $data);
    }
     // Show create form
    public function create()
    {
        return view('students/create');
    }

        // Save new student
    public function store()
    {
        $this->studentModel->save([
            'student_id' => $this->request->getPost('student_id'),
            'full_name'  => $this->request->getPost('full_name'),
            'section'   => $this->request->getPost('section'),
            'email'     => $this->request->getPost('email'),
        ]);

        return redirect()->to('/students')->with('success', 'Student added successfully.');
    }
    // Edit form
    public function edit($id)
    {
        $data = [
            'student' => $this->studentModel->find($id)
        ];

        return view('students/edit', $data);
    }
    // Update
    public function update($id)
    {
        $this->studentModel->update($id, [
            'student_id' => $this->request->getPost('student_id'),
            'full_name'  => $this->request->getPost('full_name'),
            'section'   => $this->request->getPost('section'),
            'email'      => $this->request->getPost('email'),
        ]);

        return redirect()->to('/students')->with('success', 'Student updated successfully.');
    }

    // Delete
    public function delete($id)
    {
        $this->studentModel->delete($id);

        return redirect()->to('/students')->with('success', 'Student deleted successfully.');
    }

}