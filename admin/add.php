<?php
include '../include/connection.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tab_title = $_POST['tab_title'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $link_text = $_POST['link_text'];
    $link_url = $_POST['link_url'];
    $status = isset($_POST['status']) ? 1 : 0;

    $imageName = null;
    if(isset($_FILES['slider_image']) && $_FILES['slider_image']['name'] != '') {
        $ext = pathinfo($_FILES['slider_image']['name'], PATHINFO_EXTENSION);
        $imageName = time().'.'.$ext;
        move_uploaded_file($_FILES['slider_image']['tmp_name'], '../uploads/'.$imageName);
    }

    $stmt = $pdo->prepare("INSERT INTO sliders (tab_title, title, description, link_text, link_url, slider_image, status) VALUES (?,?,?,?,?,?,?)");
    $stmt->execute([$tab_title, $title, $description, $link_text, $link_url, $imageName, $status]);

    header('Location: index.php');
    exit;
}
?>

<h1 class="mb-4">Add Slider</h1>
<form method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Tab Title:</label>
        <input type="text" name="tab_title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Title:</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Description:</label>
        <textarea name="description" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <label>Link Text:</label>
        <input type="text" name="link_text" class="form-control">
    </div>
    <div class="mb-3">
        <label>Link URL:</label>
        <input type="text" name="link_url" class="form-control">
    </div>
    <div class="mb-3">
        <label>Slider Image:</label>
        <input type="file" name="slider_image" class="form-control">
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="status" value="1" class="form-check-input" checked>
        <label class="form-check-label">Active</label>
    </div>
    <button type="submit" class="btn btn-success">Add Slider</button>
</form>

<a href="index.php" class="btn btn-secondary mt-3">Back to List</a>
<?php include 'footer.php'; ?>