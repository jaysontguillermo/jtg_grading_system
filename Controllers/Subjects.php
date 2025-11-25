<?php

namespace App\Controllers;

use App\Models\SubjectModel;

class Subjects extends BaseController
{
    protected $subjectModel;

    public function __construct()
    {
        $this->subjectModel = new SubjectModel();
    }

    public function index()
    {
        $data['subjects'] = $this->subjectModel->findAll();
        return view('subjects/index', $data);
    }

    public function create()
    {
        return view('subjects/create');
    }

    public function store()
    {
        $hasLaboratory = $this->request->getPost('has_laboratory') ? 1 : 0;
        $lecturePercentage = $this->request->getPost('lecture_percentage');
        $laboratoryPercentage = $this->request->getPost('laboratory_percentage');

        // Validate percentages
        if ($hasLaboratory && ($lecturePercentage + $laboratoryPercentage != 100)) {
            return redirect()->back()->withInput()
                ->with('error', 'Lecture and Laboratory percentages must total 100%');
        }

        $data = [
            'subject_code' => $this->request->getPost('subject_code'),
            'subject_name' => $this->request->getPost('subject_name'),
            'description' => $this->request->getPost('description'),
            'has_laboratory' => $hasLaboratory,
            'lecture_percentage' => $lecturePercentage,
            'laboratory_percentage' => $hasLaboratory ? $laboratoryPercentage : 0
        ];

        if ($this->subjectModel->save($data)) {
            return redirect()->to('/subjects')->with('success', 'Subject added successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->subjectModel->errors());
        }
    }

    public function edit($id)
    {
        $data['subject'] = $this->subjectModel->find($id);
        
        if (!$data['subject']) {
            return redirect()->to('/subjects')->with('error', 'Subject not found');
        }

        return view('subjects/edit', $data);
    }

    public function update($id)
    {
        $hasLaboratory = $this->request->getPost('has_laboratory') ? 1 : 0;
        $lecturePercentage = $this->request->getPost('lecture_percentage');
        $laboratoryPercentage = $this->request->getPost('laboratory_percentage');

        // Validate percentages
        if ($hasLaboratory && ($lecturePercentage + $laboratoryPercentage != 100)) {
            return redirect()->back()->withInput()
                ->with('error', 'Lecture and Laboratory percentages must total 100%');
        }

        $data = [
            'id' => $id,
            'subject_code' => $this->request->getPost('subject_code'),
            'subject_name' => $this->request->getPost('subject_name'),
            'description' => $this->request->getPost('description'),
            'has_laboratory' => $hasLaboratory,
            'lecture_percentage' => $lecturePercentage,
            'laboratory_percentage' => $hasLaboratory ? $laboratoryPercentage : 0
        ];

        if ($this->subjectModel->save($data)) {
            return redirect()->to('/subjects')->with('success', 'Subject updated successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->subjectModel->errors());
        }
    }

    public function delete($id)
    {
        if ($this->subjectModel->delete($id)) {
            return redirect()->to('/subjects')->with('success', 'Subject deleted successfully');
        } else {
            return redirect()->to('/subjects')->with('error', 'Failed to delete subject');
        }
    }

    public function view($id)
    {
        $data['subject'] = $this->subjectModel->find($id);
        
        if (!$data['subject']) {
            return redirect()->to('/subjects')->with('error', 'Subject not found');
        }

        return view('subjects/view', $data);
    }
}