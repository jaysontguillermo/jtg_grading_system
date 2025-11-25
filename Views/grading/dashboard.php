<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white mb-3" style="background-color: #2a5191ff;">
            <div class="card-body">
                <h5 class="card-title">Total Students</h5>
                <h3 class="card-text"><?= $total_students ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white mb-3" style="background-color: #2a5191ff;">
            <div class="card-body">
                <h5 class="card-title">Total Subjects</h5>
                <h3 class="card-text"><?= $total_subjects ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white mb-3" style="background-color: #2a5191ff;">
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

    </div>
</div>


<?= $this->endSection() ?>
