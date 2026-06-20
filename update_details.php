<?php
$html = file_get_contents('index.php');

// Remove Akad Nikah block
$html = preg_replace('/<!-- acara 1 -->.*?<!-- end acara 1 -->/is', '', $html);

// Now in the rest of the acara block (acara 2), update dates and address
// Wait, I will just str_replace on the whole document for the address because there's also the map section!
$html = str_replace('Jl. Pegajahan Km. Mandalangan RT 08/02 No. 312', 'Jln. lemah abang, Blok Pesukunan RT/012 RW/003, Desa Megu Gede, Kecamatan Weru, Kabupaten Cirebon.', $html);

// Update Cover Date
$html = str_replace('30 . 08 . 26', '05 . 09 . 26', $html);

// The Acara 2 has:
// <h2 ...>30</h2>
// <p ...>Minggu</p>
// <p ...>Agustus</p>
// <p ...>2026</p>
// Let's do a preg_replace to specifically target the date inside Acara 2
$html = preg_replace('/<h2([^>]*)>30<\/h2>\s*<div([^>]*)>\s*<p([^>]*)>Minggu<\/p>\s*<p([^>]*)>Agustus<\/p>/is', '<h2$1>05</h2> <div$2> <p$3>Sabtu</p> <p$4>September</p>', $html);

// Let's check if the generic Save The Date string exists
$html = str_replace('30 Agustus 2026', '05 September 2026', $html);

// Write back
file_put_contents('index.php', $html);
echo "Details updated.\n";
