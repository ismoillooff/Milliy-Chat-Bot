<?php
header("Content-type: application/json");

function api_key($key){
    $servername = getenv("DB_SERVER") ?: "";
    $username = getenv("DB_USERNAME") ?: "";
    $password = getenv("DB_PASSWORD") ?: "";
    $sql_name = getenv("DB_NAME") ?: "";
    $db = new mysqli($servername, $username, $password, $sql_name);
    $result = mysqli_query($db, "SELECT * FROM users WHERE api_key = '$key'");
    $row = mysqli_fetch_assoc($result);
    if($row){
        return true;
    }else{
        return false;
    }
}

$api_key = $_GET['key'];
$key = api_key($api_key);

$type = $_GET['type'];
$soni = $_GET['count'];


if(!$key==true){
    if($type=="crypto"){
        $url = 'https://api.cryptorank.io/v0/coins?locale=en&lifeCycle=traded';
        $response = file_get_contents($url);
        $a = json_decode($response,true);
        if($soni){
            $soni = $soni;
        }else{
            $soni = 100;
        }
        for($i=0; $i<$soni; $i++){
                $name = $a['data'][$i]['name'];
                $symbol = $a['data'][$i]['symbol'];
            if($symbol == "USDT" or $symbol == "TON" or $symbol == "NOT" or $symbol == "SOL" or $symbol == "LTC" or $symbol == "BTC" or $symbol == "ETH" or $symbol == "BNB"){
                $name = $a['data'][$i]['name'];
                $symbol = $a['data'][$i]['symbol'];
                $price = $a['data'][$i]['price']['USD'];
                //$image = $a['data'][$i]['image']['native'];
                $narx = round($price, 5);
                $narxi = explode(".", $narx)[1];
                
                if(strlen($narxi) == 5){
                    $narxie = $narx;
                }elseif(strlen($narxi) == 4){
                    $narxie = $narx."0";
                }elseif(strlen($narxi) == 3){
                    $narxie = $narx."00";
                }elseif(strlen($narxi) == 2){
                    $narxie = $narx."000";
                }elseif(strlen($narxi) == 1){
                    $narxie = $narx."0000";
                }else{
                    $narxie = $narx."00000";
                }
                $data2[] = [
                    'id'=>$a['data'][$i]['rank'],
                    'title' => $name,
                    'symbol' => $symbol,
                    'price' => "$narxie",
                    //'photo' => $image,
                ];
            }
        }
        $data = [
            'status' => true,
            'Developer' => "t.me/Jamoldinov707",
            'Channel' => "t.me/JamoldinovAPI",
            'result' => $data2,
        ];
        echo json_encode($data,200);
        exit();
    }else{
        $json = json_decode(file_get_contents("https://cbu.uz/oz/arkhiv-kursov-valyut/json/"), true);
        $data = [
            'status' => true,
            'Developer' => "t.me/Jamoldinov707",
            'Channel' => "t.me/JamoldinovAPI",
            'result' => $json,
        ];
        echo json_encode($data,200);
        exit();
    }
} else {
    $data = [
        'status' => false,
        'Developer' => "t.me/Jamoldinov707",
        'Channel' => "t.me/JamoldinovAPI",
        'message' => "Key topilmadi",
        'message_en' => "Key Not Found"
    ];
    echo json_encode($data,200);
    exit();
}
/*
if($type == "crypto"){
    if($page){
        $crypto = file_get_contents("https://cryptorank.io?page=$page&rows=50");
    }else{
        $crypto = file_get_contents("https://cryptorank.io?rows=50");
    }
    $data = [];
    for($i=1; $i<60; $i++){
        $one = explode('<tr class="sc-7ff8d1ea-0 kuuWTw init-scroll">', $crypto)[$i];
        $one = explode('<tr class="sc-7ff8d1ea-0 kuuWTw init-scroll">', $one)[0];
        $title = explode('class="sc-50f3633f-0 sc-458805bb-0 duSxXy jBmRfF sc-77da7dd7-4 fhPlWm">', $one)[1];
        $title = explode('</p>',$title)[0];
        $short = explode('<span class="sc-50f3633f-0 eEpKHS">', $one)[1];
        $short = explode('</span', $short)[0];
        $price = explode('<p class="sc-50f3633f-0 sc-28f598be-1 jXsWTV nZrBG">$ ', $one)[1];
        $price = explode('</p>', $price)[0];
        $photo = explode('width="32" height="32" size="32" src="', $one)[1];
        $photo = explode('"', $photo)[0];
        $change = explode('<td class="sc-67ec7576-0 bwSdbV sc-27c0a533-0 hkZqlq"><span class="sc-50f3633f-0 sc-92cddc74-0 glCbMx koiTCg">', $one)[1];
        $change = explode('</span>', $change)[0];
       if($title){
            $data[] = [
                'id'=>$i,
                'title' => $title,
                'symbol' => $short,
                'price' => "$price $",
                'change_last_day' => $change,
                'photo' => $photo,
            ];
       }
    }
    $data = [
        'status' => true,
        'Developer' => "t.me/Jamoldinov707",
        'result' => $data
    ];
    echo json_encode($data,200);
    exit();
}
*/
