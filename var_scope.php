<?php

    echo "This is example of variable scope in PHP <br>";

    echo"GLOBAL SCOPE <br>";

    $x = 10;

    function globle(){
        echo "inside function it is not working: $x <br>";
    }

    echo "OUTSIDE FUNCTION IT IS WORKING: $x <br><br>";
    globle();

    echo "LOCAL SCOPE <br>";

    function local(){
        $y = 20;
        echo "INSIDE FUNCTION IT IS WORKING: $y <br>";

    }
    echo "OUTSIDE FUNCTION IT IS NOT WORKING: $y <br>";

    local();

    echo "STATIC SCOPE <br>";
    
    function staticscope(){
        static $z = 30;
        echo "INSIDE FUNCTION IT IS WORKING: $z <br>";

        echo "and ALSO INCREMENTING VALUE: " . ++$z . "<br>";
    }
    staticscope();
?>