<?php
    require_once 'includes/config.php';
    require_once 'includes/auth.php';
    requireLogin();
    $user = getCurrentUser();

    $query = "SELECT * FROM blogs WHERE user_id = ? ORDER BY created_at DESC";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user['id']);
    mysqli_stmt_execute($stmt);
    $blogs = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Blog Website</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>Blog Dashboard</h2>
            <div class="nav-links">
                <span>Welcome, <?php echo htmlspecialchars($user['full_name']); ?></span>
                <a href="index.php">Home</a>
                <a href="create_blog.php" class="btn btn-small">New Blog</a>
                <a href="logout.php" class="btn btn-small btn-danger">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container">
        <div class="dashboard-header">
            <h1>My Blogs</h1>
            <a href="create_blog.php" class="btn btn-primary">Create New Blog</a>
        </div>
        
        <div class="blogs-grid">
            <?php if (mysqli_num_rows($blogs) > 0): ?>
                <?php while ($blog = mysqli_fetch_assoc($blogs)): ?>
                    <div class="blog-card">
                        <?php if ($blog['image']): ?>
                            <img src="<?php echo htmlspecialchars($blog['image']); ?>" alt="Blog Image">
                        <?php endif; ?>
                        
                        <div class="blog-card-content">
                            <h3><?php echo htmlspecialchars($blog['title']); ?></h3>
                            <p><?php echo substr(htmlspecialchars($blog['content']), 0, 150); ?>...</p>
                            
                            <div class="blog-meta">
                                <span class="status status-<?php echo $blog['status']; ?>">
                                    <?php echo ucfirst($blog['status']); ?>
                                </span>
                                <span><?php echo date('M d, Y', strtotime($blog['created_at'])); ?></span>
                            </div>
                            
                            <div class="blog-actions">
                                <a href="view_blog.php?id=<?php echo $blog['id']; ?>" class="btn btn-small">View</a>
                                <a href="edit_blog.php?id=<?php echo $blog['id']; ?>" class="btn btn-small btn-secondary">Edit</a>
                                <a href="delete_blog.php?id=<?php echo $blog['id']; ?>" 
                                   onclick="return confirm('Are you sure you want to delete this blog?')" 
                                   class="btn btn-small btn-danger">Delete</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>You haven't created any blogs yet.</p>
                    <a href="create_blog.php" class="btn btn-primary">Create Your First Blog</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
