<?php
$ch = curl_init("https://google.com");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$output = curl_exec($ch);
if ($output === false) {
    echo "❌ cURL Error: " . curl_error($ch);
} else {
    echo "✅ Internet access works in PHP!";
}
curl_close($ch);
?>
