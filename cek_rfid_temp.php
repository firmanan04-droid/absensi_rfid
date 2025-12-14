<?php
// Membaca file cache agar Admin tidak perlu ketik manual
$file = "cache_rfid.txt";
if (file_exists($file)) {
    echo file_get_contents($file);
} else {
    echo "-";
}
?>