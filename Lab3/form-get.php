<?php
require_once __DIR__ . "/includes/header.php";
?>

<?php

if (isset($_GET['fullname'])) {


    $fullname = $_GET['fullname'] ?? '';
    $age = $_GET['age'] ?? '';
    $email = $_GET['email'] ?? '';
    $gender = $_GET['gender'] ?? '';
    $mclass = $_GET['mclass'] ?? '';


    $genderText = ($gender == "1") ? "Nam" :
        (($gender == "2") ? "Nữ" : "Khác");

}
?>

<main class="container my-5">

    <section class="mb-5 shadow p-4 mx-auto" style="max-width: 500px;">

        <h2 class="text-center mb-4">
            Thông tin sinh viên
        </h2>

        <form action="form-get.php" method="get">

            <!-- HỌ VÀ TÊN -->
            <div class="mb-3">
                <label for="fullname" class="form-label">
                    Họ và tên
                </label>

                <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Nhập họ và tên"
                    required>
            </div>

            <!-- TUỔI -->
            <div class="mb-3">
                <label for="age" class="form-label">
                    Tuổi
                </label>

                <input type="number" class="form-control" id="age" name="age" placeholder="Nhập tuổi" required>
            </div>

            <!-- EMAIL -->
            <div class="mb-3">
                <label for="email" class="form-label">
                    Email
                </label>

                <input type="email" class="form-control" id="email" name="email" placeholder="Nhập email" required>
            </div>

            <!-- GIỚI TÍNH -->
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

        <?php if (isset($_GET['fullname'])): ?>

            <div class="card mt-4 mx-auto" style="max-width: 700px;">

                <div class="card-header bg-primary text-white">
                    Thông tin đã nhập
                </div>

                <div class="card-body">

                    <table class="table table-bordered">

                        <tr>
                            <th>Họ và tên</th>
                            <td>
                                <?= htmlspecialchars($fullname) ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Tuổi</th>
                            <td>
                                <?= htmlspecialchars($age) ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td>
                                <?= htmlspecialchars($email) ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Giới tính</th>
                            <td>
                                <?= htmlspecialchars($genderText) ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Lớp</th>
                            <td>
                                <?= htmlspecialchars($mclass) ?>
                            </td>
                        </tr>

                    </table>

                </div>

            </div>

        <?php endif; ?>


    </section>

</main>

<?php
require_once __DIR__ . "/includes/footer.php";
?>