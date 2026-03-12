<?php
include '../include/connection.php';
include 'header.php';

// Get sliders
$stmt = $pdo->query("SELECT * FROM sliders WHERE is_delete = 0 ORDER BY id DESC");
$sliders = $stmt->fetchAll();
?>

<h1 class="mb-4">Sliders List</h1>
<a href="add.php" class="btn btn-success mb-3">Add New Slider</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Tab Title</th>
            <th>Title</th>
            <th>Description</th>
            <th>Link Text</th>
            <th>Link URL</th>
            <th>Image</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($sliders as $slider): ?>
        <tr>
            <td><?= $slider['id'] ?></td>
            <td><?= htmlspecialchars($slider['tab_title']) ?></td>
            <td><?= htmlspecialchars($slider['title']) ?></td>
            <td><?= htmlspecialchars($slider['description']) ?></td>
            <td><?= htmlspecialchars($slider['link_text']) ?></td>
            <td><?= htmlspecialchars($slider['link_url']) ?></td>
            <td>
                <?php if($slider['slider_image'] && file_exists('../uploads/'.$slider['slider_image'])): ?>
                    <img src="../uploads/<?= $slider['slider_image'] ?>" width="100">
                <?php endif; ?>
            </td>
            <td><?= $slider['status'] ? 'Active' : 'Inactive' ?></td>
            <td>
                <a href="edit.php?id=<?= $slider['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                <a href="delete.php?id=<?= $slider['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>