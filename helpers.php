<?php
declare(strict_types=1);

// Escape chống XSS
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Đọc JSON an toàn
function read_json(string $path, array $default = []): array {
    if (!file_exists($path)) return $default;
    $raw = file_get_contents($path);
    if ($raw === false || trim($raw) === '') return $default;
    $data = json_decode($raw, true);
    return is_array($data) ? $data : $default;
}

// Ghi JSON an toàn
function write_json(string $path, array $data): bool {
    $dir = dirname($path);
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents($path, $json . PHP_EOL) !== false;
}

// Đảm bảo thư mục tồn tại
function ensure_dir(string $dir): void {
    if (!is_dir($dir)) mkdir($dir, 0777, true);
}

// Kiểm tra số điện thoại: chỉ số, dài 9-11
function validate_phone(string $phone): bool {
    return (bool)preg_match('/^\d{9,11}$/', $phone);
}

// Lấy năm hiện tại
function current_year(): int {
    return (int)date('Y');
}

// Tạo mã phiếu mượn đơn giản
function make_borrow_id(): string {
    return 'BR' . date('YmdHis') . rand(100, 999);
}
