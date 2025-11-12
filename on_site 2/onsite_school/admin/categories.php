<?php
// Database connection
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<!-- Main Content Column -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
<div class="py-4">
<!-- Page Title -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap
align-items-center pb-2 mb-3 border-bottom">
<h1 class="h2"> <i class="bi bi-tags"></i> Categories Management </h1>
</div>
<!-- Success/Error Messages -->
<div id="messageContainer"></div>
<!-- Add Category Form -->
<div class="card mb-4">
<div class="card-header">
<h5 class="card-title mb-0">Add New Category</h5>
</div>
<div class="card-body">
<form method="POST" class="row g-3">
<div class="col-md-4">
<label for="categoryName" class="form-label">Category Name *</label>
<input type="text" class="form-control" id="categoryName" name="name">
</div>
<div class="col-md-6">

<label for="categoryDescription" class="form-
label">Description</label>

<input type="text" class="form-control"
id="categoryDescription" name="description">
</div>
<div class="col-md-2">
<label class="form-label">&nbsp;</label>
<button type="submit" class="btn btn-primary w-100"
name="add_category">
<i class="bi bi-plus-circle"></i> Add </button>
</div>
</form>
</div> <!-- card-body -->
</div> <!-- card -->
<!-- Categories Table -->
<div class="card">
<div class="card-header">
<h5 class="card-title mb-0">All Categories</h5>
</div> <!-- card-header -->
<div class="card-body">
<div class="table-responsive">
<table class="table table-striped table-hover" id="categoriesTable">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Description</th>
<th>Created At</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<!-- Categories will be loaded here via PHP -->
</tbody>
</table>
</div> <!-- table-responsive -->
</div><!-- card-body -->
</div> <!-- card -->
</div> <!--py-4 -->
</main>
<?php include 'includes/footer.php'; ?>