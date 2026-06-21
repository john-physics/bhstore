<?php

require 'page_init.php';

if(!check_admin_login($conn)){

header("Location:/item/dashboard");
exit();
}


head('Item Management',"$site | Item Man",""); //add header 

// <!-- Message send report -->
 if(isset($_GET["msg_report"])){
 
   $msg = $_GET["msg_report"];
   $report = $_GET["report"];
   
   report_notice($report,$msg); 
   
  echo '<script src="/scripts/report_notice.js"></script>';

 }
  
 require './error_suc_msg.php'; // detect and display error Messages if any
require './custom_alert.php'; 
require './script_errors.php'; 

echo '<style>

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

@media screen and (min-width:800px){
.preview img{  
 width:60%;
 height:400px;
 
}
.form-container{
 width:80%;

 }
}



.fileInput{
    display:none;
    width:95%;
    max-width:800px;
    padding:10px;
    margin:10px auto;
    box-sizing:border-box;
}

.preview{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    width:100%;
    margin-top:15px;
    padding:10px;
    border-radius:10px;
    box-sizing:border-box;
    box-shadow:1px 1px 2px rgba(0,0,0,0.2);
}

.preview img{
    width:100px;
    height:100px;
    object-fit:cover;
    border-radius:10px;
    display:block;
}

.preview video{
    width:100%;
    max-width:400px;
    height:auto;
    max-height:400px;
    border-radius:10px;
    display:block;
    margin:auto;
}
 
.preview audio{
    width:100%;
    max-width:400px;
}

.fileInput h4{
    margin-top:15px;
    font-size:14px;
    font-style:italic;
    font-weight:bold;
    color:rgb(100,200,50);
    text-decoration:underline;
    text-align:center;
}

#images,
#media{
    display:none;
}

.fileInputLabels{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
}

.fileInputLabels label{
    background:rgb(200,150,150);
    display:block;
    width:48%;
    padding:10px; 
    font-size:10px;
    color:#fff;
    border-radius:5px;
    cursor:pointer;
    text-align:center;
    margin:10px auto 20px auto;
    
}
  
 .item-slider{
    position:relative;
    top:10px;
    overflow:hidden;
    margin-bottom:20px;
    height:355px
}

.slider-track{
    display:flex;
    transition:transform .4s ease;
}

.slide{
    min-width:100%;
    flex-shrink:0;
    text-align:center;
    position:relative;
}

.slide img,
.slide video{
    width:100%;
    display:block;
    border-radius:8px
   
}
.slide video{
    
  width:80%;
  height:350px;
  margin: 10px auto;
}

.slide img{
    width:100%;
    height:300px;
}
.slide audio{
    width:90%;
    margin:20px auto;
}

.remove-btn{
 position:relative;
 top:20px;
 float:right;
 padding:5px;
 width:40px;
 border:none;
 border-radius:3px;
 background: rgb(250,100,50);
 color:#fff;
 
 cursor:pointer;
 z-index:1000;
    
}

.pinpup-overlay {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.6);
  justify-content: center;
  align-items: center;
  z-index:10000;
}

.popup-box {
  background: #fff;
  padding: 20px;
  border-radius: 10px;
  width: 300px;
  text-align: center;
}
.popup-box h3{
  font-size:20px; 
 color: #2196f3;   
    
}
.popup-box p{
  font-size:10px; 
 
    
}
.pinpup-actions {
  margin-top: 15px;
 
}

.pinpup-actions button {
  margin: 5px;
   width:45%;
   padding:10px;
   border-radius:10px;
   border:none;
   color:#fff;
}

.pinpup-actions #cancelpinBtn{
  background: #f44336;

}

.pinpup-actions #proceedBtn{
  background:  #4caf50;

}

  #popupText{
text-align: justify;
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

#spinner {
        display: none;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #3498db;
        border-radius: 50%;
        width: 30px;
        height: 30px;
       animation: spin 0.5s linear infinite;
        margin: 20px auto;
    }
    
    #spinner2 {
        display: none;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #3498db;
        border-radius: 50%;
        width: 30px;
        height: 30px;
       animation: spin 0.5s linear infinite;
        margin: 10px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }



</style>';

 $admin_id = $_SESSION["admin_id"];
 $admin_cat = $_SESSION["admin_cat"];
 
