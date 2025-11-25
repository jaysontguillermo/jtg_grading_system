<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Students</h5>
                <h3 class="card-text"><?= $total_students ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Subjects</h5>
                <h3 class="card-text"><?= $total_subjects ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Average Grade</h5>
                <h3 class="card-text"><?= number_format($average_grade, 2) ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-info text-white">
        Recent Grades
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student</th>
                    <th>Subject</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach(array_slice($recent_grades, 0, 5) as $grade): ?>
                <tr>
                    <td><?= $grade['id'] ?></td>
                    <td><?= $grade['student_name'] ?></td>
                    <td><?= $grade['subject_name'] ?></td>
                    <td><?= $grade['grade'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
