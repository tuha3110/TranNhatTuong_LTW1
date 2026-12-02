<?php
require __DIR__ . "/includes/header.php";
require_once __DIR__ . "/functions/common.php";

// DANH SÁCH LAPTOP
$laptops = [
    ["id" => "LT001", "name" => "Dell Inspiron 15", "quantity" => 10, "price" => 16300000],
    ["id" => "LT002", "name" => "HP Pavilion 14", "quantity" => 8, "price" => 17200000],
    ["id" => "LT003", "name" => "Asus VivoBook 15", "quantity" => 12, "price" => 14500000],
    ["id" => "LT004", "name" => "Lenovo IdeaPad 3", "quantity" => 7, "price" => 13500000],
    ["id" => "LT005", "name" => "Acer Aspire 5", "quantity" => 9, "price" => 14000000],
    ["id" => "LT006", "name" => "MacBook Air M2", "quantity" => 5, "price" => 22000000],
    ["id" => "LT007", "name" => "MSI Modern 14", "quantity" => 6, "price" => 16500000],
    ["id" => "LT008", "name" => "Dell Latitude 3420", "quantity" => 4, "price" => 18000000],
    ["id" => "LT009", "name" => "HP ProBook 450", "quantity" => 3, "price" => 19500000],
    ["id" => "LT010", "name" => "Asus TUF Gaming F15", "quantity" => 6, "price" => 25000000],
];

// DANH SÁCH PHỤ KIỆN MÁY TÍNH
$accessories = [
    ["id" => "PK001", "name" => "Chuột Logitech M331", "quantity" => 30, "price" => 320000],
    ["id" => "PK002", "name" => "Bàn phím DareU EK87", "quantity" => 20, "price" => 690000],
    ["id" => "PK003", "name" => "Tai nghe Logitech H111", "quantity" => 15, "price" => 250000],
    ["id" => "PK004", "name" => "USB Kingston 64GB", "quantity" => 25, "price" => 180000],
    ["id" => "PK005", "name" => "Lót chuột Gaming", "quantity" => 40, "price" => 120000],
    ["id" => "PK006", "name" => "Webcam Logitech C270", "quantity" => 12, "price" => 550000],
    ["id" => "PK007", "name" => "Loa vi tính SoundMax", "quantity" => 10, "price" => 750000],
    ["id" => "PK008", "name" => "Hub USB 4 cổng", "quantity" => 18, "price" => 220000],
    ["id" => "PK009", "name" => "Ổ cứng SSD 500GB", "quantity" => 14, "price" => 950000],
    ["id" => "PK010", "name" => "Microphone USB", "quantity" => 8, "price" => 850000],
];
?>


<!-- MAIN CONTENT -->
<main class="container my-5">

    <!-- SECTION 1: LAPTOP -->
    <section class="section-content mb-5">

        <?php
        showProductTable(
            $laptops,
            "Danh sách Laptop"
        );
        ?>

    </section>

    <!-- SECTION 2: PHỤ KIỆN -->
    <section class="section-content mb-5">

        <?php
        showProductTable(
            $accessories,
            "Danh sách Phụ kiện máy tính",
            "VNĐ",
            2
        );
        ?>

    </section>

</main>

<?php
require __DIR__ . "/includes/footer.php";
?>