if(isset($_GET["upload_items"])){

 $h2 = "Add New Item to the Store";
$btnValue = "submit-item-dets";
$btnName = "Add Item";
$item = "";
$plswait = "Adding new item, Please wait ...";
 $order_number = default_order_number();
 $price =""; $desc=""; $category ="";
 $title = "";
 
 
 
if(isset($_GET["action"]) && $_GET["action"] == "edit-item"){
 $action = $_GET["action"];  
 $item = $_GET["item"]; //item Id
 $h2 = "Edit Item's Details";
 $btnValue = "edit-item-dets";
 $btnName = "Update Details";
 $plswait = "Updating item's details, Please wait ...";

 $item_det = collect_user_data($conn,"items","id",$item,"i");
 
 $category = $item_det["category"];
 $title = $item_det["title"];
 $desc = $item_det["description"];
 $price= $item_det["price"];
 $order_number = $item_det["order_number"];
 
 $images = convert_to_array($item_det["images"]);
 $media = convert_to_array($item_det["media"]);
 $mediatype = convert_to_array($item_det["media_type"]);
 
}
 
 if(isset($_SESSION["submit-attempt"])){
      
 $category = $_SESSION["category"];
 $title = $_SESSION["title"];
 $desc = $_SESSION["item_desc"];
 $price= $_SESSION["price"];
 $order_number = $_SESSION["order_number"];
 $item = $_SESSION["item"];   
  }
 

 $item_cats  = collect_table_data1($conn,"variables","type","item_categories","s");
  
 echo '<section id="about" class="section">
  <h2>'.$h2.'</h2>
  <div class="form-container">
  
  <form action="/includes/add_new.inc" method="post"  enctype="multipart/form-data" class="reg-form" id="reg-form">
   
  <label for="category">Item\'s Category</label>
 
 <select id="category" name="category">';
 if($category){
     
   $catname = get_category_details($conn,$category,"name");  
   echo '<option  value="">'.$catname.'</option>';
 }
 

 foreach ($item_cats as $item_cat){
 
  $catkey = $item_cat["catkey"];
  $catvalue = $item_cat["value"];
   $catId = $item_cat["id"];
   
 echo '<option value="'.$catId.'">'.$catvalue.'</option>'; 
 }
    
 echo '</select>';       

echo '<input type="hidden" name="item_id" value="'.$item.'">
 
  <label for="title"> Item\'s Title</label>
  <input type="text" id="title" name="title" placeholder="Enter a title for this item" value="'.$title.'" '.$atf2.' required>
      
  <label for="price"> Item\'s Price ('.$naira.')</label>
  <input type="tel" id="price" name="price" placeholder="How much is this item" value="'.$price.'" '.$atf3.' required>
      
 <label for="order_number"> Order WhatsApp Number</label>
  <input type="tel" id="order_number" name="order_number" placeholder="Enter WhatsApp number only" value="'.$order_number.'" '.$atf4.' required>
      
 <label for="item_desc"> Item\'s Description</label>

 <textarea type="text" id="item_desc" name="item_desc" placeholder="Write something little about this item" rows="4" required>'.$desc.'</textarea>';
 

echo '<div class="filesClass" id="filesClass">
 <div class="fileInputLabels">
 <label for="images">Add multiple Images (5 maximum)</label>
 <label for="media">Add a Media (Video/Audio)</label>
 </div>

 <div class="fileInput" id="fileInput">

 <!-- Multiple images (max 5) -->
<input type="file" id="images" name="images[]" accept="image/*" multiple>
<!-- Single media (video OR audio) -->
<input type="file" id="media" name="media" accept="video/*,audio/*">
  </div>
  
</div> 
 
  
   <button type="submit" id="submit" name="submit-add-item" value="'.$btnValue.'">'.$btnName.'</button>

 <div id="spinner"></div>
    <small id="prep1">'.$plswait.'</small>

  </form>
     
 </div>';
 
$allMedia = !empty($images) || !empty($media);

if ($allMedia) {
$filepath = $_SERVER["DOCUMENT_ROOT"].'/images/items/';
 
    echo "
    <div class='item-slider'>
        <button class='slide-btn prev-btn'>
            <i class='fas fa-chevron-left'></i>
        </button>

        <div class='slider-track'>";
     
    // Images
    foreach ($images as $img) {
     
     $targefile = $filepath.$img;
     if(!is_file($targefile)){
         continue;
     }
     
       echo "<div class='slide'>
         <button type='button' class='remove-btn' data-media=$img data-mediatype=image data-id=$item><i class='fa-solid fa-times'></i></button>
         <a href='/images/items/$img' target='_blank'><img src='/images/items/$img' alt='Media' loading='lazy'></a>
            </div>";
    }

    // Audio & Video
         
    foreach ($media as $index => $medi) {

        $type = $mediatype[$index];
        $targefile = $filepath.$medi;
     if(!is_file($targefile) || !$type){
         continue;
     }
     

       if ($type === 'video') {

         echo "<div class='slide'>
            <button type='button' class='remove-btn' data-media=$medi data-mediatype=$type data-id=$item><i class='fa-solid fa-times'></i></button>
                   <video controls>
                        <source src='/images/items/$medi'>
                    </video>
                </div>";

        } else {

        echo "<div class='slide'>
              <button type='button' class='remove-btn' data-media=$medi data-mediatype=$type data-id=$item><i class='fa-solid fa-times'></i></button>
                 <audio controls>
                  <source src='/images/items/$medi'>
                    </audio>
                </div>";
        }
    }

    echo "</div>

        <button class='slide-btn next-btn'>
            <i class='fas fa-chevron-right'></i>
        </button>

    </div>";
} 
 
 
echo '</section>'; 

echo '<!-- Popup Overlay -->
<div id="pinPopup" class="pinpup-overlay">
  <div class="popup-box">
    <h3>Remove Items Media</h3>
    <p id="popupText"></p>

    <div class="pinpup-actions">
     <button type="button" id="cancelpinBtn">Cancel</button>
      <button type="button" onclick="proceedBtn()" id="proceedBtn">Proceed</button>
    </div>
   
    <div id="spinner2"></div>
     <small id="prep2">Removing media, please wait...</small>

  </div>
</div>'; 
 


}
elseif(isset($_GET["manage_items"])){
    
 echo '<div class="category-wrapper">';

$current_category = null_check($_GET["category"],"food_drinks");

$categories = collect_table_data1($conn,"variables","type","item_categories","s","id DESC","catkey");

foreach($categories as $category){

    $active = ($current_category == $category) ? "active" : "";
$categoryname = get_category_details($conn,$category,"name");

    echo '
    <a class="category-link '.$active.'" 
       href="?manage_items&category='.urlencode($category).'">
       '.$categoryname.'
    </a>
    ';
}

echo '</div>';

//display items of $current_category

 echo '<section class="section" id="about">
 
 <h2>Manage Items in Store</h2>';

require 'manage_items.php';

 echo '</section>';

}

