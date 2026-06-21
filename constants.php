<?php

// constants
$root = $_SERVER["DOCUMENT_ROOT"];
// $config is already loaded in dbcon, just extract constants directly. 
$hurl = $config["data"]["hurl"];
$dirgen =$config["data"]["dirgen"];
$manager = $config["data"]["manager"];
$mktdir =$config["data"]["mktdir"];
$asstmktdir = $config["data"]["asstmktdir"];
$salesrep = $config["data"]["salesrep"];
$storekeeper = "Store Keeper";
$site = $config["data"]["site"];
$site2 = $config["data"]["site2"];
$siteEmail = $config["data"]["siteEmail"];
$siteName = $site;
$authorized =[$dirgen,$manager,$mktdir,$salesrep,$asstmktdir];
$appointers = [$dirgen,$manager];

$adminCats = collect_table_data($conn,"admins","","admin_cat");

$naira = "₦";
$dollar = "💲";
$dollarsack ="💰";
$euro = "€";
$pounds = "£";
$naira = $pounds; 
