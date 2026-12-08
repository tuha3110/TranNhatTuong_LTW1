<?php
require __DIR__ . "/includes/header.php";
?>
<?php
require_once __DIR__ . "/classes/Student.php";

$students = [
    new Student("SV001", "Nguyễn Văn An", "Nam", 2005, 8.5, 9.0, 7.5, "CNTT1"),
    new Student("SV002", "Trần Thị Bình", "Nữ", 2004, 9.0, 8.5, 9.5, "CNTT1"),
    new Student("SV003", "Lê Văn Cường", "Nam", 2005, 7.0, 7.5, 8.0, "CNTT2"),
    new Student("SV004", "Phạm Thị Dung", "Nữ", 2006, 6.5, 7.0, 7.5, "KTPM1"),
    new Student("SV005", "Hoàng Minh Em", "Nam", 2005, 8.0, 8.5, 9.0, "CNTT1"),
    new Student("SV006", "Đỗ Thị Phương", "Nữ", 2004, 9.5, 9.0, 9.0, "KTPM1"),
    new Student("SV007", "Vũ Quốc Gia", "Nam", 2005, 5.5, 6.0, 5.0, "CNTT2"),
    new Student("SV008", "Bùi Thu Hà", "Nữ", 2006, 7.5, 8.0, 7.0, "KTPM2"),
    new Student("SV009", "Ngô Thành Long", "Nam", 2004, 8.5, 7.5, 8.0, "CNTT2"),
    new Student("SV010", "Đặng Ngọc Mai", "Nữ", 2005, 6.0, 6.5, 7.0, "KTPM2"),
    new Student("SV011", "Phan Đức Nam", "Nam", 2006, 9.0, 9.0, 8.5, "KTPM1"),
];

$validGenders = ["Nam", "Nữ", "Khác"];
$validClasses = ["CNTT1", "CNTT2", "KTPM1", "KTPM2"];

$nameQuery   = trim($_GET["fullname"] ?? "");
$genderQuery = trim($_GET["gender"] ?? "");
$classQuery  = trim($_GET["mclass"] ?? "");

$hasSearch = isset($_GET["fullname"]) || isset($_GET["gender"]) || isset($_GET["mclass"]);
$errors    = [];
$results   = [];

if ($hasSearch) {
    if (mb_strlen($nameQuery) > 100) {
        $errors[] = "Từ khóa họ tên không được vượt quá 100 ký tự.";
    }

    if ($genderQuery !== "" && !in_array($genderQuery, $validGenders, true)) {
        $errors[] = "Giới tính được chọn không hợp lệ.";
    }

    if ($classQuery !== "" && !in_array($classQuery, $validClasses, true)) {
        $errors[] = "Lớp được chọn không hợp lệ.";
    }

    if (empty($errors)) {
        foreach ($students as $student) {
            if ($nameQuery !== "" && mb_stripos($student->fullName, $nameQuery) === false) {
                continue;
            }
            if ($genderQuery !== "" && $student->gender !== $genderQuery) {
                continue;
            }
            if ($classQuery !== "" && $student->className !== $classQuery) {
                continue;
            }
            $results[] = $student;
        }
    }
} else {
    $results = $students;
}

require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <section class="mb-4 shadow p-4 rounded bg-light">
        <h2 class="mb-3">Tìm kiếm sinh viên</h2>

        <form action="student-search.php" method="get" class="row g-3">
            <div class="col-md-4">
                <label for="fullname" class="form-label">Họ và tên</label>
                <input
                    type="text"
                    class="form-control"
                    id="fullname"
                    name="fullname"
                    placeholder="Nhập tên cần tìm..."
                    value="<?= htmlspecialchars($nameQuery) ?>"
                >
            </div>

            <div class="col-md-4">
                <label for="gender" class="form-label">Giới tính</label>
                <select class="form-select" id="gender" name="gender">
                    <option value="">-- Tất cả giới tính --</option>
                    <?php foreach ($validGenders as $g): ?>
                        <option value="<?= htmlspecialchars($g) ?>" <?= $genderQuery === $g ? "selected" : "" ?>>
                            <?= htmlspecialchars($g) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label for="mclass" class="form-label">Lớp</label>
                <select class="form-select" id="mclass" name="mclass">
                    <option value="">-- Tất cả lớp --</option>
                    <?php foreach ($validClasses as $c): ?>
                        <option value="<?= htmlspecialchars($c) ?>" <?= $classQuery === $c ? "selected" : "" ?>>
                            <?= htmlspecialchars($c) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                <a href="student-search.php" class="btn btn-secondary">Đặt lại</a>
            </div>
        </form>
    </section>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php else: ?>
        <section>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">Kết quả tìm kiếm</h3>
                <span class="badge bg-info text-dark fs-6">
                    Tìm thấy: <?= count($results) ?> sinh viên
                </span>
            </div>

            <?php if (count($results) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>STT</th>
                                <th>Mã SV</th>
                                <th>Họ và tên</th>
                                <th>Giới tính</th>
                                <th>Năm sinh</th>
                                <th>Tuổi</th>
                                <th>Lớp</th>
                                <th>Điểm TB</th>
                                <th>Xếp loại</th>
                                <th>Học bổng</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $index => $student): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($student->studentId) ?></td>
                                    <td><?= htmlspecialchars($student->fullName) ?></td>
                                    <td><?= htmlspecialchars($student->gender) ?></td>
                                    <td><?= htmlspecialchars((string) $student->birthYear) ?></td>
                                    <td><?= htmlspecialchars((string) $student->getAge()) ?></td>
                                    <td><?= htmlspecialchars($student->className) ?></td>
                                    <td><?= htmlspecialchars(number_format($student->getAverage(), 2)) ?></td>
                                    <td><?= htmlspecialchars($student->getRank()) ?></td>
                                    <td><?= $student->getScholarship() ? "Có" : "Không" ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    Không tìm thấy sinh viên nào phù hợp với điều kiện đã chọn.
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
<?php
require __DIR__ . "/includes/footer.php";
?>