<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}
function clean($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}
$fields = ["student_name", "usn", "dob", "gender", "email", "mobile", "address", "course", "semester"];
$data = [];
foreach ($fields as $field) {
    $data[$field] = clean($_POST[$field] ?? "");
}
$errors = [];
foreach ($data as $key => $value) {
    if ($value === "") $errors[] = "All fields are required.";
}
if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email address.";
if (!preg_match('/^[0-9]{10}$/', $data["mobile"])) $errors[] = "Mobile number must contain exactly 10 digits.";
if (!in_array($data["gender"], ["Male", "Female", "Other"], true)) $errors[] = "Invalid gender.";
if (!in_array($data["course"], ["CSE", "AIML", "ECE", "ISE"], true)) $errors[] = "Invalid course.";
if (!preg_match('/^[1-8](st|nd|rd|th)$/', $data["semester"])) $errors[] = "Invalid semester.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Result</title><link rel="stylesheet" href="style.css">
<style>
.result-wrap{max-width:700px;margin:70px auto;padding:0 18px}.result-card{background:#fff;border:1px solid #e5ebf2;border-radius:14px;padding:32px;box-shadow:0 8px 28px #173b6810}.result-head{text-align:center;margin-bottom:25px}.success-mark{width:52px;height:52px;border-radius:50%;background:#e7f7ee;color:#218b52;display:grid;place-items:center;font-size:25px;margin:0 auto 14px}.result-head h1{font-size:23px;color:#17365e;margin:0 0 8px}.result-head p{font-size:12px;color:#7b899a}.result-table{display:grid;grid-template-columns:1fr 1fr;gap:0 22px}.result-item{padding:13px 0;border-bottom:1px solid #edf1f5}.result-item small{display:block;color:#8995a3;font-size:10px;margin-bottom:5px}.result-item strong{font-size:12px;color:#283b51;overflow-wrap:anywhere}.result-actions{text-align:center;margin-top:25px}.result-actions a{display:inline-block;text-decoration:none;padding:12px 18px;border-radius:7px;background:#3478d4;color:#fff;font-size:11px;font-weight:bold}
@media(max-width:550px){.result-table{grid-template-columns:1fr}.result-wrap{margin:25px auto}.result-card{padding:23px 18px}}
</style></head><body>
<?php if ($errors): ?>
<div class="result-wrap"><div class="result-card"><div class="result-head"><h1>Registration Could Not Be Completed</h1><p>Please go back and correct the following details.</p></div><ul><?php foreach(array_unique($errors) as $error) echo "<li>".htmlspecialchars($error, ENT_QUOTES, "UTF-8")."</li>"; ?></ul><div class="result-actions"><a href="index.php">Back to Form</a></div></div></div>
<?php else: ?>
<div class="result-wrap"><div class="result-card"><div class="result-head"><div class="success-mark">✓</div><h1>Registration Successful!</h1><p>The student details have been received successfully.</p></div>
<div class="result-table">
<?php
$labels = ["student_name"=>"Student Name","usn"=>"USN","dob"=>"Date of Birth","gender"=>"Gender","email"=>"Email Address","mobile"=>"Mobile Number","address"=>"Address","course"=>"Course","semester"=>"Semester"];
foreach ($labels as $key=>$label) {
 echo '<div class="result-item"><small>'.htmlspecialchars($label, ENT_QUOTES, "UTF-8").'</small><strong>'.$data[$key].'</strong></div>';
}
?>
</div><div class="result-actions"><a href="index.php">Register Another Student</a></div></div></div>
<?php endif; ?>
</body></html>
