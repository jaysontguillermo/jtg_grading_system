<?= $this->extend('layouts/app') ?>
<?= $this->section('title') ?>Add Student<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h3>Add Student</h3>

<form action="<?= base_url('/students/store') ?>" method="POST" class="mt-3">
    <div class="mb-3">
        <label>Student ID</label>
        <input type="text" name="student_id" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="full_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Section</label>
        <input type="text" name="section" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email (optional)</label>
        <input type="email" name="email" class="form-control">
    </div>

    <button class="btn btn-success">Save</button>
    <a href="/students" class="btn btn-secondary">Back</a>
</form>

<?= $this->endSection() ?>
