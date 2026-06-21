<?php

require $_SERVER["DOCUMENT_ROOT"].'/page_init.php';

head("$site Admin Dashboard","$site | Admin Dashboard","Dashboard"); //add header 

require 'login_popup.php';
new_popup();


echo '<style>

 .slideshow-container {
      width: 95%;
      height: 50px;
      position: relative;
      top: 20px;
      left: 0;
      background-color: #1a1a1a;
      display: flex;
      align-items: center;
      overflow: hidden;
      border-bottom: 2px solid #ff4500;
      border-radius:5px;
    }

    .slide-text {
      color: #ff4500;
      font-size: 18px;
      font-weight: bold;
      white-space: nowrap;
      padding-left: 100%;
      animation: slide-left 30s linear infinite;
    }

    @keyframes slide-left {
      0% {
        transform: translateX(0%);
      }
      100% {
        transform: translateX(-100%);
      }
    }
 
 
.quotes-section {
   position:relative;
   top:-10px;
    width: 100%;
    padding: 0 15px;
}

.quote-card {
    position: relative
    background: #fff;
    margin: 30px auto;
  
    max-width: 700px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);

    opacity: 0;
    transform: translateY(80px);
    transition: all 0.8s ease;
}

.quote-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}


.quote-card {
    overflow: hidden;
    border-radius: 15px;
}

.quote-card p {
    padding: 18px;
    font-size: 16px;
    text-align: center;
    font-weight: bold;
    color: #fff;
    background:rgba(100,200,50,0.5);
    z-index:2;
}

 .quote-card a{
 
 text-decoration:none;
 color:rgb(150,100,150);
 z-index:5;
 cursor:pointer;
 
 }

.quote-card a:hover{
    
    color:#3A5FCD;
    text-decoration:underline;
}

/* Active state */
.quote-card.quote-show {
    opacity: 1;
    transform: translateY(0);
}

.quote-card::after {
    content: "";
    position: absolute;
    inset: 0;
    pointer-events: none;
    background: linear-gradient(to top, rgba(0,0,0,0.4), transparent);
}

.quote-card:hover {
    transform: translateY(-5px);
}

.slide-img {
    opacity: 0;
    transform: translateX(-100px);
    transition: all 0.8s ease;
}

/* When in view */
.slide-img.img-show {
    opacity: 1;
    transform: translateX(0);
}

/* When leaving view */
.slide-img.img-hide {
    opacity: 0;
    transform: translateX(-100px);
}


 .table_btn{
    position:relative;
    top:5px;
    display:flex;
    flex-direction:horizontal;
    gap:10px;

    }
    
    .table_btn a{
    text-decoration:none;
    color:white;
    padding:8px;
    border-radius:4px;
    cursor:pointer;
    font-size:10px;
    font-weight:bold;
    display:block;
        width:60%;
        text-align:center;
    }
  
   .table_btn #share_cert{
        
     background:rgba(250,50,50,0.5);
      
    }
     .table_btn #remove_ass{
    
    background:rgba(250,50,50,0.5);
    
    }
     .table_btn #view_ass{
    
    background:rgba(10,100,250,0.5);
    
    } 
     .table_btn #dwn_ass{
    
    background:rgba(150,100,150,0.5);
    
    } 
     .table_btn #grade_ass{
    
    background:rgba(10,200,150,0.5);
    
    } 
  

.intro{
  position:relative;
 top:10px;
 height:auto;
  border-radius:10px;
  box-shadow:1px 1px 2px rgba(10,0,0,0.2);
  background:#fff;
  margin-bottom:30px;
}
.kuchylogo{
  width:100%;  
  display:flex;
  justify-content:center;
  align-items:center;
  padding: 2px 10px;
}

.kuchylogo img{
  width:100%;
  height:350px;  
  border-radius:10px;
   box-shadow: 1px 1px 2px rgba(10,1,0,0.1); 
}
.coming-soon{
 display:block;
    position:relative;
    top:5px;
    margin-left:5%;
    
}
.coming-soon h6{

position:absolute;
left:25px;
 top: 2px; 
 font-style:italic;
 font-size:12px;
 color:rgb(200,100,250);
}

.update-multipix::-webkit-scrollbar {
  display: none;
}

  #owner{
      font-size:8px;
      font-style:italic;
      font-weight:bold;
    /*  padding:10px; */
      position:relative;
      left:5%;
      color:rgb(200,50,200);
  }
  
 
 
 .dashb{
    display:grid;
    
    /* Automatically adjusts columns */
    grid-template-columns:repeat(auto-fit, minmax(80px, 1fr));
    
    gap:10px;
    width:100%;
    padding:10px;

    -webkit-user-select:none;
    -moz-user-select:none;
    -ms-user-select:none;
    user-select:none;

    -webkit-touch-callout:none;
   -webkit-tap-highlight-color:transparent;
}

