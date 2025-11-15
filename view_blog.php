<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$user = getCurrentUser();

// Get blog ID
$blog_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch blog with author info
$query = "SELECT blogs.*, users.full_name, users.username 
          FROM blogs 
          JOIN users ON blogs.user_id = users.id 
          WHERE blogs.id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $blog_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$blog = mysqli_fetch_assoc($result);

if (!$blog) {
    header('Location: index.php');
    exit();
}

// Check if user can edit (owns the blog)
$can_edit = $user && $user['id'] == $blog['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($blog['title']); ?> - Blog Website</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>Blog Website</h2>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <?php if ($user): ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="logout.php" class="btn btn-small btn-danger">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <div class="container">
        <article class="blog-detail">
            <?php if ($blog['image']): ?>
                <img src="<?php echo htmlspecialchars($blog['image']); ?>" alt="Blog Image" class="blog-detail-image">
            <?php endif; ?>
            
            <h1><?php echo htmlspecialchars($blog['title']); ?></h1>
            
            <div class="blog-detail-meta">
                <span class="author">By <?php echo htmlspecialchars($blog['full_name']); ?></span>
                <span class="date"><?php echo date('F d, Y', strtotime($blog['created_at'])); ?></span>
                <?php if ($blog['updated_at'] != $blog['created_at']): ?>
                    <span class="updated">(Updated: <?php echo date('F d, Y', strtotime($blog['updated_at'])); ?>)</span>
                <?php endif; ?>
            </div>
            
            <div class="blog-detail-content">
                <?php echo nl2br(htmlspecialchars($blog['content'])); ?>
            </div>
            
            <?php if ($can_edit): ?>
                <div class="blog-detail-actions">
                    <a href="edit_blog.php?id=<?php echo $blog['id']; ?>" class="btn btn-secondary">Edit Blog</a>
                    <a href="delete_blog.php?id=<?php echo $blog['id']; ?>" 
                       onclick="return confirm('Are you sure you want to delete this blog?')" 
                       class="btn btn-danger">Delete Blog</a>
                </div>
            <?php endif; ?>
        </article>
    </div>
</body>
</html>
