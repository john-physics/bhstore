<?php

function validate_contact_type($content){
    
 $contents = convert_to_array($content);
 $validnumber = 0;
 $validemail = 0;

 foreach ($contents as $cont){
  
 if(validate_user_email($cont)){
   $validemail++;  
 } 
 
  if(validate_number($cont)){
   $validnumber++;  
   }    
 }
 
  
  if(count($contents) === $validemail){
   $contact = "email"; 
  }
 elseif(count($contents) === $validnumber){
   $contact= "number";  
 }
 else{
   $contact = "address";   
 }
  
return $contact;  
 
}


function validate_number_email($input){
 
 $inputs = convert_to_array($input);
 $validInputs=0;
 foreach ($inputs as $input){
  if(validate_user_email($input) || validate_number($input)){
  $validInputs++;    
      
  } 
 }
 
 if(count($inputs) === $validInputs){
  return true;   
 }
 else{
 return false;   
 }
}

function textContainsEmojis($text) {
    // \p{Extended_Pictographic} covers modern emojis
    // \p{So} covers other symbols that are typically non-latin
 /**
 * Detects if a string contains emojis or symbols that are 
 * incompatible with latin1 database storage.
 * * @param string $text
 * @return bool
 */
 
    return (bool) preg_match('/[\x{1F600}-\x{1F64F}\x{1F300}-\x{1F5FF}\x{1F680}-\x{1F6FF}\x{1F900}-\x{1F9FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}\p{Extended_Pictographic}\p{So}]/u', $text);
}


function site_parameters(){

 
$parameters = [
    
    "aboutus" => "About Us",
    "privacy" => "Privacy Policy",
    "terms" => "Terms & Conditions",
    "services" => "Our Services",
    "contact" => "Our Contact",
    
    ];


 return $parameters;   
    
}


function use_one_number($conn){

  $settings = collect_user_data($conn,"variables","type","one_wa4_orders","s");
  
  $settingsValue = trim(strtolower(($settings["value"]))); 
    
 if($settingsValue == "on"){
   return true; //send all orders to default_order_number
 }   
  else{
      
      return false;
  }
    
    
}

function available_cats($conn){
    
 $cats = collect_table_data1($conn,"variables","type","item_categories","s","","catkey");
 $available = []; 
 foreach ($cats as $cat){
     
  $catId = get_category_details($conn,$cat,"id");
  if(check_exist($conn,"items","category",$catId,"s")){
      
  $available[] = $cat;    
      
  }
 } 
  
return $available;  
    
}
function alllow_other_admins($conn){
 
  $settings = collect_user_data($conn,"variables","type","other_admin_posts","s");
  
  $settingsValue = trim(strtolower(($settings["value"]))); 
    
 if($settingsValue == "on"){
   return true; //alllow_other_admins to post items   
 }   
  else{
      
      return false;
  }
    
}
function get_category_details($conn,$category,$returntype){

if(is_numeric($category)){
    
 $catcol = "id";
}
else{
 $catcol = "catkey";
}

 $cat = collect_user_data2($conn,"variables","type",$catcol,"item_categories",$category,"ss");

 $categoryname = null_check($cat["value"],"Others");
$categoryId = null_check($cat["id"],null); 
$categorykey = null_check($cat["catkey"],null); 


$name_Id = [
    "name" => $categoryname,
    "id" => $categoryId,
    "catkey" => $categorykey
    
    ];

if($returntype == "name"){
 return $categoryname;    
}
elseif($returntype == "id"){
 return $categoryId;   
 }
 
 elseif($returntype == "name_id"){
  
    return $name_Id;
 }
 else{
    return null;
 }
}

function get_admin_name($conn, $admin_id){

    $sql = "SELECT surname, othernames 
            FROM admins 
            WHERE admin_id = ? 
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);

    if(!$stmt){
        return null;
    }

    mysqli_stmt_bind_param($stmt, "i", $admin_id);

    mysqli_stmt_execute($stmt);

  $result = mysqli_stmt_get_result($stmt);

   $row = mysqli_fetch_assoc($result);

    if($row){

        $adminName = $row["surname"]." ".$row["othernames"];

        return $adminName;
    }

    return null;
}
 
function default_order_number(){
  global $conn;
  
 $number = null;
 $wanum = collect_user_data($conn,"variables","type","default_wa_number","s");
 if($wanum){
     
 $number= null_check($wanum["value"],null);  
 }
 
 return $number;
    
}

function variable_contain_items($conn,$cat_id){
    
  if(check_exist($conn,"items","category",$cat_id,"s")){
  // category contain atleast 1 item  
   return true;   
      
   } 
  
 return false;//no items found 
    
}

function normalize_user_name($username,$normalizer){
    
  $username = strtolower($username);
  $normalizer = strtolower($normalizer);
  
  if($normalizer == "ucwords"){
   $username = ucwords($username); 
  }
  
  elseif($normalizer == "ucfirst"){
      $username = ucfirst($username);
  }
  
  
  elseif($normalizer == "upper"){
      $username = strtoupper($username);
  }
 
  elseif($normalizer == "lower"){
      $username = strtolower($username);
  }
  else{
   //Default
    $username = ucwords($username);   
      
  }
  
  
   return trim($username);
    
}

