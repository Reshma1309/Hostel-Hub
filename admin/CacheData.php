<?php
echo "Cache Data";
if (isset($_COOKIE['user_id'])) {
    echo "User ID: " . $_COOKIE['user_id'];
} else {
    echo "Cookie not set.";
}

?>

