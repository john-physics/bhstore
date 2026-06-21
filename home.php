<?php
require 'page_init.php';

head("$site Home Page","$site | Home Page","Home"); //add header 

echo '<style>

.main-container{
    padding:20px;
    width: 100%;
    max-width: 900px;
    margin:auto;
}


.item-slider{
    position:relative;
    overflow:hidden;
    margin-top:5px;
}

.slider-track{
    display:flex;
    transition:transform .4s ease;
}

.slide{
    min-width:100%;
    flex-shrink:0;
    text-align:center;
}

.slide img,
.slide video{
    width:100%;
    display:block;
    border-radius:8px
   
}
.slide video{
    
  width:80%;
  height:300px;
  margin:0 auto;
}
.slide audio{
    width:90%;
    margin:20px auto;
}


</style>';



//DEFAULT CATEGORY
echo '<div class="category-wrapper">';


$available = available_cats($conn);
$current_category = null_check($_GET["category"],$available[0]);

$categories = collect_table_data1($conn,"variables","type","item_categories","s","id DESC","catkey");

foreach($categories as $category){

    $active = ($current_category == $category) ? "active" : "";
$categoryname = get_category_details($conn,$category,"name");

    echo '
    <a class="category-link '.$active.'" 
       href="?category='.urlencode($category).'">
       '.$categoryname.'
    </a>
    ';
}

echo '</div>

<div class="main-container">';

// Retrieve items from database 
$def_orderNum = default_order_number();
$categoryId = get_category_details($conn,$current_category,"id");

$items = collect_table_data1($conn,"items","category",$categoryId,"s","id DESC");

if($items && is_array($items)){
 
  echo '<div class="items-grid">';     
  foreach ($items as $item){
      
    $title = $item["title"];
    $desc = $item["description"];
    $price = $item["price"];
   $order_num= $item["order_number"];
  $datepoted = timeAgo($item["dateposted"],"D d/m/Y h:i A");
   $images = convert_to_array($item["images"]);
   $item_Id = $item["id"];
   $likes = $item["likes"];
  $media = $item["media"];
  $mediatype = $item["media_type"];  
      
 if(use_one_number($conn) && !empty($def_orderNum)){
  $order_num = $def_orderNum;   
 }

 //WHATSAPP MESSAGE

$message = urlencode(
"Hello $site, I want to order this item: ".$item['title']." Price: ".$item['price']
);


echo '<div class="item-card">
    <!-- IMAGE SLIDER -->
    <div class="item-slider">
      <button class="slide-btn prev-btn">
        <i class="fas fa-chevron-left"></i>
        </button>

   <div class="slider-track">';
$filepath = $_SERVER["DOCUMENT_ROOT"].'/images/items/';
 
 foreach($images as $image){

$targetfile = $filepath.$image;
if(!is_file($targetfile)){
    continue;
}

 echo "<div class='slide'>
         <a href='/images/items/$image' target='_blank'><img src='/images/items/$image' alt='Media' loading='lazy'></a>
            </div>";
}

if($media && $mediatype ==="video"){
    
   echo "<div class='slide'>
           <video controls>
          <source src='/images/items/$media'>
                  </video>
                </div>";
  
}
elseif($media && $mediatype === "audio"){
    
echo "<div class='slide'>
         <audio controls>
          <source src='/images/items/$media'>
           </audio>
           </div>";   
    
}


echo '</div>
  <button class="slide-btn next-btn">
    <i class="fas fa-chevron-right"></i>
        </button>
    </div>';


  echo '<!-- CONTENT -->
    <div class="item-content">
  <h3 class="item-title">'.$title.'</h3>
 <p class="item-description">'.$desc.'</p>

<div class="price-order">
  <div class="item-price">'.$naira .number_format($price,2).'</div>
  <a class="order-btn"
    href="https://wa.me/'.$order_num.'?text='.$message.'" target="_blank">
      <i class="fab fa-whatsapp"></i>
               Order Now
            </a>
       </div>

      <div class="item-footer">

    <div class="post-date">
       <i class="fas fa-calendar"></i>
            '.$datepoted.'
            </div>

            <button class="like-btn">
                <i class="fas fa-thumbs-up"></i>
                <span class="like-count">
                '.$likes.'
                </span>
            </button>
        </div>
    </div>
    </div>';

  }

echo '</div>';  
  
}
else{
 //No item found for the selected category 


echo '<div class="no-item-box">
    <h3>No Item Found</h3>
    <p>
        Sorry, there are currently no items available in the selected category.
        Please try another category below.
    </p>
    <div class="available-cats">';

    foreach($available as $category){
  $categoryname = get_category_details($conn,$category,"name");
     echo '<a href="?category='.urlencode($category).'">
            '.$categoryname.'
            </a>';
        }

   echo '</div>
</div>'; 
 
}

echo '</div>';



Addfooter($site2);
?>

<script>


// ITEM SLIDER
/*

document.querySelectorAll(".item-slider").forEach((slider)=>{

    const track = slider.querySelector(".slider-track");
    const images = slider.querySelectorAll("img");

    const prevBtn = slider.querySelector(".prev-btn");
    const nextBtn = slider.querySelector(".next-btn");

    let index = 0;

    function updateSlider(){

        track.style.transform = `translateX(-${index * 100}%)`;

    }

    nextBtn.addEventListener("click",()=>{

        index++;

        if(index >= images.length){
            index = 0;
        }

        updateSlider();

    });

    prevBtn.addEventListener("click",()=>{

        index--;

        if(index < 0){
            index = images.length - 1;
        }

        updateSlider();

    });

});

*/

/* ============================================
SLIDE IN / OUT ON VIEW
============================================ */

const cards = document.querySelectorAll(".item-card");

const observer = new IntersectionObserver((entries)=>{

    entries.forEach((entry)=>{

        if(entry.isIntersecting){

            entry.target.classList.add("show");

        }else{

            entry.target.classList.remove("show");

        }

    });

},{
    threshold:0.15
});

cards.forEach((card)=>{
    observer.observe(card);
});

/* ============================================
LIKE BUTTON
============================================ */

document.querySelectorAll(".like-btn").forEach((btn)=>{

    btn.addEventListener("click",()=>{

        btn.classList.toggle("active");

        let countElement = btn.querySelector(".like-count");

        let count = parseInt(countElement.innerText);

        if(btn.classList.contains("active")){

            count++;

        }else{

            count--;

        }

        countElement.innerText = count;

    });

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

</body>
</html>