function table_contains_data($conn, $table) {

    // Prevent SQL injection through table name
    $table = trim($table);

    if (empty($table)) {
        return false;
    }

    // Check if at least one row exists
$query = "SELECT 1 FROM `$table` LIMIT 1";
$result = mysqli_query($conn, $query);

  if ($result && mysqli_num_rows($result) > 0) {
        return true;
    }

    return false;
}

function remove_from_array($value = null, $array = null){

    // Ensure array is valid
    if ($array === null) {
        return [];
    }

    // Convert non-array into array
    $result = is_array($array) ? $array : [$array];

    // Convert value into array for uniform handling
    $values = is_array($value) ? $value : [$value];

    // Remove all matching values
    $result = array_filter(
        $result,
        fn($item) => !in_array($item, $values, true)
    );

    // Reset indexes
    return array_values($result);
}

function log_errors($errorname,$request,$error){
    
 $errorfile = $errorname.".log";
 $errorSavePath = $_SERVER["DOCUMENT_ROOT"] . "/logs";

if(!is_dir($errorSavePath)){

   mkdir($errorSavePath, 0755, true);
}

$logFile = $errorSavePath."/".$errorfile;

$logMessage = "

[" . date("Y-m-d h:i:s A") . "]

ERROR Name: ".strtoupper($errorname)."

REQUEST: $request

ERROR DESCRIPTION: $error

==================================================

";

if(file_put_contents($logFile,$logMessage, FILE_APPEND)){
    
    return true;
} 
    
  else{
      return false;
  }  
}

function pluralize($word, $count = 2){

    // Singular
    if($count == 1){
        return $word;
    }

    // Irregular plurals
    $irregular = [

        "man" => "men",
        "woman" => "women",
        "child" => "children",
        "person" => "people",
        "mouse" => "mice",
        "goose" => "geese",
        "tooth" => "teeth",
        "foot" => "feet",
        "ox" => "oxen",
        "cactus" => "cacti",
        "focus" => "foci",
        "fungus" => "fungi",
        "nucleus" => "nuclei",
        "syllabus" => "syllabi",
        "analysis" => "analyses",
        "diagnosis" => "diagnoses",
        "thesis" => "theses",
        "crisis" => "crises",
        "phenomenon" => "phenomena",
        "criterion" => "criteria",
        "datum" => "data"

    ];

    // Check irregular words
    $lower = strtolower($word);

    if(isset($irregular[$lower])){

        $plural = $irregular[$lower];

        // Preserve first letter capitalization
        if(ctype_upper($word[0])){
            $plural = ucfirst($plural);
        }

        return $plural;
    }

    // Words ending with consonant + y
    if(preg_match('/[^aeiou]y$/i', $word)){
        return substr($word, 0, -1) . "ies";
    }

    // Words ending with s, x, z, ch, sh
    if(preg_match('/(s|x|z|ch|sh)$/i', $word)){
        return $word . "es";
    }

    // Words ending with f or fe
    if(preg_match('/(f|fe)$/i', $word)){

        if(substr($word, -2) == "fe"){
            return substr($word, 0, -2) . "ves";
        }

        return substr($word, 0, -1) . "ves";
    }

    // Default plural
    return $word . "s";
}

function admin_titles(){
  
  $titles = ['Mr.','Mrs.','Miss.','Dr.','Prof.','Pst.','Fr.','Rev.','Rev. Dr.','Rev. Fr.','Dr. Mrs.','Dr. Miss.','Prof. Mrs.','Prof. Miss.','Pst. Mrs.','Pst. Dr.'];
    
 
return $titles;

}

function validate_phone_number($phone) {

    // Remove spaces, brackets, hyphens
    $phone = preg_replace('/[\s\-\(\)]/', '', $phone);

    // Remove leading +
    $digits_only = ltrim($phone, '+');

    // Ensure digits only
    if (!ctype_digit($digits_only)) {
        return false;
    }

    // Normalize formats
    if (preg_match('/^0\d{10}$/', $phone)) {
        return true;
    }

    if (preg_match('/^234\d{10}$/', $phone)) {
        return true;
    }

    if (preg_match('/^\+234\d{10}$/', $phone)) {
        return true;
    }

    return false;
}

function inser_into_queue($msg){
   global $conn,$DateTime; 
    
  $name = $msg["name"];
  $email = $msg["email"];
  $msg_subj = $msg["subject"];
  $msg_body = $msg["body"];
  $attach = $msg["attach"]??null;
  
 $EmailData = [
     "conn" => $conn,
     "table" => "mail_queue",
     "cols" => ['recipient_name','recipient_email','subject','message','attachment','created_at'],
     "vals" => [$name,$email,$msg_subj,$msg_body,$attach,$DateTime],
     "params" => 'ssssss'
     ];

$queue = insert_user_data($EmailData);
    
return $queue;
    
}

