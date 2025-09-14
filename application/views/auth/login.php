<!doctype html>
<html>

<head>
	<title>Login</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" 
	integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<link rel="stylesheet" href="<?= base_url('assets/css/login.css') ?>">
</head>

<body class="p-4">
	<div class="container">
		<h2>Login</h2>

		<?php if ($this->session->flashdata('error')): ?>
			<div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
		<?php endif; ?>
		<?php if ($this->session->flashdata('success')): ?>
			<div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
		<?php endif; ?>

		<form method="post" action="<?= site_url('auth/login') ?>">
			<!-- <div class="form-group">
				<label>Email</label>
				<input type="email" name="email" class="form-control" required>
			</div> -->
			<div class="form-group">
				<label>User</label>
				<input type="text" name="text" class="form-control" required>
			</div>
			<div class="form-group">
				<label>Password</label>
				<input type="password" name="password" class="form-control" required>
			</div>
			<button type="submit" class="btn btn-primary">Login</button>
			<a href="<?= site_url('auth/register') ?>" class="btn btn-link">Register</a>
		</form>
	</div>
</body>
</html>