<?php
require_once "functions.php";

$action = $_GET["action"] ?? "home";

echo "<h2>LAB03 - Mini Utility</h2>";
echo "<p><b>Sinh viên:</b> Vũ Mạnh Dũng</p>";
echo "<p>
<a href='?action=max&a=10&b=22'>Max</a> |
<a href='?action=min&a=10&b=22'>Min</a> |
<a href='?action=prime&n=17'>Prime</a> |
<a href='?action=fact&n=6'>Factorial</a> |
<a href='?action=gcd&a=12&b=18'>GCD</a>
</p>";

echo "<hr>";


// Xử lý theo action
switch ($action) {

    case "max":
        $a = $_GET["a"] ?? null;
        $b = $_GET["b"] ?? null;

        if ($a === null || $b === null) {
            echo "Thiếu tham số a hoặc b";
        } else {
            $kq = max2($a, $b);
            echo "<b>Max($a, $b) = </b>" . ($kq !== null ? $kq : "Dữ liệu không hợp lệ");
        }
        break;

    case "min":
        $a = $_GET["a"] ?? null;
        $b = $_GET["b"] ?? null;

        if ($a === null || $b === null) {
            echo "Thiếu tham số a hoặc b";
        } else {
            $kq = min2($a, $b);
            echo "<b>Min($a, $b) = </b>" . ($kq !== null ? $kq : "Dữ liệu không hợp lệ");
        }
        break;

    case "prime":
        $n = $_GET["n"] ?? null;

        if ($n === null) {
            echo "Thiếu tham số n";
        } else {
            echo "<b>$n </b>" . (isPrime((int)$n) ? "là số nguyên tố" : "không phải số nguyên tố");
        }
        break;

    case "fact":
        $n = $_GET["n"] ?? null;

        if ($n === null) {
            echo "Thiếu tham số n";
        } else {
            $kq = factorial((int)$n);
            echo "<b>$n! = </b>" . ($kq !== null ? $kq : "Không tính được");
        }
        break;

    case "gcd":
        $a = $_GET["a"] ?? null;
        $b = $_GET["b"] ?? null;

        if ($a === null || $b === null) {
            echo "Thiếu tham số a hoặc b";
        } else {
            echo "<b>GCD($a, $b) = </b>" . gcd((int)$a, (int)$b);
        }
        break;

    default:
        echo "<i>Chọn một chức năng ở menu phía trên.</i>";
}
