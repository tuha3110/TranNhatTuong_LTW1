<?php
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullname = trim($_POST['fullname'] ?? '');
    $age = $_POST['age'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $mclass = $_POST['mclass'] ?? '';

    $genderText = ($gender == "1") ? "Nam" :
        (($gender == "2") ? "Nữ" : "Khác");


    if (empty($fullname)) {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($fullname) < 5) {
        $errors[] = "Họ và tên phải có ít nhất 5 ký tự.";
    }


    if (
        filter_var($age, FILTER_VALIDATE_INT) === false ||
        $age < 18 || $age > 60
    ) {
        $errors[] = "Tuổi phải là số nguyên từ 18 đến 60.";
    }


    if (empty($email)) {
        $errors[] = "Email không được để trống.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ.";
    }

    if (!in_array($gender, ['1', '2', '3'], true)) {
        $errors[] = "Vui lòng chọn giới tính hợp lệ.";
    }

    if (!in_array($mclass, ['CNTT1', 'CNTT2', 'CNTT3', 'TKW1'], true)) {
        $errors[] = "Vui lòng chọn lớp hợp lệ.";
    }
}

require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">

    <section class="mb-5 shadow p-4 mx-auto" style="max-width: 500px;">

        <h2 class="text-center mb-4">
            Thông tin sinh viên
        </h2>

        <form action="form-post.php" method="post">


            <div class="mb-3">
                <label for="fullname" class="form-label">
                    Họ và tên
                </label>

                <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Nhập họ và tên"
                    required>
            </div>


            <div class="mb-3">
                <label for="age" class="form-label">
                    Tuổi
                </label>

                <input type="number" class="form-control" id="age" name="age" placeholder="Nhập tuổi" required>
            </div>


            <div class="mb-3">
                <label for="email" class="form-label">
                    Email
                </label>

                <input type="email" class="form-control" id="email" name="email" placeholder="Nhập email" required>
            </div>


            <div class="mb-3">

                <label class="form-label">
                    Giới tính
                </label>

                <div class="d-flex gap-4">

                    <div class="form-check">
                        <input type="radio" class="form-check-input" name="gender" id="male" value="1" required>

                        <label for="male" class="form-check-label">
                            Nam
                        </label>
                    </div>

                    <div class="form-check">
                        <input type="radio" class="form-check-input" name="gender" id="female" value="2">

                        <label for="female" class="form-check-label">
                            Nữ
                        </label>
                    </div>

                    <div class="form-check">
                        <input type="radio" class="form-check-input" name="gender" id="other" value="3">

                        <label for="other" class="form-check-label">
                            Khác
                        </label>
                    </div>

                </div>
            </div>

            <!-- LỚP -->
            <div class="mb-3">

                <label for="mclass" class="form-label">
                    Lớp
                </label>

                <select class="form-select" id="mclass" name="mclass" required>

                    <option value="">-- Chọn lớp --</option>
                    <option value="CNTT1">CNTT1</option>
                    <option value="CNTT2">CNTT2</option>
                    <option value="CNTT3">CNTT3</option>
                    <option value="TKW1">TKW1</option>

                </select>
            </div>

            <!-- BUTTON -->
            <div class="d-flex justify-content-center gap-3">

                <button type="submit" class="btn btn-primary">
                    Gửi
                </button>

                <button type="reset" class="btn btn-secondary">
                    Làm lại
                </button>

            </div>

        </form>

        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>

    <?php if (count($errors) > 0): ?>

        <div class="alert alert-danger mt-4 mx-auto"
             style="max-width: 700px;">

            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>

        </div>

    <?php else: ?>

        <div class="card mt-4 mx-auto" style="max-width: 700px;">

            <div class="card-header bg-primary text-white">
                Thông tin đã nhập
            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <tr>
                        <th>Họ và tên</th>
                        <td><?= htmlspecialchars($fullname) ?></td>
                    </tr>

                    <tr>
                        <th>Tuổi</th>
                        <td><?= htmlspecialchars($age) ?></td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td><?= htmlspecialchars($email) ?></td>
                    </tr>

                    <tr>
                        <th>Giới tính</th>
                        <td><?= htmlspecialchars($genderText) ?></td>
                    </tr>

                    <tr>
                        <th>Lớp</th>
                        <td><?= htmlspecialchars($mclass) ?></td>
                    </tr>

                </table>

            </div>

        </div>

    <?php endif; ?>

<?php endif; ?>