<?php
// Database connection
require_once '../config/database.php';
include './includes/header.php';
include './includes/sidebar.php';
// Initialize variables
$message = '';
$message_type = '';
?>
<!-- Main Content Column -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
<div class="py-4">
<!-- Page Title -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap
align-items-center pb-2 mb-3 border-bottom">
<h1 class="h2"> <i class="bi bi-file-text"></i> Posts Management </h1>
<!-- Add New Post Button -->
<a href="addpost.php" class="btn btn-primary">
<i class="bi bi-plus-circle"></i> Add New Post
</a>
</div> <!-- d-flex -->
</div> <!-- py-4 -->
<!-- Posts Table -->
<div class="card">
<?php
// Admin-style posts management page (cleaned)
// Includes use admin/includes so this file can be used from the site root.
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/admin/includes/header.php';
require_once __DIR__ . '/admin/includes/sidebar.php';

$message = '';

// Fetch posts (safe simple query). Adjust columns to your schema as needed.
try {
		$stmt = $pdo->query('SELECT id, title, created_at FROM posts ORDER BY created_at DESC');
		$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
		// For development show error; in production log instead.
		$message = 'Database error: ' . $e->getMessage();
		$posts = [];
}
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
	<div class="py-4">
		<div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
			<h1 class="h2"><i class="bi bi-file-text"></i> Posts Management</h1>
			<a href="admin/addpost.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add New Post</a>
		</div>

		<?php if ($message): ?>
			<div class="alert alert-danger"><?php echo htmlspecialchars($message); ?></div>
		<?php endif; ?>

		<div class="card">
			<div class="card-header"><h5 class="card-title mb-0">All Posts</h5></div>
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-striped table-hover">
						<thead>
							<tr>
								<th>ID</th>
								<th>Title</th>
								<th>Created</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php if (empty($posts)): ?>
								<tr><td colspan="4">No posts found.</td></tr>
							<?php else: ?>
								<?php foreach ($posts as $p): ?>
									<tr>
										<td><?php echo (int)$p['id']; ?></td>
										<td><?php echo htmlspecialchars($p['title']); ?></td>
										<td><?php echo htmlspecialchars($p['created_at'] ?? ''); ?></td>
										<td>
											<a class="btn btn-sm btn-outline-secondary" href="admin/editpost.php?id=<?php echo (int)$p['id']; ?>">Edit</a>
											<a class="btn btn-sm btn-outline-danger" href="admin/deletepost.php?id=<?php echo (int)$p['id']; ?>">Delete</a>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</main>

<?php require_once __DIR__ . '/admin/includes/footer.php'; ?>
