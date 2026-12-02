<?php
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/classes/Student.php";
?>

<?php


$students = [
    new Student("SV001", "Nguyễn Văn A", "Nam", 2005, 8.5, 9.0, 7.5),
    new Student("SV002", "Trần Thị B", "Nữ", 2004, 9.0, 8.0, 9.5),
    new Student("SV003", "Lê Văn C", "Nam", 2005, 7.5, 8.0, 8.5),
    new Student("SV004", "Phạm Thị D", "Nữ", 2006, 6.5, 7.5, 8.0),
    new Student("SV005", "Hoàng Văn E", "Nam", 2005, 8.0, 8.5, 9.0),
    new Student("SV006", "Nguyễn Thị F", "Nữ", 2004, 7.0, 8.0, 7.5),
    new Student("SV007", "Trần Văn G", "Nam", 2006, 9.5, 9.0, 9.5),
    new Student("SV008", "Lê Thị H", "Nữ", 2005, 5.5, 6.0, 6.5),
    new Student("SV009", "Phạm Văn I", "Nam", 2004, 6.0, 5.5, 6.0),
    new Student("SV010", "Đỗ Thị K", "Nữ", 2006, 8.5, 7.5, 8.0)
];

?>
<li class="nav-item">
    <a class="nav-link" href="index2.php">
        Danh sách sinh viên
    </a>
</li>

<main class="container my-5">

    <section class="mb-5">

        <h3 class="mb-3">Danh sách sinh viên</h3>

        <table class="table table-bordered table-striped table-hover">


            <thead class="table-dark">
                <tr>
                    <th>Mã SV</th>
                    <th>Họ tên</th>
                    <th>Giới tính</th>
                    <th>Năm sinh</th>
                    <th>Tuổi</th>
                    <th>HTML</th>
                    <th>CSS</th>
                    <th>PHP</th>
                    <th>Điểm TB</th>
                    <th>Xếp loại</th>
                    <th>Học bổng</th>
                </tr>
            </thead>


            <tbody>
                <?php
                foreach ($students as $student) {
                    $student->showInfo();
                }
                ?>
            </tbody>

        </table>

    </section>

</main>

<?php
require_once __DIR__ . "/includes/footer.php";
?>