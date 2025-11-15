<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
requireLogin();

$user = getCurrentUser();

// Get blog ID
$blog_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch blog to verify ownership and get image path
$query = "SELECT * FROM blogs WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $blog_id, $user['id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$blog = mysqli_fetch_assoc($result);

if ($blog) {
    // Delete image if exists
    if ($blog['image'] && file_exists($blog['image'])) {
        unlink($blog['image']);
    }
    
    // Delete blog
    $delete_query = "DELETE FROM blogs WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $delete_query);
    mysqli_stmt_bind_param($stmt, "ii", $blog_id, $user['id']);
    mysqli_stmt_execute($stmt);
}

header('Location: dashboard.php');
exit();
?>
