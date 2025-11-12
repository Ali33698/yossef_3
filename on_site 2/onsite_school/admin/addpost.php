<?php
require_once '../config/database.php';
include './includes/header.php';
include './includes/sidebar.php'; ?>
<!-- Main Content Column -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
<div class="py-4">
<!-- Page Title -->

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-
items-center pb-2 mb-3 border-bottom">

<h1 class="h2"><i class="bi bi-file-text"></i> Add New Post </h1>
<a href="posts.php" class="btn btn-secondary">
<i class="bi bi-arrow-left"></i> Back to Posts </a>
</div> <!-- d-flex -->
<!-- Add New Post Form -->
<div class="card">
<div class="card-header">
<h5 class="card-title mb-0">
<i class="bi bi-plus-circle"></i> Create New Blog Post
</h5>
</div>
<div class="card-body">
<form method="POST" enctype="multipart/form-data">
<div class="mb-3">
<label class="form-label">Post Title</label>
<input type="text" class="form-control" name="title" >
</div>
<div class="mb-3">
<label class="form-label">Content</label>
<textarea class="form-control" name="content" rows="6"
required></textarea>
</div>
<div class="mb-3">
<label class="form-label">Category</label>
<select class="form-select" name="category_id" required>

<option value="1">Technology</option>
<option value="2">Programming</option>
</select>
</div>
<div class="mb-3">
<label class="form-label">Status</label>
<select class="form-select" name="status">
<option value="draft">Draft</option>
<option value="published">Published</option>
</select>
</div>
<div class="mb-3">
<label class="form-label">Featured Image</label>
<input type="file" class="form-control" name="image">
</div>
<button type="submit" class="btn btn-primary w-100">
<i class="bi bi-plus-circle"></i> Create Post
</button>
</form>
</div> <!-- card-body -->
</div> <!-- card -->
</div> <!-- py-4 -->
</main>
<?php include 'includes/footer.php'; ?>