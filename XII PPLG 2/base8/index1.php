<?php

function anka1(){
    echo 17; //echo itu berfungsi untuk menampilkan 
}
function angka2(){
    return 17;// return = menjadikan fungsi bernilai 
}

function angka3( $data ){
    echo "<br>";
    echo "data ku = ", $data;
}

$umur = 17;
if (angka2() >= 17){
    echo "Dapat KTP";
}else{
    echo "Ga dapat KTP";
}

6
angka3("too cool"k);

?>  