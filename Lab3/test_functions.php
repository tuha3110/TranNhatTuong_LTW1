
<?php

require_once __DIR__ . "/functions/common.php";

// Danh sách sản phẩm
$products = [
    [
        "id" => "SP01",
        "name" => "Áo",
        "quantity" => 5,
        "price" => 150000
    ],
    [
        "id" => "SP02",
        "name" => "Quần",
        "quantity" => 3,
        "price" => 250000
    ],
    [
        "id" => "SP03",
        "name" => "Giày",
        "quantity" => 2,
        "price" => 500000
    ]
];

// Gọi hàm hiển thị bảng
showProductTable($products, "DANH SÁCH SẢN PHẨM");

?>
