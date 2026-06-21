<?php

require 'page_init.php';

head("$site Our Contact","$site | Our Contact","contact"); //add header 


echo '<style>
/* Card Container & Animation */
.content-card {
    position: relative;
    padding: 10px;
    margin: 20px 0;
    border: 1px solid #ddd;
    border-radius: 8px;
    background: #fff;
    opacity: 0;
    transform: translateY(50px);
    transition: all 0.6s ease-out;
}

.content-card h3{
    
   text-align:center; 
    
}

.content-card p{
    text-align:justify;
    font-size:12px;
    margin-top:8px;
}

.content-card.active {
    opacity: 1;
    transform: translateY(0);
}

.admin-controls {
    position: relative; /* Changed from absolute to context-aware */
    display: inline-block;
    gap:20px;
}


.menu-options {
    position: relative;
    right: 10%;
    bottom: 10px; 
    background: #fff;
    border: 1px solid #ccc;
    padding: 10px;
    display: none;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    z-index: 1000; 
    border-radius: 4px;
    width: 70px;
    gap:15px;
    cursor:pointer;
}


.menu-options a:hover{
   background: rgb(150,150,100); 
   padding:5px;
}


.ellipsis {
    cursor: pointer;
    font-size: 20px;
    font-weight: bold;
    color: #555;
    position:relative;
    left:10%;
}


.fa-trash{
    color:rgb(250,100,50);
    
}
.fa-pen-to-square{
    color:rgb(100,200,250);
    
}
/* Media Grid */
.media-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 15px;
    margin-top: 15px;
}

.media-container img, .media-container video, .media-container audio {
    width: 100%;
    height: auto;
    border-radius: 4px;
}



.item-slider{
    position:relative;
    overflow:hidden;
    margin-top:5px;
    height:355px;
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
.slide img{
    width:100%;
    height:300px;
}

#email, #number{
  text-align:center;

}


</style>';

 

$params = collect_table_data1($conn, "siteparameters", "parameter", "contact", "s", "id ASC");
echo '<section class ="section">
<h2>Our Contact</h2>';

foreach ($params as $param):
    // Prepare variables for cleaner output
    $id = $param['id'];
    $heading = htmlspecialchars($param["heading"]);
    $content = nl2br(htmlspecialchars($param["contents"]));
    $images = convert_to_array($param["images"]);
    $media = convert_to_array($param["media"]);
    $mediatype = convert_to_array($param["media_type"]);


    // Check admin status once
 $showAdmin = (isset($_SESSION["admin_id"]) && isset($_GET["manage_parameters"]));

    // Build the admin HTML snippet
    $adminHTML = $showAdmin ? "
        <div class='admin-controls'>
            <span class='ellipsis' onclick='toggleMenu($id)'>&#8943;</span>
            <div class='menu-options' id='menu-$id'>
                <a href='/admin/siteparameters?update_site_parameters=contact&param_id=$id'><i class='fa-solid fa-pen-to-square'></i></a>
                <a href='#' data-id=$id data-param=contact class='del-params'><i class='fa-solid fa-trash'></i></a>
            </div>
        </div>" : "";

$mediaHTML = "";

$allMedia = !empty($images) || !empty($media);

if ($allMedia) {
$filepath = $_SERVER["DOCUMENT_ROOT"].'/images/parameters/';
 
    $mediaHTML .= "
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
     
       $mediaHTML .= "
           <div class='slide'>
         <a href='/images/parameters/$img' target='_blank'><img src='/images/parameters/$img' alt='Media' loading='lazy'></a>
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

            $mediaHTML .= "
                <div class='slide'>
                   <video controls>
                        <source src='/images/parameters/$medi'>
                    </video>
                </div>";

        } else {

            $mediaHTML .= "
                <div class='slide'>
                    <audio controls>
                        <source src='/images/parameters/$medi'>
                    </audio>
                </div>";
        }
    }

    $mediaHTML .= "
        </div>

        <button class='slide-btn next-btn'>
            <i class='fas fa-chevron-right'></i>
        </button>

    </div>";
}



$contactType = validate_contact_type($content);

$paragraph = "";
if($contactType === "email"){
  
  $paragraph = "<p id='email'>
  <i class='fa-solid fa-envelope'></i>
  $content
 </p>";
    
}
elseif($contactType === "number"){
    
    $paragraph = "<p id='number'>
  <i class='fa-brands fa-whatsapp'></i>
  $content
 </p>";  
    
}
else{
    
    $paragraph = "<div id='address'>

    <iframe
        width='100%'
        height='250'
     style='border:0;border-radius:10px;margin-top:5px;'
     loading='lazy'
        allowfullscreen
        src='https://maps.google.com/maps?q=<?=$content?>&t=&z=15&ie=UTF8&iwloc=&output=embed'>
    </iframe>

 <p>$content</p>
 </div>";  
    
}

    // Output the complete card using Heredoc
    echo <<<HTML
   <div class='content-card' id='item-$id'>
       
        <h3>$heading</h3>
         $paragraph
         $mediaHTML
         $adminHTML
    </div>
HTML;

endforeach;
echo '</section>';

require 'script_errors.php';
require 'delete_params.php';

Addfooter($site2);
?>

<script>
// Track the currently open menu
let activeMenu = null;

function toggleMenu(id) {
    const menu = document.getElementById('menu-' + id);
    
    // If there is an active menu and it's not the one we just clicked, close it
    if (activeMenu && activeMenu !== menu) {
        activeMenu.style.display = 'none';
    }

    // Toggle the clicked menu
    if (menu.style.display === 'flex') {
        menu.style.display = 'none';
        activeMenu = null;
    } else {
        menu.style.display = 'flex';
        activeMenu = menu;
    }
}

// Close menus when clicking anywhere else on the window
window.addEventListener('click', (event) => {
    // Check if the click target is NOT an ellipsis
    if (!event.target.classList.contains('ellipsis')) {
        if (activeMenu) {
            activeMenu.style.display = 'none';
            activeMenu = null;
        }
    }
});

// Intersection Observer for Slide-in Animation
document.addEventListener("DOMContentLoaded", () => {
    const observerOptions = {
        threshold: 0.1 
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            } else {
                // Fades out when scrolling up/out of view
                entry.target.classList.remove('active');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.content-card').forEach(card => {
        observer.observe(card);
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