<?php
    function test_input($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    function Error() {
        echo "Something went wrong, please send crash signal to the Developers";
    }
?>