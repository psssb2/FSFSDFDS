<?php
require __DIR__.'/config.php';
if($_SERVER['REQUEST_METHOD']!=='POST' || empty($_POST['declaration'])) exit('Invalid submission.');
$name=trim($_POST['name']??''); $parent=trim($_POST['parent_name']??''); $mobile=trim($_POST['mobile']??''); $dob=$_POST['dob']??''; $address=trim($_POST['address']??''); $qualification=trim($_POST['qualification']??''); $experience=trim($_POST['experience']??'');
if(!$name||!$parent||!preg_match('/^[0-9]{10}$/',$mobile)||!$address||!$qualification) exit('Please enter valid required details.');
$db=new PDO('sqlite:'.DB_FILE); $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION); $db->exec("CREATE TABLE IF NOT EXISTS applications (id INTEGER PRIMARY KEY AUTOINCREMENT, application_no TEXT, name TEXT, parent_name TEXT, mobile TEXT, dob TEXT, address TEXT, qualification TEXT, experience TEXT, document TEXT, payment_status TEXT, created_at TEXT)");
$no='DB'.date('Ymd').strtoupper(substr(bin2hex(random_bytes(3)),0,6)); $doc='';
if(!empty($_FILES['document']['name']) && $_FILES['document']['error']===UPLOAD_ERR_OK){ if($_FILES['document']['size']>2*1024*1024) exit('Document is too large.'); $ext=strtolower(pathinfo($_FILES['document']['name'],PATHINFO_EXTENSION)); if(!in_array($ext,['pdf','jpg','jpeg','png'],true)) exit('Invalid document type.'); $doc='uploads/'.$no.'.'.$ext; move_uploaded_file($_FILES['document']['tmp_name'],__DIR__.'/'.$doc); }
$stmt=$db->prepare('INSERT INTO applications(application_no,name,parent_name,mobile,dob,address,qualification,experience,document,payment_status,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,datetime("now"))'); $stmt->execute([$no,$name,$parent,$mobile,$dob,$address,$qualification,$experience,$doc,'Pending']);
header('Location: payment.php?app='.urlencode($no)); exit;
