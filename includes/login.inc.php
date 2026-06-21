<?php

if($_SERVER["REQUEST_METHOD"] =="POST"){
 
  $root = $_SERVER["DOCUMENT_ROOT"];
 require $root.'/page_init.php';

 $data = json_decode(file_get_contents('php://input'), true);

 $btn = trim($data["submit_button_name"]);
 $email = trim(htmlspecialchars($data["user_email"],ENT_QUOTES,'UTF-8'));
 $psw = trim($data["user_psw"]);
 $rememberme = trim($data["rememberme"]);

 if($btn == "bhstore_admin_login"){
    
   if(empty($email)){
    
 $response = [
      "stat" => "failed",
      "err" => "em",
      "message" => "Please enter your email",
      ];
echo json_encode($response);
exit();    
       
   }
  elseif(empty($psw)){
    $response = [
      "stat" => "failed",
      "err" => "psw",
      "message" => "Please enter your your password",
      ];
echo json_encode($response);
exit();     
      
      
  }
  else{
  
  $row = collect_user_data($conn,'admins','email',$email,'s');

    if(!$row){
   
       $response = [
      "stat" => "failed",
      "err" => "em",
      "message" => "Invalid Admin Email !",
      ];
echo json_encode($response);
exit(); 
        
    }
  
  elseif($row["status"] !== "Active"){
      
        $response = [
      "stat" => "failed",
      "err" => "em",
      "message" => "Your account is not active !, please check your email for a confirmation message from us and confirm your email to activate your account or send us a feed back using this email $email",
      ];
echo json_encode($response);
exit();    
      
  } 
    
    else{
        
  $admin_id = $row["admin_id"];
  $admin_cat= $row["admin_cat"];
  $password = $row["loginpsw"];
  $act = $row['status'];       
        
   $pswcheck = password_verify($psw, $password);    
          
    if(!$pswcheck){
    
       $response = [
      "stat" => "failed",
      "err" => "psw",
      "message" => "Incorrect password !",
      ];
echo json_encode($response);
exit();     
        
    }
    else{
 
  // you may now login      
    
 //set a cookie
 if($rememberme){
  
   $exp = time()+((60*60*24)*30);
   $token_key = $row['surname'].time();
   $token_value = "#001/SALts/".time()."/001#/".$row['surname'];
 
  $token_hash = password_hash($token_value,PASSWORD_DEFAULT);
   
  setcookie('admin_cookie',$token_key.':'.':'.$token_value,$exp,'/');  
 
  //save cookie to db
 
update_user_data($conn,'admins','token_key','admin_id',$token_key,$admin_id,'si');

update_user_data($conn,'admins','token_value','admin_id',$token_hash,$admin_id,'si');
 }
 
 
 date_default_timezone_set('Africa/Lagos');
 $day = date("d/m/Y h:i A");
 update_user_data($conn,'admins','lastlogin','admin_id',$day,$admin_id,'si'); 
  
 
 $_SESSION['admin_id'] = $admin_id;        
 $_SESSION['admin_cat'] = $admin_cat;           
 
 $response = [
      "stat" => "success",
      "err" => "none",
      "message" => "Login Successful !",
      ];
echo json_encode($response);
exit();         
        
    }
     
    }
   
      
  }
     
 }
  else{
  
   $response = [
      "stat" => "failed",
      "err" => "button_name",
      "message" => "Unknown button name",
      ];
echo json_encode($response);
exit();
     
  }


}
else{
    
  $response = [
     "stat" => "failed",
     "err" => "REQUEST_METHOD",
     "message" => "Unknown Request method",
      ];
echo json_encode($response);
exit();   
    
    
}


