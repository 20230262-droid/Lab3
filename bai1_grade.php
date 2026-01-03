<?php
// Nhận score từ URL (GET)
$score = isset($_GET["score"]) ? (float)$_GET["score"] : null;

// Kiểm tra có truyền score chưa
if ($score === null) {
    echo "Hãy truyền ?score=...";
    exit;
}

// Kiểm tra hợp lệ
if ($score < 0 || $score > 10) {
    echo "Điểm không hợp lệ! Điểm phải nằm trong khoảng 0 đến 10.";
    exit;
}

// Phân loại
if ($score >= 8.5) {
    $rank = "Giỏi";
} elseif ($score >= 7.0) {
    $rank = "Khá";
} elseif ($score >= 5.0) {
    $rank = "Trung bình";
} else {
    $rank = "Yếu";
}

// Hiển thị kết quả
echo "Điểm: $score – Xếp loại: <b>$rank</b>";
