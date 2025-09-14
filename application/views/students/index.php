<!doctype html>
<html>

<head>
	<title>Students</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
	rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body class="p-4">
	<div class="container">
		<div class="d-flex justify-content-between align-items-center mb-3">
			<h2 class="mb-0">Students</h2>
			<a href="<?= site_url('auth/logout') ?>" class="btn btn-danger">Logout</a>
		</div>

		<div class="mb-3">
			<a href="<?= site_url('students/create') ?>" class="btn btn-primary">➕ Add Student</a>
			<a href="<?= site_url('students/export_excel') ?>" class="btn btn-success">⬇ Excel</a>
		</div>

		<?php if ($this->session->flashdata('success')): ?>
			<div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
		<?php endif; ?>

		<div class="table-responsive">
			<table class="table table-bordered table-striped table-hover align-middle">
				<thead class="table-dark">
					<tr>
						<th scope="col">ID</th>
						<th scope="col">Name</th>
						<th scope="col">Email</th>
						<th scope="col">Course</th>
						<th scope="col">Grade</th>
						<th scope="col">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($students)): ?>
						<?php foreach ($students as $s): ?>
							<tr>
								<td><?= $s->id ?></td>
								<td><?= htmlspecialchars($s->first_name . ' ' . $s->last_name) ?></td>
								<td><?= htmlspecialchars($s->email) ?></td>
								<td><?= htmlspecialchars($s->course) ?></td>
								<td><?= htmlspecialchars($s->grade) ?></td>
								<td>
									<a href="<?= site_url('students/edit/' . $s->id) ?>" class="btn btn-sm btn-warning">Edit</a>
									<a href="<?= site_url('students/delete/' . $s->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this student?')">Delete</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr>
							<td colspan="6" class="text-center text-muted">No students found.</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
		<div class="d-flex justify-content-center">
			<?= $pagination ?>
		</div>
	</div>
</body>
</html>