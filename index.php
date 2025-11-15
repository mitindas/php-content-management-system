<?php
    require_once 'includes/config.php';
    require_once 'includes/auth.php';

    $user = getCurrentUser();

    $query = "SELECT blogs.*, users.full_name, users.username 
            FROM blogs 
            JOIN users ON blogs.user_id = users.id 
            WHERE blogs.status = 'published' 
            ORDER BY blogs.created_at DESC";
    $blogs = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Blog Website</title>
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
                    <a href="create_blog.php" class="btn btn-small">New Blog</a>
                    <a href="logout.php" class="btn btn-small btn-danger">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php" class="btn btn-small">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <div class="hero">
        <div class="hero-content">
            <h1>Welcome to Our Blog</h1>
            <p>Discover amazing stories from talented authors</p>
            <?php if (!$user): ?>
                <a href="register.php" class="btn btn-primary btn-large">Start Writing Today</a>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="container">
        <h2 class="section-title">Latest Blogs</h2>
        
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
                                <span class="author">By <?php echo htmlspecialchars($blog['full_name']); ?></span>
                                <span><?php echo date('M d, Y', strtotime($blog['created_at'])); ?></span>
                            </div>
                            
                            <a href="view_blog.php?id=<?php echo $blog['id']; ?>" class="btn btn-small">Read More</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>No blogs published yet. Be the first to share your story!</p>
                    <?php if ($user): ?>
                        <a href="create_blog.php" class="btn btn-primary">Create Your First Blog</a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-primary">Register to Start Writing</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <footer class="footer">
        <p>&copy; 2025 Blog Website. All rights reserved.</p>
    </footer>
</body>
</html>
