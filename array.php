<?php
$arr =["anjana", "aayush", "anusha" ,"kritika" ];
$arr2=[
    "name" => "anjana",
    "age" => 20,
    "address" => "manigarm"
];

// echo $arr[0];
foreach ($arr as $value){
    echo $value ."<br>";
}
foreach ($arr2 as $key => $value) {
    
  //  echo $key . " : "  . $value . "<br>";
  $arr3[$key] = $value;


}

foreach ($arr3 as $key => $value) {
    echo $key . " : "  . $value . "<br>";
}
?>