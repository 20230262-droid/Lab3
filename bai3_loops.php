<?php
$n = isset($_GET["n"]) ? (int)$_GET["n"] : 0;

echo "<h2>Bài 3 - Loops</h2>";
echo "<p><strong>Sinh viên:</strong> Vũ Mạnh Dũng</p>";
echo "<hr>";

/* =========================
   A) BẢNG CỬU CHƯƠNG 1..9
   dùng for lồng nhau
========================= */
echo "<h3>A) Bảng cửu chương 1..9</h3>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";

for ($i = 1; $i <= 9; $i++) {
    echo "<tr>";
    for ($j = 1; $j <= 9; $j++) {
        echo "<td>$i x $j = " . ($i * $j) . "</td>";
    }
    echo "</tr>";
}
echo "</table>";

echo "<hr>";

/* =========================
   B) TÍNH TỔNG CHỮ SỐ CỦA n
   dùng while
========================= */
echo "<h3>B) Tổng chữ số của n = $n</h3>";

$temp = abs($n); // tránh số âm
$sum = 0;

while ($temp > 0) {
    $sum += $temp % 10;
    $temp = (int)($temp / 10);
}

echo "Tổng chữ số của $n = <b>$sum</b>";

echo "<hr>";

/* =========================
   C) IN SỐ LẺ 1..N
   continue bỏ số chẵn
   break khi > 15
========================= */
echo "<h3>C) Các số lẻ từ 1 đến $n (dừng khi > 15)</h3>";

for ($i = 1; $i <= $n; $i++) {

    if ($i % 2 == 0) {
        continue; // bỏ số chẵn
    }

    if ($i > 15) {
        break; // dừng sớm
    }

    echo $i . " ";
}
