<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
requireLogin();

$user = getCurrentUser();
$error = '';
$success = '';

// Get blog ID
$blog_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch blog
$query = "SELECT * FROM blogs WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $blog_id, $user['id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$blog = mysqli_fetch_assoc($result);

if (!$blog) {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $image = $blog['image'];
    
    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($file_ext, $allowed)) {
            $new_filename = uniqid() . '.' . $file_ext;
            $upload_path = 'uploads/' . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // Delete old image
                if ($image && file_exists($image)) {
                    unlink($image);
                }
                $image = $upload_path;
            }
        }
    }
    
    // Validation
    if (empty($title) || empty($content)) {
        $error = "Title and content are required!";
    } else {
        // Update blog
        $query = "UPDATE blogs SET title = ?, content = ?, image = ?, status = ? WHERE id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssssii", $title, $content, $image, $status, $blog_id, $user['id']);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "Blog updated successfully!";
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "Failed to update blog. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Blog - Blog Website</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>Blog Dashboard</h2>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="index.php">Home</a>
                <a href="logout.php" class="btn btn-small btn-danger">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container">
        <div class="form-container">
            <h1>Edit Blog</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Blog Title</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($blog['title']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="content">Content</label>
                    <textarea id="content" name="content" rows="12" required><?php echo htmlspecialchars($blog['content']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <?php if ($blog['image']): ?>
                        <div class="current-image">
                            <img src="<?php echo htmlspecialchars($blog['image']); ?>" alt="Current Image">
                            <p>Current Image</p>
                        </div>
                    <?php endif; ?>
                    <label for="image">Change Featured Image (Optional)</label>
                    <input type="file" id="image" name="image" accept="image/*">
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="draft" <?php echo $blog['status'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                        <option value="published" <?php echo $blog['status'] == 'published' ? 'selected' : ''; ?>>Published</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Blog</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
