<?= $this->extend('layouts/app') ?>
<?= $this->section('title') ?>Students<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <h3>Students</h3>
    <a  href="<?= base_url('/students/create') ?>" class="btn btn-primary">+ Add Student</a>
</div>

<?php if(session()->getFlashdata('success')): ?>
<div class="alert alert-success"><?= session('success') ?></div>
<?php endif; ?>
<label for="section">Select Section:</label>
<select id="sectionFilter" class="form-select w-auto d-inline-block mb-3">
    <option value="">-- All Sections --</option>
    <?php foreach($sections as $sec): ?>
        <option value="<?= $sec['name'] ?>"><?= $sec['name'] ?></option>
    <?php endforeach; ?>
</select>
<table id="studentsTable" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Student ID</th>
            <th>Name</th>
            <th>Section</th>
            <th>Email</th>
            <th width="180">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($students as $s): ?>
        <tr>
            <td><?= $s['id'] ?></td>
            <td><?= $s['student_id'] ?></td>
            <td><?= $s['full_name'] ?></td>
            <td><?= $s['section'] ?></td>
            <td><?= $s['email'] ?></td>

            <td>
                <a href="<?= base_url("/students/edit/".$s['id'] ) ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="<?= base_url('/students/delete/'.  $s['id']) ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this student?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>    
</table>
<script>
$(document).ready(function() {
    var table = $('#studentsTable').DataTable({
        "pageLength": 10,
        "lengthChange": true,
        "ordering": true,
        "info": true,
        "autoWidth": false
    });

    // Section filter
    $('#sectionFilter').on('change', function () {
        var selected = $(this).val();
        table.column(3).search(selected).draw(); // column 3 = Section
    });
});
</script>
<?php $this->endSection() ?> 