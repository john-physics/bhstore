 <?php
ini_set('display_errors', 0);
  require 'page_init.php';
if(!check_admin_login($conn)){

header("Location:/home");
exit();
}


head('Manage Items',"$site | Add New ","add-new"); //add header 


// <!-- Message send report -->
 if(isset($_GET["msg_report"])){
 
   $msg = $_GET["msg_report"];
   $report = $_GET["report"];
   
   report_notice($report,$msg); 
   
  echo '<script src="/scripts/report_notice.js"></script>';
     
 }
  
 require './error_suc_msg.php'; // detect and display error Messages if any
require './custom_alert.php'; 


echo '<style>

 .ignore {
 display:block;
 position:relative;
 top:10px;
 margin-bottom:20px;
 }

.ignore input{
  position:absolute;
  right:45%;
    
}

.ignore input:focus{
    
  border:none;
  box-shadow:none;
}

.ignore label{
  position:relative;
  left:10%;
  bottom:6px;  
}
  .ass_pattern{
    display:block;
    position:relative;
    top:20px;
    background:#ddd;
    border-radius:10px;
    padding:5px;
    max-width:750px;
    margin:auto;
    margin-bottom:15px;
   }
   .ass_pattern h3{
    font-size:18px;   
     text-align:center;
     margin:10px auto;
     color: rgb(100,100,200);
     font-style:italic;
   }
   .ass_pattern p{
     font-size:12px;  
       
       
   }
 #spinner, #spinner2 {
        display: none;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #3498db;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        animation: spin 0.5s linear infinite;
        margin: 10px auto;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
 
  #prep1, #prep2{
     display:none;
     text-align:center;
     color:rgb(50,200,50);
     font-size:10px;
     position:relative;
     top:1px;
     font-weight:bold;
 }

.form-container{
width:100%;
margin:20px auto;

}

.form-container select{
width:100%;

}
.form-container input{
width:100%;

}

.form-container textarea{
width:100%;

}
.form-container button{
width:100%;
cursor:pointer;
background:linear-gradient(135deg,#134e5e,#71b280);


}

.preview{
position:relative;
top:0;
    display:flex;
    justify-content:center;
    align-items:center;
    width:100%;
    padding:10px;
    gap:5px;
    border-radius:20px;
    margin-bottom:10px;
    box-shadow: 1px 1px 2px rgba(10,0,0,0.2);
    overflow-x:auto;
}

.preview img{  
 width:75%;
 height:200px;
 border-radius:10px;
 margin = "auto";
}

.fileInput h4{
position:relative;
top:5px;
 font-size:14px;
 font-style:italic;
 font-weight:bold;
 color:rgb(100,200,50);
 text-decoration:underline;
 text-align:center;
}

#profile,#signature{
    display:none;
}

#profilePreview,#signaturePreview{
    display:none;
}
.fileInputLabels{
  display:flex;
  flex-direction:row;
  align-items:center;
  justify-content:center;
  width:100%;  
  gap:20px;
}
.fileInputLabels label{
  background:rgb(200,150,150);
  display:inline-block;
  width:150px;
  padding:10px;
  font-size:12px;
  color:#fff;
  border-radius:5px;
  cursor:pointer;
  text-align:center;
}

.filesClass{
position:relative;
top:30px;
margin-bottom:40px; 
 display: block; 

}

#stdprofile{
display:none;
}

#re-assign-role{
    
 display:block;
 background:rgba(100,200,100,0.6);
 color:#fff;
 text-align:center;
 padding:5px;
 border-radius:5px;
 text-decoration:none;
 width:80%;
 margin: 10px auto 0 auto;
}

@media screen and (min-width:800px){
.preview img{  
 width:60%;
 height:400px;
 
}
.form-container{
width:80%;

}

.ignore input{
  position:absolute;
  right:49%;
    
}

.ignore label{
  position:relative;
  left:5%;
  bottom:6px;  
}

}
</style>';

$surname = "";$othernames = "";
 $email = ""; $currentClass ="";
 $num ="";$pname = "";$pemail ="";
 $pnum ="";$autofocus = "";$lga = "";
 $state = "";$address="";
 $sel1 =""; $sel2 =""; $year=""; 

 if(isset($_SESSION["sumbit-attempt"])){
   
  $surname = $_SESSION["surname"];  
  $othernames = $_SESSION["othernames"];  
  $email = $_SESSION["email"];  
  $num = $_SESSION["number"];  
  $autofocus = $_SESSION["autofocus"];
  $pname = $_SESSION["parent_name"];
  $pemail = $_SESSION["parent_email"];
  $pnum = $_SESSION["parent_number"];
  $address = $_SESSION["resident"];
  $state =$_SESSION["std_state"];
  $lga = $_SESSION["std_lga"];
  $currentClass = $_SESSION["current_class"];
 }
 

