<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

// Development error reporting (remove in production)
ini_set('display_errors', '1');
error_reporting(E_ALL);

$message = '';
$message_type = '';

// Ensure uploads directory exists
$uploadsDir = __DIR__ . '/../uploads';
if (!is_dir($uploadsDir)) {
		mkdir($uploadsDir, 0755, true);
}

// Load categories for select
try {
		$stmt = $pdo->query('SELECT id, name FROM categories ORDER BY name');
		$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
		$categories = [];
}

// Handle POST create
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$title = trim($_POST['title'] ?? '');
		$content = trim($_POST['content'] ?? '');
		$category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
		$status = $_POST['status'] ?? 'draft';

		// Validate
		if ($title === '' || $content === '') {
				$message = 'Title and content are required.';
				$message_type = 'danger';
		} else {
				// Handle image
				$image = null;
				if (!empty($_FILES['image']['name'])) {
						$fileName = time() . '_' . basename($_FILES['image']['name']);
						$target = $uploadsDir . '/' . $fileName;
						if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
								$image = $fileName;
						}
				}
				// Ensure category exists or fall back to General
				try {
						if ($category_id <= 0) {
								$stmt = $pdo->prepare('SELECT id FROM categories WHERE name = ? LIMIT 1');
								$stmt->execute(['General']);
								$row = $stmt->fetch(PDO::FETCH_ASSOC);
								if ($row) {
										$category_id = (int)$row['id'];
								} else {
										$stmt = $pdo->prepare('INSERT INTO categories (name, description, created_at) VALUES (?, ?, NOW())');
										$stmt->execute(['General', 'Default category']);
										$category_id = (int)$pdo->lastInsertId();
								}
						}

						$stmt = $pdo->prepare('INSERT INTO posts (title, content, image, category_id, status, views, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 0, NOW(), NOW())');
						$stmt->execute([$title, $content, $image, $category_id, $status]);
						$message = 'Post created successfully.';
						$message_type = 'success';
						// redirect to posts list
						echo "<script>window.location.href='posts.php';</script>";
						exit();
				} catch (Exception $e) {
						$message = 'Error creating post: ' . $e->getMessage();
						$message_type = 'danger';
				}
		}
}
?>


<?php require_once __DIR__ . '/includes/footer.php'; ?>