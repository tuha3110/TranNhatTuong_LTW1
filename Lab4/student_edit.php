<?php
require_once __DIR__ . "/dao/StudentDAO.php";

$studentDAO = new StudentDAO();

if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_GET["id"];
$existingStudent = $studentDAO->getById($id);

if ($existingStudent == null) {
    require_once __DIR__ . "/includes/header.php";
    echo '<main class="container my-5">
            <div class="alert alert-warning">Không tìm thấy thông tin sinh viên!</div>
            <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
          </main>';
    require_once __DIR__ . "/includes/footer.php";
    exit;
}

$studentCode = $existingStudent->studentCode;
$fullName = $existingStudent->fullName;
$phone = $existingStudent->phone ?? "";
$gender = $existingStudent->gender;
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentCode = trim($_POST["studentCode"] ?? "");
    $fullName = trim($_POST["fullName"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = $_POST["gender"] ?? "";

    $errors = [];
    if ($studentCode === "") {
        $errors[] = "Mã sinh viên không được để trống.";
    }
    if ($fullName === "") {
        $errors[] = "Họ và tên không được để trống.";
    }
    if (!in_array($gender, ["Nam", "Nữ"], true)) {
        $errors[] = "Giới tính không hợp lệ.";
    }

    if (!empty($errors)) {
        $message = implode("<br>", $errors);
    } else {
        $updatedStudent = new Student(
            $studentCode,
            $fullName,
            $phone === "" ? null : $phone,
            $gender
        );
        $updatedStudent->id = $id;

        if ($studentDAO->update($updatedStudent)) {
            header("Location: student_index.php");
            exit;
        } else {
            $message = "Cập nhật sinh viên thất bại! (Có thể bị trùng mã sinh viên)";
        }
    }
}

require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <h2>Cập nhật sinh viên</h2>

    <?php if (!empty($message)) { ?>
        <div class="alert alert-danger">
            <?= $message ?>
        </div>
    <?php } ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Mã sinh viên</label>
            <input type="text" name="studentCode" class="form-control"
                   value="<?= htmlspecialchars($studentCode, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="fullName" class="form-control"
                   value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control"
                   value="<?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Giới tính</label>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" value="Nam"
                       <?= ($gender === "Nam") ? "checked" : ""; ?>>
                <label class="form-check-label">Nam</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" value="Nữ"
                       <?= ($gender === "Nữ") ? "checked" : ""; ?>>
                <label class="form-check-label">Nữ</label>
            </div>
        </div>

        <button type="submit" class="btn btn-warning">Cập nhật</button>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</main>

<?php
require_once __DIR__ . "/includes/footer.php";
?>