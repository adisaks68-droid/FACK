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
        .currency-radio:checked + .currency-label .currency-symbol {
            color: #2563eb;
        }
        .currency-code {
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        /* ช่องกรอกและแสดงผล */
        .amount-input {
            border: 2px solid #e2e8f0;
            border-radius: 0.9rem;
            font-size: 1.35rem;
            font-weight: 600;
            padding: 0.75rem 1rem;
            transition: border-color 0.2s;
        }
        .amount-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
        .result-box {
            background-color: #f0fdf4;
            border: 2px solid #bbf7d0;
            border-radius: 0.9rem;
            font-size: 1.4rem;
            font-weight: 700;
            color: #15803d;
            padding: 0.85rem 1rem;
        }
        .btn-convert {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            border-radius: 0.85rem;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
            letter-spacing: 0.3px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }
        .btn-convert:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        }
        .btn-reset {
            border-radius: 0.85rem;
            padding: 0.8rem 1.25rem;
            font-weight: 500;
        }
    </style>
</head>
<body class="py-4 py-md-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-md-9 col-lg-6">
            <div class="card exchange-card">
                
                <!-- Header -->
                <div class="exchange-header text-center">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-25 text-info rounded-circle mb-2" style="width: 48px; height: 48px;">
                        <i class="bi bi-currency-exchange fs-4"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Currency Converter</h4>
                    <p class="text-white-50 small mb-0">โปรแกรมคำนวณอัตราแลกเปลี่ยนเงินตรา (10 สกุลเงิน)</p>
                </div>

                <!-- Form Body -->
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="lab02.php">
                        
                        <!-- 01 / INPUT NUMBER -->
                        <div class="mb-4">
                            <span class="section-badge">STEP 1</span>
                            <label for="amount" class="form-label fw-semibold d-block">จำนวนเงินที่ต้องการแลกเปลี่ยน</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-2 border-end-0 text-muted fw-bold" style="border-radius: 0.9rem 0 0 0.9rem;">
                                    <i class="bi bi-cash-coin"></i>
                                </span>
                                <input type="number" step="any" min="0" 
                                       class="form-control amount-input border-start-0" 
                                       style="border-radius: 0 0.9rem 0.9rem 0;"
                                       id="amount" name="amount" 
                                       placeholder="0.00" 
                                       value="<?= htmlspecialchars($amount) ?>" required>
                            </div>
                        </div>

                        <!-- 02 / SOURCE (Radio Button 10 สกุลเงิน) -->
                        <div class="mb-4">
                            <span class="section-badge">STEP 2</span>
                            <label class="form-label fw-semibold d-block">สกุลเงินต้นทาง (From)</label>
                            <div class="row row-cols-5 g-2">
                                <?php foreach ($rates as $code => $rate): ?>
                                    <div class="col">
                                        <input class="currency-radio" type="radio" 
                                               name="from_currency" id="from_<?= $code ?>" 
                                               value="<?= $code ?>" <?= ($from_currency === $code) ? 'checked' : '' ?> required>
                                        <label class="currency-label" for="from_<?= $code ?>" title="<?= $meta[$code]['name'] ?>">
                                            <span class="currency-symbol"><?= $meta[$code]['symbol'] ?></span>
                                            <span class="currency-code"><?= $code ?></span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Divider Icon -->
                        <div class="text-center my-3">
                            <span class="badge rounded-pill bg-light text-secondary border px-3 py-2">
                                <i class="bi bi-arrow-down-up me-1"></i> แปลงเป็น
                            </span>
                        </div>

                        <!-- 03 / TARGET (Radio Button 10 สกุลเงิน) -->
                        <div class="mb-4">
                            <span class="section-badge">STEP 3</span>
                            <label class="form-label fw-semibold d-block">สกุลเงินปลายทาง (To)</label>
                            <div class="row row-cols-5 g-2">
                                <?php foreach ($rates as $code => $rate): ?>
                                    <div class="col">
                                        <input class="currency-radio" type="radio" 
                                               name="to_currency" id="to_<?= $code ?>" 
                                               value="<?= $code ?>" <?= ($to_currency === $code) ? 'checked' : '' ?> required>
                                        <label class="currency-label" for="to_<?= $code ?>" title="<?= $meta[$code]['name'] ?>">
                                            <span class="currency-symbol"><?= $meta[$code]['symbol'] ?></span>
                                            <span class="currency-code"><?= $code ?></span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <hr class="my-4 text-muted opacity-25">

                        <!-- 04 / OUTPUT (readonly) -->
                        <div class="mb-4">
                            <label for="result" class="form-label fw-semibold text-success">
                                <i class="bi bi-check-circle-fill me-1"></i> ผลลัพธ์การคำนวณ
                            </label>
                            <input type="text" class="form-control result-box text-center" 
                                   id="result" value="<?= htmlspecialchars($result_text) ?>" 
                                   placeholder="— ผลลัพธ์จะแสดงที่นี่ —" readonly>
                        </div>

                        <!-- 05 / ACTIONS -->
                        <div class="row g-2">
                            <div class="col-4">
                                <a href="lab02.php" class="btn btn-outline-secondary btn-reset w-100">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> ล้างค่า
                                </a>
                            </div>
                            <div class="col-8">
                                <button type="submit" name="calculate" class="btn btn-primary btn-convert w-100">
                                    <i class="bi bi-calculator me-1"></i> คำนวณอัตราแลกเปลี่ยน
                                </button>
                            </div>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>