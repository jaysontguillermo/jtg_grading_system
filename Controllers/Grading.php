<?php
namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\SubjectModel;
use App\Models\GradeModel;

class Grading extends BaseController
{
    protected $studentModel;
    protected $subjectModel;
    protected $gradeModel;



    public function index()
    {
        $data['grades'] = $this->gradeModel->getGradesWithStudentAndSubject();
        echo view('templates/header');
        echo view('grading/index', $data);
        echo view('templates/footer');
    }

 public function dashboard()
{

    
   /* $data = [
   
        'total_students' => $this->studentModel->countAllResults(),
        'total_subjects' => $this->subjectModel->countAllResults(),
        'average_grade'  => $this->gradeModel->selectAvg('grade')->first()['grade'],
        'recent_grades'  => $this->gradeModel->getGradesWithStudentAndSubject()
    ];*/
    $data = [
        'total_students' => 105,
        'total_subjects' => 50,
        'average_grade'  => 90.2,
        'recent_grades'  => 90
    ];
    return view('grading/dashboard', $data);
}

}
