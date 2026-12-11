<?php
// กำหนดอัตราแลกเปลี่ยน 10 สกุลเงิน เทียบกับ 1 THB (THB = 1)
$rates = [
    'THB' => 1.00,   // บาทไทย
    'USD' => 0.03,   // ดอลลาร์สหรัฐ (1,000 THB = 30.00 USD)
    'JPY' => 5.00,   // เยนญี่ปุ่น (100 USD = 16,666.67 JPY)
    'HKD' => 0.23,   // ดอลลาร์ฮ่องกง (500 JPY = 23.00 HKD)
    'EUR' => 0.028,  // ยูโร
    'GBP' => 0.024,  // ปอนด์สเตอร์ลิง
    'CNY' => 0.21,   // หยวนจีน
    'KRW' => 40.00,  // วอนเกาหลีใต้
    'SGD' => 0.04,   // ดอลลาร์สิงคโปร์
    'AUD' => 0.045   // ดอลลาร์ออสเตรเลีย
];

// ข้อมูลชื่อและสัญลักษณ์ประกอบ UI
$meta = [
    'THB' => ['symbol' => '฿',  'name' => 'Thai Baht'],
    'USD' => ['symbol' => '$',  'name' => 'US Dollar'],
    'JPY' => ['symbol' => '¥',  'name' => 'Japanese Yen'],
    'HKD' => ['symbol' => 'HK$', 'name' => 'HK Dollar'],
    'EUR' => ['symbol' => '€',  'name' => 'Euro'],
    'GBP' => ['symbol' => '£',  'name' => 'British Pound'],
    'CNY' => ['symbol' => '¥',  'name' => 'Chinese Yuan'],
    'KRW' => ['symbol' => '₩',  'name' => 'Korean Won'],
    'SGD' => ['symbol' => 'S$', 'name' => 'Singapore Dollar'],
    'AUD' => ['symbol' => 'A$', 'name' => 'Australian Dollar']
];

// กำหนดค่าเริ่มต้น
$amount = '';$from_currency = 'THB';
$to_currency = 'USD';$result_text = '';

// ตรวจสอบการส่งข้อมูลแบบ POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calculate'])) {
    $amount = floatval($_POST['amount']);
    $from_currency =$_POST['from_currency'] ?? 'THB';
    $to_currency =$_POST['to_currency'] ?? 'USD';

    // คำนวณด้วยสูตรคณิตศาสตร์บรรทัดเดียว (ไม่ใช้ if-else / switch-case)
    $converted = ($amount / $rates[$from_currency]) * $rates[$to_currency];

    // จัดรูปแบบตัวเลขทศนิยม 2 ตำแหน่งพร้อมชื่อสกุลเงิน
    $result_text = number_format($converted, 2) . ' ' .$to_currency;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Currency Exchange | LAB-02</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Prompt -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: #1e293b;
        }
        .exchange-card {
            border: none;
            border-radius: 1.5rem;
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.08), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            background: #ffffff;
        }
        .exchange-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 2rem 1.5rem;
            color: #ffffff;
        }
        .section-badge {
            display: inline-block;
            background: #eff6ff;
            color: #2563eb;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.65rem;
            border-radius: 2rem;
            margin-bottom: 0.4rem;
        }
        /* ปรับแต่ง Radio Button ให้เป็นการ์ดกดเลือกสวยงาม */
        .currency-radio {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        .currency-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0.6rem 0.4rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 0.85rem;
            background-color: #f8fafc;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
            height: 100%;
        }
        .currency-label:hover {
            border-color: #93c5fd;
            background-color: #ffffff;
            transform: translateY(-2px);
        }
        .currency-radio:checked + .currency-label {
            border-color: #2563eb;
            background-color: #eff6ff;
            color: #1d4ed8;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.15);
        }
        .currency-symbol {
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b;
        }
