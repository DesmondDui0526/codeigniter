<!doctype html>
<html>

<head>
	<title>Edit Student</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body class="p-4">
	<div class="container">
		<h2>Edit Student</h2>
		<form method="post" action="<?= site_url('students/edit/' . $student->id) ?>">
			<div class="form-group">
				<label>First Name</label>
				<input type="text" name="first_name" class="form-control" value="<?= set_value('first_name', $student->first_name) ?>">
				<?= form_error('first_name') ?>
			</div>
			<div class="form-group">
				<label>Last Name</label>
				<input type="text" name="last_name" class="form-control" value="<?= set_value('last_name', $student->last_name) ?>">
			</div>
			<div class="form-group">
				<label>Email</label>
				<input type="email" name="email" class="form-control" value="<?= set_value('email', $student->email) ?>">
			</div>
			<div class="form-group">
				<label>Course</label>
				<input type="text" name="course" class="form-control" value="<?= set_value('course', $student->course) ?>">
			</div>
			<div class="form-group">
				<label>Grade</label>
				<input type="text" name="grade" class="form-control" value="<?= set_value('grade', $student->grade) ?>">
			</div>
			<button type="submit" class="btn btn-primary">Update</button>
			<a href="<?= site_url('students') ?>" class="btn btn-secondary">Back</a>
		</form>
	</div>
</body>
</html>