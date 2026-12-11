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

// กำหนดค่าเริ่มต้น
$amount = '';
$from_currency = 'THB';
$to_currency = 'USD';
$result_text = '';

// ตรวจสอบการส่งข้อมูลแบบ POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calculate'])) {
    $amount = floatval($_POST['amount']);
    $from_currency = $_POST['from_currency'] ?? 'THB';
    $to_currency = $_POST['to_currency'] ?? 'USD';

    // คำนวณด้วยสูตรคณิตศาสตร์บรรทัดเดียว (ไม่ใช้ if-else / switch-case)
    $converted = ($amount / $rates[$from_currency]) * $rates[$to_currency];

    // จัดรูปแบบตัวเลขทศนิยม 2 ตำแหน่งพร้อมชื่อสกุลเงิน
    $result_text = number_format($converted, 2) . ' ' . $to_currency;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAB-02: Currency Converter (10 Currencies)</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3 rounded-top-4">
                    <h4 class="mb-0">โปรแกรมคำนวณอัตราแลกเปลี่ยนเงินตรา</h4>
                    <small>Currency Converter (10 สกุลเงิน)</small>
                </div>
                <div class="card-body p-4">
                    
                    <form method="POST" action="lab02.php">
                        <!-- 01 / INPUT NUMBER: ช่องกรอกจำนวนเงิน -->
                        <div class="mb-4">
                            <label for="amount" class="form-label fw-bold">1. จำนวนเงินที่ต้องการแลกเปลี่ยน</label>
                            <input type="number" step="any" min="0" class="form-control form-control-lg" 
                                   id="amount" name="amount" placeholder="ระบุจำนวนเงิน เช่น 1000" 
                                   value="<?= htmlspecialchars($amount) ?>" required>
                        </div>

                        <!-- 02 / SOURCE: สกุลเงินต้นทาง (Radio Button 10 สกุลเงิน) -->
                        <div class="mb-4">
                            <label class="form-label fw-bold d-block">2. สกุลเงินต้นทาง (From)</label>
                            <div class="row g-2">
                                <?php foreach ($rates as $code => $rate): ?>
                                    <div class="col-4 col-sm-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" 
                                                   name="from_currency" id="from_<?= $code ?>" 
                                                   value="<?= $code ?>" <?= ($from_currency === $code) ? 'checked' : '' ?> required>
                                            <label class="form-check-label" for="from_<?= $code ?>">
                                                <?= $code ?>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- 03 / TARGET: สกุลเงินปลายทาง (Radio Button 10 สกุลเงิน) -->
                        <div class="mb-4">
                            <label class="form-label fw-bold d-block">3. สกุลเงินปลายทาง (To)</label>
                            <div class="row g-2">
                                <?php foreach ($rates as $code => $rate): ?>
                                    <div class="col-4 col-sm-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" 
                                                   name="to_currency" id="to_<?= $code ?>" 
                                                   value="<?= $code ?>" <?= ($to_currency === $code) ? 'checked' : '' ?> required>
                                            <label class="form-check-label" for="to_<?= $code ?>">
                                                <?= $code ?>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- 04 / OUTPUT: ช่องแสดงผลลัพธ์ (readonly) -->
                        <div class="mb-4">
                            <label for="result" class="form-label fw-bold">ผลลัพธ์การคำนวณ</label>
                            <input type="text" class="form-control form-control-lg bg-white fw-bold text-success" 
                                   id="result" value="<?= htmlspecialchars($result_text) ?>" 
                                   placeholder="ผลลัพธ์จะแสดงที่นี่" readonly>
                        </div>

                        <!-- 05 / ACTIONS: ปุ่มควบคุม Submit และ Reset -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="lab02.php" class="btn btn-outline-secondary px-4">ล้างข้อมูล (Reset)</a>
                            <button type="submit" name="calculate" class="btn btn-primary px-4">คำนวณ (Submit)</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>