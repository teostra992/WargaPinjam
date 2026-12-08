<?php

$publicStorage = __DIR__ . '/../../storage/app/public';

function createPlaceholder($path, $width, $height, $title, $subtitle, $bgHex, $fgHex) {
    $im = imagecreatetruecolor($width, $height);
    
    // Convert hex to rgb
    $r = hexdec(substr($bgHex, 0, 2));
    $g = hexdec(substr($bgHex, 2, 2));
    $b = hexdec(substr($bgHex, 4, 2));
    $bgColor = imagecolorallocate($im, $r, $g, $b);
    imagefilledrectangle($im, 0, 0, $width, $height, $bgColor);
    
    // Accent line
    $accentColor = imagecolorallocate($im, 255, 255, 255);
    imagerectangle($im, 10, 10, $width - 11, $height - 11, $accentColor);
    
    // Draw text
    $font = 5; // Built-in font
    $textR = hexdec(substr($fgHex, 0, 2));
    $textG = hexdec(substr($fgHex, 2, 2));
    $textB = hexdec(substr($fgHex, 4, 2));
    $textColor = imagecolorallocate($im, $textR, $textG, $textB);
    
    $titleLen = strlen($title);
    $x = max(20, (int)(($width - ($titleLen * 9)) / 2));
    imagestring($im, $font, $x, (int)($height / 2 - 15), $title, $textColor);
    
    $subFont = 3;
    $subLen = strlen($subtitle);
    $subX = max(20, (int)(($width - ($subLen * 7)) / 2));
    imagestring($im, $subFont, $subX, (int)($height / 2 + 15), $subtitle, $textColor);
    
    imagejpeg($im, $path, 90);
    imagedestroy($im);
}

// Default profile
createPlaceholder("$publicStorage/profil-pic/default.jpg", 300, 300, "WARGA", "FOTO PROFIL", "1e293b", "f8fafc");

// Default barang cover
createPlaceholder("$publicStorage/cover-buku/book-default-cover.jpg", 400, 300, "WARGAPINJAM", "Fasilitas Warga", "0f172a", "38bdf8");

// Seeded items
createPlaceholder("$publicStorage/cover-buku/tenda.jpg", 400, 300, "TENDA PESTA", "4x6 Meter Canopy", "1e3a8a", "ffffff");
createPlaceholder("$publicStorage/cover-buku/kursi.jpg", 400, 300, "KURSI LIPAT", "Set 20 Unit Futura", "065f46", "ffffff");
createPlaceholder("$publicStorage/cover-buku/bor.jpg", 400, 300, "BOR LISTRIK", "Bosch GSB 550", "991b1b", "ffffff");
createPlaceholder("$publicStorage/cover-buku/genset.jpg", 400, 300, "GENSET LISTRIK", "Honda 3500W Silent", "854d0e", "ffffff");
createPlaceholder("$publicStorage/cover-buku/fogging.jpg", 400, 300, "FOGGING NYAMUK", "Tasco KB-250 DBD", "155e75", "ffffff");
createPlaceholder("$publicStorage/cover-buku/sound.jpg", 400, 300, "SOUND SYSTEM", "Baretone 15\" + 2 Mic", "581c87", "ffffff");
createPlaceholder("$publicStorage/cover-buku/tangga.jpg", 400, 300, "TANGGA LIPAT", "Krisbow 3.8M Teleskopik", "374151", "ffffff");
createPlaceholder("$publicStorage/cover-buku/potong_rumput.jpg", 400, 300, "POTONG RUMPUT", "Stihl FR-3001 Gendong", "166534", "ffffff");
createPlaceholder("$publicStorage/cover-buku/tensi.jpg", 400, 300, "MEDIS & P3K", "Omron Digital + Kit", "9f1239", "ffffff");

echo "IMAGES_GENERATED\n";
