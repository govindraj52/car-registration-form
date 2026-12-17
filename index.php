<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/db.php';

function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

$sections = [
    'Personal Information' => ['full_name','date_of_birth','gender','mobile_number','email_address'],
    'Address Information' => ['house_number','street_name','area_locality','city','district','state','pin_code'],
    'Vehicle Information' => ['vehicle_type','manufacturer','vehicle_model','manufacturing_year','fuel_type','vehicle_colour','engine_number','chassis_number'],
    'Purchase & Insurance Information' => ['purchase_date','vehicle_price','dealer_name','insurance_company','insurance_policy_number','insurance_expiry_date']
];
$labels = [
    'full_name'=>'Full Name','date_of_birth'=>'Date of Birth','gender'=>'Gender','mobile_number'=>'Mobile Number','email_address'=>'Email Address',
    'house_number'=>'House Number','street_name'=>'Street Name','area_locality'=>'Area / Locality','city'=>'City','district'=>'District','state'=>'State','pin_code'=>'PIN Code',
    'vehicle_type'=>'Vehicle Type','manufacturer'=>'Manufacturer / Company','vehicle_model'=>'Vehicle Model','manufacturing_year'=>'Manufacturing Year','fuel_type'=>'Fuel Type','vehicle_colour'=>'Vehicle Colour','engine_number'=>'Engine Number','chassis_number'=>'Chassis Number',
    'purchase_date'=>'Purchase Date','vehicle_price'=>'Vehicle Price (₹)','dealer_name'=>'Dealer / Showroom Name','insurance_company'=>'Insurance Company','insurance_policy_number'=>'Insurance Policy Number','insurance_expiry_date'=>'Insurance Expiry Date'
];
$errors = [];
$receipt = $_SESSION['car_receipt'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'submit') {
    $data = [];
    foreach ($labels as $key => $label) {
        $data[$key] = trim((string)($_POST[$key] ?? ''));
        if ($data[$key] === '') $errors[] = "$label is required.";
    }
    if (!filter_var($data['email_address'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $data['mobile_number'])) $errors[] = 'Enter a valid mobile number.';
    if (!preg_match('/^[0-9]{4,10}$/', $data['pin_code'])) $errors[] = 'PIN Code must contain 4 to 10 digits.';
    if (!ctype_digit($data['manufacturing_year']) || (int)$data['manufacturing_year'] < 1886 || (int)$data['manufacturing_year'] > (int)date('Y') + 1) $errors[] = 'Enter a valid manufacturing year.';
    if (!is_numeric($data['vehicle_price']) || (float)$data['vehicle_price'] <= 0) $errors[] = 'Vehicle price must be greater than zero.';
    foreach (['date_of_birth','purchase_date','insurance_expiry_date'] as $dateField) {
        $d = DateTime::createFromFormat('Y-m-d', $data[$dateField]);
        if (!$d || $d->format('Y-m-d') !== $data[$dateField]) $errors[] = 'Enter valid dates for date of birth, purchase and insurance expiry.';
    }
    if (empty($_POST['declaration'])) $errors[] = 'Please accept the declaration before submitting.';
    if (!$errors) {
        try {
            $pdo = getPDO();
            $ref = 'CAR-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4)));
            $columns = array_keys($data);
            $sql = 'INSERT INTO car_registrations (application_reference, ' . implode(', ', $columns) . ') VALUES (:application_reference, :' . implode(', :', $columns) . ')';
            $stmt = $pdo->prepare($sql);
            $stmt->execute(array_merge(['application_reference' => $ref], $data));
            $receipt = ['application_reference'=>$ref, 'submitted_at'=>date('d M Y, h:i A')] + $data;
            $_SESSION['car_receipt'] = $receipt;
            header('Location: index.php?success=1#receipt');
            exit;
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors[] = 'The application could not be saved. Check your database settings and make sure the database table has been created.';
        }
    }
}
if (isset($_GET['new'])) { unset($_SESSION['car_receipt']); $receipt = null; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#17152b">
  <title>DrivePass | Car Registration</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="script.js" defer></script>
</head>
<body>
<header class="topbar no-print">
  <a class="brand" href="index.php"><span class="brand-mark">D</span><span>DrivePass<small>VEHICLE REGISTRATION PORTAL</small></span></a>
  <div class="top-note"><span class="pulse"></span> Secure application portal</div>
</header>
<main class="page-shell">
  <?php if ($receipt): ?>
  <section class="receipt-wrap" id="receipt">
    <div class="receipt-heading">
      <div><p class="eyebrow">APPLICATION RECEIVED</p><h1>Registration receipt</h1><p class="muted">Keep this receipt for your records.</p></div>
      <div class="success-mark" aria-label="Success">✓</div>
    </div>
    <div class="reference-banner"><span>APPLICATION REFERENCE</span><strong><?=h($receipt['application_reference'])?></strong><small>Submitted <?=h($receipt['submitted_at'])?></small></div>
    <?php foreach ($sections as $sectionName => $keys): ?>
      <section class="receipt-section <?= $sectionName === 'Personal Information' ? 'purple' : ($sectionName === 'Address Information' ? 'blue' : ($sectionName === 'Vehicle Information' ? 'orange' : 'green')) ?>">
        <h2><?=h($sectionName)?></h2><div class="receipt-grid">
        <?php foreach ($keys as $key): ?>
          <div class="receipt-field"><span><?=h($labels[$key])?></span><strong><?=h($key === 'vehicle_price' ? number_format((float)$receipt[$key], 2) : $receipt[$key])?></strong></div>
        <?php endforeach; ?>
        </div>
      </section>
    <?php endforeach; ?>
    <div class="receipt-footer"><span>DrivePass · Car Registration</span><span>Generated <?=h($receipt['submitted_at'])?></span></div>
    <div class="receipt-actions no-print">
      <button type="button" class="btn btn-primary" id="printButton">▣ Print Application</button>
      <a class="btn btn-secondary" href="index.php?new=1">＋ New Application</a>
    </div>
  </section>
  <?php else: ?>
  <section class="hero">
    <div class="hero-copy"><p class="eyebrow">YOUR JOURNEY STARTS HERE</p><h1>Car registration,<br><span>made effortless.</span></h1><p class="hero-text">Complete your vehicle details in a few simple steps. Your information is securely saved and your application receipt is ready to print.</p>
      <div class="hero-pills"><span>✦ Secure data handling</span><span>✦ Instant reference ID</span></div>
    </div>
    <div class="hero-art" aria-hidden="true"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="car-icon">🚘</div><div class="art-caption"><b>DRIVEPASS</b><span>Registration made simple</span></div></div>
  </section>
  <section class="form-intro"><div><p class="eyebrow">APPLICATION FORM</p><h2>Tell us about your vehicle</h2><p class="muted">Fill in all fields marked as required.</p></div><div class="step-count"><strong>04</strong><span>SECTIONS</span></div></section>
  <?php if ($errors): ?><div class="error-box" role="alert"><strong>Please check the following:</strong><ul><?php foreach ($errors as $error): ?><li><?=h($error)?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <form method="post" action="index.php" id="registrationForm" novalidate>
    <input type="hidden" name="action" value="submit">
    <?php
      $classMap = ['Personal Information'=>'purple','Address Information'=>'blue','Vehicle Information'=>'orange','Purchase & Insurance Information'=>'green'];
      $icons = ['Personal Information'=>'♙','Address Information'=>'⌖','Vehicle Information'=>'▣','Purchase & Insurance Information'=>'✧'];
      foreach ($sections as $sectionName => $keys):
    ?>
    <section class="form-card <?=$classMap[$sectionName]?>">
      <div class="section-heading"><div class="section-icon"><?=$icons[$sectionName]?></div><div><p class="section-kicker">SECTION <?=array_search($sectionName, array_keys($sections), true)+1?></p><h2><?=h($sectionName)?></h2></div><span class="section-number"><?=array_search($sectionName, array_keys($sections), true)+1?> / 4</span></div>
      <div class="field-grid">
      <?php foreach ($keys as $key):
        $type = in_array($key, ['date_of_birth','purchase_date','insurance_expiry_date'], true) ? 'date' : (in_array($key, ['email_address'], true) ? 'email' : (in_array($key, ['vehicle_price'], true) ? 'number' : 'text'));
        $wide = in_array($key, ['street_name','area_locality','dealer_name','insurance_policy_number','engine_number','chassis_number'], true) ? 'wide' : '';
      ?>
        <div class="field <?=$wide?>">
          <label for="<?=$key?>"><?=h($labels[$key])?> <em>*</em></label>
          <?php if ($key === 'gender'): ?>
            <select id="<?=$key?>" name="<?=$key?>" required><option value="">Choose gender</option><option>Female</option><option>Male</option><option>Non-binary</option><option>Prefer not to say</option></select>
          <?php elseif ($key === 'vehicle_type'): ?>
            <select id="<?=$key?>" name="<?=$key?>" required><option value="">Choose vehicle type</option><option>Hatchback</option><option>Sedan</option><option>SUV</option><option>MPV</option><option>Motorcycle</option><option>Scooter</option><option>Pickup</option><option>Other</option></select>
          <?php elseif ($key === 'fuel_type'): ?>
            <select id="<?=$key?>" name="<?=$key?>" required><option value="">Choose fuel type</option><option>Petrol</option><option>Diesel</option><option>Electric</option><option>Hybrid</option><option>CNG</option><option>LPG</option><option>Other</option></select>
          <?php elseif ($key === 'vehicle_colour'): ?>
            <input id="<?=$key?>" name="<?=$key?>" type="text" placeholder="e.g. Pearl white" required>
          <?php elseif ($key === 'manufacturing_year'): ?>
            <input id="<?=$key?>" name="<?=$key?>" type="number" min="1886" max="<?=date('Y')+1?>" placeholder="<?=date('Y')?>" required>
          <?php elseif ($key === 'vehicle_price'): ?>
            <input id="<?=$key?>" name="<?=$key?>" type="number" min="0.01" step="0.01" placeholder="e.g. 850000" required>
          <?php elseif ($key === 'mobile_number'): ?>
            <input id="<?=$key?>" name="<?=$key?>" type="tel" placeholder="e.g. +91 98765 43210" required>
          <?php elseif ($key === 'pin_code'): ?>
            <input id="<?=$key?>" name="<?=$key?>" type="text" inputmode="numeric" maxlength="10" placeholder="PIN code" required>
          <?php else: ?>
            <input id="<?=$key?>" name="<?=$key?>" type="<?=$type?>" placeholder="<?=h($labels[$key])?>" required>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      </div>
    </section>
    <?php endforeach; ?>
    <section class="declaration-card">
      <label class="declaration"><input type="checkbox" name="declaration" value="1" required><span class="custom-check">✓</span><span>I declare that the information provided above is true and correct to the best of my knowledge.</span></label>
      <div class="form-actions"><button class="btn btn-primary submit-btn" type="submit">Submit Application <span>↗</span></button><button class="btn btn-ghost" type="reset">Reset Form</button></div>
    </section>
  </form>
  <?php endif; ?>
</main>
<footer class="site-footer no-print"><span>© <?=date('Y')?> DrivePass</span><span>Built for a smoother drive.</span></footer>
</body>
</html>
