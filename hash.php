<?php
$items = [
    "Project"            => "Pr0j3ct12!",
    "Online"             => "0nl1ne!2",
    "Retail_Lt1"         => "R3tai1Lt1",
    "Retail_Notebook"    => "R3tai1NB00k",
    "Distri"             => "D1sTr1"
];

foreach ($items as $label => $value) {
    $hash = password_hash($value, PASSWORD_BCRYPT);
    echo $label . " : " . $value . "\n";
    echo "Hash : " . $hash . "\n\n";
}
?>