<?php

// Img_MM_bg_map

require '../../Game.php';

header('Content-type: image/jpeg');

if (isset($_COOKIE['auth_token']) && !empty($_COOKIE['auth_token'])) {
    $auth_token = $_COOKIE['auth_token'];
    
    $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
    
    if (mysqli_num_rows($query) <= 0) {
        die();
    }
    
    $user = mysqli_fetch_assoc($query);
    
    $stage_data = $user['stage_data'];
    
    $stages = stages_as_array($stage_data);
    
    $img = 'https://eldorado.asako.dev/image/ui/1_mainmenu/mm_bg1.jpg';
    
    if ($stages[19] != 'X' && $stages[19] != 'T') {
        $img = 'https://eldorado.asako.dev/image/ui/1_mainmenu/mm_bg2.jpg';
    }
    
    if ($stages[39] != 'X' && $stages[39] != 'T') {
        $img = 'https://eldorado.asako.dev/image/ui/1_mainmenu/mm_bg3.jpg';
    }
    
    if ($stages[59] != 'X' && $stages[59] != 'T') {
        $img = 'https://eldorado.asako.dev/image/ui/1_mainmenu/mm_bg4.jpg';
    }
    
    if ($stages[79] != 'X' && $stages[79] != 'T') {
        $img = 'https://eldorado.asako.dev/image/ui/1_mainmenu/mm_bg5.jpg';
    }
    
    if ($stages[99] != 'X' && $stages[99] != 'T') {
        $img = 'https://eldorado.asako.dev/image/ui/1_mainmenu/mm_bg6.jpg';
    }
    
    if ($stages[119] != 'X' && $stages[119] != 'T') {
        $img = 'https://eldorado.asako.dev/image/ui/1_mainmenu/mm_bg7.jpg';
    }
    
    if ($stages[139] != 'X' && $stages[139] != 'T') {
        $img = 'https://eldorado.asako.dev/image/ui/1_mainmenu/mm_bg8.jpg';
    }
    
    if ($stages[159] != 'X' && $stages[159] != 'T') {
        $img = 'https://eldorado.asako.dev/image/ui/1_mainmenu/mm_bg9.jpg';
    }
    
    if ($stages[179] != 'X' && $stages[179] != 'T') {
        $img = 'https://eldorado.asako.dev/image/ui/1_mainmenu/mm_bg10.jpg';
    }
    
    if ($stages[199] != 'X' && $stages[199] != 'T') {
        $img = 'https://eldorado.asako.dev/image/ui/1_mainmenu/mm_bg11.jpg';
    }
    
    if ($stages[219] != 'X' && $stages[219] != 'T') {
        $img = 'https://eldorado.asako.dev/image/ui/1_mainmenu/mm_bg12.jpg';
    }
    
    if ($stages[239] != 'X' && $stages[239] != 'T') {
        $img = 'https://eldorado.asako.dev/image/ui/1_mainmenu/mm_bg13.jpg';
    }
    
    if ($stages[259] != 'X' && $stages[259] != 'T') {
        $img = 'https://eldorado.asako.dev/image/ui/1_mainmenu/mm_bg14.jpg';
    }
    
    if ($stages[279] != 'X' && $stages[279] != 'T') {
        $img = 'https://eldorado.asako.dev/image/ui/1_mainmenu/mm_bg15.jpg';
    }
} else {
    $img = 'https://eldorado.asako.dev/image/ui/1_mainmenu/mm_bg1.jpg';
}

echo file_get_contents($img);