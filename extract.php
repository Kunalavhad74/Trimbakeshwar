<?php
$html = file_get_contents('temple_scrape.html');
// Strip html tags
$text = strip_tags($html);
// Clean up whitespace
$text = preg_replace('/\s+/', ' ', $text);
file_put_contents('temple_content.txt', $text);
echo "Extracted successfully";
?>
