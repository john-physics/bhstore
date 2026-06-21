<?php

if($_SERVER["REQUEST_METHOD"] =="POST"){
 
 require  $_SERVER["DOCUMENT_ROOT"].'/page_init.php';

 $data = json_decode(file_get_contents('php://input'), true);

 $btn = trim($data["submit_button_name"]);

if(isset($_SESSION["admin_id"])){
    
 $userId= $_SESSION["admin_id"];
 $userCat = $_SESSION["admin_cat"];
 $admin_cat = $_SESSION["admin_cat"];
}
else{
    
     $response = [
     "status" => "failed",
     "error" => "user_login",
     "message" => "Please login to continue !",
      ];
echo json_encode($response);
exit();      
     
 }
 


 if(in_array($userCat,$authorized)){
 
 if($btn == "search_users"){
 
 $searchBy= trim($data["search_by"]);
 $searchValue = trim($data["search_value"]);
 
 $results = [];
  if($searchBy && $searchValue){
  
  if($searchBy == "Email"){
   
 if(check_exist($conn,"admins","email",$searchValue,"s")){
     
 $dets = collect_table_data1($conn,"admins","email",$searchValue,"s","ASC","admin_id");
  
  foreach ($dets as $det){
  
$results[] = get_user_name($det);
    
    }
  }   
    

  $response = [
     "status" => "success",
     "error" => "none",
     "message" => "Search completed",
     "results" => $results,
     
      ];
echo json_encode($response);
exit();    
      
  }
  
 elseif($searchBy == "Surname"){
     
 if(check_exist($conn,"admins","surname",$searchValue,"s")){
     
 $dets = collect_table_data1($conn,"admins","surname",$searchValue,"s","ASC","admin_id");
 
 foreach ($dets as $det){
  
$results[] = get_user_name($det);
    
  }
 }   
      
  
  $response = [
     "status" => "success",
     "error" => "none",
     "message" => "Search completed",
     "results" => $results,
     
      ];
echo json_encode($response);
exit();    
   
     
 }
 
 elseif($searchBy == "Id"){
      
  if(check_exist($conn,"admins","admin_id",$searchValue,"i")){
     
 $dets = collect_table_data1($conn,"admins","admin_id",$searchValue,"i","ASC","admin_id");
 
 foreach ($dets as $det){
  
 $results[] = get_user_name($det);
    
  }
 }   
  
  $response = [
     "status" => "success",
     "error" => "none",
     "message" => "Search completed",
     "results" => $results,
     
      ];
echo json_encode($response);
exit();    
   
     
 }
 

else{
    
 $response = [
     "status" => "failed",
     "error" => "Search By",
     "message" => "Unrecognized search key !",
      ];
echo json_encode($response);
exit();    
         
    
   }  
  }   
  else{
   
   $response = [
     "status" => "failed",
     "error" => "Empty request",
     "message" => "No Input data to search !",
      ];
echo json_encode($response);
exit();    
      
  }       

 }

elseif($btn == "del-this-user"){
   
$user = convert_to_array($data["user_id"]);
$user_id = $user[0];
$user_cat = $user[1];
 $user_type = trim($data["user_type"]);
 
 if(!$user_id || !$user_cat || !$user_type){
     
  $response = [
     "status" => "failed",
     "error" => "Empty Input",
     "message" => "user details not complete used userid: $user_id user_cat: $user_cat user type: $user_type !",
      ];
echo json_encode($response);
exit();   
       
 }

elseif(!$authorized){
 
  $response = [
     "status" => "failed",
     "error" => "Missing files",
     "message" => "Sorry some important constant files are missing and hence your request cannot be executed !",
      ];
echo json_encode($response);
exit();    
    
}
 
 elseif(in_array($user_cat,$authorized)){
     
   $response = [
     "status" => "failed",
     "error" => "Permission Denied",
     "message" => "The selected $user_type cannot be removed from this site !",
      ];
echo json_encode($response);
exit();    
     
 }
 elseif($_SESSION["admin_cat"] == $dirgen){

 $userdet = collect_user_data($conn,"admins","admin_id",$user_id,"i");

  if(delete_user_data($conn,"admins","admin_id",$user_id,"i")){
  
 $profile = $userdet["profile"]; 
 $signature = $userdet["signature"]; 
 
 $prf_dir = $_SERVER["DOCUMENT_ROOT"]."/images/profiles/$profile";
 $sign_dir = $_SERVER["DOCUMENT_ROOT"]."/images/profiles/$signature";


if(file_exists($prf_dir) && !is_dir($prf_dir)){
    
 unlink($prf_dir);  
    
}

if(file_exists($sign_dir) && !is_dir($sign_dir)){
    
 unlink($sign_dir);  
    
}


  $response = [
     "status" => "success",
     "error" => "none",
     "message" => "$user_type removed successfully ✓",
      ];
echo json_encode($response);
exit();     
      
  }   
   else{
      
   $response = [
     "status" => "failed",
     "error" => "SQL Errors",
     "message" => "Unable to remove user due to sql errors !",
      ];
echo json_encode($response);
exit();     
       
       
   }  
     
 }
 else{
     
   $response = [
     "status" => "failed",
     "error" => "Permission Denied",
     "message" => "Unauthorized user attempts !",
      ];
echo json_encode($response);
exit();     
     
     
 }
}

elseif($btn == "suspend-user"){
   
$user = convert_to_array($data["user_id"]);
$user_id = $user[0];
$user_cat = $user[1];
 $user_type = trim($data["user_type"]);

 if(!$user_id || !$user_cat || !$user_type){
     
  $response = [
     "status" => "failed",
     "error" => "Empty Input",
     "message" => "user details not complete !",
      ];
echo json_encode($response);
exit();   
       
 }

elseif(!$authorized){
 
  $response = [
     "status" => "failed",
     "error" => "Missing files",
     "message" => "Sorry some important constant files are missing and hence your request cannot be executed !",
      ];
echo json_encode($response);
exit();    
    
}
 
 elseif(in_array($user_cat,$authorized)){
     
   $response = [
     "status" => "failed",
     "error" => "Permission Denied",
     "message" => "The selected $user_type cannot be suspended from this site !",
      ];
echo json_encode($response);
exit();    
     
 }
 elseif($_SESSION["admin_cat"] == $dirgen){
  
 
 $table = "admins";
 $idcol = "admin_id";
 $userdet = collect_user_data($conn,$table,$idcol,$user_id,"i");
$iniStatus = $userdet["status"];
 
 if($iniStatus !== "Suspended"){
     
   if(update_user_data($conn,$table,"status",$idcol,"Suspended",$user_id,"si")){
  
   $response = [
     "status" => "success",
     "error" => "none",
     "message" => "$user_type Suspended successfully ✓",
      ];
echo json_encode($response);
exit();     
      
  }   

  else{
      
   $response = [
     "status" => "failed",
     "error" => "SQL Errors",
     "message" => "Unable to suspend $user_type due to sql errors !",
      ];
echo json_encode($response);
exit();     
       
       
   }
   
 }
 else{
     
  $response = [
     "status" => "failed",
     "error" => "Mis-conception",
     "message" => "The selected $user_type was already Suspended !",
      ];
echo json_encode($response);
exit();     
     
 }
     
 }
 else{
     
   $response = [
     "status" => "failed",
     "error" => "Permission Denied",
     "message" => "Unauthorized user attempts !",
      ];
echo json_encode($response);
exit();     
     
     
 }
}

elseif($btn == "un-suspend-user"){
   
$user = convert_to_array($data["user_id"]);
$user_id = $user[0];
$user_cat = $user[1];
 $user_type = trim($data["user_type"]);

 if(!$user_id || !$user_cat || !$user_type){
     
  $response = [
     "status" => "failed",
     "error" => "Empty Input",
     "message" => "user details not complete !",
      ];
echo json_encode($response);
exit();   
       
 }
 
 elseif($_SESSION["admin_cat"] == $dirgen){
  
 $table = "admins";
 $idcol = "admin_id";
 $userdet = collect_user_data($conn,$table,$idcol,$user_id,"i");
$iniStatus = $userdet["status"];
 
 if($iniStatus == "Suspended"){
  
   if(update_user_data($conn,$table,"status",$idcol,"Active",$user_id,"si")){
  
   $response = [
     "status" => "success",
     "error" => "none",
     "message" => "Suspension removed successfully ✓",
      ];
echo json_encode($response);
exit();     
      
  }   
   else{
      
   $response = [
     "status" => "failed",
     "error" => "SQL Errors",
     "message" => "Unable to unsuspend the selected $user_type due to sql errors !",
      ];
echo json_encode($response);
exit();     
       
      
   }     
    
 }

else{
    
  $response = [
     "status" => "failed",
     "error" => "Mis-conception",
     "message" => "The selected $user_type was not under Suspension !",
      ];
echo json_encode($response);
exit();     
       
    
  }
 }
 else{
     
   $response = [
     "status" => "failed",
     "error" => "Permission Denied",
     "message" => "Unauthorized user attempts !",
      ];
echo json_encode($response);
exit();     
     
     
 }
}

elseif($btn =="remove-item-cat"){
  
  $cat_id = trim($data["cat_id"]);
  $type = "item_categories";
 
  if(check_exist2($conn,"variables","id","type",$cat_id,$type,"is")){
   
 if(variable_contain_items($conn,$cat_id)){
   
    $response = [
    "status"  => "failed",
    "error"   => "Removal blocked",
    "message" => "The selected item category cannot be removed because items have been uploaded for it. If you must removed it, then delete all its items from the store and you can thus remove it"
];

echo json_encode($response);
exit();
      
  }
  
  if(!$admin_cat){
      
  $response = [
     "status" => "failed",
     "error" => "Authorization",
     "message" => "Please login to continue",
      ];
echo json_encode($response);
exit();      
      
  }
   
  if($dirgen && $admin_cat !== $dirgen){
      
//$dirgen can delete items
   $response = [
     "status" => "failed",
     "error" => "Authorization",
     "message" => "You are not authorized to remove items from this store",
      ];
echo json_encode($response);
exit();  
      
  }
      
  if(delete_user_data2($conn,"variables","id","type",$cat_id,$type,"is")){
       
   $response = [
     "status" => "success",
     "error" => "None",
     "message" => "Category removed successfully",
      ];
echo json_encode($response);
exit();   
   
   }   
   else{
       
   $response = [
     "status" => "failed",
     "error" => "SQL Error",
     "message" => "Unable to remove item category due to sql errors",
      ];
echo json_encode($response);
exit();       
       
   }   
  }
  else{
      $response = [
     "status" => "failed",
     "error" => "Invalid Data",
     "message" => "Invalid item category",
      ];
echo json_encode($response);
exit();       
     
  }
}

elseif($btn =="remove-store-item"){
  
  $item_id = trim($data["item_id"]);
  $type = "item_categories";
 
  if(check_exist($conn,"items","id",$item_id,"i")){
  
  if(!$admin_cat){
      
  $response = [
     "status" => "failed",
     "error" => "Authorization",
     "message" => "Please login to continue",
      ];
echo json_encode($response);
exit();      
      
  }
  
  if($dirgen && $admin_cat !== $dirgen){
     //items protection Gate 1 
//only $dirgen can delete items
   $response = [
     "status" => "failed",
     "error" => "Authorization",
     "message" => "You are not authorized to remove items from this store",
      ];
echo json_encode($response);
exit();  
      
  }
  
 if(!allow_contents_deletion($conn)){
 // items protection Gate 2    
     
     $response = [
     "status" => "failed",
     "error" => "Removal Blocked",
     "message" => "Items removal from the store is not allowed at the moment.",
      ];
echo json_encode($response);
exit();    
     
 } 
  
 $det = collect_user_data($conn,"items","id",$item_id,"i");
$images= convert_to_array($det["images"]);
$media = convert_to_array($det["media"]);
 
  if(delete_user_data($conn,"items","id",$item_id,"i")){
  
 $imageArray = merge_into_array($media,$images,"end",true);
 
 $imgFolder = $_SERVER["DOCUMENT_ROOT"]."/images/items/";
 foreach($imageArray as $image){
     
  $imgPath = $imgFolder.$image;
  
  if(is_file($imgPath)){
      
  unlink($imgPath); 
      
  }
     
 }
  
 
   $response = [
     "status" => "success",
     "error" => "None",
     "message" => "Item removed successfully",
      ];
echo json_encode($response);
exit();   
   
   }   
   else{
       
   $response = [
     "status" => "failed",
     "error" => "SQL Error",
     "message" => "Unable to remove item due to sql errors",
      ];
echo json_encode($response);
exit();       
       
   }   
  }
  else{
      $response = [
     "status" => "failed",
     "error" => "Invalid Data",
     "message" => "Invalid store item",
      ];
echo json_encode($response);
exit();       
     
  }
}




elseif($btn == "wa_order_number"){
    
  $number = trim($data["wa_number"]); 
   
    if(!$number){
     
   $response = [
     "status" => "failed",
     "error" => "Empty Data Input",
     "message" => "Please enter default WhatsApp number for orders",
      ];
echo json_encode($response);
exit();   
     
 }
 elseif(!in_array($userCat,$appointers)){
     
   $response = [
     "status" => "failed",
     "error" => "Authorization",
     "message" => "Sorry, you are not authorized to perform this action",
      ];
echo json_encode($response);
exit();      
     
 }
 
  elseif(!validate_number($number)){
     
   $response = [
     "status" => "failed",
     "error" => "Input Validation",
     "message" => "Please enter a valid number !",
      ];
echo json_encode($response);
exit();      
     
 }
 else{
     
$number = trim(str_replace("+","",$number));
  
  $type = "default_wa_number";   
  if(check_exist($conn,"variables","type",$type,"s")) {
      
  update_user_data($conn,"variables","value","type",$number,$type,"ss");
  
      $response = [
     "status" => "success",
     "error" => "none",
     "message" => "Default WhatsApp number updated successfully",
     "number" => $number
      ];
echo json_encode($response);
exit(); 
      
  }
  else{
    $catkey = "Default WhatsApp";
 $newRecords = [
     "conn" => $conn,
     "table" => "variables",
     "cols" => ['type','value','catkey'],
     "vals" =>[$type,$number,$catkey],
     "params" => "sss",
     ];    
      
  $insert = insert_user_data($newRecords);
  
  if($insert["status"] == "success"){
      
     $response = [
     "status" => "success",
     "error" => "none",
     "message" => "Default WhatsApp number saved successfully",
     "number" => $number
      ];
echo json_encode($response);
exit();   
      
  }
 else{
     
     $response = [
     "status" => "failed",
     "error" => "SQL Error",
     "message" => "Unable to save $catkey, Please try again",
      ];
echo json_encode($response);
exit();   
     
    }  
      
  }
 }   
}
elseif($btn =="general_settings"){

 $setting = trim($data["setting"]);
 $value = trim($data["value"]);
  
 if(!in_array($userCat,$appointers)){
     
   $response = [
     "status" => "failed",
     "error" => "Authorization",
     "message" => "Sorry, you are not authorized to perform this action",
      ];
echo json_encode($response);
exit();      
     
 }
 else{
     
    $switchmap = [
      "site_lock" => "contents_deletion",
      "result_lock" => "other_admin_posts",
       "delete_result" => "one_wa4_orders",
       
           ]; 
    
 
 $switched = $switchmap[$setting];

 if($value == 1){
  $value = "On";   
 }
 else{
     $value = "Off";
 }

 
 if(check_exist($conn,"variables","type",$switched,"s")){
     
  update_user_data($conn,"variables","value","type",$value,$switched,"ss");
  
      $response = [
     "status" => "success",
     "error" => "none",
     "message" => "settings updated successfully",
      ];
echo json_encode($response);
exit();    
     
 }

 else{

  $newRecords = [
     "conn" => $conn,
     "table" => "variables",
     "cols" =>['type','value','catkey'],
     "vals" =>[$switched,$value,"General Settings"],
     "params" => "sss",
     ];    
      
  $insert = insert_user_data($newRecords);
  
  if($insert["status"] == "success"){
      
     $response = [
     "status" => "success",
     "error" => "none",
     "message" => "Settings saved successfully",
      ];
echo json_encode($response);
exit();    
      
  }
 else{
     
     $response = [
     "status" => "failed",
     "error" => "SQL Error",
     "message" => "Unable to save settings, Please try again",
      ];
echo json_encode($response);
exit();   
     
    }      
   }
 }
}


elseif($btn =="remove-site-param"){
  
  $param = trim($data["param_name"]);
  $param_id = trim($data["param_id"]);

  if(check_exist2($conn,"siteparameters","id","parameter",$param_id,$param,"is")){
 
  if(!$admin_cat){
      
  $response = [
     "status" => "failed",
     "error" => "Authorization",
     "message" => "Please login to continue",
      ];
echo json_encode($response);
exit();      
      
  }

  if($dirgen && $admin_cat !== $dirgen){
     //parameter protection Gate 1 
//only $dirgen can delete parameter
   $response = [
     "status" => "failed",
     "error" => "Authorization",
     "message" => "You are not authorized to remove items from this store",
      ];
echo json_encode($response);
exit();  
      
  }
  
   
 if(!allow_contents_deletion($conn)){
  
    //parameter protection Gate 2
 
    $response = [
    "status"  => "failed",
    "error"   => "Removal Blocked",
    "message" => "Contents deletion is not allowed at the moment!"
];

echo json_encode($response);
exit();
      
  }
      
  $param_det = collect_user_data2($conn,"siteparameters","id","parameter",$param_id,$param,"is");     
      
  if(delete_user_data2($conn,"siteparameters","id","parameter",$param_id,$param,"is")){
 
  //clean up server 
$images = convert_to_array($param_det["images"]);
$media = convert_to_array($param_det["media"]);

$mergefiles = merge_into_array($media,$images,"end",true);

$filepath = $_SERVER["DOCUMENT_ROOT"].'/images/parameters/';

foreach ($mergefiles as $file){
$targetfile = $filepath.$file;
if(is_file($targetfile)){
    
   unlink($targetfile);
  }
}

   $response = [
     "status" => "success",
     "error" => "None",
     "message" => "One $param content removed successfully",
      ];
echo json_encode($response);
exit();   
   
   }   
   else{
       
   $response = [
     "status" => "failed",
     "error" => "SQL Error",
     "message" => "Unable to remove content due to sql errors",
      ];
echo json_encode($response);
exit();       
       
   }   
  }
  else{
      $response = [
     "status" => "failed",
     "error" => "Invalid Data",
     "message" => "Invalid site parameter",
      ];
echo json_encode($response);
exit();       
     
  }
}

elseif($btn == "remove-param-media"){
 
 $media = trim($data["param_media"]);
 $mediatype = trim($data["media_type"]);
 $media_Id = trim($data["media_id"]);


if(!$media || !$mediatype){
    
   $response = [
     "status" => "failed",
     "error" => "Empty Input",
     "message" => "Sorry, something went wrong while proceesing your request. Please refresh the page and try again.",
      ];
echo json_encode($response);
exit(); 

}

  if(!$admin_cat){
      
  $response = [
     "status" => "failed",
     "error" => "Authorization",
     "message" => "Please login to continue",
      ];
echo json_encode($response);
exit();      
      
  }
  

  if($dirgen && $admin_cat !== $dirgen){
     //items protection Gate 1 
//only $dirgen can delete items
   $response = [
     "status" => "failed",
     "error" => "Authorization",
     "message" => "You are not authorized to remove items from this store",
      ];
echo json_encode($response);
exit();  
      
  }
  
 if(!allow_contents_deletion($conn)){
 // items protection Gate 2    
     
     $response = [
     "status" => "failed",
     "error" => "Removal Blocked",
     "message" => "Items removal from the store is not allowed at the moment.",
      ];
echo json_encode($response);
exit();    
     
 } 
 

//good to go. proceed to removal
 
 $filepath = $_SERVER["DOCUMENT_ROOT"].'/images/parameters/';
$targetfile = $filepath.$media;

if(is_file($targetfile)){

$media_det = collect_user_data($conn,"siteparameters","id",$media_Id,"i");

if($mediatype == "image"){
    
$images = convert_to_array($media_det["images"]);

$newImages = implode(":",remove_from_array($media,$images));

update_user_data($conn,"siteparameters","images","id",$newImages,$media_Id,"si");
    
}
else{
//audio or video

$videoaudio = convert_to_array($media_det["media"]);
$videoaudiotype = convert_to_array($media_det["media_type"]);
  
  $newVideoAudio = implode(":",remove_from_array($media,$videoaudio)); 
  $newVideoAudioType = implode(":",remove_from_array($mediatype,$videoaudiotype)); 
    
  update_user_data($conn,"siteparameters","media","id",$newVideoAudio,$media_Id,"si");
 update_user_data($conn,"siteparameters","media_type","id",$newVideoAudioType,$media_Id,"si"); 
  
}

// remove the media from the server
 unlink($targetfile); 
  
 $response = [
     "status" => "success",
     "error" => "None",
     "message" => "Media removed successfully",
      ];
echo json_encode($response);
exit(); 
  
  
}
else{
    
  $response = [
     "status" => "failed",
     "error" => "Invalid file",
     "message" => "The submitted file name does not exist on this server.",
      ];
echo json_encode($response);
exit();  
    
    
  }   
}


elseif($btn == "remove-item-media"){
 
 $media = trim($data["item_media"]);
 $mediatype = trim($data["media_type"]);
 $media_Id = trim($data["media_id"]);


if(!$media || !$mediatype){
    
   $response = [
     "status" => "failed",
     "error" => "Empty Input",
     "message" => "Sorry, something went wrong while proceesing your request. Please refresh the page and try again.",
      ];
echo json_encode($response);
exit(); 

}

  if(!$admin_cat){
      
  $response = [
     "status" => "failed",
     "error" => "Authorization",
     "message" => "Please login to continue",
      ];
echo json_encode($response);
exit();      
      
  }
  

  if($dirgen && $admin_cat !== $dirgen){
     //items protection Gate 1 
//only $dirgen can delete items
   $response = [
     "status" => "failed",
     "error" => "Authorization",
     "message" => "You are not authorized to remove items from this store",
      ];
echo json_encode($response);
exit();  
      
  }
  
 if(!allow_contents_deletion($conn)){
 // items protection Gate 2    
     
     $response = [
     "status" => "failed",
     "error" => "Removal Blocked",
     "message" => "Items removal from the store is not allowed at the moment.",
      ];
echo json_encode($response);
exit();    
     
 } 
 

//good to go. proceed to removal
 
 $filepath = $_SERVER["DOCUMENT_ROOT"].'/images/items/';
$targetfile = $filepath.$media;

if(is_file($targetfile)){

$media_det = collect_user_data($conn,"items","id",$media_Id,"i");

if($mediatype == "image"){
    
$images = convert_to_array($media_det["images"]);

$newImages = implode(":",remove_from_array($media,$images));

update_user_data($conn,"items","images","id",$newImages,$media_Id,"si");
    
}
else{
//audio or video

$videoaudio = convert_to_array($media_det["media"]);
$videoaudiotype = convert_to_array($media_det["media_type"]);
  
  $newVideoAudio = implode(":",remove_from_array($media,$videoaudio)); 
  $newVideoAudioType = implode(":",remove_from_array($mediatype,$videoaudiotype)); 
    
  update_user_data($conn,"items","media","id",$newVideoAudio,$media_Id,"si");
 update_user_data($conn,"items","media_type","id",$newVideoAudioType,$media_Id,"si"); 
  
}

// remove the media from the server
 unlink($targetfile); 
  
 $response = [
     "status" => "success",
     "error" => "None",
     "message" => "Media removed successfully",
      ];
echo json_encode($response);
exit(); 
  
  
}
else{
    
  $response = [
     "status" => "failed",
     "error" => "Invalid file",
     "message" => "The submitted file name does not exist on this server.",
      ];
echo json_encode($response);
exit();  
    
    
  }   
}



//more btns can goes here
 
else{
 
    $response = [
     "status" => "failed",
     "error" => "Button Error",
     "message" => "Unrecognized button name!",
      ];
echo json_encode($response);
exit();   
    
  } 
 }
 
 else{
     
  $response = [
     "status" => "failed",
     "error" => "Authorization",
     "message" => "Unauthorized user attempts !",
      ];
echo json_encode($response);
exit();     
     
 }
}
else{
    
  $response = [
     "status" => "failed",
     "error" => "REQUEST_METHOD",
     "message" => "Unauthorized request method !",
      ];
echo json_encode($response);
exit();      
     
 
    
}