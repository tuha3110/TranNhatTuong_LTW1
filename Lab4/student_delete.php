<?php
require_once __DIR__ . "/dao/StudentDAO.php";

$studentDAO = new StudentDAO();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;

    if ($id <= 0) {
        $message = "ID sinh viên không hợp lệ!";
    } else {
        $existingStudent = $studentDAO->getById($id);

        if ($existingStudent == null) {
            $message = "Không tìm thấy sinh viên cần xóa!";
        } else {
            if ($studentDAO->delete($id)) {
                header("Location: student_index.php");
                exit;
            } else {
                $message = "Xóa sinh viên thất bại!";
            }
        }
    }
} else {
    header("Location: student_index.php");
    exit;
}

require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <div class="alert alert-danger">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
    </div>
    <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
</main>

<?php
require_once __DIR__ . "/includes/footer.php";
?>