.dashb .dashb-conts{
    min-height:100px;
    border-radius:5px;
    border:1px solid #ddd;
    font-size:11px;
    text-align:center;
    word-break:break-word;
    cursor:pointer;
    display:block;
    padding:5px;
    box-sizing:border-box;
     transition: transform 0.3s ease, box-shadow 0.3s ease;
}
    

.dashb-conts:hover{
    transform: translateY(-5px);
   box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
    
.dashb-conts i{
        display:block;
        position:relative;
        top:10px;
        font-size:18px;
        font-weight:bold;
       
    }
    
 .icon-box{
   width:55px;
   height:55px;
   border-radius:50%;
   display:block;
   align-items:center;
   justify-content:center;
   background:#F3F4F6;
   margin:auto;
}   
    
   .fa-user-plus{
   color:#2563EB; /* Staff */
}

.fa-user-graduate{
   color:#16A34A; /* Students */
}


.fa-plus{
   color:#7C3AED; /* Subject */
}

.fa-calendar-check{
   color:#06B6D4; /* Appointment */
}

.fa-clock{
   color:#4F46E5; /* Current Session */
}

.fa-upload{
   color:#10B981; /* Upload Results */
}

.fa-chart-bar{
   color:#1D4ED8; /* View Results */
}
 
 .fa-pen-to-square{
 color: #0d6efd;
   
 }
 
 .fa-screwdriver-wrench{
     
    color: #0d6efd;
 }
 
   .dashb-conts #badge{
   
   display:inline-block;
   position:relative;
   top:10px; 
   border-radius:50%;
   width:25px;
   height:25px;
   background:red;
   color:#fff;
   font-weight:bold;
   font-size:12px;
   }
      .dashb-conts #text{
      display:block;
      position:relative;
      top:20px;
      
      }
      
 .elipses{
  display:block;
  position:absolute;
  right:3%;
  padding:5px;
   z-index:5;
   border:none;
   background:#fff;
   cursor:pointer;
   width:40px;
  height:40px;
  
}

@media screen and (min-width:800px){
    
  .dashb{
 
 grid-template-columns:repeat(auto-fit, minmax(150px, 1fr));
 }

    
}
 

</style>';




// <!-- Message send report -->
 if(isset($_GET["msg_report"])){
 
   $msg = $_GET["msg_report"];
   $report = $_GET["report"];
   
   report_notice($report,$msg); 
   
  echo '<script src="/scripts/report_notice.js"></script>';
     
 }
  
 require './error_suc_msg.php'; // detect and display error Messages if any
require './custom_alert.php'; 


