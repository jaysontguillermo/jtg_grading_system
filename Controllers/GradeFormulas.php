<?php

namespace App\Controllers;

use App\Models\GradeFormulaModel;
use App\Models\SubjectModel;

class GradeFormulas extends BaseController
{
    protected $formulaModel;
    protected $subjectModel;

    public function __construct()
    {
        $this->formulaModel = new GradeFormulaModel();
        $this->subjectModel = new SubjectModel();
    }

    public function manage($subjectId)
    {
        $data['subject'] = $this->subjectModel->find($subjectId);
        
        if (!$data['subject']) {
            return redirect()->to('/subjects')->with('error', 'Subject not found');
        }

        $data['formulas'] = $this->formulaModel->where('subject_id', $subjectId)->findAll();

        return view('grade_formulas/manage', $data);
    }

    public function save()
    {
        $id = $this->request->getPost('id');
        $subjectId = $this->request->getPost('subject_id');
        $isActive = $this->request->getPost('is_active') ? 1 : 0;

        // If setting this formula as active, deactivate all others
        if ($isActive) {
            $this->formulaModel->where('subject_id', $subjectId)
                               ->set(['is_active' => 0])
                               ->update();
        }

        $data = [
            'subject_id' => $subjectId,
            'formula_name' => $this->request->getPost('formula_name'),
            'formula_expression' => $this->request->getPost('formula_expression'),
            'description' => $this->request->getPost('description'),
            'is_active' => $isActive
        ];

        if ($id) {
            $data['id'] = $id;
        }

        if ($this->formulaModel->save($data)) {
            return redirect()->to('/subjects/formula/' . $subjectId)
                ->with('success', 'Formula saved successfully');
        } else {
            return redirect()->back()->withInput()
                ->with('errors', $this->formulaModel->errors());
        }
    }

    public function delete($id)
    {
        $formula = $this->formulaModel->find($id);
        
        if (!$formula) {
            return redirect()->back()->with('error', 'Formula not found');
        }

        $subjectId = $formula['subject_id'];

        if ($this->formulaModel->delete($id)) {
            return redirect()->to('/subjects/formula/' . $subjectId)
                ->with('success', 'Formula deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to delete formula');
        }
    }

    public function activate($id)
    {
        $formula = $this->formulaModel->find($id);
        
        if (!$formula) {
            return redirect()->back()->with('error', 'Formula not found');
        }

        $subjectId = $formula['subject_id'];

        // Deactivate all formulas for this subject
        $this->formulaModel->where('subject_id', $subjectId)
                           ->set(['is_active' => 0])
                           ->update();

        // Activate this formula
        $this->formulaModel->update($id, ['is_active' => 1]);

        return redirect()->to('/subjects/formula/' . $subjectId)
            ->with('success', 'Formula activated successfully');
    }

    public function test()
    {
        $formulaExpression = $this->request->getPost('formula_expression');
        $rawScore = $this->request->getPost('test_raw_score');
        $totalItems = $this->request->getPost('test_total_items');

        try {
            $result = $this->formulaModel->calculateGrade($rawScore, $totalItems, $formulaExpression);
            return $this->response->setJSON([
                'success' => true,
                'result' => $result,
                'message' => "Result: $result"
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid formula: ' . $e->getMessage()
            ]);
        }
    }
}