<?php

namespace App\Controllers;

use App\Models\ClassModel;

class Classes extends BaseController
{
    protected $classModel;

    public function __construct()
    {
        $this->classModel = new ClassModel();
    }

    public function index()
    {
        $data['classes'] = $this->classModel->findAll();
        return view('classes/index', $data);
    }

    public function create()
    {
        return view('classes/create');
    }

    public function store()
    {
        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'sem' => $this->request->getPost('sem'),
            'school_year' => $this->request->getPost('school_year'),
            'section' => $this->request->getPost('section'),
        ];

        $this->classModel->save($data);
        return redirect()->to('/classes')->with('success', 'Class added successfully');
    }

    public function edit($id)
    {
        $data['class'] = $this->classModel->find($id);
        if (!$data['class']) return redirect()->to('/classes')->with('error', 'Class not found');
        return view('classes/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'id' => $id,
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'sem' => $this->request->getPost('sem'),
            'school_year' => $this->request->getPost('school_year'),
            'section' => $this->request->getPost('section'),
        ];

        $this->classModel->save($data);
        return redirect()->to('/classes')->with('success', 'Class updated successfully');
    }

    public function delete($id)
    {
        $this->classModel->delete($id);
        return redirect()->to('/classes')->with('success', 'Class deleted successfully');
    }
}