function addBtn($btn,$dir,$id="addbtn"){


 echo '<a class="addbtn" id="'.$id.'" href="'.$dir.'">'.$btn.'</a>
 
 <style>
 .addbtn {
   position:relative;
   top:10px;
   padding:5px;
   border-radius:10px;
    color:white;
    background: rgb(200,50,50);
    cursor:pointer;
    display:flex;
    flex-direction:column;
    align-items:center;
    text-decoration:none;
    margin:20px;
 }
 </style>';
   
}

function addTableBtn($btns){

 echo '<div class="table_btn">';
 
 if(is_array($btns)){
 
  foreach ($btns as $btn){
   $btnName = $btn["btn_name"];
   $btnDir = $btn["btn_dir"];
   $btnId = $btn["btn_id"];
   $att1 = $btn["btn_att1"];
   $att2 = $btn["btn_att2"];
   $attv1 = $btn["btn_attv1"];
   $attv2 = $btn["btn_attv2"];
    
  if(!$btnId){
      $btnId = "view_ass";//default btn Id
  }
  
 if(!$att1){
     $att1 = "data-id";
 }
  
  if(!$att2){
     $att2 = "data-name";
 } 
 
  echo ' <a id="'.$btnId.'" href="'.$btnDir.'" '.$att1.'="'.$attv1.'" '.$att2.'="'.$attv2.'">'.$btnName.'</a>';   
      
  }   
    
 }
 echo '</div>
 
 <style>
   .table_btn{
    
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
        width:90px;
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
  

 </style>';
   
}


function Addfooter($site){
    
   $year = date("Y");
 echo '<footer class="footer" id="footer">
     <p>'.$site.' &copy; '.$year.'. All Rights Reserved.</p>
    </footer>';  
    
}

function switch_gender($gender = null, $type = 'pronoun') {
    // Normalize inputs
  
    
 $gender = strtolower(trim($gender ?? ''));
 $type   = strtolower(trim($type ?? ''));

    // Define gender-based comparison list
    $comparison = [
        'pronoun'        => ['male' => 'He', 'female' => 'She'],
        'object'         => ['male' => 'Him', 'female' => 'Her'],
        'possessive_adj' => ['male' => 'His', 'female' => 'Her'],    // e.g., his book
        'possessive_pro' => ['male' => 'His', 'female' => 'Hers'],   // e.g., the book is his
        'reflexive'      => ['male' => 'Himself', 'female' => 'Herself'],
        'noun'           => ['male' => 'Man', 'female' => 'Woman'],
        'title'          => ['male' => 'Mr.', 'female' => 'Ms.'],
        'parent'         => ['male' => 'Father', 'female' => 'Mother'],
        'child'          => ['male' => 'Son', 'female' => 'Daughter'],
        'sibling'        => ['male' => 'Brother', 'female' => 'Sister']
    ];

    // If the type exists in the comparison list
    if (isset($comparison[$type])) {
        $maleWord   = $comparison[$type]['male'];
        $femaleWord = $comparison[$type]['female'];

        if ($gender === 'male') {
            return $maleWord;
        } elseif ($gender === 'female') {
            return $femaleWord;
        } else {
            // Gender is null or unspecified
            return $maleWord . '/' . $femaleWord; // e.g., He/She
        }
    }

    // Unknown type
    return null;
}

function convert_to_array($value){

    // If already an array
    if(is_array($value)){
        return $value;
    }

    // Convert to string
    $value = trim((string)$value);

    // Detect separator
    if(strpos($value, '/') !== false){

        $values = explode("/", $value);

    }
    elseif(strpos($value, '&') !== false){

        $values = explode("&", $value);

    }
    elseif(strpos($value, ',') !== false){

        $values = explode(",", $value);

    }
    elseif(strpos($value, ':') !== false){

        $values = explode(":", $value);

    }
    elseif(phrase_contains($value, 'and')){

        $values = explode("and", $value);

    }
    elseif(strpos($value, ' ') !== false){

        $values = explode(" ", $value);

    }
    else{

        $values = [$value];

    }

    // Trim values and remove empties
    $trimedValues = [];

    foreach($values as $item){

        $trimValue = trim($item);

        if($trimValue !== ''){
            $trimedValues[] = $trimValue;
        }
    }

    return $trimedValues;
}


function std_num($num, $std = 'cc') {

//cc: country Code
//ncc: no country Code
  $clean = preg_replace('/\D/', '', $num);

if ($std === 'cc') {
    
 if (substr($clean, 0, 3) === '234' && strlen($clean) == 13) {
            return $clean;
        }

if (substr($clean, 0, 1) === '0' && strlen($clean) == 11) {
            return '234' . substr($clean, 1);
        }

      
  if (strlen($clean) == 10) {
            return '234' . $clean;
        }

        return null; // invalid number
    }

 
 if ($std === 'ncc') {

  if (substr($clean, 0, 1) === '0' && strlen($clean) == 11) {
            return $clean;
        }

 
  if (substr($clean, 0, 3) === '234' && strlen($clean) == 13) {
            return '0' . substr($clean, 3);
        }


   if (strlen($clean) == 10) {
            return '0' . $clean;
        }

        return null;
    }

    // If $std is unknown
    return null;
}