else{
    
echo '<script>

window.location.herf = "/home";
</script>';
exit();
    
}



Addfooter($site); 

?>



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
 
  },20000); 
   
   
});


 </script>
 
 
<script>
    
const imageInput = document.getElementById("images");
const mediaInput = document.getElementById("media");
const fileInput = document.getElementById("fileInput");

const previewImg = document.createElement("div");
previewImg.classList.add("preview");

const previewMedia = document.createElement("div");
previewMedia.classList.add("preview");

const imgTitle = document.createElement("h4");
const mediaTitle = document.createElement("h4");

const imgMaxsize = 5 * 1024 * 1024;
const mediaMaxsize = 50 * 1024 * 1024;

// Append once
fileInput.appendChild(imgTitle);
fileInput.appendChild(previewImg);

fileInput.appendChild(mediaTitle);
fileInput.appendChild(previewMedia);


// IMAGE PREVIEW
imageInput.addEventListener("change", () => {

  fileInput.style.display ="block";
  
    previewImg.innerHTML = "";
    imgTitle.textContent = "";
    
    if (imageInput.files.length > 5) {
        alert("Maximum of 5 images allowed.");
        imageInput.value = "";
        return;
    }

    for (const file of imageInput.files) {

        if (file.size > imgMaxsize) {
            alert("Each image must be less than 5MB.");
            imageInput.value = "";
            previewImg.innerHTML = "";
         fileInput.style.display ="none";
    
            return;
        }

        const img = document.createElement("img");
        img.src = URL.createObjectURL(file);

        previewImg.appendChild(img);
    }

    if (imageInput.files.length > 0) {
        imgTitle.textContent = "Preview Selected Images";
    }
});