if($autofocus == "surname"){
    
  $atf1 = "autofocus";
  $atf2 = ""; $atf3 = "";$atf4 = ""; 
  $atf5 = ""; $atf6 = "";$atf7 = "";
   
}
elseif($autofocus == "othernames"){
  $atf1 = "";
  $atf2 = "autofocus";$atf3 = "";  
  $atf4 = "";  $atf5 = "";$atf6 = "";
   $atf7 = "";
    
}


 elseif($autofocus == "email"){
  $atf1 = "";$atf2 = "";
  $atf3 = "autofocus"; $atf4 = "";
  $atf5 = ""; $atf6 = ""; $atf7 = "";
    
} 
 elseif($autofocus == "number"){
  $atf1 = ""; $atf2 = "";
  $atf3 = ""; $atf4 = "autofocus";
  $atf5 = ""; $atf6 = "";$atf7 = "";
   
} 
elseif($autofocus == "pname"){
  $atf1 = ""; $atf2 = ""; $atf3 = "";  
  $atf4 = ""; $atf5 = "autofocus";
   $atf6 = ""; $atf7 = "";
    
} 

elseif($autofocus == "pemail"){
  $atf1 = ""; $atf2 = ""; $atf3 = "";  
  $atf4 = ""; $atf5 = "";
  $atf6 = "autofocus"; $atf7 = "";
    
} 

elseif($autofocus == "pnum"){
  $atf1 = ""; $atf2 = ""; $atf3 = "";  
  $atf4 = ""; $atf5 = ""; $atf6 = "";
   $atf7 = "autofocus";
    
}

 
  $admin_id = $_SESSION["admin_id"];
  $admin_cat = $_SESSION["admin_cat"];
 
