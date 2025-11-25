<?= $this->extend('layouts/app') ?>
<?= $this->section('title') ?>Edit Student<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h3>Edit Student</h3>

<form action="<?=  base_url('/students/update/'. $student['id'] )?>" method="POST" class="mt-3">

    <div class="mb-3">
        <label>Student ID</label>
        <input type="text" name="student_id" value="<?= $student['student_id'] ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="full_name" value="<?= $student['full_name'] ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Section</label>
        <input type="text" name="section" value="<?= $student['section'] ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="<?= $student['email'] ?>" class="form-control">
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="<?= base_url('/students') ?>" class="btn btn-secondary">Back</a>
</form>

<?= $this->endSection() ?>