// MEDIA PREVIEW
mediaInput.addEventListener("change", () => {
    fileInput.style.display ="block";
    
    previewMedia.innerHTML = "";
    mediaTitle.textContent = "";

    const file = mediaInput.files[0];

    if (!file) return;

    if (file.size > mediaMaxsize) {
        alert("Media file must be less than 50MB.");
        mediaInput.value = "";
        return;
    }

    if (file.type.startsWith("video/")) {

        const video = document.createElement("video");
        video.src = URL.createObjectURL(file);
        video.controls = true;

        previewMedia.appendChild(video);
        mediaTitle.textContent = "Preview Selected Video";

    } else if (file.type.startsWith("audio/")) {

        const audio = document.createElement("audio");
        audio.src = URL.createObjectURL(file);
        audio.controls = true;

        previewMedia.appendChild(audio);
        mediaTitle.textContent = "Preview Selected Audio";
    }
});
</script>

<script>
document.querySelectorAll(".item-slider").forEach((slider) => {

    const track = slider.querySelector(".slider-track");
    const slides = slider.querySelectorAll(".slide");

    const prevBtn = slider.querySelector(".prev-btn");
    const nextBtn = slider.querySelector(".next-btn");

    let index = 0;

    function updateSlider() {
        track.style.transform = `translateX(-${index * 100}%)`;
    }

    nextBtn.addEventListener("click", () => {

        index++;

        if (index >= slides.length) {
            index = 0;
        }

        updateSlider();
    });

    prevBtn.addEventListener("click", () => {

        index--;

        if (index < 0) {
            index = slides.length - 1;
        }

        updateSlider();
    });

});

const mediaElements = document.querySelectorAll("audio, video");

mediaElements.forEach(media => {

    media.addEventListener("play", () => {

        mediaElements.forEach(otherMedia => {

            if (otherMedia !== media) {
                otherMedia.pause();
            }

        });

    });

});

</script>

<script>
 
  let media = "";
  let mediatype  = "";
  let mediaId = "";
  
document.addEventListener("click",(e)=>{

  const btn = e.target.closest(".remove-btn");

if(btn){
    
 media = btn.dataset.media;
 mediatype = btn.dataset.mediatype;
 mediaId = btn.dataset.id;
 
   document.getElementById("popupText").innerHTML =
    `By clicking Proceed, the selected <b>${mediatype}</b> will be removed from this site.<br><br>Do you want to proceed?`;

  document.getElementById("pinPopup").style.display = "flex";
  
}
});


/* CANCEL BUTTON */

 document.getElementById("cancelpinBtn").addEventListener("click",(e)=>{

 document.getElementById("pinPopup").style.display = "none";   

}); 


const popup = document.getElementById("pinPopup");
const popupBox = document.querySelector(".popup-box");

/* Close when clicking outside the popup box */
popup.addEventListener("click", function(e) {
  if (!popupBox.contains(e.target)) {
    popup.style.display = "none";
 
  }
});


/* PROCEED BUTTON */
function proceedBtn(){

 const spinner = document.getElementById("spinner2");
const prep2 = document.getElementById("prep2");
spinner2.style.display= "flex";  
  prep2.style.display = "block";
 
 fetch("/includes/users.inc", {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({
  submit_button_name: "remove-item-media",
   item_media: media,
   media_type: mediatype,
   media_id: mediaId,
    
  })
})
  .then(res => res.json())
  .then(data => {

    if (data.status === "success") {
      
  showToast(data.message);
  prep2.innerHTML = data.message+". Refeshing the page...";

setTimeout(() =>{
      
      // reload page
  window.location.reload();
 spinner2.style.display= "none";  
  prep2.style.display ="none";
 document.getElementById("pinPopup").style.display = "none";
 
  },2000);

     } else {
   
   spinner2.style.display= "none";  
  prep2.style.display = "none";
   
 showError(data.message,data.error);  
  document.getElementById("pinPopup").style.display = "none";
    
    }

  })
  .catch(error => {
    spinner2.style.display= "none";  
  prep2.style.display = "none";
    showError(error,"Ajax Error");  
  document.getElementById("pinPopup").style.display = "none";

  });  
    
    
}




</script>
 
