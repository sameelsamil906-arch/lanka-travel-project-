<?php
require_once __DIR__.'/config/config.php';require_once __DIR__.'/config/database.php';
$error='';$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!validateCsrfToken($_POST[CSRF_TOKEN_NAME]??null))$error='Security token expired. Refresh and try again.';
 elseif(($_POST['action']??'')==='request'){
  $email=strtolower(trim($_POST['email']??''));
  if(filter_var($email,FILTER_VALIDATE_EMAIL)){
   $q=db()->prepare("SELECT id FROM users WHERE email=? AND status='active' LIMIT 1");$q->execute([$email]);$u=$q->fetch();
   if($u){$otp=(string)random_int(100000,999999);$hash=password_hash($otp,PASSWORD_DEFAULT);$q=db()->prepare("UPDATE users SET otp_code=?,otp_expires_at=DATE_ADD(NOW(),INTERVAL 10 MINUTE) WHERE id=?");$q->execute([$hash,$u['id']]);$subject='LankaTravel password reset code';$body="Your LankaTravel password reset code is {$otp}. It expires in 10 minutes. If you did not request this, ignore this email.";$headers="From: ".(getenv('MAIL_FROM')?:'no-reply@localhost')."\r\n";if(!@mail($email,$subject,$body,$headers))error_log('Password reset email could not be sent; configure PHP mail/SMTP.');}
  }
  $message='If the account exists, a reset code has been sent to its email address. Check your mail configuration if testing locally.';
 }elseif(($_POST['action']??'')==='reset'){
  $email=strtolower(trim($_POST['email']??''));$otp=trim($_POST['otp']??'');$password=$_POST['password']??'';$confirm=$_POST['password_confirm']??'';
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)||!preg_match('/^\d{6}$/',$otp))$error='Enter a valid email and 6-digit code.';
  elseif(!isStrongPassword($password))$error='Password must be at least 8 characters with uppercase, lowercase and number.';
  elseif($password!==$confirm)$error='Passwords do not match.';
  else{$q=db()->prepare("SELECT id,otp_code FROM users WHERE email=? AND otp_expires_at>NOW() AND otp_code IS NOT NULL LIMIT 1");$q->execute([$email]);$u=$q->fetch();if(!$u||!password_verify($otp,$u['otp_code']))$error='Invalid or expired reset code.';else{$q=db()->prepare("UPDATE users SET password=?,otp_code=NULL,otp_expires_at=NULL,remember_token=NULL WHERE id=?");$q->execute([password_hash($password,PASSWORD_DEFAULT),$u['id']]);$message='Password reset successful. You can now log in.';}}
 }
}
$pageTitle='Reset Password';include INCLUDES_PATH.'/header.php';?>
<section class="container py-5"><div class="card border-0 shadow-soft mx-auto" style="max-width:620px"><div class="card-body p-4 p-md-5"><h2 class="fw-bold">Reset your password</h2><p class="text-muted">Request a one-time code, then set a new password.</p><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?><?php if($message):?><div class="alert alert-info"><?=e($message)?></div><?php endif;?><form method="post" class="mb-4"><?=csrfField()?><input type="hidden" name="action" value="request"><label class="form-label">Account email</label><input type="email" name="email" class="form-control mb-3" required><button class="btn btn-outline-primary">Send reset code</button></form><hr><form method="post"><?=csrfField()?><input type="hidden" name="action" value="reset"><label class="form-label">Email</label><input type="email" name="email" class="form-control mb-2" required><label class="form-label">6-digit code</label><input name="otp" class="form-control mb-2" inputmode="numeric" pattern="[0-9]{6}" required><label class="form-label">New password</label><div class="input-group mb-2"><input type="password" name="password" class="form-control" minlength="8" required><button class="btn btn-outline-secondary" type="button" data-password-toggle aria-label="Show password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button></div><label class="form-label">Confirm password</label><div class="input-group mb-3"><input type="password" name="password_confirm" class="form-control" minlength="8" required><button class="btn btn-outline-secondary" type="button" data-password-toggle aria-label="Show password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button></div><button class="btn btn-primary w-100">Reset password</button></form></div></div></section><?php include INCLUDES_PATH.'/footer.php';?>
