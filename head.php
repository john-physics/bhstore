<?php

function head($meta,$title,$dashb=null){

 global $siteName,$conn;


 echo '
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name ="description" content="'.$meta.'">
<meta name ="key words" content="BH, AFRO-CARIBBEAN,Store,Order Items,ABC">
<meta name="author" content="John Ella">
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>'.$title.'</title>

<link rel="stylesheet" href="/css/css_styles.css">

 <link rel="stylesheet" href="/css/form_styles.css">
<link rel="stylesheet" href="/css/sty.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
 
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"> 
 
  <style>
  
  html,body{
 scroll-behavior:smooth;   
    
 }

.report {
            display: none; /* Initially hidden */
            width: 80%;
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 5px;
            font-size: 16px;
            z-index: 1000;
            opacity: 1;
            transition: opacity 2s ease-out;
        }
 
.new_success{
 top:10px;
 text-align: justify; 
 padding:10px;
 font-size:12px;
 border: 1px solid #fff;
 border-radius:10px;
 background:#007BFF;
 color:white;
 display:block;
 left:10%;
 width:100%;

}
.new_errors{
 top:10px;
 text-align: justify; 
 padding:10px;
 font-size:12px;
 border: 1px solid #fff;
 border-radius:10px;
 background:red;
 color:white;
 display:block;
 left:10%;
 width:100%;

}
  
  
 .fa-home{
    color:#2563EB;
}

.fa-briefcase{
    color:#10B981;
}

.fa-phone{
    color:#0EA5E9;
}

.fa-info-circle{
    color:#8B5CF6;
}

.fa-shield-halved{
    color:#6B7280;
}

.fa-file-contract{
    color:#4B5563;
} 
  
.fa-home{
    color:#2563EB;
}

.fa-info-circle{
    color:#EC4899;
}

.fa-briefcase{
    color:#10B981;
}

.fa-phone{
    color:#0EA5E9;
}

.fa-shield-alt{
    color:#F59E0B;
}

.fa-file-contract{
    color:#8B5CF6;
}  
  
  /* Sections */
.section {
    width:95%;
    max-width: 900px;
    margin: 40px auto;
    padding: 20px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.section h2 {
    text-align: center;
    font-size: 2rem;
    margin-bottom: 20px;
    color: #004080;
}

.section p, .section ul {
    font-size: 1rem;
    line-height: 1.8;
    color: #555;
    padding: 0 15px;
}

  .section h2{
      text-decoration:none;
      font-size:22px;
  }

footer{
    
     background: #222;
}
</style>
    
</head>
<body>
<header>';


$prfDir = "/images/bh-store-logo.jpg";
if($dashb == "profile" && isset($_SESSION["admin_id"])){
 
 $admin_id = $_SESSION["admin_id"];
 $det = collect_table_data1($conn,"admins","admin_id",$admin_id,"i","","profile",1);  
   
 if($det && is_array($det)){
 $profile = null_check($det[0],"null.jpg");
 $prf = "/images/profiles/$profile";
 $prfPath = $_SERVER["DOCUMENT_ROOT"].$prf;
  
  if(file_exists($prfPath)){
     
    $prfDir = "/images/profiles/$profile";
   
  }
 }
}

    echo '<div class="logo-box">
        <img src="'.$prfDir.'" alt="Logo" id="profile-pic">
    </div>

    <div class="business-name">
        '.$siteName.'
    </div>

    <button class="menu-btn" id="menuOpenBtn">
        <i class="fas fa-bars"></i>
    </button>

</header>

<!-- Menu menu overlay -->
<div class="menu-overlay" id="menuOverlay"></div>';

$manage_params = "";
 if(isset($_SESSION["admin_id"]) && isset($_SESSION["admin_cat"])){
  $manage_params = "?manage_parameters";
   
 }

echo '<div class="side-menu" id="sideMenu">

    <button class="close-menu-btn" id="menuCloseBtn">
        <i class="fas fa-times"></i>
    </button>

    <ul>
        <li>
            <a href="/home">
                <i class="fas fa-home"></i>
                Home
            </a>
        </li>

        <li>
          <a href="/aboutus'.$manage_params.'">
                <i class="fas fa-circle-info"></i>
                About Us
            </a>
        </li>

        <li>
         <a href="/services'.$manage_params.'">
                <i class="fas fa-briefcase"></i>
                Our Services
            </a>
        </li>

        <li>
          <a href="/contact'.$manage_params.'">
               <i class="fas fa-phone"></i>
                Our Contact
            </a>
        </li>

        <li>
      <a href="/privacy'.$manage_params.'">
         <i class="fas fa-shield-halved"></i>
                Privacy Policy
            </a>
        </li>

        <li>
          <a href="/terms'.$manage_params.'">
                <i class="fas fa-file-contract"></i>
                Terms & Conditions
            </a>
        </li>';
        
     if(isset($_SESSION["admin_id"]) && isset($_SESSION["admin_cat"])){
         
   if($dashb === "Dashboard"){
    
        echo '<li>
            <a href="#" id="logout-link">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </li>';     
   }
   else{
   
     echo '<li>
           <a href="/admin/dashboard">
                <i class="fas fa-user-shield"></i>
                Admin Dashboard
            </a>
        </li>'; 
       
   }
 } 
        
   echo '</ul>

</div>';
 
 echo '<script>
    
const menuOpenBtn = document.getElementById("menuOpenBtn");
const menuCloseBtn = document.getElementById("menuCloseBtn");
const sideMenu = document.getElementById("sideMenu");
const menuOverlay = document.getElementById("menuOverlay");

menuOpenBtn.addEventListener("click", () => {

    sideMenu.classList.add("active");
    menuOverlay.classList.add("active");

});

menuCloseBtn.addEventListener("click", closeMenu);
menuOverlay.addEventListener("click", closeMenu);

function closeMenu(){

    sideMenu.classList.remove("active");
    menuOverlay.classList.remove("active");

}  
</script>';

}






