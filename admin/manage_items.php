<?php


echo '<style>

body {
    font-family: "Segoe UI", sans-serif;
    background: #eef2f7;
    margin: 0;
}

.class-container {
    width: 100%;
    margin: 40px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    overflow:auto;
}



.top-bar {
    text-align: right;
    margin: 20px 0;
}

.btn {
    background: #3498db;
    color: white;
    padding: 10px 18px;
    border-radius: 5px;
    text-decoration: none;
}

.btn:hover {
    background: #2980b9;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #34495e;
    color: #fff;
    padding: 12px;
    text-align: center;
}

td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align:left;
}

tr:hover {
    background: #f9f9f9;
}


  tr:nth-child(odd){
    background: rgba(0,0,0,0.04);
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

 .acct-container {
     position:relative;
      max-width: 500px;
      margin: auto;
      background-color: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
  .acct-container a{
      text-decoration:none;
      color: rgb(0,100,150);
      font-weight:bold;
  }
    .acct-container a:hover{
      text-decoration:underline;
      color: rgb(150,100,10);
      font-weight:bold;
  }
   .acct-container h1 {
     
    display:block;
      text-align: center;
      color: #093d8f;
      margin-bottom: 30px;
      margin-left: 40px;
      position:relative;
      gap:20px;
      font-size:18px;
      overflow:auto;
    }

    .info-item {
      display: flex;
      align-items: center;
      margin-bottom: 20px;
      font-size: 16px;
      
    }

    .label {
      font-weight: 600;
      min-width: 120px;
      color: #5c5c5c;
      font-size:12px;
    }

    .value {
      font-weight: 500;
      color: #1a1a1a;
     
    }
    
    .status {
      background-color: #4caf50;
      color: white;
      font-weight: 600;
      padding: 3px 12px;
      border-radius: 20px;
      font-size: 12px;
      display: inline-block;
      
    }
    
     .category-row {
      display: flex;
      align-items: center;
      gap: 5px;
    }
    .category-row a{
        text-decoration:none;
        color:#fff;
    }
     .update-link {
     color: #fff;
      background-color: #0066cc;
      font-size: 12px;
      padding: 5px 10px;
      border-radius: 5px;
      text-decoration: none;
      transition: background-color 0.3s ease;
      position:relative;
      left:5px;
    }

    .update-link:hover {
      background-color: #004a99;
    }   

.status-badge {
  color: white;
  font-weight: 600;
  padding: 10px;
  border-radius: 20px;
  font-size: 10px;
  display: inline-block;
  transition: all 0.3s ease;
  animation: fadeIn 0.4s ease;
  text-align:center;
  
}

.status-badge:hover {
  box-shadow: 0 0 8px rgba(0,0,0,0.2);
  transform: scale(1.05);
}

.green_status {
  background-color: #4caf50;
}


.red_status {
  background-color: #f44336;
}


.yellow_status {
  background-color: #ff9800;
}


.gold_status {
  background-color: #c6a700;
  color: #fff8e1;
}


.blue_status {
  background-color: #2196f3;
}

.remove_cat button {

   position:relative;
   width:100%;
   margin: 20px auto;
   padding:10px;
   color:#fff;
   background:#f44336; 
   cursor:pointer;
   border-radius:5px;
   border:none;
   box-shadow:none;
   font-size:14px;
   font-weight:600;
}
.remove_cat button:hover{
    
   background:#ff9800; 
}

.table_btn{
  display:flex;
  flex-direction: space-between;
  gap:7px;
    
}

.view-btn {
    background: #27ae60;
    color: #fff;
    padding: 5px 10px;
    border-radius: 4px;
    text-decoration: none;
    cursor:pointer;
}

.delete-btn {
    background: rgb(230,50,50);
    color: #fff;
    padding: 5px 10px;
    border-radius: 4px;
    margin-right: 5px;
    text-decoration: none;
    cursor:pointer;
}

.edit-btn {
    background: rgb(50,150,150);
    color: #fff;
    padding: 5px 10px;
    border-radius: 4px;
    margin-right: 5px;
    text-decoration: none;
    cursor:pointer;
}


.view-btn:hover {
    background: #1e8449;
}

.delete-btn:hover {
    background: #d68910;
}
.edit-btn:hover {
    background: rgb(150,150,150);
}



</style>';



echo '<!-- Popup Overlay -->
<div id="pinPopup" class="pinpup-overlay">
  <div class="popup-box">
    <h3>Remove Items</h3>
    <p id="popupText"></p>

    <div class="pinpup-actions">
     <button type="button" id="cancelpinBtn">Cancel</button>
      <button type="button" onclick="proceedBtn()" id="proceedBtn">Proceed</button>
    </div>
   
    <div id="spinner"></div>
     <small id="prep1">Removing Class, please wait...</small>

  </div>
</div>';


$categorydet = get_category_details($conn,$current_category,"name_id");

$catId = $categorydet["id"];
$catname  = $categorydet["name"];
$catkey = $categorydet["catkey"];

if($admin_cat == $dirgen){
 //$dirgen can view all available posts   
 $items = collect_table_data1($conn,"items","category",$catId,"s","id DESC","*");
}
else{
 // other admins views only what the posted
 $items = collect_table_data2($conn,"items","poster","category",$admin_id,$catId,"ss","id DESC","*");
    
}

echo '<div class="class-container">

<table>
    <thead>
        <tr>
        <th>S/N</th>
        <th>Item Title</th>
       <th>Description</th>
        <th>Price ('.$naira.')</th>
         <th>Order Number</th>
         <th>Added Media</th>
          <th>Date Posted</th>
         <th>Actions</th>
            </tr>
        </thead>

        <tbody>';
        
    if(!$items){
        
   echo ' <tr>
     <td colspan="8" style="text-align:center;">No items found for the selected category</td>
     </tr>';    
        
    }
   
   else{
     $totalItems =0;  
     $sn=0;
    foreach ($items as $item) {
    
    $title = $item["title"];
    $desc = $item["description"];
    $price = $item["price"];
   $order_num= $item["order_number"];
  $datepoted = $item["dateposted"];
   $images = $item["images"];
   $item_Id = $item["id"];
   $mediaType = $item["media_type"];
   
 if(strlen($desc) > 60){
     
    $desc = substr($desc,0,50).'...';
     
 }
   
   
 $media = [];
if ($images) {
    $media[] = 'Images';
}

if ($mediaType) {
    $media[] = $mediaType;
}

$addedMedia = implode(', ', $media);

    $sn++;
     echo '<tr>
       <td>'.$sn.'.</td>
       <td>'.$title.'</td>
      <td>'.$desc.'</td>
      <td>'.number_format($price,2).'</td>
      <td>'.$order_num.'</td>
      <td>'.$addedMedia.'</td>
     <td>'.$datepoted.'</td>
     
      <td>
     <div class="table_btn">
   <a href="/home?category='.$catkey.'" class="view-btn" id="view-btn" data-item_id="'.$item_Id.'">
   <i class="fa-solid fa-eye"></i></a>
    
  <a href="items?upload_items&action=edit-item&item='.$item_Id.'" class="edit-btn" id="edit-bn" data-item_id="'.$item_Id.'">
  <i class="fa-solid fa-pen-to-square"></i> </a>
 
  <a href="#" class="delete-btn" data-item_id="'.$item_Id.'"><i class="fa-solid fa-trash"></i></a>
  </div>
    </td>
     </tr>';   
        
    }
    
  }  
echo '</tbody>
    </table>
</div>';

echo '<div class="acct-container">

     <div class="info-item">
     <span class="label">Current Category:</span>
     <span class="status-badge blue_status">'.$catname.' </span>
    </div> 
 
    
    <div class="info-item">
 <span class="label">Total Items:</span>
      <span class="value">'.number_format($sn).' </span>
    </div>
   
   <div class="remove_cat"> 
   <button type="button" id="remove_cat" value="'.$catId.'" onclick="removeCat()" title="Remove '.$catname.' from the store">Remove this Category</button>
   <div id="spinner2"></div>
   <span id="prep2">Removing Category, please wait...</span>
</div>
</div>';


echo '

<script>

function removeCat(){
    
const spinner2 = document.getElementById("spinner2");
const prep2 = document.getElementById("prep2");

const catId = document.getElementById("remove_cat").value;

spinner2.style.display ="flex";
prep2.style.display = "block";

 fetch("/includes/users.inc", {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({
    submit_button_name: "remove-item-cat",
    cat_id: catId,
    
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
 
  },2000);

     } else {
   
   spinner2.style.display= "none";  
  prep2.style.display = "none";
   
 showError(data.message,data.error);  
  
    }

  })
  .catch(error => {
    spinner2.style.display= "none";  
  prep2.style.display = "none";
    showError(error,"Ajax Error");  

  });  
    
}
</script>

<script>

let itemId = "";
document.addEventListener("click", function(e) {
// e.preventDefault();
  const btn = e.target.closest(".delete-btn");

  if (btn) {
 
 itemId = btn.dataset.item_id;
 
  document.getElementById("popupText").innerHTML =
    `By clicking Proceed, the selected item will be removed from the store.<br><br>Do you want to proceed?`;

  document.getElementById("pinPopup").style.display = "flex";
  
 document.querySelector(".acct-container").style.display="none";
 document.querySelector(".footer").style.display="none";
 
    
  }

});


/* CANCEL BUTTON */

 document.getElementById("cancelpinBtn").addEventListener("click",(e)=>{

 document.getElementById("pinPopup").style.display = "none";   
    
  document.querySelector(".acct-container").style.display="block";  
  document.querySelector(".footer").style.display="block"; 
}); 


const popup = document.getElementById("pinPopup");
const popupBox = document.querySelector(".popup-box");

/* Close when clicking outside the popup box */
popup.addEventListener("click", function(e) {
  if (!popupBox.contains(e.target)) {
    popup.style.display = "none";
  document.querySelector(".acct-container").style.display="block";
  document.querySelector(".footer").style.display="block"; 
  }
});


/* PROCEED BUTTON */
function proceedBtn(){

 const spinner = document.getElementById("spinner");
const prep1 = document.getElementById("prep1");
spinner.style.display= "flex";  
  prep1.style.display = "block";
 
 fetch("/includes/users.inc", {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({
   submit_button_name: "remove-store-item",
   item_id: itemId,
    
  })
})
  .then(response => response.json())
  .then(result => {

    if (result.status === "success") {
      
  showToast(result.message);
  prep1.innerHTML = result.message+". Refeshing the page...";

setTimeout(() =>{
      
      // reload page
  window.location.reload();
 spinner.style.display= "none";  
  prep1.style.display ="none";
 document.getElementById("pinPopup").style.display = "none";
 
 
  },2000);

     } else {
   
   spinner.style.display= "none";  
  prep1.style.display = "none";
   
 showError(result.message,result.error);  
  document.getElementById("pinPopup").style.display = "none";
    
    }

  })
  .catch(error => {
    spinner.style.display= "none";  
  prep1.style.display = "none";
    showError(error,"Ajax Error");  
  document.getElementById("pinPopup").style.display = "none";

  });  
    
    
}


</script>';