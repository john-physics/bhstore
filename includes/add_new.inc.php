<?php

$string = $_SERVER["HTTP_REFERER"];
$location = extract_query_string($string);

if(!$location){
    $location = "/home";
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
  $root = $_SERVER["DOCUMENT_ROOT"];
 require $root.'/page_init.php';
  
  $admin_id = $_SESSION["admin_id"];
  $admin_cat = $_SESSION["admin_cat"];

if(!$admin_id || !$admin_cat){
    
  $_SESSION["error_msg"] ="*Please login to continue !";  
    header("Location:$location");
    die();   
    
}
else{
    
if(in_array($admin_cat, $authorized)){

 if(isset($_POST["submit-add-category"])){
   
  $catvalue =  ucwords(strtolower(trim($_POST["cat_value"])));
  $type = trim($_POST["cat_type"]);
  
  
if(preg_match('/\d/', $catvalue) || is_numeric($catvalue)) {
    
   $_SESSION["error_msg"] ="*Please enter a valid item category";  
    header("Location:$location");
    die();   
}
elseif(strlen($catvalue) >= 200){

    $_SESSION["error_msg"] ="*Category name too long, You may consider using abbreviation";  
    header("Location:$location");
    die();  
    
}

else{
    
 if(check_exist2($conn,"variables","type","value",$type,$catvalue,"ss")){
     
  $_SESSION["error_msg"] ="*Category already exist, Please try another category";  
    header("Location:$location");
    die();   
       
 }     
else{
    
$normalize = str_replace("&", " ", $catvalue);
$normalize = str_ireplace("and", " ", $normalize);

$catkey = strtolower(trim($normalize));
$catkey = preg_replace('/[^a-z0-9\s]/i', '', $catkey);
$catkey = preg_replace('/\s+/', '_', $catkey);
    

  $insertData = [
     "conn" => $conn,
     "table" => "variables",
     "cols" => ['type','value','catkey'],
     "vals" => [$type,$catvalue,$catkey],
     "params" => "sss"
     
     ];
 
 $insert = insert_user_data($insertData);

 if($insert["status"] == "success"){
     
 $msg = "$catvalue added successfully";
$msg_report = [
    "msg_report" => $msg,
    "report" => "success",
    "new_item_category" => "true"
];

header('Location: /admin/add_new?'.http_build_query($msg_report));
   
  die(); 
 
  }   
 else{
  
   $_SESSION["error_msg"] = "failed to add $catvalue, ". $insert["message"];  
    header("Location:$location");
    die();   
      }  
    }
  }
} 
   
 elseif(isset($_POST["submit-appoint-role"])){
  if(in_array($admin_cat,$appointers)){
      
 $admin =  ucwords(trim(htmlspecialchars($_POST["admin"],ENT_QUOTES,'UTF-8')));
  $role= trim(htmlspecialchars($_POST["role"],ENT_QUOTES,'UTF-8'));
  $duplicableRoles = [
      "Sales Representative",
      "Asst. Sales Representative",
      "Support Admin",
      
      ];
 
  if(!$admin || !$role){
       
   $_SESSION["error_msg"] ="Empty data input";  
    header("Location:$location");
    die();    
      
  }
  
elseif(!check_exist($conn,"admins","admin_id",$admin,"i")){
 
  $_SESSION["error_msg"] ="Invalid Admin";  
    header("Location:$location");
    die();    
    
}
 elseif($role === $dirgen){
 
   $_SESSION["error_msg"] ="Cannot assign the selected role to a admin";  
    header("Location:$location");
    die();    
    
} 

 elseif(check_exist2($conn,"admins","admin_id","admin_cat",$admin,$dirgen,"is")){
 
   $_SESSION["error_msg"] ="Cannot assign role to the selected admin";  
    header("Location:$location");
    die();    
    
}

 elseif(check_exist($conn,"admins","admin_cat",$role,"s") && !in_array($role,$duplicableRoles)){

 $admin_det = collect_user_data($conn,"admins","admin_cat",$role,"s");

$adminName = $admin_det["title"]." ".$admin_det["surname"]." ".$admin_det["othernames"];
$Id = $admin_det["admin_id"];

 if($Id == $admin){
    
   $_SESSION["error_msg"] ="The role of $role had already been assigned to $adminName, make another appointment instead !";  
    header("Location:$location");
    die(); 
     
 } 
 
 $_SESSION["re-assign"] =true;
 $_SESSION["admin"] = $admin;
 $_SESSION["role"] = $role;
 $_SESSION["prev_holder"] = $Id;
 
   $_SESSION["success_msg"] ='The role of '.$role.' had already been assigned to '.$adminName.', do you want to re-assign it? <br>
   <a href="/add_new?re-assign-role" id="re-assign-role">Yes, Re-assign '.$role.'</a>';  
    header("Location:$location");
    die();    
    
}

 else{
      
 //all conditions satisfied 
 
 if(update_user_data($conn,"admins","admin_cat","admin_id",$role,$admin,"si")){
 
 /*
 
//notify admin  
$appt_det = collect_user_data($conn,"admins","admin_id",$admin_id,"i");
$apptName = $appt_det["title"]." ".$appt_det["surname"]." ".$appt_det["othernames"];

$admin_det = collect_user_data($conn,"admins","admin_id",$admin,"i");
$adminName = $admin_det["title"]." ".$admin_det["surname"]." ".$admin_det["othernames"];
 $email = $admin_det["email"];
  $site = ucwords(strtolower($site));
 $subject = "New Role Appointment";
$body = "

We’re pleased to inform you that you have been assigned to a new role on <strong>$site</strong> Result Platform.<br><br>

<strong>Role Assigned:</strong> $role<br>
<strong>Assigned By:</strong> $apptName<br><br>

This role gives you access to features and responsibilities associated with your position. Please log in to your dashboard to explore your new permissions.<br><br>

If you believe this role was assigned in error or you need clarification, kindly contact the administrator.<br><br>

Congratulations, and thank you for being part of our school! <br><br>

<i>Best regards,<br>
$admin_cat,<br>
$site</i>
";
 
 
  $msg =[
      "name" => $adminName,
      "email" => $email,
      "subject" => $subject,
      "body" => $body,
      "attach" => null,
      ];
  
 $insert = inser_into_queue($msg);
  
  */
  
   $_SESSION["success_msg"] ="Appointment successful ✓";  
  
    header("Location:$location");
    die();  
     
 }
 
 else{
     
   $_SESSION["error_msg"] ="Unable to appoint admin due to sql errors, Please try again.";  
    header("Location:$location");
    die();     
     
     }     
      
   }
  } 
  else{
      
   $_SESSION["error_msg"] ="Sorry you are not authorized to perform this request";  
    header("Location:$location");
    die();   
      
  }
 }
 
 elseif(isset($_POST["submit-add-admin"])){
 
 $surname =  ucwords(strtolower(trim(htmlspecialchars($_POST["surname"],ENT_QUOTES,'UTF-8'))));
 $othernames =  ucwords(strtolower(trim(htmlspecialchars($_POST["othernames"],ENT_QUOTES,'UTF-8'))));
$email =  strtolower(trim(htmlspecialchars($_POST["email"],ENT_QUOTES,'UTF-8')));
$num = trim(htmlspecialchars($_POST["num"],ENT_QUOTES,'UTF-8'));
$gender = trim(htmlspecialchars($_POST["gender"],ENT_QUOTES,'UTF-8'));
$title = trim(htmlspecialchars($_POST["title"],ENT_QUOTES,'UTF-8'));
$profile = $_FILES["profile"];
$signature = $_FILES["signature"];
$btnValue =  $_POST["submit-add-admin"];

 
  $_SESSION["sumbit-attempt"] = true;
  $_SESSION["surname"]  = $surname;
  $_SESSION["othernames"] = $othernames;
  $_SESSION["email"] = $email;
  $_SESSION["number"] = $num;
  

if(!$surname){
  
  $_SESSION["autofocus"] = "surname";
  $_SESSION["error_msg"] = "*Surname is required";
 header("Location:$location");
   die();   
     
 }
 elseif(!$othernames){
  
  $_SESSION["autofocus"] = "othernames";   
 $_SESSION["error_msg"] = "*Othername(s) is required";
 header("Location: $location");
   die();   
     
 }
 
 elseif(!$email){
  $_SESSION["autofocus"] = "email";  
  $_SESSION["error_msg"]  = "*Admin's Email is required (preferably Gmail)";
 header("Location: $location");
   die();    
    
 }
 
 elseif(!validate_user_email($email)){
     
   $_SESSION["autofocus"] = "email";  
  $_SESSION["error_msg"]  = "*Please enter a valid email address (preferably Gmail)";
  $_SESSION["email"] = "";
 header("Location: $location");
   die();    
     
 }
 
 elseif(!$num){
  $_SESSION["autofocus"] = "email";  
  $_SESSION["error_msg"]  = "*Admin's phone number is required (preferably WhatsApp number)";
 header("Location: $location");
   die();    
    
 }
 
 elseif(!validate_number($num)){
     
   $_SESSION["autofocus"] = "number";  
  $_SESSION["error_msg"]  = "*Please enter a valid phone number";
  $_SESSION["number"] = "";
 header("Location: $location");
   die();    
     
 }
 else{
 
 if($btnValue == "submit-admin-det"){
  
   if(check_exist($conn,"admins","email",$email,"s")){
 //prevent duplicate entry for emails   

   $_SESSION["autofocus"] = "email";  
  $_SESSION["error_msg"]  = "*Email already in use";
  $_SESSION["email"] = "";
 header("Location: $location");
   die();

}

elseif(check_exist($conn,"admins","number",$num,"s")){
 //prevent duplicate entry for number   

   $_SESSION["autofocus"] = "number";  
  $_SESSION["error_msg"]  = "*Phone number already in use";
  $_SESSION["number"] = "";
 header("Location: $location");
   die();

}   
     
 else{
   
 $Id = generate_id(8);
 $limit = 1000;
 while($limit && check_exist_id($Id)){
  //ensures a uniq admin id    
  $Id = generate_id(8);
  $limit--;
     
 }

if(!$limit){
 //Unable to generate uniq admin Id    
 $Id = substr(time(),2,8);  
    
}


 $cat = "Support Admin";//default admin_cat
 $loginpsw = generate_psw();

/*
 $conv = convert_to_array($othernames);
 $psw_str = strtolower($conv[0]);
 $special = ['@','#','@','$','&'];
 $char = $special[rand(0,4)];
 $loginpsw =$psw_str.$char.generate_id(4);
 */
 
 $psw_hash = password_hash($loginpsw,PASSWORD_DEFAULT);
 $status = "Active";//
 $status_reason = "Auto Verification";
 
 $insertData = [
     "conn" =>$conn,
     "table" => "admins",
     "cols" => ['admin_id','admin_cat','title','surname','othernames','email','number','gender','status','status_reason','loginpsw','datejoined'],
     "vals" => [$Id,$cat,$title,$surname,$othernames,$email,$num,$gender,$status,$status_reason,$psw_hash,$DayDateTime],
     "params" => "isssssssssss"
     
     ];
 
 $insert = insert_user_data($insertData);
  
  if($insert["status"] == "success"){
      
//upload admin profile & signature
if($profile["name"]){
    
 $profileName = $profile["name"];
 $tempDir = $profile["tmp_name"];
 $profileExt = strtolower(pathinfo($profileName,PATHINFO_EXTENSION));
   
$allowedExt = ['png','jpg','jpeg','webp'];
 
 if(in_array($profileExt,$allowedExt)){
     
 $rename = $Id.substr(time(),6,4);
  $profileRename = 'profile_'.$rename.'.'.$profileExt;
  $profilePath = $_SERVER["DOCUMENT_ROOT"].'/images/profiles/'.$profileRename;
     
  if(move_uploaded_file($tempDir,$profilePath)){
   //Profile uploaded to server successfully, update database   
  
 update_user_data($conn,"admins","profile","admin_id",$profileRename,$Id,"si");
  }
  
  else{
      
   $_SESSION["error_msg"] = "Profile not uploaded: Internal server error.";      
  }
 }
 else{
 
 $_SESSION["error_msg"] = "Profile not uploaded: upload of $profileExt file as Profile picture is not allowed";    
 }
}

//upload admin signature
if($signature["name"]){
    
 $signatureName = $signature["name"];
 $tempDir = $signature["tmp_name"];
 $signatureExt = strtolower(pathinfo($signatureName,PATHINFO_EXTENSION));
   
$allowedExt = ['png','jpg','jpeg','webp'];
 
 if(in_array($signatureExt,$allowedExt)){
 
  $rename = $Id.substr(time(),6,4);    
  $signatureRename = 'signature_'.$rename.'.'.$signatureExt;
  $signaturePath = $_SERVER["DOCUMENT_ROOT"].'/images/profiles/'.$signatureRename;
     
  if(move_uploaded_file($tempDir,$signaturePath)){
   //signature uploaded to server successfully, update database   
  
 update_user_data($conn,"admins","signature","admin_id",$signatureRename,$Id,"si");
  }
  
  else{
   
  if(isset($_SESSION["error_msg"])){
      
    $_SESSION["error_msg"].= "<br><br> signature not uploaded: Internal server error.";     
    
  } 
  else{
  
   $_SESSION["error_msg"] = "signature not uploaded: Internal server error.";       
  }    
     
  }
 }
 else{
 
   if(isset($_SESSION["error_msg"])){
      
  $_SESSION["error_msg"].= "<br><br> signature not uploaded: upload of $signatureExt file as signature is not allowed";       
    
  } 
  else{
  
  $_SESSION["error_msg"] = "signature not uploaded: upload of $signatureExt file as signature is not allowed";         
  }
 
 }
}


/*

 $subject = "Admin Portal Access Information";
$admin_name = $title." ".$surname." ".$othernames;

$body = "Dear $admin_name,<br><br>
You have been successfully added as a admin member on the school result portal by the administrator.<br><br>
Your login details are as follows:<br>
Email: $email<br>
Password: $loginpsw<br><br>
Please log in using the link below:<br>
$rurl<br>
For security reasons, we strongly recommend that you change your password immediately after your first login.
<br><br>
If you experience any issues accessing your account, kindly contact the ICT-Director for assistance.<br><br>
We are glad to have you on board and wish you a productive experience using the platform.<br><br>
<i>Best regards,<br>
$admin_cat,<br>
$site</i>";
  
 
   $msg =[
      "name" => $admin_name,
      "email" => $email,
      "subject" => $subject,
      "body" => $body,
      "attach" => null,
      ];
  
 $insert = inser_into_queue($msg);
  */
  
 $HisHer = switch_gender($gender,"possessive_adj"); 
  $_SESSION["success_msg"] ="$admin_name was added successfully ✓<br><br>
 $HisHer login details are as follows:<br>
    Email: $email<br>
    Password: $loginpsw<br><br>";  
    
    
   unset($_SESSION["sumbit-attempt"]);
   
    header("Location:$location");
    die();
 
  }
  else{
      
     $_SESSION["autofocus"] = "";  
  $_SESSION["error_msg"]  = "*failed to add admin's details, please try again";
 header("Location: $location");
   die();     
      
   }
  }
 } 
 elseif($btnValue == "edit-admin-det"){

 $Id =  trim(htmlspecialchars($_POST["hidden_id"],ENT_QUOTES,'UTF-8'));
 
if($Id){
    
 $admin_det = collect_user_data($conn,"admins","admin_id",$Id,"i");

 $old_title = $admin_det["title"];
 $old_surname = $admin_det["surname"];
 $old_othernames =$admin_det["othernames"];
 $old_email =$admin_det["email"];
 $old_num = $admin_det["number"];
 $old_gender = $admin_det["gender"];
 $old_profile = $admin_det["profile"];
 $old_signature = $admin_det["signature"];
 
 
  $_SESSION["success_msg"] ="";
  $_SESSION["success_error"] ="";
  $upd = 0; $err =0;
  if($title && $title != $old_title){
  if(update_user_data($conn,"admins","title","admin_id",$title,$Id,"si")){
  $_SESSION["success_msg"].="<br>• Admin's title updated successfully ✓";
      
   $upd++;   
  }
  else{
      
 $_SESSION["error_msg"].="<br>• Failed to update admin's title: Database error"; 
    $err++;  
   }
  }
    
 if($surname && $surname != $old_surname){
  if(update_user_data($conn,"admins","surname","admin_id",$surname,$Id,"si")){
  $_SESSION["success_msg"].="<br>• Admin's surname updated successfully ✓";
      
   $upd++;   
  }
  else{
      
 $_SESSION["error_msg"].="<br>• Failed to update admin's surname: Database error"; 
    $err++;  
   }
  }
 
 
 if($othernames && $othernames != $old_othernames){
  if(update_user_data($conn,"admins","othernames","admin_id",$othernames,$Id,"si")){
  $_SESSION["success_msg"].="<br>• Admin's othername(s) updated successfully ✓";
      
   $upd++;   
  }
  else{
      
 $_SESSION["error_msg"].="<br>• Failed to update admin's othername(s): Database error"; 
    $err++;  
   }
  }
 
 
if($email && $email != $old_email){
  if(update_user_data($conn,"admins","email","admin_id",$email,$Id,"si")){
  $_SESSION["success_msg"].="<br>• Admin's email updated successfully ✓";
      
   $upd++;   
  }
  else{
      
 $_SESSION["error_msg"].="<br>• Failed to update admin's email: Database error"; 
    $err++;  
   }
  }
  
 if($num && $num != $old_num){
  if(update_user_data($conn,"admins","number","admin_id",$num,$Id,"si")){
  $_SESSION["success_msg"].="<br>• Admin's phone number updated successfully ✓";
      
   $upd++;   
  }
  else{
      
 $_SESSION["error_msg"].="<br>• Failed to update admin's number: Database error"; 
    $err++;  
   }
  } 
    
 
if($gender && $gender != $old_gender){
  if(update_user_data($conn,"admins","gender","admin_id",$gender,$Id,"si")){
  $_SESSION["success_msg"].="<br>• Admin's gender updated successfully ✓";
      
   $upd++;   
  }
  else{
      
 $_SESSION["error_msg"].="<br>• Failed to update admin's gender: Database error"; 
    $err++;  
   }
  }
 
 
 //upload admin profile & signature
if($profile["name"]){
    
 $profileName = $profile["name"];
 $tempDir = $profile["tmp_name"];
 $profileExt = strtolower(pathinfo($profileName,PATHINFO_EXTENSION));
   
$allowedExt = ['png','jpg','jpeg','webp'];
 
 if(in_array($profileExt,$allowedExt)){
   
  $rename = $Id.substr(time(),6,4);  
  $profileRename = 'profile_'.$rename.'.'.$profileExt;
  $profilePath = $_SERVER["DOCUMENT_ROOT"].'/images/profiles/'.$profileRename;
     
  if(move_uploaded_file($tempDir,$profilePath)){
   //Profile uploaded to server successfully, update database   
  
 update_user_data($conn,"admins","profile","admin_id",$profileRename,$Id,"si");

  // remove old prf from server 
if (!empty($old_profile)) {
    $old_profile = basename($old_profile);
    $oldprfDir = $_SERVER["DOCUMENT_ROOT"] . '/images/profiles/' . $old_profile;

    if (is_file($oldprfDir)) {
        unlink($oldprfDir);
    }
}
   
      $upd++;
$_SESSION["success_msg"] .="<br>• Profile updated successfully ✓";
      
  }
  
  else{
   $err++;   
   $_SESSION["error_msg"] .= "<br>• Profile not uploaded: Internal server error.";      
  }
 }
 else{
 $err++;
 $_SESSION["error_msg"] .= "<br>• Profile not uploaded: upload of $profileExt file as Profile picture is not allowed";    
 }
}

//upload admin signature
if($signature["name"]){
    
 $signatureName = $signature["name"];
 $tempDir = $signature["tmp_name"];
 $signatureExt = strtolower(pathinfo($signatureName,PATHINFO_EXTENSION));
   
 $allowedExt = ['png','jpg','jpeg','webp'];
 
 if(in_array($signatureExt,$allowedExt)){
     
 // old signature will be replaced automatically
  $rename = $Id.substr(time(),6,4); 
  $signatureRename = 'signature_'.$rename.'.'.$signatureExt;
  $signaturePath = $_SERVER["DOCUMENT_ROOT"].'/images/profiles/'.$signatureRename;
     
  if(move_uploaded_file($tempDir,$signaturePath)){
   //signature uploaded to server successfully, update database   
  
 update_user_data($conn,"admins","signature","admin_id",$signatureRename,$Id,"si");
 
   // remove old prf from server 
$oldSignDir = $_SERVER["DOCUMENT_ROOT"].'/images/profiles/'.$old_signature;
if(file_exists($oldSignDir) && !is_dir($oldSignDir)){
 unlink($oldSignDir); 
   }
 
 
 $upd++;
 
 $_SESSION["success_msg"].="<br>• Admin's signature updated successfully ✓";
 
  }
  
  else{
   $err++;
   $_SESSION["error_msg"].= "<br>• signature not updated: Internal server error.";     
     
  }
 }
 else{
    $err++;  
  $_SESSION["error_msg"].= "<br><br> signature not updated: upload of $signatureExt file as signature is not allowed";       
  } 
 
 }



 if(!$upd){
 
 unset($_SESSION["success_msg"]);
 
if(!$err){

 $_SESSION["error_msg"] ="You have not made any changes";
 $err++;    
    
   }
 }

 if(!$err){
     
 unset($_SESSION["error_msg"]);
    
 }
 
 //end of execution 
  $_SESSION["autofocus"] = ""; 
$string.="&msg_report=update completed&report=suc";

  unset($_SESSION["sumbit-attempt"]);
 header("Location:$string");
 die();
 
    
}
else{
  // if admin_id is not set at background (hidden_id)  
   
   $_SESSION["autofocus"] = "";  
  $_SESSION["error_msg"]  = "*Sorry, something went wrong, please logout, then login and try again.";
 header("Location: $location");
   die();     
    
}
     
 }
  else{
      
  $_SESSION["autofocus"] = "";  
  $_SESSION["error_msg"]  = "*unknown request";
 header("Location: $location");
   die();     
      
    }   
   }
 }
 
elseif(isset($_POST["submit-add-item"])){
 
 $title =  ucwords(strtolower(trim($_POST["title"])));
 $itemcat =  trim($_POST["category"]);
 $itemId =  trim($_POST["item_id"]);
 $price =  trim($_POST["price"]);
$order_number =  trim($_POST["order_number"]);
$item_desc =  trim($_POST["item_desc"]);
$images = $_FILES["images"];
$media = $_FILES["media"];
$btnValue =  $_POST["submit-add-item"];
 $admin_id = $_SESSION["admin_id"];
  $admin_cat = $_SESSION["admin_cat"];
    
$_SESSION["submit-attempt"] = true;
  $_SESSION["price"] = $price;
  $_SESSION["order_number"]=$order_number;
  $_SESSION["item_desc"]=$item_desc;
  $_SESSION["title"] = $title;
  $_SESSION["category"] = $itemcat;
  $_SESSION["item"] = $itemcat;
  
if($btnValue != "edit-item-dets" &&
    (!$title || !$itemcat || !$price ||
        !$order_number)){

    $_SESSION["error_msg"] = "*All fields are required except media (Audio/Video)";
    header("Location: $location");
    die();
}
  
  elseif(str_word_count($item_desc) < 5){
      
 $_SESSION["error_msg"] = "*Please write something meaningful about the item";
 header("Location: $location");
   die();   
      
  }
  
  elseif(textContainsEmojis($item_desc)){
     
   $_SESSION["error_msg"] ="Use of Emojis or special symbol for item description is not allowed";  
    header("Location:$location");
    die();
     
 }
  elseif(textContainsEmojis($title)){
     
   $_SESSION["error_msg"] ="Use of Emojis or special symbol for item title is not allowed";  
    header("Location:$location");
    die();
     
 }
  
 elseif(!is_numeric($price)){
     
   $_SESSION["error_msg"] ="Please enter valid numerical values for item price";  
    header("Location:$location");
    die();   
     
 } 
  elseif(!$admin_id || !$admin_cat){
          
 $_SESSION["error_msg"] = "*Please login to continue";
 header("Location: $location");
   die();  
      
  }
  
  else{
      
   
 // Target folder for images
$imagesFolder = $_SERVER['DOCUMENT_ROOT'] . "/images/items/";
if (!is_dir($imagesFolder)) {
    mkdir($imagesFolder, 0755, true);
}   
      
 $allowedExtensions = ['jpg', 'jpeg', 'png', 'mp4', 'mov', 'mpeg', 'mp3', 'wav','aac'];
$allowedMimeTypes = [
    'image/jpeg', 
    'image/png', 
    'video/mp4', 
    'video/quicktime', 
    'audio/mpeg',
    'audio/x-hx-aac-adts',// Covers .mp3
    'audio/wav',  // Standard MIME for .wav
    'audio/x-wav' // Common alternative MIME for .wav
];
     
 
 if($btnValue == "submit-item-dets"){
  
  if(!alllow_other_admins($conn) && $admin_cat != $dirgen){
      
  $_SESSION["error_msg"] = "*Sorry you are not eligible to add items to the store at the moment due to admin settings and restrictions";
 header("Location: $location");
   die();  
       
  } 
   
 if(check_exist4($conn,"items","category","title","description","price",$itemcat,$title,$item_desc,$price,"ssss")){
      
  $_SESSION["error_msg"] ="Item already exist, add another item instead";  
    header("Location:$location");
    die();  
      
  } 
   
   
// Handle Images
$images = $_FILES["images"];
$imageNames = [];
$imgMaxsize = 5*1024*1024;//5MB

if (!empty($images["name"][0])) {
    $count = count($images["name"]);
  
   if ($count > 5) {
       
  $_SESSION["error_msg"] ="You can only attach 5 images";
 header("Location:$location");
 die();      
   
    }

    for ($i = 0; $i < $count; $i++) {
        if ($images["error"][$i] === UPLOAD_ERR_OK) {
   $tmpName = $images["tmp_name"][$i];
   $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($tmpName);
    $extension = strtolower(pathinfo($images["name"][$i], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions) || !in_array($mimeType, $allowedMimeTypes)) {
    $err++; 
   $errmsg1 = "upload of $mimeType not allowed";
   continue;
   
    }       
 
    // Check Size
    if ($images["size"][$i] > $imgMaxsize) {
   $drop++;
   $err++;
  $errmsg2 ="Error: $drop Images exceed 5MB limit, they were not uploaded.";  
  continue;
   
    }      
      
    $name = bin2hex(random_bytes(16)) . "." . $extension;       
    $target = $imagesFolder . $name;

     if (move_uploaded_file($tmpName, $target)) {
                $imageNames[] = $name;
            }
        }
    } 
    
}

else{
    
  $_SESSION["error_msg"] ="You must add at least 1 image for the item you wish to add to the store for item visualisation";
 header("Location:$location");
 die();

}


// Concatenate image names
if (count($imageNames) > 1) {
    $imageString = implode(":", $imageNames);
} elseif (count($imageNames) === 1) {
    $imageString = $imageNames[0];
}

// Handle Media
$media = $_FILES["media"];
$mediaContent = null;
$mediaType = null;
$mediaMaxsize = 50*1024*1024; //50MB

if (!empty($media["name"])) {
    if ($media["error"] === UPLOAD_ERR_OK && $media["size"] <= $mediaMaxsize) {
      
    // Validate MIME Type and Extension
   $mediatmpName = $media["tmp_name"];
   $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mimeType = $finfo->file($mediatmpName);
    $extension = strtolower(pathinfo($media["name"], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions) || !in_array($mimeType, $allowedMimeTypes)) {
      
    $_SESSION["error_msg"] ="Error: upload of $mimeType is not allowed";  
    header("Location:$location");
    die();
 
    }
  
  // $mediaContent = file_get_contents($tmpName);
  $medianame = bin2hex(random_bytes(16)) . "." . $extension;       
  $mediaType = explode("/", $mimeType)[0]; // "video" or "audio"
  $targetMedia = $imagesFolder.$medianame;
 move_uploaded_file($mediatmpName,$targetMedia);
   
    }
}
 
  
  $likes = rand(20,200);
  //handle items
  $insertData = [
      "conn" => $conn,
      "table"=> "items",
      "cols" => ["poster","category","title","description","price","order_number","images","likes","dateposted"],
      "vals" => [$admin_id,$itemcat,$title,$item_desc,$price,$order_number,$imageString,$likes,$DayDateTime],
      "params" => "sssssssss"
      ];  
     
  $insert = insert_user_data($insertData);  
  if($insert["status"] == "success") {
  
  //saves media     
  $insertId = $insert["data_id"];
  if($medianame && $mediaType){
   update_user_data($conn,"items","media","id",$medianame,$insertId,"si");
    
    update_user_data($conn,"items","media_type","id",$medianame,$insertId,"si");

  }
  
  
  if(isset($_SESSION["submit-attempt"])){
  unset($_SESSION["submit-attempt"]);
  }
  
  $msg = urlencode("Item added successfully");
  $location.="&msg_report=$msg&report=success";
  
   header("Location: $location");
   die();   
  }
  else{
      
    $_SESSION["error_msg"] = "*Sorry an error occured while processing your request, please try again.";
 header("Location: $location");
   die();     
      
  }
 }
  
 elseif($btnValue == "edit-item-dets") {

if($itemId){
  
//update details
 $item_det = collect_user_data($conn,"items","id",$itemId,"i");

 $old_title = $item_det["title"];
 $old_cat = $item_det["category"];
 $old_price =$item_det["price"];
 $old_desc =$item_det["description"];
 $old_order_num = $item_det["order_number"];
 $poster = $item_det["poster"];
 $old_images = $item_det["images"];
 
 
 if($admin_id != $poster && !in_array($admin_cat,$authorized)){
     
    $_SESSION["error_msg"] = "*Sorry you are not authorized to perform the requested operation.";
 header("Location: $location");
   die();   
     
 }
 
 // handle images
 
   // Target folder for images
$imagesFolder = $_SERVER['DOCUMENT_ROOT'] . "/images/items/";
if (!is_dir($imagesFolder)) {
    mkdir($imagesFolder, 0755, true);
}


// Handle Images
$images = $_FILES["images"];
$imageNames = [];
$imgMaxsize = 5*1024*1024;//5MB

if (!empty($images["name"][0])) {
    $count = count($images["name"]);
    if ($count > 5) {
       
  $_SESSION["error_msg"] ="You can only attach 5 images";
 header("Location:$location");
 die();      
   
    }

    for ($i = 0; $i < $count; $i++) {
        if ($images["error"][$i] === UPLOAD_ERR_OK) {
   $tmpName = $images["tmp_name"][$i];
   $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($tmpName);
    $extension = strtolower(pathinfo($images["name"][$i], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions) || !in_array($mimeType, $allowedMimeTypes)) {
    $err++; 
   $errmsg1 = "upload of $mimeType not allowed";
   continue;
   
    }       
 
    // Check Size
    if ($images["size"][$i] > $imgMaxsize) {
   $drop++;
   $err++;
  $errmsg2 ="Error: $drop Images exceed 5MB limit, they were not uploaded.";  
  continue;
   
    }      
      
    $name = bin2hex(random_bytes(16)) . "." . $extension;       
    $target = $imagesFolder . $name;

     if (move_uploaded_file($tmpName, $target)) {
                $imageNames[] = $name;
            }
        }
    }
}

 
 // Concatenate image names
if (count($imageNames) > 1) {
    $imageString = implode(":", $imageNames);
} elseif (count($imageNames) === 1) {
    $imageString = $imageNames[0];
}

// Handle Media
$media = $_FILES["media"];
$mediaContent = null;
$mediaType = null;
$mediaMaxsize = 25*1024*1024; //25MB
if (!empty($media["name"])) {
    if ($media["error"] === UPLOAD_ERR_OK && $media["size"] <= $mediaMaxsize) {
      
    // Validate MIME Type and Extension
   $mediatmpName = $media["tmp_name"];
   $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mimeType = $finfo->file($mediatmpName);
    $extension = strtolower(pathinfo($media["name"], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions) || !in_array($mimeType, $allowedMimeTypes)) {
      
    $_SESSION["error_msg"] ="Error: upload of $mimeType is not allowed";  
    header("Location:$location");
    die();
 
    }
  
 // $mediaContent = file_get_contents($tmpName);
  $medianame = bin2hex(random_bytes(16)) . "." . $extension;       
  $mediaType = explode("/", $mimeType)[0]; // "video" or "audio"
  $targetMedia = $imagesFolder.$medianame;
 move_uploaded_file($mediatmpName,$targetMedia);
   
    }
}
 
 

  $_SESSION["success_msg"] ="";
  $_SESSION["error_msg"] ="";
  $upd = 0; $err =0;
  
  if($medianame && $mediaType){
    if(update_user_data($conn,"items","media_type","id",$mediaType,$itemId,"si")){
  $_SESSION["success_msg"].="<br>• Item's media type updated successfully ✓";
      
   $upd++;   
  }
  else{
      
 $_SESSION["error_msg"].="<br>• Failed to update item's media type: Database error"; 
    $err++;  
   }
   
 if(update_user_data($conn,"items","media","id",$medianame,$itemId,"si")){
  $_SESSION["success_msg"].="<br>• Item's media contents updated successfully ✓";
   $upd++;   
  }
  else{
      
 $_SESSION["error_msg"].="<br>• Failed to update item's media contents: Database error"; 
    $err++;  
   }     
 
}
  
 
  if($imageString){
  if(update_user_data($conn,"items","images","id",$imageString,$itemId,"si")){
  
//wipe out old images of this item from the server  
  $imageArray = convert_to_array($old_images);
  
  foreach ($imageArray as $image){
  $imagePath = $imagesFolder.$image;
  
  if(file_exists($imagePath) && !is_dir($imagePath)){
      
      unlink($imagePath);
  }
 }
 
  $_SESSION["success_msg"].="<br>• Item's images updated successfully ✓";
      
   $upd++;   
  }
  else{
      
 $_SESSION["error_msg"].="<br>• Failed to update item's images: Database error"; 
    $err++;  
   }  
     
 }
  
  
  if($title && $title != $old_title){
  if(update_user_data($conn,"items","title","id",$title,$itemId,"si")){
  $_SESSION["success_msg"].="<br>• Item's title updated successfully ✓";
      
   $upd++;   
  }
  else{
      
 $_SESSION["error_msg"].="<br>• Failed to update item's title: Database error"; 
    $err++;  
   }
  }
    
 if($itemcat && $itemcat != $old_cat){
  if(update_user_data($conn,"items","category","id",$itemcat,$itemId,"si")){
  $_SESSION["success_msg"].="<br>• Item's category updated successfully ✓";
      
   $upd++;   
  }
  else{
      
 $_SESSION["error_msg"].="<br>• Failed to update item's category: Database error"; 
    $err++;  
   }
  }
 
 
 if($item_desc && $item_desc != $old_desc){
  if(update_user_data($conn,"items","description","id",$item_desc,$itemId,"si")){
  $_SESSION["success_msg"].="<br>• Items's description updated successfully ✓";
      
   $upd++;   
  }
  else{
      
 $_SESSION["error_msg"].="<br>• Failed to update item's description: Database error"; 
    $err++;  
   }
  }
 
 
if($price && $price != $old_price){
  if(update_user_data($conn,"items","price","id",$price,$itemId,"si")){
  $_SESSION["success_msg"].="<br>• Item's price updated successfully ✓";
      
   $upd++;   
  }
  else{
      
 $_SESSION["error_msg"].="<br>• Failed to update item's price: Database error"; 
    $err++;  
   }
  }
  
 if($order_number && $order_number != $old_order_num){
  if(update_user_data($conn,"items","order_number","id",$order_number,$itemId,"si")){
 $_SESSION["success_msg"].="<br>• Item's order number updated successfully ✓";
      
   $upd++;   
  }
  else{
      
 $_SESSION["error_msg"].="<br>• Failed to update item's order number: Database error"; 
    $err++;  
   }
  } 
    

 if(!$upd){
 
 unset($_SESSION["success_msg"]);
 
if(!$err){

 $_SESSION["error_msg"] ="You have not made any changes";
 $err++;    
    
   }
 }

 if(!$err){
     
 unset($_SESSION["error_msg"]);
    
 }
 
 //end of execution 
  $_SESSION["autofocus"] = ""; 
$string.="&msg_report=update completed&report=suc";

if(isset($_SESSION["submit-attempt"])){
 unset($_SESSION["submit-attempt"]);    
    
}
 header("Location:$string");
 die();
 
}
else{
  // if item_id is not set at background (hidden_id)  
   
   $_SESSION["autofocus"] = "";  
  $_SESSION["error_msg"]  = "*Sorry, something went wrong, please logout, then login and try again.";
 header("Location: $location");
   die();     
    
}
     
  }
    else{
  //unknown request
  
      $_SESSION["error_msg"] ="unknown button name";  
    header("Location:$location");
    die();  
   
        
    }
  }
 }

elseif(isset($_POST["submit-add-site-params"])){
    

$btnValue = trim($_POST["submit-add-site-params"]);
$param = trim($_POST["param"]);
$content =trim($_POST["content"]);
$heading =trim($_POST["heading"]);
$param_Id =trim($_POST["param_id"]??null);
 
$_SESSION["content"] = $content;
$_SESSION["heading"] = $heading;
$_SESSION["submit-attempt"] = true;

 
 if(!$param){
     
  $_SESSION["error_msg"] ="Please select a parameter";  
    header("Location:$location");
    die();   
     
 }
 
  elseif(!$heading){
     
  $_SESSION["error_msg"] ="Please enter a befitting heading for this content";  
    header("Location:$location");
    die();   
     
 }
 elseif(str_word_count($content) < 3 && !validate_number_email($content)){
     
   $_SESSION["error_msg"] ="Please write something meaningful for parameter value";  
    header("Location:$location");
    die();   
     
 }
 elseif(textContainsEmojis($content) || textContainsEmojis($heading)){
     
  $_SESSION["error_msg"] ="Use of Emojis or special symbol for parameter contents or heading is not allowed";  
    header("Location:$location");
    die();
     
 }
 else{
     
  //all set save parameter
$imagesFolder = $_SERVER['DOCUMENT_ROOT'] . "/images/parameters/";
if (!is_dir($imagesFolder)) {
    mkdir($imagesFolder, 0755, true);
}

 $allowedExtensions = ['jpg', 'jpeg', 'png', 'mp4', 'mov', 'mpeg', 'mp3', 'wav','aac'];
$allowedMimeTypes = [
    'image/jpeg', 
    'image/png', 
    'video/mp4', 
    'video/quicktime', 
    'audio/mpeg',
    'audio/x-hx-aac-adts',// Covers .mp3
    'audio/wav',  // Standard MIME for .wav
    'audio/x-wav' // Common alternative MIME for .wav
];

  
  if($btnValue == "add-new-parameter"){
  
  if(check_exist3($conn,"siteparameters","parameter","contents","heading",$param,$content,$heading,"sss")){
      
  $_SESSION["error_msg"] ="Content already exist, add another content instead";  
    header("Location:$location");
    die();  
      
  }
  
  $data = [
     
     "conn" => $conn,
     "table" => "siteparameters",
     "cols" => ['parameter','contents','heading'],
    "vals" => [$param,$content,$heading],
      "params" => "sss"
      ];
  
  $insert = insert_user_data($data);  
      
  if($insert["status"] == "success"){
   //upload media if added
   $param_Id = $insert["id"]; 
     // Target folder for images


// Handle Images
$images = $_FILES["images"];
$imageNames = [];
$imgMaxsize = 5*1024*1024;//5MB

if (!empty($images["name"][0])) {
    $count = count($images["name"]);
    if ($count > 5) {
       
  $_SESSION["error_msg"] ="You can only attach 5 images";
 header("Location:$location");
 die();      
   
    }

    for ($i = 0; $i < $count; $i++) {
        if ($images["error"][$i] === UPLOAD_ERR_OK) {
   $tmpName = $images["tmp_name"][$i];
   $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($tmpName);
    $extension = strtolower(pathinfo($images["name"][$i], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions) || !in_array($mimeType, $allowedMimeTypes)) {
    $err++; 
   $errmsg1 = "upload of $mimeType not allowed";
   continue;
   
    }       
 
    // Check Size
    if ($images["size"][$i] > $imgMaxsize) {
   $drop++;
   $err++;
  $errmsg2 ="Error: $drop Images exceed 5MB limit, they were not uploaded.";  
  continue;
   
    }      
      
    $name = bin2hex(random_bytes(16)) . "." . $extension;       
    $target = $imagesFolder . $name;

     if (move_uploaded_file($tmpName, $target)) {
                $imageNames[] = $name;
            }
        }
    }
}
 
 // Concatenate image names
if (count($imageNames) > 1) {
$implodeImageNames = implode(":", $imageNames);
 
  update_user_data($conn,"siteparameters","images","id",$implodeImageNames,$param_Id,"si");  
    
} 


//Handle media 
$mediaMaxsize = 50 * 1024 * 1024; // 50MB
$media = $_FILES["media"] ?? null;

if (!empty($media["name"]) && $media["error"] === UPLOAD_ERR_OK) {
    
    // Check Size
    if ($media["size"] > $mediaMaxsize) {
  
   $_SESSION["error_msg"] ="Error: File exceeds 50MB limit.";  
    header("Location:$location");
    die();
   
    }

    // Validate MIME Type and Extension
   $tmpName = $media["tmp_name"];
   $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($tmpName);
    $extension = strtolower(pathinfo($media["name"], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions) || !in_array($mimeType, $allowedMimeTypes)) {
      
    $_SESSION["error_msg"] ="Error: upload of $mimeType is not allowed";  
    header("Location:$location");
    die();
 
    }

    // 3. Security: Generate a secure, unique filename
    // We ignore the original name to prevent path traversal or script execution risks
    $newName = bin2hex(random_bytes(16)) . '.' . $extension;
    $destination = $imagesFolder . $newName;

    // 4. Move File
    if (move_uploaded_file($tmpName, $destination)) {
   $explode = explode($mimeType);
   $type = $explode[0];
      
    update_user_data($conn,"siteparameters","media","id",$newName,$param_Id,"si");  
   update_user_data($conn,"siteparameters","media_type","id",$type,$param_Id,"si");  
       
    $sucmsg2 ="media uploaded successfully";  
    $suc++;
   
    }
 else {
   
   $errmsg3 = "Failed to upload media";  
   $err++;

    }
}

 if($err){
     
$errors = implode(',', array_filter([$errmsg1, $errmsg2, $errmsg3]));  
  $_SESSION["error_msg"] = "Error uploading media: $errors";
 }
 else{
     
$_SESSION["success_msg"] = "Parameter content added successfully"; 
  
 if(isset($_SESSION["submit-attempt"])){
  unset($_SESSION["submit-attempt"]);
   }
 }
 
  header("Location:$location");
    die();    


 }
  else{
  
   $_SESSION["error_msg"] ="Error saving parameter, please try again";  
    header("Location:$location");
    die();    
      
    }
  }
  elseif($btnValue == "upd-parameter-content"){
  
  if($param_Id) {
  $upd =0; $err=0;
  $param_det = collect_user_data($conn,"siteparameters","id",$param_Id,"i");    
$old_content = $param_det["contents"];
$old_heading = $param_det["heading"];
 
 if($content && $content != $old_content){
 update_user_data($conn,"siteparameters","contents","id",$content,$param_Id,"si");
 $upd++;
 }
 
 if($heading && $heading != $old_heading){
 update_user_data($conn,"siteparameters","heading","id",$heading,$param_Id,"si");
 $upd++;
 }
 
 
// Handle Images
$images = $_FILES["images"];
$imageNames = [];
$imgMaxsize = 5*1024*1024;//5MB

if (!empty($images["name"][0])) {
    $count = count($images["name"]);
    if ($count > 5) {
       
  $_SESSION["error_msg"] ="You can only attach 5 images";
 header("Location:$location");
 die();      
   
    }

    for ($i = 0; $i < $count; $i++) {
        if ($images["error"][$i] === UPLOAD_ERR_OK) {
   $tmpName = $images["tmp_name"][$i];
   $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($tmpName);
    $extension = strtolower(pathinfo($images["name"][$i], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions) || !in_array($mimeType, $allowedMimeTypes)) {
    $err++; 
   $errmsg1 = "upload of $mimeType not allowed";
   continue;
   
    } 
     // Check Size
    if ($images["size"][$i] > $imgMaxsize) {
   $drop++;
   $err++;
  $errmsg2 ="Error: $drop Images exceed 5MB limit, they were not uploaded.";  
  continue;
   
    }  
    
            
    $name = bin2hex(random_bytes(16)) . "." . $extension; 
    $target = $imagesFolder . $name;

     if (move_uploaded_file($tmpName, $target)) {
                $imageNames[] = $name;
                $upd++;
            }
        }
    }
}
 
 // Concatenate image names
if (count($imageNames) > 1) {

$oldImages = convert_to_array($param_det["images"]);
if($oldImages){
 $imageNames = merge_into_array($oldImages,$imageNames,"end");
}
$implodeImageNames = implode(":", $imageNames);
 
  update_user_data($conn,"siteparameters","images","id",$implodeImageNames,$param_Id,"si");  
   $upd++; 
} 


//Handle media 
$mediaMaxsize = 50 * 1024 * 1024; // 50MB
$media = $_FILES["media"] ?? null;

if (!empty($media["name"]) && $media["error"] === UPLOAD_ERR_OK) {
    
 
    // Check Size
    if ($media["size"] > $mediaMaxsize) {
  
   $_SESSION["error_msg"] ="Error: File exceeds 50MB limit.";  
    header("Location:$location");
    die();
   
    }

    // Validate MIME Type and Extension
   $tmpName = $media["tmp_name"];
   $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($tmpName);
    $extension = strtolower(pathinfo($media["name"], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions) || !in_array($mimeType, $allowedMimeTypes)) {
      
    $_SESSION["error_msg"] ="Error: upload of $mimeType is not allowed";  
    header("Location:$location");
    die();
 
    }

    // 3. Security: Generate a secure, unique filename
    // We ignore the original name to prevent path traversal or script execution risks
    $newName = bin2hex(random_bytes(16)) . '.' . $extension;
    $destination = $imagesFolder . $newName;

    // 4. Move File
    if (move_uploaded_file($tmpName, $destination)) {

   $explode = explode("/",$mimeType);
   $type = $explode[0];
      
 $old_media = convert_to_array($param_det["media"]);
 $old_media_type = convert_to_array($param_det["media_type"]);
 
$new_media = implode(':', merge_into_array($newName,$old_media,"end",true));
$new_media_type = implode(':', merge_into_array($type,$old_media_type,"end",true));

 update_user_data($conn,"siteparameters","media","id",$new_media,$param_Id,"si");  
   update_user_data($conn,"siteparameters","media_type","id",$new_media_type,$param_Id,"si");  
       
   $sucmsg2 ="media updated successfully";
    $upd++;
   
    }
 else {
   
   $errmsg3 = "Failed to update media";  
   $err++;

    }
}


  if($err){
$errors = implode(',', array_filter([$errmsg1, $errmsg2, $errmsg3]));  
  $_SESSION["error_msg"] = "Error updating media: $errors";
     
 }
 else{
     
  if($upd){
  $_SESSION["success_msg"] = "Parameter content updated successfully"; 
  if(isset($_SESSION["submit-attempt"])){
  unset($_SESSION["submit-attempt"]);
   }
 
  }
  else{
 
  $_SESSION["error_msg"] = "No changes was was made"; 
  }
 }
 
  header("Location:$location");
    die();  
  
  
  }   
  else{
      
    $_SESSION["error_msg"] ="something went wrong while processing your request, please refresh the page and try again.";  
    header("Location:$location");
    die();     
      
   }
  }
  
  else{
  // unknown request      
    $_SESSION["error_msg"] ="unknown request";  
    header("Location:$location");
    die();      
      
  }
 }  
}


  //you can add more btns here.
else{
     $_SESSION["error_msg"] ="unknown button name";  
    header("Location:$location");
    die();    
        
    }   
    
    
}  
 else{
 
   $_SESSION["error_msg"] ="*Unauthorized request !";  
    header("Location:$location");
    die();    
     
     
  }   
    
 }
}
else{
    $_SESSION["error_msg"] ="unknown request method";  
    header("Location:$location");
    die();
}

