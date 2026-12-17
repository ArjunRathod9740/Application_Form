<?php
function e($v){ return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
$fields = ['name'=>'Full Name','email'=>'Email','phone'=>'Mobile Number','dob'=>'Date of Birth','gender'=>'Gender','course'=>'Course','address'=>'Address'];
$genders = ['Male','Female','Other'];
$courses = ['Computer Science','Information Science','Electronics','Mechanical','Civil'];
$data = array_fill_keys(array_keys($fields), '');
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $k => $v) {
        $data[$k] = is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : '';
        if ($data[$k] === '') $errors[] = $fields[$k].' is required.';
    }
    if ($data['email'] && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
    if ($data['phone'] && !preg_match('/^[6-9][0-9]{9}$/', $data['phone'])) $errors[] = 'Enter a valid 10-digit mobile number.';
    if ($data['dob']) {
        $d = DateTime::createFromFormat('Y-m-d', $data['dob']);
        if (!$d || $d->format('Y-m-d') !== $data['dob'] || $data['dob'] >= date('Y-m-d')) $errors[] = 'Enter a valid date of birth.';
    }
    if ($data['gender'] && !in_array($data['gender'], $genders, true)) $errors[] = 'Select a valid gender.';
    if ($data['course'] && !in_array($data['course'], $courses, true)) $errors[] = 'Select a valid course.';
    $success = !$errors;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Online Registration</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<?php if ($success): ?>
  <h1>Registration Successful</h1>
  <p class="ok">Thank you, <?= e($data['name']) ?>. Your details are below.</p>
  <table>
  <?php foreach ($fields as $k => $label): ?>
    <tr><th><?= $label ?></th><td><?= nl2br(e($data[$k])) ?></td></tr>
  <?php endforeach; ?>
  </table>
  <button type="button" id="print">Print</button>
  <a href="index.php">New Registration</a>
<?php else: ?>
  <h1>Online Registration Form</h1>
  <ul id="errors"><?php foreach ($errors as $m) echo '<li>'.e($m).'</li>'; ?></ul>
  <form id="reg" method="post" action="index.php" novalidate>
    <label for="name">Full Name</label><input id="name" name="name" value="<?= e($data['name']) ?>">
    <label for="email">Email</label><input type="email" id="email" name="email" value="<?= e($data['email']) ?>">
    <label for="phone">Mobile Number</label><input type="tel" id="phone" name="phone" maxlength="10" value="<?= e($data['phone']) ?>">
    <label for="dob">Date of Birth</label><input type="date" id="dob" name="dob" max="<?= date('Y-m-d', strtotime('-1 day')) ?>" value="<?= e($data['dob']) ?>">
    <label>Gender</label>
    <div>
    <?php foreach ($genders as $g): ?>
      <label class="radio"><input type="radio" name="gender" value="<?= $g ?>" <?= $data['gender']===$g?'checked':'' ?>> <?= $g ?></label>
    <?php endforeach; ?>
    </div>
    <label for="course">Course</label>
    <select id="course" name="course">
      <option value="">-- Select --</option>
      <?php foreach ($courses as $c): ?><option <?= $data['course']===$c?'selected':'' ?>><?= $c ?></option><?php endforeach; ?>
    </select>
    <label for="address">Address</label><textarea id="address" name="address" rows="3"><?= e($data['address']) ?></textarea>
    <button type="submit">Submit</button>
  </form>
<?php endif; ?>
</main>
<script src="jquery.min.js"></script>
<script src="script.js"></script>
</body>
</html>
