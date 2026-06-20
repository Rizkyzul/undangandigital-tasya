<?php
$html = file_get_contents('index.php');

$oldIframe = '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.3294500834986!2d108.569919!3d-6.7295989!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f1d0056315c77%3A0x1d1be4bfa03c8efa!2sPijat%20tradisional%20khusus%20wanita!5e0!3m2!1sen!2sid!4v1780680088224!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';

$newIframe = '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d929.0232241599591!2d108.50201956745958!3d-6.7273067226479615!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6ee1e09ccfe7a9%3A0x992ef605bfd17627!2sJl.%20Lemah%20Abang%2C%20Kabupaten%20Cirebon%2C%20Jawa%20Barat!5e1!3m2!1sid!2sid!4v1781951069723!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';

$html = str_replace($oldIframe, $newIframe, $html);

file_put_contents('index.php', $html);
echo "Map updated.\n";