if(in_array($admin_cat,$authorized)){

if(isset($_GET["re-assign-role"]) && isset($_SESSION["re-assign"])){
  
  $admin= $_SESSION["admin"];
  $role =  $_SESSION["role"];
$prev_holder = $_SESSION["prev_holder"];
$default_role = "Teacher";
   
 if(in_array($admin_cat, $appointers)){
     
  if(update_user_data($conn,"admins","admin_cat","admin_id",$role,$admin,"si")){
  //remove the position from the previous holder. 
  update_user_data($conn,"admins","admin_cat","admin_id",$default_role,$prev_holder,"si");

//notify admin  
$appt_det = collect_user_data($conn,"admins","admin_id",$admin_id,"i");
$apptName = $appt_det["title"]." ".$appt_det["surname"]." ".$appt_det["othernames"];


$admin_det = collect_user_data($conn,"admins","admin_id",$admin,"i");
$adminName = $admin_det["title"]." ".$admin_det["surname"]." ".$admin_det["othernames"];
 $email = $admin_det["email"];

/*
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
  unset($_SESSION["re-assign"]);
   
  if($role == "Principal" && $_SESSION["admin_cat"] == "Principal"){
// handing over of Principal, logout initial Principal
 unset($_SESSION["admin_cat"]);
if(isset($_SESSION["admin_id"])){
    
    unset($_SESSION["admin_id"]);
  }

 }
   
    echo '<script> 
    
window.location = "/admin/dashboard";
    
    </script>';
    exit();   
     
 }
 
 else{
   unset($_SESSION["re-assign"]);
   $_SESSION["error_msg"] ="Unable to appoint admin due to sql errors, Please try again.";  

    echo '<script> 
    window.location = "/admin/add_new?new_appoint_ment";

    </script>';
    exit();   
     
     }    
     
     
 } 
  else{
    unset($_SESSION["re-assign"]);   
    echo '<script> 
    
    window.location = "/admin/dashboard?msg_report=Access denied !&report=failed";
    
    </script>';
    exit();     
      
  } 
}


if(isset($_GET["add_new_admin"])){

$h2 = "Add New Admin";
$btnValue = "submit-admin-det";
$btnName = "Add Admin";
$admin = "";
$plswait = "Adding new admin, Please wait ...";

if(isset($_GET["action"]) && $_GET["action"] == "edit-record"){
 $action = $_GET["action"];  
 $admin = $_GET["admin"]; //admin Id
 $user_type = $_GET["user_type"];
 $h2 = "Edit Admin's Details";
 $btnValue = "edit-admin-det";
 $btnName = "Update Details";
 $plswait = "Updating admin's details, Please wait ...";

 $admin_det = collect_user_data($conn,"admins","admin_id",$admin,"i");
 
 $surname = $admin_det["surname"];
 $othernames = $admin_det["othernames"];
 $email = $admin_det["email"];
 $num = $admin_det["number"];
 $gender = $admin_det["gender"];
 $title = $admin_det["title"];
 
}

 echo '<section id="about" class="section">
  <h2>'.$h2.'</h2>
  <div class="form-container">
  
  <form action="/includes/add_new.inc" method="post"  enctype="multipart/form-data" class="reg-form" id="reg-form">
   
  <label for="surname">Admin\'s Surname</label>
 
 <input type="hidden" name="hidden_id" value="'.$admin.'">
 <input type="text" id="surname" name="surname" placeholder="Enter surname here" value="'.$surname.'" '.$atf1.' >
  
  <label for="othernames"> Admin\'s Othername(s)</label>
  <input type="text" id="othernames" name="othernames" placeholder="Enter Othername(s) here" value="'.$othernames.'" '.$atf2.' >
      
  <label for="email"> Admin\'s Email</label>
  <input type="text" id="email" name="email" placeholder="Enter active Email Address" value="'.$email.'" '.$atf3.'>
      
 <label for="num"> Admin\'s Phone Number</label>
  <input type="tel" id="num" name="num" placeholder="Enter WhatsApp number only" value="'.$num.'" '.$atf4.'>
      
 <label for="gender"> Admin\'s Gender</label>
 <select id="gender" name="gender">';
 
  if($gender){
   echo'<option value="">'.$gender.'</option>';
 }
 echo '<option>Male</option>  
    <option>Female</option> 
     
 </select>       
  
 <label for="title"> Admin\'s Title</label>
 <select id="title" name="title">';
 if($title){
   echo '<option value="">'.$title.'</option>';
 }
 $admin_titles = admin_titles();
 
 foreach ($admin_titles as $admin_title){
     
 echo '<option>'.$admin_title.'</option>'; 
 }
    
 echo '</select>       

 <div class="filesClass" id="filesClass">
 <div class="fileInputLabels">
 <label for="profile" id="prflabel">Admin\'s Profile</label>
 <label for="signature" id="signlabel">Admin\'s Signature</label>
 </div>

 <div class="fileInput" id="fileInput">
 <!-- Profile -->
<input type="file" id="profile" name="profile" accept="image/*">
<div class="preview" id="profilePreview">
</div>

<!-- Signature -->
<input type="file" id="signature" name="signature" accept="image/*">
<div class="preview sign" id="signaturePreview">
  </div> 
 
  </div>
</div>  
 
  
   <button type="submit" id="submit" name="submit-add-admin" value="'.$btnValue.'">'.$btnName.'</button>

 <div id="spinner"></div>
    <small id="prep1">'.$plswait.'</small>

  </form>
     
 </div></section>'; 
   
   echo '<style>
   .fileInputLabels label{
       
    width:130px;   
       
   }
   
   
   .preview img{
   display:block;
    margin:auto;
    width:75%;   
    height:200px;
     margin-top:10px; 
   }
   
   .sign img{
  height:100px;     
       
   }
   
  @media screen and (min-width:800px){
.preview img{  
 width:60%;
 height:400px;
 
 }
 
  .sign img{
  
  height:100px;     
       
   }
}
   </style>';
    
}


elseif(isset($_GET["new_item_category"])){
echo '<section id="about" class="section">
  <h2>Add New Item Category</h2>
 <div class="form-container">
  
  <form action="/includes/add_new.inc" method="post"  enctype="multipart/form-data" class="reg-form" id="reg-form">
   
  <label for="cat_value">Enter Category</label>
  <input type="text" id="cat_value" name="cat_value" placeholder="Enter items Category e.g Foods & Drinks" maxlength="100" required>
<input type="hidden" id="cat_type" name="cat_type" value="item_categories">

  <button type="submit" id="submit" name="submit-add-category">Add Category</button>
  
  <div id="spinner"></div>
     <small id="prep1">Adding new item category, Please wait ...</small>
  </form>
     
 </div></section>'; 

echo '<style>

.footer{
  
  margin-top:150px;  
    
}
</style>';
    
}

elseif(isset($_GET["new_appoint_ment"])){

if(in_array($admin_cat,$appointers)){
    
echo '<section id="about" class="section">
  <h2>Appoint New Role</h2>
 <div class="form-container">
  
  <form action="/includes/add_new.inc" method="post"  enctype="multipart/form-data" class="reg-form" id="reg-form">
   
  <label for="cat">Admin to be Appointed</label>
<select id="admin" name="admin" required>';

   $admins = collect_table_data($conn,"admins");
 
  $AllAdmins = [];
foreach($admins as $admin){

 $AllAdmin = [
     "id" => $admin["admin_id"],
     "name" =>  $admin["title"]." ".$admin["surname"]." ".$admin["othernames"],
     ];
 
 $AllAdmins[] = $AllAdmin;

}

foreach($AllAdmins as $admin_det){
$name = $admin_det["name"];
$Id = $admin_det["id"];

echo '<option value="'.$Id.'">'.$name.'</option>';

}
 
 echo '</select>  
 <label for="role">Select Role</label>
 <select id="role" name="role" required>
 
    <option>Marketing Director</option>
    <option>Asst. Marketing Director</option>
    <option>Genral Manager</option>
    <option>Sales Representative</option>
    <option>Asst. Sales Representative</option>
    <option>Accountant</option>
    <option>Secretary</option>
     <option>Support Admin</option>
   
 </select>  
  <button type="submit" id="submit" name="submit-appoint-role">Comfirm Appointment</button>
  
   <div id="spinner"></div>
      <small id="prep1">Appointing admin\'s  role, Please wait ...</small>

  </form>
     
 </div></section>';   
    
}
else{
   echo '<script> 
    
    window.location = "/home?msg_report=Access denied !&report=failed";
    
    </script>';
    exit();   
  }
}

else {

    echo '<script> 
    
    window.location = "/home?msg_report=Access denied !&report=failed";
    
    </script>';
    exit();
}

}
else{
   
     echo '<script> 
    
    window.location = "/home?msg_report=Access denied !&report=failed";
    
    </script>';
    exit();  
    
}


Addfooter($site); 
?>

<script>

const profileInput = document.getElementById('profile');
const signatureInput = document.getElementById('signature');

const profilePreview = document.getElementById('profilePreview');
const signaturePreview = document.getElementById('signaturePreview');

const MAX_SIZE = 5 * 1024 * 1024; // 5MB


function previewImage(input, previewBox, titleText)
{
    previewBox.innerHTML = "";

    const file = input.files[0];

    if (!file) return;

    if (file.size > MAX_SIZE)
    {
        alert(titleText + " must not be more than 5MB");
        input.value = "";
 
 if(titleText == "Selected Profile"){
  profilePreview.style.display = "none";
  document.getElementById("prflabel").innerHTML = "Select Another Profile";

 }
 
  if(titleText == "Selected Signature"){
  signaturePreview.style.display = "none";
 document.getElementById("signlabel").innerHTML = "Select Another Signature";
      
  }
       return;
}

    const title = document.createElement("h4");
    title.textContent = "Preview "+titleText;

    const img = document.createElement("img");
    img.src = URL.createObjectURL(file);
    
    previewBox.appendChild(title);
    previewBox.appendChild(img);
  
if(titleText == "Selected Profile"){
    
 document.getElementById("prflabel").innerHTML = "Change Profile";
} 

if(titleText == "Selected Signature"){
    
  document.getElementById("signlabel").innerHTML = "Change Signature";
  }
}


// PROFILE IMAGE PREVIEW
profileInput.addEventListener("change", function ()
{
    profilePreview.style.display = "block";
    previewImage(profileInput, profilePreview, "Selected Profile");

});


// SIGNATURE IMAGE PREVIEW
signatureInput.addEventListener("change", function ()
{
  signaturePreview.style.display = "block";
  previewImage(signatureInput, signaturePreview, "Selected Signature");
  
});

</script>

<script>

const RegForm = document.getElementById("reg-form");
const spinner = document.getElementById("spinner");
const prep1 = document.getElementById("prep1");

RegForm.addEventListener("submit",(e)=>{
  
  spinner.style.display= "flex";  
   prep1.style.display = "block";
   
  
    setTimeout(()=>{
      
    spinner.style.display= "none";  
   prep1.style.display = "none";
 
  },10000); 
   
   
});

 </script>
 
 
 
