// reset-cache.php
<?php
foreach (glob(__DIR__ . '/cache/*.cache') as $file) {
    unlink($file);
}
echo "Cache cleared";
