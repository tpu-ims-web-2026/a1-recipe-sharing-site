
<?php

require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare('SELECT role FROM users WHERE id = :id');
$stmt->execute([':id' => $_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || $user['role'] !== 'admin') {
    http_response_code(403);
    exit('You are not allowed to access this page.');
}


$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name = trim($_POST['name']);

    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $message = 'Your session has expired. Please try again.';
    } elseif ($name === '') {
        $message = 'Please enter a category name.';
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE name = :name');
        $stmt->execute([':name' => $name]);

        if ($stmt->fetchColumn() > 0) {
            $message = 'This category already exists.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (:name)');
            $stmt->execute();
            $message = 'Category added successfully.';
        }
    }
}


if (isset($_SESSION['admin_message'])) {
    $message = $_SESSION['admin_message'];
    unset($_SESSION['admin_message']);
}


$totalUsers = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalRecipes = $pdo->query('SELECT COUNT(*) FROM recipes')->fetchColumn();
$totalCategories = $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$totalComments = $pdo->query('SELECT COUNT(*) FROM comments')->fetchColumn();


$recipes = $pdo->query(
    'SELECT recipes.id, recipes.title, recipes.created_at,
            categories.name AS category
     FROM recipes
     JOIN categories ON recipes.category_id = categories.id
     ORDER BY recipes.created_at DESC'
)->fetchAll(PDO::FETCH_ASSOC);


$categories = $pdo->query(
    'SELECT id, name FROM categories ORDER BY name'
)->fetchAll(PDO::FETCH_ASSOC);


$comments = $pdo->query(
    'SELECT comments.id, comments.comment, comments.created_at,
            recipes.title AS recipe_title
     FROM comments
     JOIN recipes ON comments.recipe_id = recipes.id
     ORDER BY comments.created_at DESC'
)->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Admin Dashboard';
require __DIR__ . '/includes/header.php';
?>

<div class="admin-page">

    <h1>Admin Dashboard</h1>
    <p class="admin-subtitle">Manage your Crumbly website.</p>

    <!-- Dashboard -->
    <section class="admin-stats">
        <div class="admin-card">
            <h3>Total Users</h3>
            <p><?= (int) $totalUsers ?></p>
        </div>

        <div class="admin-card">
            <h3>Total Recipes</h3>
            <p><?= (int) $totalRecipes ?></p>
        </div>

        <div class="admin-card">
            <h3>Total Categories</h3>
            <p><?= (int) $totalCategories ?></p>
        </div>

        <div class="admin-card">
            <h3>Total Comments</h3>
            <p><?= (int) $totalComments ?></p>
        </div>
    </section>

    <?php if ($message): ?>
        <p class="admin-message">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <!-- Recipe Management -->
    <section class="admin-section">
        <h2>Recipe Management</h2>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <tr>
                    <th>Recipe</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>

                <?php foreach ($recipes as $recipe): ?>
                    <tr>
                        <td><?= htmlspecialchars($recipe['title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($recipe['category'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($recipe['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="edit_recipe.php?id=<?= (int) $recipe['id'] ?>">Edit</a>
                            |
                            <a href="delete_recipe.php?id=<?= (int) $recipe['id'] ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </section>

    <!-- Category Management -->
    <section class="admin-section">
        <h2>Category Management</h2>

        <form method="POST" class="admin-category-form">
            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

            <input type="text" name="name" placeholder="New category name" required>
            <button type="submit">Add Category</button>
        </form>

        <div class="admin-categories">
            <?php foreach ($categories as $category): ?>
                <span><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Comment Management -->
    <section class="admin-section">
        <h2>Comment Management</h2>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <tr>
                    <th>Comment</th>
                    <th>Recipe</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>

                <?php foreach ($comments as $comment): ?>
                    <tr>
                        <td class="admin-comment-text">
                            <?= htmlspecialchars($comment['comment'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($comment['recipe_title'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($comment['created_at'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <form method="POST" action="delete_comment.php"
                                  onsubmit="return confirm('Are you sure you want to delete this comment?');">

                                <input type="hidden" name="comment_id"
                                       value="<?= (int) $comment['id'] ?>">

                                <input type="hidden" name="csrf_token"
                                       value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

                                <button type="submit" class="admin-delete-btn">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <?php if (!$comments): ?>
            <p class="admin-empty">No comments yet.</p>
        <?php endif; ?>
    </section>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