if(check_admin_login($conn)){
 $userId = "";
 if(isset($_SESSION["admin_id"])){
    $userId = $_SESSION["admin_id"];
}

$user = get_user_name($userId);
$surname =  strtolower($user["surname"]);

 
echo '<section id="dashb-section" class="section">

  <h2>Admin Dashboard</h2>';
  
 //Client_Jobs dashboard
 $name = $user["fullname"]??'Anonymous';
 $usercat = $user["user_cat"]??'Anonymous';
 $usercatDisplay = $usercat;
if($usercat == $dirgen){
 $usercatDisplay = $storekeeper; 
}



  echo '<div class="intro"> 
<span id="owner"> '.$name.' • '.$usercatDisplay.' • | Manage Store Items</span>
   <div class="dashb" id="dashb">';
 
 if(in_array($usercat, $authorized)){
  
echo '<div class="dashb-conts" data-page="add_new?add_new_admin">
 <span><i class="fa-solid fa-user-plus"></i></span>
<span id="text">Add Admins</span>
 </div>
 
 <div class="dashb-conts" data-page="users?manage_admins">
  <span><i class="fa-solid fa-user-graduate text-success"></i></span>
  <span id="text">Manage Admins</span>
 </div>
 
   <div class="dashb-conts" data-page="add_new?new_item_category">
  <span><i class="fa-solid fa-plus text-warning"></i></span>
  <span id="text">Add New Category</span>
 </div> 

  <div class="dashb-conts" data-page="add_new?new_appoint_ment">
 <span><i class="fa-solid fa-calendar-check text-info"></i></span>
  <span id="text">Appointment</span>
 </div>

   <div class="dashb-conts" data-page="settings">
   <span><i class="fa-solid fa-gear text-primary"></i></span>
   <span id="text">General Settings</span>
  </div>

   <div class="dashb-conts" data-page="siteparameters">
   <span><i class="fa-solid  fa-screwdriver-wrench text-primary"></i></span>
   <span id="text">Site Parameters</span>
  </div>';


     
      
 }
 
 
// other admins here.      
    
 echo '<div class="dashb-conts" data-page="items?upload_items">
  <span><i class="fa-solid fa-upload text-success"></i></span>
  <span id="text">Upload Items</span>
 </div>
 
  <div class="dashb-conts" data-page="items?manage_items">
  <span><i class="fa-solid fa-pen-to-square text-warning"></i></span>
  <span id="text">Manage Items</span>
 </div>
 
<div class="dashb-conts" data-page="/home">
   <span><i class="fa-solid fa-chart-bar text-primary"></i></span>
   <span id="text">View Items in Store</span>
  </div>
 
  <div class="dashb-conts" data-page="profile">
   <span><i class="fa-solid fa-user-shield text-primary"></i></span>
   <span id="text">Admin Profile</span>
  </div>
  

  </div>
 </div>   
 </section>';


}
else{
 
  echo '<center>
<div class="slideshow-container">
    <div class="slide-text">
  Welcome to '.ucwords($site).' Admin Portal, scroll down and click on <b>Admin Login</b>, You may use the admin tools provided on the login dashboard to setup the store otherwise the store will be empty. ensure to add images of any item you wished to place in the store, it will help customers visualize properly the goods they are about to purchase.
  
    </div>
  </div></center>'; 
 
    
echo '<section class ="section" id="about">
 <h2 id="welcome">Welcome to our store\'s admin portal</h2>
 
<div class="kuchylogo">
  <img id="kuchypay-logo-box" src="/images/welcome.jpg" alt="Belcome Banner" class="slide-img">
  </div>
 
 <div class="coming-soon" id="coming-soon">
  <i class="fa-solid fa-briefcase bounce"></i>
  <h6>Manage your store with ease !</h6>
  
   </div><br> 
  </div>';


 echo ' <div class="table_btn" id="table_btn">

  <a id="dwn_ass" href="#" title="Login to admin dashboard">Admin Login</a>
  <a id="share_cert" href="/home" target="_blank" title="Click here to visit the store now">Visit Store</a>
 
 </div>';  
    
 echo '</section>';
 
 echo '<section class="quotes-section">

  <div class="quote-card">
    <img src="/images/quotes/closer-success.jpg" alt="">
<p>Every item sold is a step closer to success. Keep going.<br>
Small sales today can become a thriving business tomorrow. </p>
  </div>

  <div class="quote-card">
    <img src="/images/quotes/great-business.jpg" alt="">
<p>Your next customer could be one click away. Stay ready.<br>
Great businesses grow through consistency, not luck.</p>
  </div>

  <div class="quote-card">
    <img src="/images/quotes/showing-up.jpg" alt="">
<p>Believe in your products, and customers will too. Success starts with showing up every day.<br>
  <a href="/items?upload_items" target="_blank" title="Click here to Upload your items to the store">Upload your items now</a>
</p>
  </div>
  
     <div class="quote-card">
    <img src="/images/quotes/small-sales.jpg" alt="">
    <p>Every order is proof that your effort matters. Keep your shelves full and your dreams bigger.<br>
</p>
  </div> 
  
  <div class="quote-card">
    <img src="/images/quotes/happy-customers.jpg" alt="">
    <p>Happy customers build strong businesses. Sell with passion and grow with confidence.<br>
    <a href="/items?upload_items" target="_blank" title="Click here to Upload your items to the store">Upload your items now</a>
</p>
  </div> 
    
 
</section>';

}

Addfooter($site); 
?>

</script>

<script>
const images = document.querySelectorAll(".slide-img");

const imageObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        const el = entry.target;

        if (entry.intersectionRatio >= 0.5) {
            el.classList.add("img-show");
            el.classList.remove("img-hide");
        } else if (entry.intersectionRatio < 0.2) {
            el.classList.remove("img-show");
            el.classList.add("img-hide");
        }
    });
}, {
    threshold: [0.2, 0.5]
});

images.forEach(img => imageObserver.observe(img));
</script>


<script>
const cards = document.querySelectorAll(".quote-card");

const quoteObserver = new IntersectionObserver((ente) => {
    ente.forEach(ent => {
        const ell = ent.target;

        if (ent.intersectionRatio >= 0.5) {
            ell.classList.add("quote-show");
        } else if (ent.intersectionRatio < 0.2) {
            ell.classList.remove("quote-show");
        }
    });
}, {
    threshold: [0.2, 0.5]
});

cards.forEach(card => quoteObserver.observe(card));
</script>
<script>
    
  const button = document.querySelectorAll(".dashb-conts");
 
 button.forEach(btn =>{
     
  btn.addEventListener("click",(e)=>{
   const page = btn.dataset.page;   
      
 window.location = page;   
    
  });   
     
 });
</script>