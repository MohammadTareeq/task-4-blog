<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
$pdo = get_pdo();
$posts = $pdo->query("SELECT p.*, u.username FROM posts p LEFT JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC")->fetchAll();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1 class="mb-4">All Posts</h1>

<?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin','editor'])): ?>
  <a class="btn btn-success mb-3" href="create_post.php">+ New Post</a>
<?php endif; ?>

<?php foreach ($posts as $post): ?>
  <div class="card bg-secondary text-light mb-3">
    <div class="card-body">
      <h3><?php echo e($post['title']); ?></h3>
      <p><?php echo nl2br(e($post['content'])); ?></p>
      <small>By <?php echo e($post['username']); ?> on <?php echo $post['created_at']; ?></small>
      <div class="mt-2">
        <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin','editor'])): ?>
          <a class="btn btn-sm btn-light" href="edit_post.php?id=<?php echo $post['id']; ?>">Edit</a>
        <?php endif; ?>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
          <a class="btn btn-sm btn-danger" href="delete_post.php?id=<?php echo $post['id']; ?>" onclick="return confirm('Delete this post?');">Delete</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endforeach; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
