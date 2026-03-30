<?php


$cacheFile = 'user.txt';


    if (file_exists($cacheFile)) {
        unlink($cacheFile); // Delete the cache file
        echo "Cache file cleared.";
    } else {
        echo "No cache file found to clear.";
    }



?>