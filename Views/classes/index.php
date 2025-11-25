<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<a href="/classes/create" class="btn btn-primary mb-3">Add Class</a>

<table id="classesTable" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Description</th>
            <th>Sem</th>
            <th>School Year</th>
            <th>Section</th>
            <th width="180">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($classes as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= $c['name'] ?></td>
            <td><?= $c['description'] ?></td>
            <td><?= $c['sem'] ?></td>
            <td><?= $c['school_year'] ?></td>
            <td><?= $c['section'] ?></td>
            <td>
                <a href="/classes/edit/<?= $c['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="/classes/delete/<?= $c['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this class?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script>
$(document).ready(function() {
    $('#classesTable').DataTable();
});
</script>

<?= $this->endSection() ?>
