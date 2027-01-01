<?php


require_once __DIR__ . '/bootstrap.php';
ob_start();
define('API_KEY', getenv('TELEGRAM_BOT_TOKEN') ?: '');

$admin = (int)(getenv('TELEGRAM_ADMIN_ID') ?: 0);

if (!milliy_webhook_authorized(milliy_env('WEBHOOK_SECRET'), $_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}
if (API_KEY === '' || $admin <= 0) {
    http_response_code(503);
    exit('Bot configuration missing');
}
require __DIR__ . '/config.php';

function bot($method,$datas=[]){
    $url = "https://api.telegram.org/bot".API_KEY."/".$method;
    $ch = curl_init();
    curl_setopt($ch,CURLOPT_URL,$url);
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
    curl_setopt($ch,CURLOPT_CONNECTTIMEOUT,5);
    curl_setopt($ch,CURLOPT_TIMEOUT,20);
    curl_setopt($ch,CURLOPT_POSTFIELDS,$datas);
    $res = curl_exec($ch);
    if(curl_error($ch)){
    var_dump(curl_error($ch));
    }else{
    return json_decode($res);
}
}




date_default_timezone_set('Asia/Tashkent');
$soat = date('H:i');
$sana = date("d.m.Y");
$kun = date("d");
$datee = time();

$update = json_decode(file_get_contents('php://input'));

$callback = $update->callback_query;
$data = $callback->data;
$callback_id = $callback->id;
$bcal_bid = $callback->from->id;
$name2 = $callback->from->first_name;
$chat_id2 = $callback->message->chat->id;
$is_premium2 = $callback->from->is_premium;
$message_id2 = $callback->message->message_id;
$datec = $callback->message->date;
$dateec = $callback->message->edit_date;

$bcal_id = $callback->message->business_connection_id;
$bcal_mid = $callback->message->message_id;
$bcal_cid = $callback->message->chat->id;
$bcal_fid = $callback->message->from->id;
$bcal_fname = $callback->message->from->first_name;
$calldice = $callback->message->dice;
$calldicevalue = $callback->message->dice->value;



//Bot api 7.5 Star pay -----------------------------------------------------

$chec = $update->pre_checkout_query;
$chec_id = $chec->id;
$chec_from_id = $chec->from->id;
$chec_from_name = $chec->from->first_name;
$chec_from_username = $chec->from->username;
$chec_from_language = $chec->from->language_code;
$chec_from_is_premium = $chec->from->is_premium;
$chec_currency = $chec->currency;
$chec_total_amount = $chec->total_amount;
$chec_invoice_payload = $chec->invoice_payload;





//biznes angzgavchla -----------------------------------------------------

$biznesc = $update->business_connection;
$biznesc_id = $biznesc->id;
$biznesc_cid = $biznesc->user->id;
$biznesc_name = $biznesc->user->first_name;
$biznesc_username = $biznesc->user->username;
$biznesc_language = $biznesc->user->language_code;
$biznesc_is_premium = $biznesc->user->is_premium;
$biznesc_reply = $biznesc->can_reply;
$biznesc_connect = $biznesc->is_enabled;

$bmessage = $update->business_message;
$bmessage_id = $bmessage->business_connection_id;
$bmessage_text = $bmessage->text;
$bmessage_date = $bmessage->date;
$bmessage_emojitext = $bmessage->entities;
$bmessage_mid = $bmessage->message_id;
$bmessage_fid = $bmessage->from->id;
$bmessage_fid_isp = $bmessage->from->is_premium;
$bmessage_fname = $bmessage->from->first_name;
$bmessage_fusername = $bmessage->from->username;
$bmessage_cid = $bmessage->chat->id;
$bmessage_cid_isp = $bmessage->chat->is_premium;
$bmessage_cname = $bmessage->chat->first_name;
$bmessage_cusername = $bmessage->chat->username;
$btexttypi = $bmessage->entities;
$btexttype = $texttypi[0]->type;
$bharfsoni = $texttype[0]->length;


$edbmessage = $update->edited_business_message;
$edbmessage_id = $edbmessage->business_connection_id;
$edbmessage_text = $edbmessage->text;
$edbmessage_mid = $edbmessage->message_id;
$edbmessage_fid = $edbmessage->from->id;
$edbmessage_fname = $edbmessage->from->first_name;
$edbmessage_fusername = $edbmessage->from->username;
$edbmessage_cid = $edbmessage->chat->id;
$edbmessage_cname = $edbmessage->chat->first_name;
$edbmessage_cusername = $edbmessage->chat->username;

$delbmessage = $update->deleted_business_messages;
$delbmessage_id = $delbmessage->business_connection_id;
$delbmessage_mid = $delbmessage->message_id;
$delbmessage_cid = $delbmessage->chat->id;
$delbmessage_cname = $delbmessage->chat->first_name;
$delbmessage_cusername = $delbmessage->chat->username;






$message = $update->message;
$chat_id = $message->chat->id;
$date = $message->date;
$message_id = $message->message_id;
$username = $message->from->username;
$from_id = $message->from->id;
$new = $message->new_chat_member;
$name = $message->from->first_name;
//$name2 = $message->from->last_name;
$text = $message -> text;


$spayment = $message->successful_payment;
$sp_currency = $spayment->currency;
$sp_total_amount = $spayment->total_amount;
$sp_invoice_payload = $spayment->invoice_payload;
$sp_telegram_payment_id = $spayment->telegram_payment_charge_id;
$sp_provider_payment_id = $spayment->provider_payment_charge_id;



$texttypi = $message->entities;
$texttype = $texttypi[0]->type;
$harfsoni = $texttype[0]->length;
$type = $message->chat->type;
$botusername = "MilliyChatBot";

$photo = $message->photo;
$video = $message->video;
$document = $message->document;
$caption = $message->caption;

$photo_file_id = $photo[0]->file_id;
$video_file_id = $video[0]->file_id;
$document_file_id = $document[0]->file_id;


$botdelmy = $update->my_chat_member;
$botdel = $update->my_chat_member->new_chat_member;
$userstatus = $update->my_chat_member->new_chat_member->status;
$isboti = $update->my_chat_member->new_chat_member->user->is_bot;
$botdelid = $update->my_chat_member->chat->id;
$botdelname = $update->my_chat_member->chat->first_name;
$botdelusername = $update->my_chat_member->chat->username;

$ispremium = $message->from->is_premium;
$webappname = $message->write_access_allowed->web_app_name;
$phonenumber = $message->contact->phone_number;
$azo = (is_file(__DIR__ . "/users.txt") ? file_get_contents(__DIR__ . "/users.txt") : "");
$kanal = "
@ismoillooff";


$resultcc = mysqli_query($connect, "SELECT * FROM milliy WHERE chat_id='$chat_id2'");
$rowcc = mysqli_fetch_assoc($resultcc);
$tarifcc = $rowcc['tarif'];
$balanscc = $rowcc['balans'];
$gptlimitcc = $rowcc['gptlimit'];
$xabarsonicc = $rowcc['xabarsoni'];

$biznesidcc = $rowcc['biznesid'];

$oldatecc = $rowcc['oldate'];
$oxdatecc = $rowcc['oxdate'];

$result = mysqli_query($connect, "SELECT * FROM milliy WHERE chat_id='$chat_id'");
$row = mysqli_fetch_assoc($result);
$id = $row['id'];
$chat_idm = $row['chat_id'];
$step = $row['step'];
$biznesid = $row['biznesid'];
$balans = $row['balans'];				
$referallink = $row['referallink'];
$referalsoni = $row['referalsoni'];
$reply = $row['reply'];
$yozmoqda = $row['yozmoqda'];
$chatgpt = $row['chatgpt'];
$online24 = $row['online24'];
$uchirilgan = $row['uchirilgan'];
$tahrirlangan = $row['tahrirlangan'];
$ispremiumm = $row['ispremium'];
$datem = $row['date'];
$blok = $row['blok'];
$tarif = $row['tarif'];
$oldate = $row['oldate'];
$oxdate = $row['oxdate'];
$xabarsoni = $row['xabarsoni'];
$gptlimit = $row['gptlimit'];
$gptlimitkun = $row['gptlimitkun'];
$vipgpt = $row['vipgpt'];


	



$resultm = mysqli_query($connect, "SELECT * FROM milliy WHERE biznesid='$bmessage_id'");
$rowm = mysqli_fetch_assoc($resultm);
$chat_idm2 = $rowm['chat_id'];
$balansm = $rowm['balans'];	
$replym = $rowm['reply'];
$yozmoqdam = $rowm['yozmoqda'];
$chatgptm = $rowm['chatgpt'];
$datem2 = $rowm['date'];
$tarifm = $rowm['tarif'];
$xabarsonim = $rowm['xabarsoni'];
$oldatem = $rowm['oldate'];
$oxdatem = $rowm['oxdate'];
$gptlimitm = $rowm['gptlimit'];
$gptlimitkunm = $rowm['gptlimitkun'];
$vipgptm = $rowm['vipgpt'];
$bstep = $rowm['step'];
$addsavolm = $rowm['addsavol'];
$tahrirlanganm = $rowm['tahrirlangan'];
$uchirilganm = $rowm['uchirilgan'];
$tariftugashkunim = $rowm['tariftugashkuni'];
$akkbuyruqlarim = $rowm['akkbuyruqlari'];

if(isset($bmessage) and $datee > $oxdatem and $oxdatem != 0){
    //console("$date $oxdatem");
    mysqli_query($connect, "DELETE FROM akk$chat_idm2 WHERE id BETWEEN 11 AND 20");
    mysqli_query($connect, "UPDATE milliy SET balans='0' WHERE chat_id='$chat_idm2'");
    mysqli_query($connect, "UPDATE milliy SET tarif='0' WHERE chat_id='$chat_idm2'");
    mysqli_query($connect, "UPDATE milliy SET xabarsoni='10' WHERE chat_id='$chat_idm2'");
    mysqli_query($connect, "UPDATE milliy SET gptlimit='20' WHERE chat_id='$chat_idm2'");
    mysqli_query($connect, "UPDATE milliy SET oldate='0' WHERE chat_id='$chat_idm2'");
    mysqli_query($connect, "UPDATE milliy SET oxdate='0' WHERE chat_id='$chat_idm2'");
    mysqli_query($connect, "UPDATE milliy SET tariftugashkuni='0' WHERE chat_id='$chat_idm2'");
    bot('sendMessage',[
        'chat_id'=>$bmessage_fid, 
        'text'=>"Salom siz 3 kun ichida balansizngizni to'ldirmaganligingiz uchun oldingi tarifingizdagi imkonyatlar kamaytirildi
        
Imkonyatlarni yana oshirish uchun iltimos balansingizni to'ldiring👇",
        'reply_markup'=>json_encode([
            'inline_keyboard'=>[ 
                [['text'=>"⭐️ Balansni to'ldirish",'callback_data'=>"tariforqaga"]],
            ]
        ])
    ]);
}

if(isset($bmessage_id) and $oxdatem-$datee < 259200 and  $oxdatem != 0 and $tariftugashkunim != 3){
    $qoldi = $oxdatem-$datee;
    $qoldim = (int)round($qoldi/86400);
    bot('sendMessage',[
        'chat_id'=>$bmessage_fid, 
        'text'=>"Salom sizni tarifingiz tugashiga $qoldim kun qoldi balansizngizni to'ldirishni unutmang!
        
Keyingi oy uchun imkonyatlarni saqlab qolish uchun iltimos balansingizni to'ldiring👇",
        'reply_markup'=>json_encode([
            'inline_keyboard'=>[ 
                [['text'=>"⭐️ Balansni to'ldirish",'callback_data'=>"tariforqaga"]],
            ]
        ])
    ]);
    mysqli_query($connect, "UPDATE milliy SET tariftugashkuni='3' WHERE chat_id='$chat_idm2'");
}
$akkxabarsonm = mysqli_query($connect, "SELECT * FROM akk$bmessage_fid");
$akkxabarsonim = mysqli_num_rows($akkxabarsonm);


if(isset($bmessage_id) and $bmessage_fid == $bmessage_cid){
    $resultakk = mysqli_query($connect, "SELECT * FROM akk$chat_idm2 WHERE savoltext='$bmessage_text'");
    if (mysqli_num_rows($resultakk) > 0) {
        if($yozmoqdam){
            bot('sendChatAction',[
                'business_connection_id'=>$bmessage_id,
                'chat_id'=>$bmessage_cid,
                'action'=>"typing",
            ]);
        }
        if($replym){
            $neta = 1;
            while ($rowakk = mysqli_fetch_assoc($resultakk)) {
                $javobakk = $rowakk['javobtext'];
                $javobemojiakk = $rowakk['javobemoji'];
                if($neta == 1){
                    bot('sendMessage',[
                        'business_connection_id'=>$bmessage_id,
                        'chat_id'=>$bmessage_cid,
                        //'message_effect_id'=>"5087137729863484424",
                        'reply_to_message_id' => $bmessage_mid,
                        'disable_web_page_preview' => true,
                        'text'=>"$javobakk",
                        'entities'=>"$javobemojiakk",
                    ]);
                }else{
                    bot('sendMessage',[
                        'business_connection_id'=>$bmessage_id,
                        'chat_id'=>$bmessage_cid,
                        //'message_effect_id'=>"5087137729863484424",
                        'disable_web_page_preview' => true,
                        'text'=>"$javobakk",
                        'entities'=>"$javobemojiakk",
                    ]);
                }
                $neta++;
            }
        }else{
            while ($rowakk = mysqli_fetch_assoc($resultakk)) {
                $javobakk = $rowakk['javobtext'];
                bot('sendMessage',[
                    'business_connection_id'=>$bmessage_id,
                    'chat_id'=>$bmessage_cid,
                    //'message_effect_id'=>"5087137729863484424",
                    'disable_web_page_preview' => true,
                    'text'=>"$javobakk",
                ]);
            }
        }
        //console("$bmessage_text | $javobakk");
    }
}

$resultad = mysqli_query($connect, "SELECT * FROM milliy WHERE chat_id='$admin'");
$rowad = mysqli_fetch_assoc($resultad);
$adbalans = $rowad['balans'];

$resultc = mysqli_query($connect, "SELECT * FROM milliy WHERE chat_id='$bcal_fid'");
$rowc = mysqli_fetch_assoc($resultc);
$idc = $rowc['id'];
$chat_idcm = $rowc['chat_id'];
$balansmc = $rowc['balans'];	

$tahrirlanganmc = $rowc['tahrirlangan'];
$uchirilganmc = $rowc['uchirilgan'];

$vipgptmc = $rowc['vipgpt'];
$chatgptmc = $rowc['chatgpt'];
$replymc = $rowc['reply'];
$yozmoqdamc = $rowc['yozmoqda'];
$akkbuyruqlarimc = $rowc['akkbuyruqlari'];

$tarifmc = $rowc['tarif'];
$stepc = $rowc['step'];
$datecm = $rowc['date'];
$xabarsonimc = $rowc['xabarsoni'];

$akkxabarsonc = mysqli_query($connect, "SELECT * FROM akk$bcal_fid");
$akkxabarsonic = mysqli_num_rows($akkxabarsonc);

/*$akkxabarsonca = mysqli_query($connect, "SELECT * FROM akk0");
$rowakka = mysqli_fetch_assoc($akkxabarsonca)[2];
$javobakka = $rowakka['javobtext'];
echo $javobakka;*/

if(isset($message) and $chat_idm=="" and $type == "private"){
    $chars = '0123456789abcdefghijklmnopqrstuvwxyz0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    for ($i=0; $i<=14; $i++) {
        $randword .= $chars[rand(0, strlen($chars)-1)];
    }
    mysqli_query($connect, "INSERT INTO milliy(chat_id, step, biznesid, balans, referallink, referalsoni, reply, yozmoqda, chatgpt, online24, uchirilgan, tahrirlangan, ispremium, date, oldate, oxdate, blok, tarif, xabarsoni, gptlimit, gptlimitkun, vipgpt, addsavol, tariftugashkuni, akkbuyruqlari) VALUES ('$chat_id', '0', '0', '0', '$randword', '0', '1', '1', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', 20, '0', '0', '', '0', '0')");
    
    $azolar = mysqli_query($connect, "SELECT * FROM milliy");
    $stat = mysqli_num_rows($azolar);
    
    $pazolar = mysqli_query($connect, "SELECT * FROM milliy WHERE ispremium='1'");
    $pstat = mysqli_num_rows($pazolar);
    
    file_put_contents("users.txt", "$azo\n$chat_id");
    if($ispremium){
        $pstat += 1;
        mysqli_query($connect, "UPDATE milliy SET xabarsoni='10' WHERE chat_id='$chat_id'");
        mysqli_query($connect, "UPDATE milliy SET ispremium='1' WHERE chat_id='$chat_id'");
        
        bot("sendMessage",[
        "chat_id"=>$admin,
        "text"=>"👤 Yangi ⭐️Premium aʼzo botga qo'shildi
✅ User: @$username
🆔 userid: <code>$chat_id</code>
✉️ Lichka: <a href='tg://user?id=$chat_id'>$name</a>

👥 Jami ️Premium azolar $pstat ta bo'ldi",
        "parse_mode"=>"html",
        ]);
    }else{
        bot("sendMessage",[
        "chat_id"=>$admin,
        "text"=>"👤 Yangi aʼzo botga qo'shildi
✅ User: @$username
🆔 userid: <code>$chat_id</code>
✉️ Lichka: <a href='tg://user?id=$chat_id'>$name</a>

👥 Jami azolar $stat ta bo'ldi",
        "parse_mode"=>"html",
        ]); 
    }
}


/*if(preg_match("/\/start/i", $text) and $text!="/start start" and $text!="/start"){
        $exe = explode("/start ", $text)[1];
        $result3 = mysqli_query($connect, "SELECT * FROM milliy WHERE referal='$exe'");
        $row3 = mysqli_fetch_assoc($result3);
        $kimu = $row3['chat_id'];
    if(joinchat($chat_id)){

    bot("sendPhoto",[
        "chat_id"=>$chat_id,
        "photo"=>"https://t.me/SendAllChannel/536",
        "caption"=>"Oʻzbekistondagi eng zamonaviy biznes chatbotga xush kelibsiz

Botni ishlatish qoʻllanma:
1. Telegram biznes boʻlimiga kirasiz
2. Chatbotlar boʻlimida @MilliyChatBot deb qidirib ulaysiz
3. Sizga kimdir yozsa unga avto javob berishi uchun /add_message buyrugʻi orqali xabar qoʻshasiz
4. Bot premium emojilarni ham qoʻllab-quvvatlaydi
5. Avto javob berishni chatgpt yoki Gemini boʻlimini yoqish orqali siz offline boʻlganingizda javob beradigan qilsangiz boʻladi
6. USD, TON, NOT, BTC kurs narxlarini bironta chatga /kurs buyrugʻini yuborish orqali bilib olishingiz mumkin
7. Yana boshqa funksiyalarni /settings orqali bilib olishingiz mumkin",
        "parse_mode"=>"html",
        'reply_markup'=>json_encode([
            'inline_keyboard'=>[
                [['text'=>"Пригласит друга👥",'url'=>"https://t.me/share/url?url=https://t.me/$botusername?start=$referal"]],
            ]
        ])
    ]);
        //mysqli_query($connect, "UPDATE milliy SET step='0' WHERE chat_id='$chat_id'");
    }else{
        $result4 = mysqli_query($connect, "SELECT * FROM milliy WHERE chat_id='$chat_id'");
        $row4 = mysqli_fetch_assoc($result4);
        $refbaza = $row4['refbaza'];
        if($refbaza==""){
            mysqli_query($connect, "UPDATE milliy SET kanal='$exe' WHERE chat_id='$chat_id'");
        }
    }
}*/


$result2 = mysqli_query($connect, "SELECT * FROM panel WHERE botadmin='$admin'");
$row2 = mysqli_fetch_assoc($result2);
$admin2 = $row2['botadmin'];
$botholati = $row2['botholati'];
$refmiqdor = $row2['referalmiqdori'];
if($admin2==""){
    mysqli_query($connect, "INSERT INTO panel (botadmin, botholati, referalmiqdori) VALUES ('$admin', 'on','200')");
}

function update($tak){
    global $bmessage_fid, $admin;
    if($tak == "b" and $bmessage_fid == $admin){
        $update2 = file_get_contents('php://input');
        $update3 = json_decode($update2, true); // Decode the JSON
        $update4 = json_encode($update3, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        bot("sendMessage",[
            "chat_id"=>$admin,
            "text"=>"<pre>".$update4."</pre>",
            "parse_mode"=>"html",
        ]);
    }elseif($tak == "u"){
        $update2 = file_get_contents('php://input');
        $update3 = json_decode($update2, true); // Decode the JSON
        $update4 = json_encode($update3, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        bot("sendMessage",[
            "chat_id"=>$admin,
            "text"=>"<pre>".$update4."</pre>",
            "parse_mode"=>"html",
        ]);
    }
}
//update("u");
function console($text){
    global $admin;
    bot('sendMessage',[
        'chat_id'=>$admin,
        'text'=>"$text",
        'parse_mode'=>"html",
    ]);
}
function console2($text){
    bot('sendMessage',[
        'chat_id'=>(int)milliy_env('TELEGRAM_LOG_CHAT_ID', milliy_env('TELEGRAM_ADMIN_ID')),
        'text'=>"$text",
        'parse_mode'=>"html",
    ]);
}
function chaptaraf(){
    global $callback_id;
    bot('answerCallbackQuery', [
        'callback_query_id' => $callback_id,
        'text' => "Bu tugma siz uchun emas!",
        'show_alert' => true,
    ]);
}
function getName($id){
    $getname = bot('getchat',['chat_id'=>$id])->result->first_name;
    if(!empty($getname)){
        return $getname;
    }else{
        return bot('getchat',['chat_id'=>$id])->result->title;
    }
}
function joinchat($id){
    global $kanal, $botusername;
    $ex = explode("\n",$kanal);
    if($kanal == ""){
        return true;
    }else{
        for($i=1;$i<=sizeof($ex)-1;$i++){
            $first_line = $ex[$i];
            $url = $first_line;
            $ret = bot("getChatMember",[
                 "chat_id"=>"$url",
                 "user_id"=>$id,
            ]);
            $stat = $ret->result->status;
            if($stat=="creator" or $stat=="administrator" or $stat=="member"){
                
            }else{
                $uns = true;
            }
        }
        if($uns == true){
            bot("sendMessage",[
                "chat_id"=>$id,
                "text"=>"🤖Botdan to'liq foydalanish uchun quyidagi kanalga obuna bo'ling
$kanal  👈",
                "parse_mode"=>"html",
                'reply_markup'=>json_encode([
                    'inline_keyboard'=>[
                        [['text'=>"✅Tekshirish",'url'=>"https://t.me/$botusername?start=start"]],
                    ]
                ])
            ]); 
            return false;
        }else{
            return true;
        }
    }
}




if($vipgptm == 1 and $bmessage_text != ".help" and $bmessage_text != ".ping" and $bmessage_text != ".settings" and $bmessage_text != ".add_message" and $bmessage_text != ".saved_messages" and $bmessage_text != ".auto_messages" and $bmessage_text != ".info" and $bmessage_text != ".crypto" and $bmessage_text != ".dice" and $bmessage_text != ".dice1" and $bmessage_text != ".dice2" and $bmessage_text != ".dice3" and $bmessage_text != ".dice4" and $bmessage_text != ".dice5" and !preg_match("/\.ai/i", $bmessage_text) and !preg_match("/\.emoji/i", $bmessage_text) and mysqli_num_rows(mysqli_query($connect, "SELECT * FROM akk$chat_idm2 WHERE savoltext='$bmessage_text'")) == 0 and $bmessage_cid == $bmessage_fid and ($datee-$datem2>3)){
    //if($bmessage_fid_isp == true and $bmessage_cid_isp == true){
    //    $datee = time()+2;
    //    mysqli_query($connect, "UPDATE milliy SET date='$datee' WHERE chat_id='$bmessage_cid'");
    //}
    if($bmessage_cid == $bmessage_fid){
        if($yozmoqdam){
            bot('sendChatAction',[
                'business_connection_id'=>$bmessage_id,
                'chat_id'=>$bmessage_cid,
                'action'=>"typing",
            ]);
        }
    }
    
    if($chatgptm == 0){
        $echo = milliy_ai($bmessage_text);
        $datay = json_decode($echo, true);
        $javob = $datay['message'];
    }elseif($chatgptm == 1){
        $echo = milliy_ai($bmessage_text);
        $datay = json_decode($echo, true);
        $javob = $datay['message'];
    }
    if($javob != ""){
        bot('sendMessage',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid, 
            'message_effect_id'=>"5107633812016202563",
            'reply_to_message_id' => $bmessage_mid,
            'is_from_offline'=>false,
            'text'=>"$javob",
        ]);
    }else{
    }
    mysqli_query($connect, "UPDATE milliy SET date='$datee' WHERE biznesid='$bmessage_id'");
}






if(isset($chec)){
    bot('answerPreCheckoutQuery', [
        'pre_checkout_query_id' => $chec_id,
        'ok' => true,
    ]);
    
console2("$from_id $chat_id To'lov chek id: <code>$chec_id</code>

User id: <code>$chec_from_id</code>
Name: $chec_from_name
Username: @$chec_from_username

Star: $chec_total_amount ta
invoice: $chec_invoice_payload");
}
if(isset($spayment)){
    bot('sendMessage',[
        'chat_id'=>$from_id,
        'reply_to_message_id' => $message_id,
        'text'=>"⭐️ $sp_total_amount ta yulduzli xayriyangiz uchun tashakkur! ♥️",
        'parse_mode'=>"html",                
        'reply_markup'=>json_encode([
            'inline_keyboard'=>[ 
                [['text'=>"💰 Balansni tekshirish",'callback_data'=>"balans"]],
            ]
        ])
    ]);
    if($from_id != $admin){
        $yige = $balans+$sp_total_amount;
        mysqli_query($connect, "UPDATE milliy SET balans='$yige' WHERE chat_id='$from_id'");
    }
    $yig = $adbalans+$sp_total_amount;
    mysqli_query($connect, "UPDATE milliy SET balans='$yig' WHERE chat_id='$admin'");
    
    $invoice_tugashi = $datee+explode("_", $sp_invoice_payload)[1];
    $invoice_tarifi = explode("_", $sp_invoice_payload)[0];
    if($invoice_tarifi == "yulduzli"){
        mysqli_query($connect, "UPDATE milliy SET tarif='1' WHERE chat_id='$from_id'");
        mysqli_query($connect, "UPDATE milliy SET xabarsoni='20' WHERE chat_id='$from_id'");
        mysqli_query($connect, "UPDATE milliy SET gptlimit='40' WHERE chat_id='$from_id'");
        mysqli_query($connect, "UPDATE milliy SET oldate='$datee' WHERE chat_id='$from_id'");
        mysqli_query($connect, "UPDATE milliy SET tariftugashkuni='0' WHERE chat_id='$from_id'");
        mysqli_query($connect, "UPDATE milliy SET oxdate='$invoice_tugashi' WHERE chat_id='$from_id'");
    }elseif($invoice_tarifi == "vip"){
        mysqli_query($connect, "UPDATE milliy SET tarif='2' WHERE chat_id='$from_id'");
        mysqli_query($connect, "UPDATE milliy SET xabarsoni='100' WHERE chat_id='$from_id'");
        mysqli_query($connect, "UPDATE milliy SET gptlimit='100' WHERE chat_id='$from_id'");
        mysqli_query($connect, "UPDATE milliy SET oldate='$datee' WHERE chat_id='$from_id'");
        mysqli_query($connect, "UPDATE milliy SET tariftugashkuni='0' WHERE chat_id='$from_id'");
        mysqli_query($connect, "UPDATE milliy SET oxdate='$invoice_tugashi' WHERE chat_id='$from_id'");
    }elseif($invoice_tarifi == "toldrish"){
        
    }
console2("To'lov Tg payment id: <code>$sp_telegram_payment_id</code>

From User id: <code>$from_id</code>
From Name: $name
From Username: @$username
From is Premium: $ispremium

Chat User id: <code>$chat_id</code>
Chat Name: $name
Chat Username: @$username
Chat Type: $type

To'lovni qaytarish: <code>/tqaytarish $from_id $sp_telegram_payment_id</code>

Star: $sp_total_amount ta
invoice_payload: $sp_invoice_payload
Provider_payment_id: $sp_provider_payment_id");

    /*if($from_id == $admin){
        bot('refundStarPayment', [
            'user_id'=>$from_id,
            'telegram_payment_charge_id' => "$sp_telegram_payment_id",
        ]);
    }*/
}

if(preg_match("/\/tqaytarish/i", $text) and $from_id == $admin){
    $ex = explode(" ", $text);
    bot('refundStarPayment', [
        'user_id'=>$ex[1],
        'telegram_payment_charge_id' => $ex[2],
    ]);
    $ismi = getName($ex[1]);
    console("$ismi ga yulduzi qaytarildi ✅");
}
if(preg_match("/\/tarif/i", $text)){
    $ex1 = explode(" ", $text)[1];
    $ex2 = explode(" ", $text)[2];
    $ex3 = explode(" ", $text)[3];
    $ex4 = explode(" ", $text)[4];
    $datee = time();
    $datee2 = $datee + $ex4;
    $ki = mysqli_query($connect, "UPDATE milliy SET balans='$ex2', tarif='$ex3', xabarsoni='20', gptlimit='40', oldate='$datee', tariftugashkuni='0', oxdate='$datee2' WHERE chat_id='$ex1'");
    
        $echo = "tak: " . mysqli_error($connect);
    

    $ismi = getName($ex1);
    console("$ismi ga $ex2 yulduz berildi: $echo");
}
if($bmessage_text==".ping" or $bmessage_text=="#ping"){
    if($bmessage_cid == $bmessage_fid and $akkbuyruqlarim == 0){
        if($yozmoqdam){
            bot('sendChatAction',[
                'business_connection_id'=>$bmessage_id,
                'chat_id'=>$bmessage_cid,
                'action'=>"typing",
            ]);
        }
        $start_time = round(microtime(true) * 1000, 1);
        bot('SendMessage',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid, 
            'text'=>"",
            'parse_mode'=>'html',
        ]);
        $end_time = round(microtime(true) * 1000, 1);
        $ping = $end_time - $start_time;
    
        $strings = ["5258332798409783582", "5866355487255039002", "5445284980978621387", "5256263173928926820"];
        $raket = $strings[array_rand($strings)];
        if($replym){
            bot('sendMessage',[
                'business_connection_id'=>$bmessage_id,
                'chat_id'=>$bmessage_cid,
                'message_effect_id'=>"5123236135417415011",
                'reply_to_message_id' => $bmessage_mid,
                'text'=>"🚀 Ping: $ping",
                'entities'=>json_encode([
                    ['offset'=>0,'length'=>2,'type'=>"custom_emoji",'custom_emoji_id'=>"$raket"],
                ]),
            ]);
        }else{
            bot('sendMessage',[
                'business_connection_id'=>$bmessage_id,
                'chat_id'=>$bmessage_cid,
                'message_effect_id'=>"5123236135417415011",
                'text'=>"🚀 Ping: $ping",
                'entities'=>json_encode([
                    ['offset'=>0,'length'=>2,'type'=>"custom_emoji",'custom_emoji_id'=>"$raket"],
                ]),
            ]);
        }
    }else{
        $start_time = round(microtime(true) * 1000, 1);
        bot('SendMessage',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid, 
            'text'=>"",
            'parse_mode'=>'html',
        ]);
        $end_time = round(microtime(true) * 1000, 1);
        $ping = $end_time - $start_time;
    
        $strings = ["5258332798409783582", "5866355487255039002", "5445284980978621387", "5256263173928926820"];
        $raket = $strings[array_rand($strings)];
        bot('editMessageText',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid,
            'message_id' => $bmessage_mid,
            'text'=>"🚀 Ping: $ping",
            'entities'=>json_encode([
                ['offset'=>0,'length'=>2,'type'=>"custom_emoji",'custom_emoji_id'=>"$raket"],
            ]),
        ]);
    }
}


    
if(preg_match("/\.ai/i", $bmessage_text) or preg_match("/\#ai/i", $bmessage_text) or preg_match("/\.gpt/i", $bmessage_text) or preg_match("/\#gpt/i", $bmessage_text)){
    if($bmessage_cid == $bmessage_fid and $akkbuyruqlarim == 0 or $bmessage_cid != $bmessage_fid){
    if($gptlimitkunm != $kun){
        if($tarifm == 0){
            $limit = 20;
        }elseif($tarifm == 1){
            $limit = 40;
        }elseif($tarifm == 2){
            $limit = 100;
        }
        mysqli_query($connect, "UPDATE milliy SET gptlimitkun='$kun' WHERE chat_id='$bmessage_fid'");
        mysqli_query($connect, "UPDATE milliy SET gptlimit='$limit' WHERE chat_id='$bmessage_fid'");
    }
    if($gptlimitm>0){
    if($bmessage_cid == $bmessage_fid){
        if($yozmoqdam){
            bot('sendChatAction',[
                'business_connection_id'=>$bmessage_id,
                'chat_id'=>$bmessage_cid,
                'action'=>"typing",
            ]);
        }
    }
    if(preg_match("/\.ai/i", $bmessage_text)){
        $texte = explode(".ai ", $bmessage_text)[1];
    }elseif(preg_match("/\#ai/i", $bmessage_text)){
        $texte = explode("#ai ", $bmessage_text)[1];
    }elseif(preg_match("/\.gpt/i", $bmessage_text)){
        $texte = explode(".gpt ", $bmessage_text)[1];
    }elseif(preg_match("/\#gpt/i", $bmessage_text)){
        $texte = explode("#gpt ", $bmessage_text)[1];
    }
    if(($chatgptm == 0) and ($datee-$datem2>3)){
        $echo = milliy_ai($texte);
        $datay = json_decode($echo, true);
        $javob = $datay['message'];
        $floop = 4;
    }elseif(($chatgptm == 1) and ($datee-$datem2>3)){
        $echo = milliy_ai($texte);
        $datay = json_decode($echo, true);
        $javob = $datay['message'];
        $floop = 4;
    }else{
        $javob = "";
        $floop = 2;
    }
    if($javob != ""){
        //$strings = ["5258093637450866522", "5372981976804366741", "5778296180807046576", "5983263358885827952", "5971808079811972376"];
        //$strings2 = ["5357069174512303778", "5427009714745517609", "5208674601281797706", "5208727996315220567", "5974397103277870813"];
        //$rande = array_rand($strings);
        //$raket = $strings[$rande];
        //$raket2 = $strings2[$rande];
    bot('sendMessage',[
        'business_connection_id'=>$bmessage_id,
        'chat_id'=>$bmessage_cid, 
        //'message_effect_id'=>"5107633812016202563",
        'reply_to_message_id' => $bmessage_mid,
        'is_from_offline'=>false,
        'text'=>//"🤖@MilliyChatBot ni javobi👀
"$javob",
'parse_mode'=>"markdown",
        //'entities'=>json_encode([
        //    ['offset'=>0,'length'=>28,'type'=>"blockquote"],
        //    ['offset'=>0,'length'=>2,'type'=>"spoiler"],
        //    ['offset'=>0,'length'=>2,'type'=>"custom_emoji",'custom_emoji_id'=>"$raket"],
        //    ['offset'=>2,'length'=>14,'type'=>"mention"],
        //    ['offset'=>2,'length'=>14,'type'=>"spoiler"],
        //    ['offset'=>16,'length'=>10,'type'=>"spoiler"],
        //    ['offset'=>26,'length'=>2,'type'=>"spoiler"],
        //    ['offset'=>26,'length'=>2,'type'=>"custom_emoji",'custom_emoji_id'=>"$raket2"],
        //]),
    ]);
    $nati = $gptlimitm-1;
        mysqli_query($connect, "UPDATE milliy SET gptlimit='$nati' WHERE chat_id='$chat_idm2'");
    }else{
        if($floop!=2){
        bot('sendMessage',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid, 
            'message_effect_id'=>"5107633812016202563",
            'reply_to_message_id' => $bmessage_mid,
            'text'=>"<blockquote>🤖Bot AI da nosozlik. Iltimos keyinroq qayta urinib koʻring</blockquote>",
            'parse_mode'=>"html",
        ]);
        }
    }
        mysqli_query($connect, "UPDATE milliy SET date='$datee' WHERE chat_id='$bmessage_fid'");
    }else{
        bot('sendMessage',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid, 
            'message_effect_id'=>"5107633812016202563",
            'reply_to_message_id' => $bmessage_mid,
            'text'=>"<blockquote>🤖ChatBot kunlik limitga keldi. Iltimos ertaga urunib koʻring.
            
Yulduz xarid qilib limitni ♾ qilishingiz mumkin</blockquote>",
            'parse_mode'=>"html",
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[ 
                    [['text'=>"⭐️ xarid qilish",'url'=>"https://t.me/$botusername?start=yulduz"]],
                    [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                ]
            ])
        ]);
    }
    }
}

if($bmessage_text == ".test" or $bmessage_text=="#test"){
    bot('editMessageText',[
        'business_connection_id'=>$bmessage_id,
        'chat_id'=>$bmessage_cid, 
        'message_id' => $bmessage_mid,
        'text'=>"fgde",
        'parse_mode'=>"html",
            'reply_markup'=>json_encode([
                'InlineKeyboard'=>[
                    [['text'=>"Tes copy button",'copy_text'=>"hello word"]],
                ]
            ])
    ]);
}
if($bmessage_text == ".info" or $bmessage_text=="#info"){
    if($bmessage_cid == $bmessage_fid){
    }else{
    bot('editMessageText',[
        'business_connection_id'=>$bmessage_id,
        'chat_id'=>$bmessage_cid, 
        'message_id' => $bmessage_mid,
        'text'=>"<blockquote>👥Ikki taraf haqida ma'lumot📝</blockquote>

<b>👈 Chap tarafdagi profil:</b>
👤Ismi: <a href='tg://user?id=$bmessage_cid'>$bmessage_cname</a>
🔗Username: @$bmessage_cusername
🆔id: <code>$bmessage_cid</code>

<b>👉 Oʻng tarafdagi profil:</b>
👤Ismi: <a href='tg://user?id=$bmessage_fid'>$bmessage_fname</a>
🔗Username: @$bmessage_fusername
🆔id: <code>$bmessage_fid</code>",
        'parse_mode'=>"html",
    ]);
    }
}

if(isset($bmessage_emojitext) and $bmessage_fid == $admin and $bmessage_cid == 0){
    $emoji = json_encode($bmessage_emojitext);
    $emoji2 = str_replace("\"", "\\\"", $emoji);
    bot('editMessagetext',[
        'business_connection_id'=>$bmessage_id,
        'chat_id'=>$bmessage_cid,
        'message_id' => $bmessage_mid,
        'text'=>"$bmessage_text saqlandi ✅",
        'entities'=>"$emoji",
    ]);
    console("'entities'=>\"$emoji2\",");
    file_put_contents("emoji.txt","'entities'=>\"$emoji2\",");
}

if(isset($edbmessage)){
    $result = mysqli_query($connect, "SELECT * FROM milliy WHERE biznesid='$edbmessage_id'");
    $row = mysqli_fetch_assoc($result);
    $tahrirlangan = $row['tahrirlangan'];
    //$replym = $row['reply'];
    $yozmoqda = $row['yozmoqda'];
    if($tahrirlangan and $edbmessage_cid == $edbmessage_fid){
        if($yozmoqda){
            bot('sendChatAction',[
                'business_connection_id'=>$edbmessage_id,
                'chat_id'=>$edbmessage_cid,
                'action'=>"typing",
            ]);
        }
        
    $strings = ["5370562939554111732", "6008163182676282906", "5456304325166900944"];
        $strings2 = ["5372981976804366741", "5971808079811972376", "5258093637450866522"];
        $strings3 = ["5260341314095947411", "5974352611711651172", "5260341314095947411"];
        $rande = array_rand($strings);
        $raket = $strings[$rande];
        $raket2 = $strings2[$rande];
        $raket3 = $strings3[$rande];
    bot('sendMessage',[
        'business_connection_id'=>$edbmessage_id,
        'chat_id'=>$edbmessage_cid,
        'reply_to_message_id' => $edbmessage_mid,
        'message_effect_id'=>"5170257231215591956",
        'text'=>"Nega? bu xabarni tahrirladingiz🤨
🤖 @MilliyChatBot ni javobi👀",
'entities'=>json_encode([
            ['offset'=>0,'length'=>33,'type'=>"blockquote"],
            ['offset'=>31,'length'=>2,'type'=>"custom_emoji",'custom_emoji_id'=>"$raket"],
            ['offset'=>34,'length'=>29,'type'=>"blockquote"],
            ['offset'=>34,'length'=>2,'type'=>"spoiler"],
            ['offset'=>34,'length'=>2,'type'=>"custom_emoji",'custom_emoji_id'=>"$raket2"],
            ['offset'=>36,'length'=>1,'type'=>"spoiler"],
            ['offset'=>37,'length'=>14,'type'=>"mention"],
            ['offset'=>37,'length'=>14,'type'=>"spoiler"],
            ['offset'=>51,'length'=>10,'type'=>"spoiler"],
            ['offset'=>61,'length'=>2,'type'=>"spoiler"],
            ['offset'=>61,'length'=>2,'type'=>"custom_emoji",'custom_emoji_id'=>"$raket3"],
        ]),
    ]);
    }
    //console("".json_encode($result));
}
if(isset($delbmessage)){
    $result = mysqli_query($connect, "SELECT * FROM milliy WHERE biznesid='$delbmessage_id'");
    $row = mysqli_fetch_assoc($result);
    $uchirilganm = $row['uchirilgan'];
    //$replym = $row['reply'];
    $yozmoqda = $row['yozmoqda'];
    if($uchirilganm){
        if($yozmoqda){
            bot('sendChatAction',[
                'business_connection_id'=>$delbmessage_id,
                'chat_id'=>$delbmessage_cid,
                'action'=>"typing",
            ]);
        }
    $strings = ["5370562939554111732", "6008163182676282906", "5456304325166900944"];
        $strings2 = ["5372981976804366741", "5971808079811972376", "5258093637450866522"];
        $strings3 = ["5260341314095947411", "5974352611711651172", "5260341314095947411"];
        $rande = rand(0, 2);
        $raket = $strings[$rande];
        $raket2 = $strings2[$rande];
        $raket3 = $strings3[$rande];
    bot('sendMessage',[
        'business_connection_id'=>$delbmessage_id,
        'chat_id'=>$delbmessage_cid,
        'message_effect_id'=>"5170257231215591956",
        'text'=>"Nega? boyagi xabarni o'chirdingiz🤨
🤖 @MilliyChatBot ni javobi👀",
'entities'=>json_encode([
            ['offset'=>0,'length'=>35,'type'=>"blockquote"],
            ['offset'=>33,'length'=>2,'type'=>"custom_emoji",'custom_emoji_id'=>"$raket"],
            ['offset'=>36,'length'=>29,'type'=>"blockquote"],
            ['offset'=>36,'length'=>2,'type'=>"spoiler"],
            ['offset'=>36,'length'=>2,'type'=>"custom_emoji",'custom_emoji_id'=>"$raket2"],
            ['offset'=>38,'length'=>1,'type'=>"spoiler"],
            ['offset'=>39,'length'=>14,'type'=>"mention"],
            ['offset'=>39,'length'=>14,'type'=>"spoiler"],
            ['offset'=>53,'length'=>10,'type'=>"spoiler"],
            ['offset'=>63,'length'=>2,'type'=>"spoiler"],
            ['offset'=>63,'length'=>2,'type'=>"custom_emoji",'custom_emoji_id'=>"$raket3"],
        ]),
    ]);
    }
    //console("".json_encode($result));
}



if($bmessage_text==".crypto" or $bmessage_text=="#crypto" or $bmessage_text==".kurs" or $bmessage_text=="#kurs"){
    $json3=json_decode(milliy_rates(),1);

$echobtc = round($json3['result'][0]['price'], 2);
$echoeth = round($json3['result'][1]['price'], 2);
$echonot = $json3['result'][7]['price'];
$echousdt = $json3['result'][2]['price'];
$echobnb = round($json3['result'][3]['price'], 2);
$echoton = round($json3['result'][5]['price'], 2);
$echosol = round($json3['result'][4]['price'], 2);
$echoltc = round($json3['result'][6]['price'], 2);

    if($bmessage_cid == $bmessage_fid and $akkbuyruqlarim == 0){
        if($yozmoqdam){
            bot('sendChatAction',[
                'business_connection_id'=>$bmessage_id,
                'chat_id'=>$bmessage_cid,
                'action'=>"typing",
            ]);
        }
        if($replym){
            bot('sendMessage',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid,
            'message_effect_id'=>"5026331292283700185",
            'reply_to_message_id' => $bmessage_mid,
            'disable_web_page_preview' => true,
            'text'=>"📈Crypto prices💰

🪙 1 USDT = $echousdt $

🪙 1 NOT = $echonot $

🪙 1 TON = $echoton $

🪙 1 BTC = $echobtc $

🪙 1 ETH = $echoeth $

🪙 1 BNB = $echobnb $

☺️ 1 SOL = $echosol $

☺️ 1 LTC = $echoltc $
ㅤ",
'entities'=>"[{\"offset\":0,\"length\":17,\"type\":\"blockquote\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258391025281408576\"},{\"offset\":2,\"length\":13,\"type\":\"bold\"},{\"offset\":15,\"length\":2,\"type\":\"bold\"},{\"offset\":15,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5316711376876485361\"},{\"offset\":19,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215699136258524363\"},{\"offset\":24,\"length\":4,\"type\":\"text_link\",\"url\":\"https:\/\/tether.to\/\"},{\"offset\":24,\"length\":4,\"type\":\"bold\"},{\"offset\":42,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215699170618263097\"},{\"offset\":47,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/notco.in\/\"},{\"offset\":47,\"length\":3,\"type\":\"bold\"},{\"offset\":64,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215276644620586569\"},{\"offset\":69,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/ton.org\/\"},{\"offset\":69,\"length\":3,\"type\":\"bold\"},{\"offset\":83,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215590800003451651\"},{\"offset\":88,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/bitcoin.org\/\"},{\"offset\":88,\"length\":3,\"type\":\"bold\"},{\"offset\":106,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5217867240044512715\"},{\"offset\":111,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/ethereum.org\/\"},{\"offset\":111,\"length\":3,\"type\":\"bold\"},{\"offset\":128,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215595550237279768\"},{\"offset\":133,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/binance.org\/\"},{\"offset\":133,\"length\":3,\"type\":\"bold\"},{\"offset\":149,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215257433231871100\"},{\"offset\":154,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/solana.org\/\"},{\"offset\":154,\"length\":3,\"type\":\"bold\"},{\"offset\":170,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5217877586620729050\"},{\"offset\":175,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/litecoin.org\/\"},{\"offset\":175,\"length\":3,\"type\":\"bold\"}]",
                'reply_markup'=>json_encode([
                    'inline_keyboard'=>[ 
                        [['text'=>"Refresh Rate",'callback_data'=>"crypto_refresh"]],
                        [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                    ]
                ])
            ]);
        }else{
            bot('sendMessage',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid,
            'message_effect_id'=>"5026331292283700185",
            'disable_web_page_preview' => true,
            'text'=>"📈Crypto prices💰

🪙 1 USDT = $echousdt $

🪙 1 NOT = $echonot $

🪙 1 TON = $echoton $

🪙 1 BTC = $echobtc $

🪙 1 ETH = $echoeth $

🪙 1 BNB = $echobnb $

☺️ 1 SOL = $echosol $

☺️ 1 LTC = $echoltc $
ㅤ",
'entities'=>"[{\"offset\":0,\"length\":17,\"type\":\"blockquote\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258391025281408576\"},{\"offset\":2,\"length\":13,\"type\":\"bold\"},{\"offset\":15,\"length\":2,\"type\":\"bold\"},{\"offset\":15,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5316711376876485361\"},{\"offset\":19,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215699136258524363\"},{\"offset\":24,\"length\":4,\"type\":\"text_link\",\"url\":\"https:\/\/tether.to\/\"},{\"offset\":24,\"length\":4,\"type\":\"bold\"},{\"offset\":42,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215699170618263097\"},{\"offset\":47,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/notco.in\/\"},{\"offset\":47,\"length\":3,\"type\":\"bold\"},{\"offset\":64,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215276644620586569\"},{\"offset\":69,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/ton.org\/\"},{\"offset\":69,\"length\":3,\"type\":\"bold\"},{\"offset\":83,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215590800003451651\"},{\"offset\":88,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/bitcoin.org\/\"},{\"offset\":88,\"length\":3,\"type\":\"bold\"},{\"offset\":106,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5217867240044512715\"},{\"offset\":111,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/ethereum.org\/\"},{\"offset\":111,\"length\":3,\"type\":\"bold\"},{\"offset\":128,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215595550237279768\"},{\"offset\":133,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/binance.org\/\"},{\"offset\":133,\"length\":3,\"type\":\"bold\"},{\"offset\":149,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215257433231871100\"},{\"offset\":154,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/solana.org\/\"},{\"offset\":154,\"length\":3,\"type\":\"bold\"},{\"offset\":170,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5217877586620729050\"},{\"offset\":175,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/litecoin.org\/\"},{\"offset\":175,\"length\":3,\"type\":\"bold\"}]",
                'reply_markup'=>json_encode([
                    'inline_keyboard'=>[ 
                        [['text'=>"Refresh Rate",'callback_data'=>"crypto_refresh"]],
                        [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                    ]
                ])
            ]);
        }
    }else{
        bot('editMessageText',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid,
            'message_id'=>$bmessage_mid,
            'disable_web_page_preview' => true,
            'text'=>"📈Crypto prices💰

🪙 1 USDT = $echousdt $

🪙 1 NOT = $echonot $

🪙 1 TON = $echoton $

🪙 1 BTC = $echobtc $

🪙 1 ETH = $echoeth $

🪙 1 BNB = $echobnb $

☺️ 1 SOL = $echosol $

☺️ 1 LTC = $echoltc $
ㅤ",
'entities'=>"[{\"offset\":0,\"length\":17,\"type\":\"blockquote\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258391025281408576\"},{\"offset\":2,\"length\":13,\"type\":\"bold\"},{\"offset\":15,\"length\":2,\"type\":\"bold\"},{\"offset\":15,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5316711376876485361\"},{\"offset\":19,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215699136258524363\"},{\"offset\":24,\"length\":4,\"type\":\"text_link\",\"url\":\"https:\/\/tether.to\/\"},{\"offset\":24,\"length\":4,\"type\":\"bold\"},{\"offset\":42,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215699170618263097\"},{\"offset\":47,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/notco.in\/\"},{\"offset\":47,\"length\":3,\"type\":\"bold\"},{\"offset\":64,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215276644620586569\"},{\"offset\":69,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/ton.org\/\"},{\"offset\":69,\"length\":3,\"type\":\"bold\"},{\"offset\":83,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215590800003451651\"},{\"offset\":88,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/bitcoin.org\/\"},{\"offset\":88,\"length\":3,\"type\":\"bold\"},{\"offset\":106,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5217867240044512715\"},{\"offset\":111,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/ethereum.org\/\"},{\"offset\":111,\"length\":3,\"type\":\"bold\"},{\"offset\":128,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215595550237279768\"},{\"offset\":133,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/binance.org\/\"},{\"offset\":133,\"length\":3,\"type\":\"bold\"},{\"offset\":149,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215257433231871100\"},{\"offset\":154,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/solana.org\/\"},{\"offset\":154,\"length\":3,\"type\":\"bold\"},{\"offset\":170,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5217877586620729050\"},{\"offset\":175,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/litecoin.org\/\"},{\"offset\":175,\"length\":3,\"type\":\"bold\"}]",
                'reply_markup'=>json_encode([
                    'inline_keyboard'=>[ 
                        [['text'=>"Refresh Rate",'callback_data'=>"crypto_refresh"]],
                        [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                    ]
                ])
            ]);
    }
    mysqli_query($connect, "UPDATE milliy SET date='$datee' WHERE chat_id='$bmessage_fid'");
}


if($data == "crypto_refresh"){
    if(($datee-$datecm)>=60){
        $json3=json_decode(milliy_rates(),1);

$echobtc = round($json3['result'][0]['price'], 2);
$echoeth = round($json3['result'][1]['price'], 2);
$echonot = $json3['result'][7]['price'];
$echousdt = $json3['result'][2]['price'];
$echobnb = round($json3['result'][3]['price'], 2);
$echoton = round($json3['result'][5]['price'], 2);
$echosol = round($json3['result'][4]['price'], 2);
$echoltc = round($json3['result'][6]['price'], 2);

        bot('editMessageText',[
            'business_connection_id'=>$bcal_id,
            'chat_id'=>$bcal_cid,
            'message_id'=>$bcal_mid,
            'disable_web_page_preview' => true,
            'text'=>"📈Crypto prices💰

🪙 1 USDT = $echousdt $

🪙 1 NOT = $echonot $

🪙 1 TON = $echoton $

🪙 1 BTC = $echobtc $

🪙 1 ETH = $echoeth $

🪙 1 BNB = $echobnb $

☺️ 1 SOL = $echosol $

☺️ 1 LTC = $echoltc $
ㅤ",
'entities'=>"[{\"offset\":0,\"length\":17,\"type\":\"blockquote\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258391025281408576\"},{\"offset\":2,\"length\":13,\"type\":\"bold\"},{\"offset\":15,\"length\":2,\"type\":\"bold\"},{\"offset\":15,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5316711376876485361\"},{\"offset\":19,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215699136258524363\"},{\"offset\":24,\"length\":4,\"type\":\"text_link\",\"url\":\"https:\/\/tether.to\/\"},{\"offset\":24,\"length\":4,\"type\":\"bold\"},{\"offset\":42,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215699170618263097\"},{\"offset\":47,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/notco.in\/\"},{\"offset\":47,\"length\":3,\"type\":\"bold\"},{\"offset\":64,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215276644620586569\"},{\"offset\":69,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/ton.org\/\"},{\"offset\":69,\"length\":3,\"type\":\"bold\"},{\"offset\":83,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215590800003451651\"},{\"offset\":88,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/bitcoin.org\/\"},{\"offset\":88,\"length\":3,\"type\":\"bold\"},{\"offset\":106,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5217867240044512715\"},{\"offset\":111,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/ethereum.org\/\"},{\"offset\":111,\"length\":3,\"type\":\"bold\"},{\"offset\":128,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215595550237279768\"},{\"offset\":133,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/binance.org\/\"},{\"offset\":133,\"length\":3,\"type\":\"bold\"},{\"offset\":149,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5215257433231871100\"},{\"offset\":154,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/solana.org\/\"},{\"offset\":154,\"length\":3,\"type\":\"bold\"},{\"offset\":170,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5217877586620729050\"},{\"offset\":175,\"length\":3,\"type\":\"text_link\",\"url\":\"https:\/\/litecoin.org\/\"},{\"offset\":175,\"length\":3,\"type\":\"bold\"}]",
                'reply_markup'=>json_encode([
                    'inline_keyboard'=>[ 
                        [['text'=>"Refresh Rate",'callback_data'=>"crypto_refresh"]],
                        [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                    ]
                ])
            ]);
            mysqli_query($connect, "UPDATE milliy SET date='$datee' WHERE chat_id='$bcal_fid'");
    }else{
        $cals = 60-($datee-$datecm);
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_id,
            'text' => "Please try again in $cals seconds",
            'show_alert' => true,
        ]);
    }
}
function rande($ran){
    if($ran == "r"){
        $rand = rand(1, 5);
    }else{
        $rand = $ran;
    }
    if($rand == 1){
        return $emojiArray = [
            ["a" => "5226734466315067436"],
            ["b" => "5330453760395191684"],
            ["c" => "5330523098347218561"],
            ["d" => "5361630910816984823"],
            ["e" => "5332587336939084375"],
            ["f" => "5330369145244491360"],
            ["g" => "5361861335812416268"],
            ["h" => "5330133162561380231"],
            ["i" => "5381808177547321132"],
            ["j" => "5330383228442258084"],
            ["k" => "5330026574357996347"],
            ["l" => "5332396623211274002"],
            ["m" => "5332321341024508571"],
            ["n" => "5359736027080565026"],
            ["o" => "5361583176550457135"],
            ["p" => "5361909160273255840"],
            ["q" => "5361948540828393629"],
            ["r" => "5332514996804918116"],
            ["s" => "5332807088940785741"],
            ["t" => "5332558333024934589"],
            ["u" => "5330069773139059849"],
            ["v" => "5395613572531232916"],
            ["w" => "5332308237079288987"],
            ["x" => "5332575697577714724"],
            ["y" => "5332648110726323166"],
            ["z" => "5330309934825351007"],
            ["A" => "5226734466315067436"],
            ["B" => "5330453760395191684"],
            ["C" => "5330523098347218561"],
            ["D" => "5361630910816984823"],
            ["E" => "5332587336939084375"],
            ["F" => "5330369145244491360"],
            ["G" => "5361861335812416268"],
            ["H" => "5330133162561380231"],
            ["I" => "5381808177547321132"],
            ["J" => "5330383228442258084"],
            ["K" => "5330026574357996347"],
            ["L" => "5332396623211274002"],
            ["M" => "5332321341024508571"],
            ["N" => "5359736027080565026"],
            ["O" => "5361583176550457135"],
            ["P" => "5361909160273255840"],
            ["Q" => "5361948540828393629"],
            ["R" => "5332514996804918116"],
            ["S" => "5332807088940785741"],
            ["T" => "5332558333024934589"],
            ["U" => "5330069773139059849"],
            ["V" => "5395613572531232916"],
            ["W" => "5332308237079288987"],
            ["X" => "5332575697577714724"],
            ["Y" => "5332648110726323166"],
            ["Z" => "5330309934825351007"],
            [" " => "5380069596260742880"],
            ["0" => "5393480373944459905"],
            ["1" => "5382322671679708881"],
            ["2" => "5381990043642502553"],
            ["3" => "5381879959335738545"],
            ["4" => "5382054253403577563"],
            ["5" => "5391197405553107640"],
            ["6" => "5390966190283694453"],
            ["7" => "5382132232829804982"],
            ["8" => "5391038994274329680"],
            ["9" => "5391234698754138414"],
            ["!" => "5382259076098957171"],
            ["?" => "5382187118216879236"],
            ["-" => "5382261056078881010"],
            ["+" => "5393194986252542669"],
            [":" => "5407101652270325420"],
            ["*" => "5393189480104468641"],
            ["=" => "5393303305327746695"],
            ["#" => "5390854796011906616"],
            ["%" => "5389088263078158728"],
            ["$" => "5390875094027344872"],
            ["'" => "5388956351747596880"],
            ["ʻ" => "5388956351747596880"],
        ];
    }elseif($rand == 2){
        return $emojiArray = [
            ["a" => "5386505875336744038"],
            ["b" => "5386321947657257487"],
            ["c" => "5384215120169682553"],
            ["d" => "5386426160743729289"],
            ["e" => "5386800802151025866"],
            ["f" => "5393333662156604061"],
            ["g" => "5422797979620755642"],
            ["h" => "5422604083322176565"],
            ["i" => "5431452012304685092"],
            ["j" => "5429344592111616858"],
            ["k" => "5429364683968627434"],
            ["l" => "5431726486484698393"],
            ["m" => "5429523155376950535"],
            ["n" => "5429377452906398156"],
            ["o" => "5431554494519329784"],
            ["p" => "5431461800535146648"],
            ["q" => "5433792524667865001"],
            ["r" => "5433739992922868816"],
            ["s" => "5434018732005412781"],
            ["t" => "5433670878309139413"],
            ["u" => "5436174182817744875"],
            ["v" => "5436322247520309116"],
            ["w" => "5251255014428526435"],
            ["x" => "5433870383835006079"],
            ["y" => "5436309427042929352"],
            ["z" => "5436175613041852394"],
            ["A" => "5386505875336744038"],
            ["B" => "5386321947657257487"],
            ["C" => "5384215120169682553"],
            ["D" => "5386426160743729289"],
            ["E" => "5386800802151025866"],
            ["F" => "5393333662156604061"],
            ["G" => "5422797979620755642"],
            ["H" => "5422604083322176565"],
            ["I" => "5431452012304685092"],
            ["J" => "5429344592111616858"],
            ["K" => "5429364683968627434"],
            ["L" => "5431726486484698393"],
            ["M" => "5429523155376950535"],
            ["N" => "5429377452906398156"],
            ["O" => "5431554494519329784"],
            ["P" => "5431461800535146648"],
            ["Q" => "5433792524667865001"],
            ["R" => "5433739992922868816"],
            ["S" => "5434018732005412781"],
            ["T" => "5433670878309139413"],
            ["U" => "5436174182817744875"],
            ["V" => "5436322247520309116"],
            ["W" => "5251255014428526435"],
            ["X" => "5433870383835006079"],
            ["Y" => "5436309427042929352"],
            ["Z" => "5436175613041852394"],
            [" " => "5380069596260742880"],
            ["0" => "5195439139868134115"],
            ["1" => "5197397670724912036"],
            ["2" => "5197250993296785376"],
            ["3" => "5195203805725084605"],
            ["4" => "5195057239966107210"],
            ["5" => "5195233277790668761"],
            ["6" => "5195235549828371271"],
            ["7" => "5195021875205393428"],
            ["8" => "5195017563058229112"],
            ["9" => "5195068256557223373"],
            ["!" => "5197624930329444671"],
            ["?" => "5228807157402586283"],
            ["-" => "5229229911033530793"],
            ["+" => "5228889792573360456"],
            [":" => "5206382428775532759"],
            ["*" => "5206258798141918190"],
            ["=" => "5228697347973726929"],
            ["#" => "5195443056878308525"],
            ["%" => "5238085755640762000"],
            ["$" => "5206540676845555088"],
        ];
    }elseif($rand == 3){
        return $emojiArray = [
            ["a" => "5190724421123318688"],
            ["b" => "5190586806076186191"],
            ["c" => "5190768496077709651"],
            ["d" => "5190481948744621888"],
            ["e" => "5190613267369699667"],
            ["f" => "5190951723677525291"],
            ["g" => "5190789721806086437"],
            ["h" => "5190856152065254624"],
            ["i" => "5190710217666469885"],
            ["j" => "5193105636891565510"],
            ["k" => "5190809701993948166"],
            ["l" => "5190881161659820793"],
            ["m" => "5190594532722352625"],
            ["n" => "5190767297781834502"],
            ["o" => "5190482708953834618"],
            ["p" => "5190578667113162178"],
            ["q" => "5190649757411844800"],
            ["r" => "5190853308796905658"],
            ["s" => "5190761980612321969"],
            ["t" => "5190895042994119539"],
            ["u" => "5190447713560307084"],
            ["v" => "5190954051549799109"],
            ["w" => "5190465189782233228"],
            ["x" => "5190682025501141265"],
            ["y" => "5190525714461369308"],
            ["z" => "5190416304464470978"],
            ["A" => "5190724421123318688"],
            ["B" => "5190586806076186191"],
            ["C" => "5190768496077709651"],
            ["D" => "5190481948744621888"],
            ["E" => "5190613267369699667"],
            ["F" => "5190951723677525291"],
            ["G" => "5190789721806086437"],
            ["H" => "5190856152065254624"],
            ["I" => "5190710217666469885"],
            ["J" => "5193105636891565510"],
            ["K" => "5190809701993948166"],
            ["L" => "5190881161659820793"],
            ["M" => "5190594532722352625"],
            ["N" => "5190767297781834502"],
            ["O" => "5190482708953834618"],
            ["P" => "5190578667113162178"],
            ["Q" => "5190649757411844800"],
            ["R" => "5190853308796905658"],
            ["S" => "5190761980612321969"],
            ["T" => "5190895042994119539"],
            ["U" => "5190447713560307084"],
            ["V" => "5190954051549799109"],
            ["W" => "5190465189782233228"],
            ["X" => "5190682025501141265"],
            ["Y" => "5190525714461369308"],
            ["Z" => "5190416304464470978"],
            [" " => "5380069596260742880"],
            ["0" => "5190440042748715885"],
            ["1" => "5190712382329987806"],
            ["2" => "5190484736178397716"],
            ["3" => "5190908456176985840"],
            ["4" => "5190517811721545430"],
            ["5" => "5190627088574457332"],
            ["6" => "5190467938561305510"],
            ["7" => "5190806248840242401"],
            ["8" => "5190466542696932074"],
            ["9" => "5190681351191275582"],
            ["!" => "5190713584920830920"],
            ["?" => "5190896816815612031"],
        ];
    }elseif($rand == 4){
        return $emojiArray = [
            ["a" => "5210820276748566172"],
            ["b" => "5213400521301313365"],
            ["c" => "5210687171417097576"],
            ["d" => "5211094355791594395"],
            ["e" => "5213337333742454261"],
            ["f" => "5210925232864384443"],
            ["g" => "5213462592168675243"],
            ["h" => "5213415326053582248"],
            ["i" => "5211032856154885824"],
            ["j" => "5213036058966509933"],
            ["k" => "5211080461572393608"],
            ["l" => "5211009208064953810"],
            ["m" => "5210890482283988215"],
            ["n" => "5213301251722203632"],
            ["o" => "5212943085809454431"],
            ["p" => "5213095308040356426"],
            ["q" => "5213077728739215179"],
            ["r" => "5211009581727107238"],
            ["s" => "5212928963956983272"],
            ["t" => "5213412401180853808"],
            ["u" => "5213277251444952289"],
            ["v" => "5211123325346007536"],
            ["w" => "5213148466850580086"],
            ["x" => "5213176006180882986"],
            ["y" => "5210932667452768696"],
            ["z" => "5210878237332227240"],
            ["A" => "5210820276748566172"],
            ["B" => "5213400521301313365"],
            ["C" => "5210687171417097576"],
            ["D" => "5211094355791594395"],
            ["E" => "5213337333742454261"],
            ["F" => "5210925232864384443"],
            ["G" => "5213462592168675243"],
            ["H" => "5213415326053582248"],
            ["I" => "5211032856154885824"],
            ["J" => "5213036058966509933"],
            ["K" => "5211080461572393608"],
            ["L" => "5211009208064953810"],
            ["M" => "5210890482283988215"],
            ["N" => "5213301251722203632"],
            ["O" => "5212943085809454431"],
            ["P" => "5213095308040356426"],
            ["Q" => "5213077728739215179"],
            ["R" => "5211009581727107238"],
            ["S" => "5212928963956983272"],
            ["T" => "5213412401180853808"],
            ["U" => "5213277251444952289"],
            ["V" => "5211123325346007536"],
            ["W" => "5213148466850580086"],
            ["X" => "5213176006180882986"],
            ["Y" => "5210932667452768696"],
            ["Z" => "5210878237332227240"],
            [" " => "5380069596260742880"],
            ["0" => "5210920027364018632"],
            ["1" => "5213475017509062564"],
            ["2" => "5213416262356454769"],
            ["3" => "5212939336303001403"],
            ["4" => "5212934959731329043"],
            ["5" => "5213264989313321127"],
            ["6" => "5213478891569563116"],
            ["7" => "5213239661891175398"],
            ["8" => "5211193182989076531"],
            ["9" => "5210707662706065834"],
            ["!" => "5211109585745626314"],
            ["?" => "5213468205690931851"],
            ["-" => "5213215884952227134"],
            ["+" => "5213098537855762883"],
            [":" => "5213228653889996040"],
            ["*" => "5211075981921504080"],
            ["=" => "5213002772969965069"],
            ["#" => "5213103455593318274"],
            ["%" => "5213408879307670437"],
            ["$" => "5213071887583692797"],
            ["/" => "5210965442348206843"],
        ];
    }elseif($rand == 5){
        return $emojiArray = [
            ["a" => "5922573379344273134"],
            ["b" => "5922780993768394801"],
            ["c" => "5922636974925024953"],
            ["d" => "5924743428750446508"],
            ["e" => "5922433835856825989"],
            ["f" => "5922252034186153829"],
            ["g" => "5922452183957114677"],
            ["h" => "5922493364103549306"],
            ["i" => "5922313787225935902"],
            ["j" => "5922251939696873461"],
            ["k" => "5922398041599381633"],
            ["l" => "5922333840428241147"],
            ["m" => "5922461697309676016"],
            ["n" => "5922718059612605551"],
            ["o" => "5922677596725711097"],
            ["p" => "5925022571559915266"],
            ["q" => "5922768349384675525"],
            ["r" => "5922583524057026448"],
            ["s" => "5922668044718444257"],
            ["t" => "5922399364449309312"],
            ["u" => "5922601910812020382"],
            ["v" => "5922234502129651454"],
            ["w" => "5922412159156884134"],
            ["x" => "5922546196496257184"],
            ["y" => "5922644508297662685"],
            ["z" => "5922546187906322360"],
            ["A" => "5922573379344273134"],
            ["B" => "5922780993768394801"],
            ["C" => "5922636974925024953"],
            ["D" => "5924743428750446508"],
            ["E" => "5922433835856825989"],
            ["F" => "5922252034186153829"],
            ["G" => "5922452183957114677"],
            ["H" => "5922493364103549306"],
            ["I" => "5922313787225935902"],
            ["J" => "5922251939696873461"],
            ["K" => "5922398041599381633"],
            ["L" => "5922333840428241147"],
            ["M" => "5922461697309676016"],
            ["N" => "5922718059612605551"],
            ["O" => "5922677596725711097"],
            ["P" => "5925022571559915266"],
            ["Q" => "5922768349384675525"],
            ["R" => "5922583524057026448"],
            ["S" => "5922668044718444257"],
            ["T" => "5922399364449309312"],
            ["U" => "5922601910812020382"],
            ["V" => "5922234502129651454"],
            ["W" => "5922412159156884134"],
            ["X" => "5922546196496257184"],
            ["Y" => "5922644508297662685"],
            ["Z" => "5922546187906322360"],
            [" " => "5380069596260742880"],
            ["0" => "5922248164420620084"],
            ["1" => "5922734075545653314"],
            ["2" => "5922696550416388115"],
            ["3" => "5922372460774166769"],
            ["4" => "5922795394793738465"],
            ["5" => "5922493316858908172"],
            ["!" => "5922306966817869649"],
            ["?" => "5922719571441094826"],
        ];
    }elseif($rand == 6){
        return $emojiArray = [
            ["a" => "5332312390312668778"],
            ["b" => "5332381569350905644"],
            ["c" => "5332822842880832998"],
            ["d" => "5332443897916306318"],
            ["e" => "5330458252930986764"],
            ["f" => "5332817676035176022"],
            ["g" => "5332721082220689048"],
            ["h" => "5332662352837883580"],
            ["i" => "5332479632044209911"],
            ["j" => "5332449197905948602"],
            ["k" => "5332318880008253955"],
            ["l" => "5332472669902225227"],
            ["m" => "5332483295651312486"],
            ["n" => "5332433525570286158"],
            ["o" => "5332327538662322548"],
            ["p" => "5332693912257573934"],
            ["q" => "5332552264236151889"],
            ["r" => "5332703618883663337"],
            ["s" => "5332425962132877406"],
            ["t" => "5332722168847413749"],
            ["u" => "5332597133759493970"],
            ["v" => "5332271162921595981"],
            ["w" => "5332797906300711879"],
            ["x" => "5332687263648198396"],
            ["y" => "5332645460731507458"],
            ["z" => "5332725888289093634"],
            ["A" => "5332312390312668778"],
            ["B" => "5332381569350905644"],
            ["C" => "5332822842880832998"],
            ["D" => "5332443897916306318"],
            ["E" => "5330458252930986764"],
            ["F" => "5332817676035176022"],
            ["G" => "5332721082220689048"],
            ["H" => "5332662352837883580"],
            ["I" => "5332479632044209911"],
            ["J" => "5332449197905948602"],
            ["K" => "5332318880008253955"],
            ["L" => "5332472669902225227"],
            ["M" => "5332483295651312486"],
            ["N" => "5332433525570286158"],
            ["O" => "5332327538662322548"],
            ["P" => "5332693912257573934"],
            ["Q" => "5332552264236151889"],
            ["R" => "5332703618883663337"],
            ["S" => "5332425962132877406"],
            ["T" => "5332722168847413749"],
            ["U" => "5332597133759493970"],
            ["V" => "5332271162921595981"],
            ["W" => "5332797906300711879"],
            ["X" => "5332687263648198396"],
            ["Y" => "5332645460731507458"],
            ["Z" => "5332725888289093634"],
            [" " => "5380069596260742880"],
            ["0" => "5375536082186154221"],
            ["1" => "5370704514561093615"],
            ["2" => "5372991773624774501"],
            ["3" => "5370760374905747934"],
            ["4" => "5372923273191370827"],
            ["5" => "5372812377135789260"],
            ["6" => "5377677857822618738"],
            ["7" => "5372944481739879706"],
            ["8" => "5375318911459798766"],
            ["9" => "5373204164052528927"],
            ["!" => "5366220431265117253"],
            ["?" => "5366257853315167048"],
            ["." => "5418275155719763000"],
            ["," => "5415790156361774328"],
            ["-" => "5418206758365574104"],
            ["+" => "5417974701282571313"],
            [":" => "5458572256877757755"],
            ["*" => "5418176590515285448"],
            ["=" => "5418047612647386656"],
            ["#" => "5418049339224240521"],
            ["%" => "5375549675757645960"],
            ["$" => "5366352986840772584"],
            ["/" => "5418163602534185232"],
            ["<" => "5456651736481544157"],
            [">" => "5458742818619012939"],
            ["&" => "5417877347258871779"],
        ];
    }
}
if(preg_match("/\.custom/i", $bmessage_text) or preg_match("/\#custom/i", $bmessage_text) or preg_match("/\.emoji/i", $bmessage_text) or preg_match("/\#emoji/i", $bmessage_text)){
    if(preg_match("/emoji/i", $bmessage_text)){
        $ctext = explode("emoji", $bmessage_text)[1];
        $ctextr = explode(" ",$ctext)[0];
        if(is_numeric($ctextr) and $ctextr != ""){
            $emojiArray = rande("$ctextr");
        }else{
            $emojiArray = rande("r");
        }
        $ctext = str_replace("$ctextr ", "", $ctext);
    }elseif(preg_match("/custom/i", $bmessage_text)){
        $ctext = explode("custom ", $bmessage_text)[1];
        $ctextr = explode(" ",$ctext)[0];
        if(is_numeric($ctextr) and $ctextr != ""){
            $emojiArray = rande("$ctextr");
        }else{
            $emojiArray = rande("r");
        }
        $ctext = str_replace("$ctextr ", "", $ctext);
    }
    if($ctext == ""){
        $ctext = " ";
    }
    $emojim = "🔤";

    $textLength = strlen($ctext);
    //$emojiText = str_repeat($emojim, $textLength);
    for ($i = 0; $i < $textLength; $i++) {
        if ($ctext[$i] === "\n") {
            $emojiText .= " \n";
        } else {
            $emojiText .= "$emojim";
        }
    }
    
    for($i = 0; $i < strlen($ctext); $i++){
        foreach ($emojiArray as $item) {
            if (array_key_exists($ctext[$i], $item)) {
                $eid = $item[$ctext[$i]];
                break;
            }
        }
        if($ctext[$i] == "\n"){
        }else{
            $modifiedText[] = ["offset" => $i*2, "length" => 2, "type" => "custom_emoji", "custom_emoji_id" => "$eid"];
        }
    }
    //console(json_encode($modifiedText)." e");
    if($bmessage_cid == $bmessage_fid and $akkbuyruqlarim == 0){
        if($yozmoqdam){
            bot('sendChatAction',[
                'business_connection_id'=>$bmessage_id,
                'chat_id'=>$bmessage_cid,
                'action'=>"typing",
            ]);
        }
        if($replym){
            bot('sendMessage',[
                'business_connection_id'=>$bmessage_id,
                'chat_id'=>$bmessage_cid, 
                'message_effect_id'=>"5044101728060834560",
                'reply_to_message_id' => $bmessage_mid,
                'text'=>"$emojiText",
                'entities'=>json_encode($modifiedText)
            ]);
        }else{
            bot('sendMessage',[
                'business_connection_id'=>$bmessage_id,
                'chat_id'=>$bmessage_cid, 
                'message_effect_id'=>"5044101728060834560",
                'text'=>"$emojiText",
                'entities'=>json_encode($modifiedText)
            ]);
        }
    }else{
        bot('editMessageText',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid, 
            'message_id' => $bmessage_mid,
            'message_effect_id'=>"5044101728060834560",
            'reply_to_message_id' => $bmessage_mid,
            'text'=>"$emojiText",
            'entities'=>json_encode($modifiedText)
        ]);
    }
}




if($bmessage_text == ".saved_messages" or $bmessage_text=="#saved_messages" or $bmessage_text == ".auto_messages" or $bmessage_text=="#auto_messages"){
    if($bmessage_cid == $bmessage_fid){
    }else{
        if($akkxabarsonim > 0){
            $akkxabarsonca = mysqli_query($connect, "SELECT * FROM akk$bmessage_fid");
            $rowakka = mysqli_fetch_assoc($akkxabarsonca);
    
            $savolakka = $rowakka['savoltext'];
            $mediaurlakka = $rowakka['mediaurl'];
            $javobakka = $rowakka['javobtext'];
            $javobemojiakka = $rowakka['javobemoji'];
            $typeakka = $rowakka['type'];
            
            $editid = $rowakka['id'];
            
            $or = $akkxabarsonim;
            bot('editMessageText',[
                'business_connection_id'=>$bmessage_id,
                'chat_id'=>$bmessage_cid, 
                'message_id' => $bmessage_mid,
                'text'=>"$javobakka

$savolakka

1/$akkxabarsonim",
                'entities'=>"$javobemojiakka",
                'reply_markup'=>json_encode([
                    'inline_keyboard'=>[ 
                        [['text'=>"Edit message️",'callback_data'=>"tahrirla_$editid"]],
                        [['text'=>"«️",'callback_data'=>"orqaga_$or"],['text'=>"»",'callback_data'=>"oldinga_1"]],
                    ]
                ])
            ]);
            mysqli_query($connect, "UPDATE milliy SET step='0' WHERE chat_id='$bmessage_fid'");
        }else{
            bot('sendMessage',[
                'business_connection_id'=>$bmessage_id,
                'chat_id'=>$bmessage_cid,
                'message_effect_id'=>"5170257231215591956",
                'text'=>"Siz avto xabar qo'shmagansiz .add_message buyrug'i orqali xabar qo'shing keyin bu buyruq ishlaydi",
            ]);
        }
    }
}


if($bmessage_text == ".add_message" or $bmessage_text=="#add_message"){
    if($bmessage_cid == $bmessage_fid){
    }else{
        if($akkxabarsonim < $xabarsonim){
            bot('editMessageText',[
                'business_connection_id'=>$bmessage_id,
                'chat_id'=>$bmessage_cid, 
                'message_id' => $bmessage_mid,
                'text'=>"💬Avto javob uchun matn kiriting:✍️

❗️Misol uchun: Salom",
                'entities'=>"[{\"offset\":0,\"length\":2,\"type\":\"bold\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260535596941582167\"},{\"offset\":2,\"length\":31,\"type\":\"bold\"},{\"offset\":33,\"length\":2,\"type\":\"bold\"},{\"offset\":33,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5470060791883374114\"},{\"offset\":37,\"length\":2,\"type\":\"bold\"},{\"offset\":37,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5274099962655816924\"},{\"offset\":39,\"length\":13,\"type\":\"bold\"},{\"offset\":52,\"length\":5,\"type\":\"code\"}]",
            ]);
            mysqli_query($connect, "UPDATE milliy SET step='add_savol$bmessage_mid' WHERE chat_id='$bmessage_fid'");
        }else{
            bot('editMessageText',[
                'business_connection_id'=>$bmessage_id,
                'chat_id'=>$bmessage_cid, 
                'message_id' => $bmessage_mid,
                'text'=>"👤Siz Oddiy tarifida $xabarsonim ta avto xabar limitiga yetib keldingiz. Endi .auto_messages  orqali oldingi avto xabarlarni tahrirlashingiz mumkin✔️

🔒Imkonyatlarni➡️qilish uchun balansizngizni 50⭐️ga to'ldiring va Yulduzli tarifiga o'ting✅",
                'entities'=>"[{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258011929993026890\"},{\"offset\":69,\"length\":15,\"type\":\"code\"},{\"offset\":138,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5206607081334906820\"},{\"offset\":142,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5765140653029724793\"},{\"offset\":157,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5204189706237004154\"},{\"offset\":189,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5954188131098956866\"},{\"offset\":232,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5211112665237175703\"}]",
                'reply_markup'=>json_encode([
                    'inline_keyboard'=>[ 
                        [['text'=>"⭐️ xarid qilish",'url'=>"https://t.me/$botusername?start=yulduz"]],
                        [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                    ]
                ])
            ]);
        }
    }
}
if(preg_match("/add_savol/i", $bstep)){
    if($bmessage_cid == $bmessage_fid){
    }else{
        $bmessage_midm = explode("add_savol", $bstep)[1];
        $emoji = json_encode($bmessage_emojitext);
        bot('editMessageText',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid, 
            'message_id' => $bmessage_midm,
            'text'=>"$bmessage_text",
            'entities'=>"$emoji",
        ]);
        mysqli_query($connect, "UPDATE milliy SET addsavol='$bmessage_text' WHERE chat_id='$bmessage_fid'");
        bot('editMessageText',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid, 
            'reply_to_message_id' => $bmessage_midm,
            'message_id' => $bmessage_mid,
            'text'=>"💬 Ikkinchi javob uchun matn kiriting:✍️
⭐Premium emojilarni qo'shib yuborsangiz ham bo'ladi✅

❗️Misol uchun: Alik👋",
            'entities'=>"[{\"offset\":0,\"length\":2,\"type\":\"bold\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260535596941582167\"},{\"offset\":2,\"length\":36,\"type\":\"bold\"},{\"offset\":38,\"length\":2,\"type\":\"bold\"},{\"offset\":38,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5470060791883374114\"},{\"offset\":40,\"length\":1,\"type\":\"bold\"},{\"offset\":41,\"length\":1,\"type\":\"bold\"},{\"offset\":41,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"6136464120779638846\"},{\"offset\":42,\"length\":50,\"type\":\"bold\"},{\"offset\":92,\"length\":1,\"type\":\"bold\"},{\"offset\":92,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"6296367896398399651\"},{\"offset\":93,\"length\":2,\"type\":\"bold\"},{\"offset\":95,\"length\":2,\"type\":\"bold\"},{\"offset\":95,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5274099962655816924\"},{\"offset\":97,\"length\":13,\"type\":\"bold\"},{\"offset\":110,\"length\":4,\"type\":\"code\"},{\"offset\":114,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5472055112702629499\"}]",
        ]);
        mysqli_query($connect, "UPDATE milliy SET step='add_javob$bmessage_mid' WHERE chat_id='$bmessage_fid'");
    }
}
if(preg_match("/add_javob/i", $bstep)){
    if($bmessage_cid == $bmessage_fid){
    }else{
        $xabarsonim2 = $xabarsonim+1;
        $bmessage_midm = explode("add_javob", $bstep)[1];
        $emoji = json_encode($bmessage_emojitext);
        bot('editMessageText',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid, 
            'message_id' => $bmessage_midm,
            'text'=>"$bmessage_text",
            'entities'=>"$emoji",
        ]);
        mysqli_query($connect, "INSERT INTO akk$bmessage_fid (savoltext, mediaurl, javobtext, javobemoji, type) VALUES ('$addsavolm', '0', '$bmessage_text', '$emoji', 'text')");
        bot('editMessageText',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid, 
            'reply_to_message_id' => $bmessage_midm,
            'message_id' => $bmessage_mid,
            'text'=>"💬Avto javoblar muvafaqqiyatli saqlandi✔️

👤Endi kimdir sizga yozsa boyagi kiritgan javobingiz avtomatik yuboriladi💬",
            'entities'=>"[{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260535596941582167\"},{\"offset\":39,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5206607081334906820\"},{\"offset\":43,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258011929993026890\"},{\"offset\":116,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5443038326535759644\"}]",
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[ 
                    [['text'=>"Auto messages",'callback_data'=>"saqlangan2"],['text'=>"Add message",'callback_data'=>"avtojavob2"]],
                    [['text'=>"🔙 Back",'callback_data'=>"sozlamalar"]],
                ]
            ])
        ]);
        mysqli_query($connect, "UPDATE milliy SET step='0' WHERE chat_id='$bmessage_fid'");
        mysqli_query($connect, "UPDATE milliy SET addsavol='0' WHERE chat_id='$bmessage_fid'");
    }
}


if($bmessage_text==".help" or $bmessage_text=="#help"){
    if($bmessage_cid == $bmessage_fid and $akkbuyruqlarim == 0){
        if($yozmoqdam){
            bot('sendChatAction',[
                'business_connection_id'=>$bmessage_id,
                'chat_id'=>$bmessage_cid,
                'action'=>"typing",
            ]);
        }
        if($replym){
            bot('sendMessage',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid,
            'message_effect_id'=>"4925230459375322151",
            'reply_to_message_id' => $bmessage_mid,
            'text'=>"🤖 @MilliyChatBot buyruqlari: 💬

.help – 📖ChatBot dan foydalanish qoʻllanmasi!

.ping – 🚀ChatBot tezligi!  

.crypto – 💱Kripto valyuta narxlari!

.ai text – 🤖ChatGPT yoki ✨Gemini ga savol berish!

.emoji text – Matnni 🔠🔠🥶🔤😁🔤 premium emoji qilish!

.emoji1 text – Matnni 🔤🔤🔤 premium emoji qilish!

.emoji2 text – Matnni 🔤🔤🔤 premium emoji qilish!

.emoji3 text – Matnni 🔤🔤🔤 premium emoji qilish!

.emoji4 text – Matnni 🔤🔤🔤 premium emoji qilish!

.emoji5 text – Matnni 🥶🥶🥶 premium emoji qilish!

.emoji6 text – Matnni 🔠🔠🔠 premium emoji qilish!

.dice – rand🎲🏹🎳🎰⚽️🏀 har safar har xil yuboriladi!

.dice1 – 🎲 yuborish!

.dice2 – 🏹 yuborish!

.dice3 – 🎳 yuborish!

.dice4 – 🎰 yuborish!

.dice5 – ⚽️ yuborish!

.dice6 – 🏀 yuborish!

👤Support: @ismoillooff ☑
️️️️️️️️",
'entities'=>"[{\"offset\":0,\"length\":32,\"type\":\"blockquote\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5251344246669070017\"},{\"offset\":3,\"length\":14,\"type\":\"mention\"},{\"offset\":17,\"length\":12,\"type\":\"bold\"},{\"offset\":30,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5256087861953837635\"},{\"offset\":34,\"length\":5,\"type\":\"code\"},{\"offset\":42,\"length\":2,\"type\":\"bold\"},{\"offset\":42,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258328383183396223\"},{\"offset\":82,\"length\":5,\"type\":\"code\"},{\"offset\":90,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258332798409783582\"},{\"offset\":112,\"length\":7,\"type\":\"code\"},{\"offset\":122,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5471899089425667918\"},{\"offset\":150,\"length\":8,\"type\":\"code\"},{\"offset\":161,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5445243568903961265\"},{\"offset\":176,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5366045973988522066\"},{\"offset\":202,\"length\":367,\"type\":\"expandable_blockquote\"},{\"offset\":202,\"length\":11,\"type\":\"code\"},{\"offset\":223,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332703618883663337\"},{\"offset\":225,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332312390312668778\"},{\"offset\":227,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5922718059612605551\"},{\"offset\":229,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5211094355791594395\"},{\"offset\":231,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5190482708953834618\"},{\"offset\":233,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332321341024508571\"},{\"offset\":259,\"length\":12,\"type\":\"code\"},{\"offset\":281,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5226734466315067436\"},{\"offset\":283,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5330453760395191684\"},{\"offset\":285,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5330523098347218561\"},{\"offset\":311,\"length\":12,\"type\":\"code\"},{\"offset\":333,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5386505875336744038\"},{\"offset\":335,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5386321947657257487\"},{\"offset\":337,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5384215120169682553\"},{\"offset\":363,\"length\":12,\"type\":\"code\"},{\"offset\":385,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5190724421123318688\"},{\"offset\":387,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5190586806076186191\"},{\"offset\":389,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5190768496077709651\"},{\"offset\":415,\"length\":12,\"type\":\"code\"},{\"offset\":437,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210820276748566172\"},{\"offset\":439,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5213400521301313365\"},{\"offset\":441,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210687171417097576\"},{\"offset\":467,\"length\":12,\"type\":\"code\"},{\"offset\":489,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5922573379344273134\"},{\"offset\":491,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5922780993768394801\"},{\"offset\":493,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5922636974925024953\"},{\"offset\":519,\"length\":12,\"type\":\"code\"},{\"offset\":541,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332312390312668778\"},{\"offset\":543,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332381569350905644\"},{\"offset\":545,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332822842880832998\"},{\"offset\":571,\"length\":192,\"type\":\"expandable_blockquote\"},{\"offset\":571,\"length\":5,\"type\":\"code\"},{\"offset\":583,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5461059128841480896\"},{\"offset\":585,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5274080935950688944\"},{\"offset\":587,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5370853837689070338\"},{\"offset\":591,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5373101763442255191\"},{\"offset\":593,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5384088040677319401\"},{\"offset\":627,\"length\":6,\"type\":\"code\"},{\"offset\":636,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5461059128841480896\"},{\"offset\":650,\"length\":6,\"type\":\"code\"},{\"offset\":659,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5274080935950688944\"},{\"offset\":673,\"length\":6,\"type\":\"code\"},{\"offset\":682,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5370853837689070338\"},{\"offset\":696,\"length\":6,\"type\":\"code\"},{\"offset\":719,\"length\":6,\"type\":\"code\"},{\"offset\":728,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5373101763442255191\"},{\"offset\":742,\"length\":6,\"type\":\"code\"},{\"offset\":751,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5384088040677319401\"},{\"offset\":765,\"length\":30,\"type\":\"blockquote\"},{\"offset\":765,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260399854500191689\"},{\"offset\":767,\"length\":8,\"type\":\"bold\"},{\"offset\":776,\"length\":17,\"type\":\"mention\"},{\"offset\":794,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5933948939530145209\"}]",
                'reply_markup'=>json_encode([
                    'inline_keyboard'=>[ 
                        [['text'=>"⚙️ Settings",'callback_data'=>"sozlamalar"]],
                    ]
                ])
            ]);
        }else{
            bot('sendMessage',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid,
            'message_effect_id'=>"4925230459375322151",
            'text'=>"🤖 @MilliyChatBot buyruqlari: 💬

.help – 📖ChatBot dan foydalanish qoʻllanmasi!

.ping – 🚀ChatBot tezligi!  

.crypto – 💱Kripto valyuta narxlari!

.ai text – 🤖ChatGPT yoki ✨Gemini ga savol berish!

.emoji text – Matnni 🔠🔠🥶🔤😁🔤 premium emoji qilish!

.emoji1 text – Matnni 🔤🔤🔤 premium emoji qilish!

.emoji2 text – Matnni 🔤🔤🔤 premium emoji qilish!

.emoji3 text – Matnni 🔤🔤🔤 premium emoji qilish!

.emoji4 text – Matnni 🔤🔤🔤 premium emoji qilish!

.emoji5 text – Matnni 🥶🥶🥶 premium emoji qilish!

.emoji6 text – Matnni 🔠🔠🔠 premium emoji qilish!

.dice – rand🎲🏹🎳🎰⚽️🏀 har safar har xil yuboriladi!

.dice1 – 🎲 yuborish!

.dice2 – 🏹 yuborish!

.dice3 – 🎳 yuborish!

.dice4 – 🎰 yuborish!

.dice5 – ⚽️ yuborish!

.dice6 – 🏀 yuborish!

👤Support: @ismoillooff ☑
️️️️️️️️",
'entities'=>"[{\"offset\":0,\"length\":32,\"type\":\"blockquote\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5251344246669070017\"},{\"offset\":3,\"length\":14,\"type\":\"mention\"},{\"offset\":17,\"length\":12,\"type\":\"bold\"},{\"offset\":30,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5256087861953837635\"},{\"offset\":34,\"length\":5,\"type\":\"code\"},{\"offset\":42,\"length\":2,\"type\":\"bold\"},{\"offset\":42,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258328383183396223\"},{\"offset\":82,\"length\":5,\"type\":\"code\"},{\"offset\":90,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258332798409783582\"},{\"offset\":112,\"length\":7,\"type\":\"code\"},{\"offset\":122,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5471899089425667918\"},{\"offset\":150,\"length\":8,\"type\":\"code\"},{\"offset\":161,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5445243568903961265\"},{\"offset\":176,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5366045973988522066\"},{\"offset\":202,\"length\":367,\"type\":\"expandable_blockquote\"},{\"offset\":202,\"length\":11,\"type\":\"code\"},{\"offset\":223,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332703618883663337\"},{\"offset\":225,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332312390312668778\"},{\"offset\":227,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5922718059612605551\"},{\"offset\":229,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5211094355791594395\"},{\"offset\":231,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5190482708953834618\"},{\"offset\":233,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332321341024508571\"},{\"offset\":259,\"length\":12,\"type\":\"code\"},{\"offset\":281,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5226734466315067436\"},{\"offset\":283,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5330453760395191684\"},{\"offset\":285,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5330523098347218561\"},{\"offset\":311,\"length\":12,\"type\":\"code\"},{\"offset\":333,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5386505875336744038\"},{\"offset\":335,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5386321947657257487\"},{\"offset\":337,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5384215120169682553\"},{\"offset\":363,\"length\":12,\"type\":\"code\"},{\"offset\":385,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5190724421123318688\"},{\"offset\":387,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5190586806076186191\"},{\"offset\":389,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5190768496077709651\"},{\"offset\":415,\"length\":12,\"type\":\"code\"},{\"offset\":437,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210820276748566172\"},{\"offset\":439,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5213400521301313365\"},{\"offset\":441,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210687171417097576\"},{\"offset\":467,\"length\":12,\"type\":\"code\"},{\"offset\":489,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5922573379344273134\"},{\"offset\":491,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5922780993768394801\"},{\"offset\":493,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5922636974925024953\"},{\"offset\":519,\"length\":12,\"type\":\"code\"},{\"offset\":541,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332312390312668778\"},{\"offset\":543,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332381569350905644\"},{\"offset\":545,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332822842880832998\"},{\"offset\":571,\"length\":192,\"type\":\"expandable_blockquote\"},{\"offset\":571,\"length\":5,\"type\":\"code\"},{\"offset\":583,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5461059128841480896\"},{\"offset\":585,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5274080935950688944\"},{\"offset\":587,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5370853837689070338\"},{\"offset\":591,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5373101763442255191\"},{\"offset\":593,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5384088040677319401\"},{\"offset\":627,\"length\":6,\"type\":\"code\"},{\"offset\":636,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5461059128841480896\"},{\"offset\":650,\"length\":6,\"type\":\"code\"},{\"offset\":659,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5274080935950688944\"},{\"offset\":673,\"length\":6,\"type\":\"code\"},{\"offset\":682,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5370853837689070338\"},{\"offset\":696,\"length\":6,\"type\":\"code\"},{\"offset\":719,\"length\":6,\"type\":\"code\"},{\"offset\":728,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5373101763442255191\"},{\"offset\":742,\"length\":6,\"type\":\"code\"},{\"offset\":751,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5384088040677319401\"},{\"offset\":765,\"length\":30,\"type\":\"blockquote\"},{\"offset\":765,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260399854500191689\"},{\"offset\":767,\"length\":8,\"type\":\"bold\"},{\"offset\":776,\"length\":17,\"type\":\"mention\"},{\"offset\":794,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5933948939530145209\"}]",
                'reply_markup'=>json_encode([
                    'inline_keyboard'=>[ 
                        [['text'=>"⚙️ Settings",'callback_data'=>"sozlamalar"]],
                    ]
                ])
            ]);
        }
    }else{
        bot('editMessageText',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid,
            'message_id'=>$bmessage_mid,
            'text'=>"🤖 @MilliyChatBot buyruqlari: 🤖

.help – 📖ChatBot dan foydalanish qoʻllanmasi!

.ping – 🚀ChatBot tezligi!

.settings – ⚙ChatBot sozlanmalari!

.add_message – 💬Avto xabar qo'shish!

.auto_messages – 📄Avto xabarlarni koʻrish!

.info – 👥ikki tomon haqida ma'lumot!

.crypto – 💱Kripto valyuta narxlari!

.ai text – 🤖ChatGPT yoki ✨Gemini ga savol berish!

.emoji text – Matnni 🔠🔠🥶🔤😁🔤 premium emoji qilish!

.emoji1 text – Matnni 🔤🔤🔤 premium emoji qilish!

.emoji2 text – Matnni 🔤🔤🔤 premium emoji qilish!

.emoji3 text – Matnni 🔤🔤🔤 premium emoji qilish!

.emoji4 text – Matnni 🔤🔤🔤 premium emoji qilish!

.emoji5 text – Matnni 🥶🥶🥶 premium emoji qilish!

.emoji6 text – Matnni 🔠🔠🔠 premium emoji qilish!

.dice – rand🎲🏹🎳🎰⚽️🏀 har safar har xil yuboriladi!

.dice1 – 🎲 yuborish!

.dice2 – 🏹 yuborish!

.dice3 – 🎳 yuborish!

.dice4 – 🎰 yuborish!

.dice5 – ⚽️ yuborish!

.dice6 – 🏀 yuborish!

👤Support: @ismoillooff ☑
️️️️️️️️️️️️",
'entities'=>"[{\"offset\":0,\"length\":32,\"type\":\"blockquote\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5251344246669070017\"},{\"offset\":3,\"length\":14,\"type\":\"mention\"},{\"offset\":17,\"length\":12,\"type\":\"bold\"},{\"offset\":30,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5256087861953837635\"},{\"offset\":34,\"length\":5,\"type\":\"code\"},{\"offset\":42,\"length\":2,\"type\":\"bold\"},{\"offset\":42,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258328383183396223\"},{\"offset\":82,\"length\":5,\"type\":\"code\"},{\"offset\":90,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5256263173928926820\"},{\"offset\":110,\"length\":9,\"type\":\"code\"},{\"offset\":122,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258096772776991776\"},{\"offset\":146,\"length\":13,\"type\":\"code\"},{\"offset\":161,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260535596941582167\"},{\"offset\":185,\"length\":15,\"type\":\"code\"},{\"offset\":202,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258477770735885832\"},{\"offset\":230,\"length\":5,\"type\":\"code\"},{\"offset\":238,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258513401784573443\"},{\"offset\":269,\"length\":7,\"type\":\"code\"},{\"offset\":279,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5471899089425667918\"},{\"offset\":307,\"length\":8,\"type\":\"code\"},{\"offset\":318,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5445243568903961265\"},{\"offset\":333,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5366045973988522066\"},{\"offset\":359,\"length\":367,\"type\":\"expandable_blockquote\"},{\"offset\":359,\"length\":11,\"type\":\"code\"},{\"offset\":380,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332703618883663337\"},{\"offset\":382,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332312390312668778\"},{\"offset\":384,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5922718059612605551\"},{\"offset\":386,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5211094355791594395\"},{\"offset\":388,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5190482708953834618\"},{\"offset\":390,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332321341024508571\"},{\"offset\":416,\"length\":12,\"type\":\"code\"},{\"offset\":438,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5226734466315067436\"},{\"offset\":440,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5330453760395191684\"},{\"offset\":442,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5330523098347218561\"},{\"offset\":468,\"length\":12,\"type\":\"code\"},{\"offset\":490,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5386505875336744038\"},{\"offset\":492,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5386321947657257487\"},{\"offset\":494,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5384215120169682553\"},{\"offset\":520,\"length\":12,\"type\":\"code\"},{\"offset\":542,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5190724421123318688\"},{\"offset\":544,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5190586806076186191\"},{\"offset\":546,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5190768496077709651\"},{\"offset\":572,\"length\":12,\"type\":\"code\"},{\"offset\":594,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210820276748566172\"},{\"offset\":596,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5213400521301313365\"},{\"offset\":598,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210687171417097576\"},{\"offset\":624,\"length\":12,\"type\":\"code\"},{\"offset\":646,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5922573379344273134\"},{\"offset\":648,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5922780993768394801\"},{\"offset\":650,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5922636974925024953\"},{\"offset\":676,\"length\":12,\"type\":\"code\"},{\"offset\":698,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332312390312668778\"},{\"offset\":700,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332381569350905644\"},{\"offset\":702,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332822842880832998\"},{\"offset\":728,\"length\":192,\"type\":\"expandable_blockquote\"},{\"offset\":728,\"length\":5,\"type\":\"code\"},{\"offset\":740,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5461059128841480896\"},{\"offset\":742,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5274080935950688944\"},{\"offset\":744,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5370853837689070338\"},{\"offset\":748,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5373101763442255191\"},{\"offset\":750,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5384088040677319401\"},{\"offset\":784,\"length\":6,\"type\":\"code\"},{\"offset\":793,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5461059128841480896\"},{\"offset\":807,\"length\":6,\"type\":\"code\"},{\"offset\":816,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5274080935950688944\"},{\"offset\":830,\"length\":6,\"type\":\"code\"},{\"offset\":839,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5370853837689070338\"},{\"offset\":853,\"length\":6,\"type\":\"code\"},{\"offset\":876,\"length\":6,\"type\":\"code\"},{\"offset\":885,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5373101763442255191\"},{\"offset\":899,\"length\":6,\"type\":\"code\"},{\"offset\":908,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5384088040677319401\"},{\"offset\":922,\"length\":30,\"type\":\"blockquote\"},{\"offset\":922,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260399854500191689\"},{\"offset\":924,\"length\":8,\"type\":\"bold\"},{\"offset\":933,\"length\":17,\"type\":\"mention\"},{\"offset\":951,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5933948939530145209\"}]",
                'reply_markup'=>json_encode([
                    'inline_keyboard'=>[ 
                        [['text'=>"⚙️ Settings",'callback_data'=>"sozlamalar"]],
                    ]
                ])
            ]);
    }
}
if($data == "akkorqaga"){
    if($bcal_cid == $bcal_bid){
        chaptaraf();
    }else{
        bot('editMessageText',[
            'business_connection_id'=>$bcal_id,
            'chat_id'=>$bcal_cid,
            'message_id'=>$bcal_mid,
            'text'=>"🤖 @MilliyChatBot buyruqlari: 🤖

.help – 📖ChatBot dan foydalanish qoʻllanmasi!

.ping – 🚀ChatBot tezligi!

.settings – ⚙ChatBot sozlanmalari!

.add_message – 💬Avto xabar qo'shish!

.auto_messages – 📄Avto xabarlarni koʻrish!

.info – 👥ikki tomon haqida ma'lumot!

.crypto – 💱Kripto valyuta narxlari!

.ai text – 🤖ChatGPT yoki ✨Gemini ga savol berish!

.emoji text – Matnni 🔠🔠🥶🔤😁🔤 premium emoji qilish!

.emoji1 text – Matnni 🔤🔤🔤 premium emoji qilish!

.emoji2 text – Matnni 🔤🔤🔤 premium emoji qilish!

.emoji3 text – Matnni 🔤🔤🔤 premium emoji qilish!

.emoji4 text – Matnni 🔤🔤🔤 premium emoji qilish!

.emoji5 text – Matnni 🥶🥶🥶 premium emoji qilish!

.emoji6 text – Matnni 🔠🔠🔠 premium emoji qilish!

.dice – rand🎲🏹🎳🎰⚽️🏀 har safar har xil yuboriladi!

.dice1 – 🎲 yuborish!

.dice2 – 🏹 yuborish!

.dice3 – 🎳 yuborish!

.dice4 – 🎰 yuborish!

.dice5 – ⚽️ yuborish!

.dice6 – 🏀 yuborish!

👤Support: @ismoillooff ☑
️️️️️️️️️️️️",
'entities'=>"[{\"offset\":0,\"length\":32,\"type\":\"blockquote\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5251344246669070017\"},{\"offset\":3,\"length\":14,\"type\":\"mention\"},{\"offset\":17,\"length\":12,\"type\":\"bold\"},{\"offset\":30,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5256087861953837635\"},{\"offset\":34,\"length\":5,\"type\":\"code\"},{\"offset\":42,\"length\":2,\"type\":\"bold\"},{\"offset\":42,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258328383183396223\"},{\"offset\":82,\"length\":5,\"type\":\"code\"},{\"offset\":90,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5256263173928926820\"},{\"offset\":110,\"length\":9,\"type\":\"code\"},{\"offset\":122,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258096772776991776\"},{\"offset\":146,\"length\":13,\"type\":\"code\"},{\"offset\":161,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260535596941582167\"},{\"offset\":185,\"length\":15,\"type\":\"code\"},{\"offset\":202,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258477770735885832\"},{\"offset\":230,\"length\":5,\"type\":\"code\"},{\"offset\":238,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258513401784573443\"},{\"offset\":269,\"length\":7,\"type\":\"code\"},{\"offset\":279,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5471899089425667918\"},{\"offset\":307,\"length\":8,\"type\":\"code\"},{\"offset\":318,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5445243568903961265\"},{\"offset\":333,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5366045973988522066\"},{\"offset\":359,\"length\":367,\"type\":\"expandable_blockquote\"},{\"offset\":359,\"length\":11,\"type\":\"code\"},{\"offset\":380,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332703618883663337\"},{\"offset\":382,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332312390312668778\"},{\"offset\":384,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5922718059612605551\"},{\"offset\":386,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5211094355791594395\"},{\"offset\":388,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5190482708953834618\"},{\"offset\":390,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332321341024508571\"},{\"offset\":416,\"length\":12,\"type\":\"code\"},{\"offset\":438,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5226734466315067436\"},{\"offset\":440,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5330453760395191684\"},{\"offset\":442,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5330523098347218561\"},{\"offset\":468,\"length\":12,\"type\":\"code\"},{\"offset\":490,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5386505875336744038\"},{\"offset\":492,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5386321947657257487\"},{\"offset\":494,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5384215120169682553\"},{\"offset\":520,\"length\":12,\"type\":\"code\"},{\"offset\":542,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5190724421123318688\"},{\"offset\":544,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5190586806076186191\"},{\"offset\":546,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5190768496077709651\"},{\"offset\":572,\"length\":12,\"type\":\"code\"},{\"offset\":594,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210820276748566172\"},{\"offset\":596,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5213400521301313365\"},{\"offset\":598,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210687171417097576\"},{\"offset\":624,\"length\":12,\"type\":\"code\"},{\"offset\":646,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5922573379344273134\"},{\"offset\":648,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5922780993768394801\"},{\"offset\":650,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5922636974925024953\"},{\"offset\":676,\"length\":12,\"type\":\"code\"},{\"offset\":698,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332312390312668778\"},{\"offset\":700,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332381569350905644\"},{\"offset\":702,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5332822842880832998\"},{\"offset\":728,\"length\":192,\"type\":\"expandable_blockquote\"},{\"offset\":728,\"length\":5,\"type\":\"code\"},{\"offset\":740,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5461059128841480896\"},{\"offset\":742,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5274080935950688944\"},{\"offset\":744,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5370853837689070338\"},{\"offset\":748,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5373101763442255191\"},{\"offset\":750,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5384088040677319401\"},{\"offset\":784,\"length\":6,\"type\":\"code\"},{\"offset\":793,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5461059128841480896\"},{\"offset\":807,\"length\":6,\"type\":\"code\"},{\"offset\":816,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5274080935950688944\"},{\"offset\":830,\"length\":6,\"type\":\"code\"},{\"offset\":839,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5370853837689070338\"},{\"offset\":853,\"length\":6,\"type\":\"code\"},{\"offset\":876,\"length\":6,\"type\":\"code\"},{\"offset\":885,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5373101763442255191\"},{\"offset\":899,\"length\":6,\"type\":\"code\"},{\"offset\":908,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5384088040677319401\"},{\"offset\":922,\"length\":30,\"type\":\"blockquote\"},{\"offset\":922,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260399854500191689\"},{\"offset\":924,\"length\":8,\"type\":\"bold\"},{\"offset\":933,\"length\":17,\"type\":\"mention\"},{\"offset\":951,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5933948939530145209\"}]",
                'reply_markup'=>json_encode([
                    'inline_keyboard'=>[ 
                        [['text'=>"⚙️ Settings",'callback_data'=>"sozlamalar"]],
                    ]
                ])
            ]);
    }
}
if($data == "sozlamalar"){
    if($bcal_cid == $bcal_bid){
        chaptaraf();
    }else{
        if($tarifmc == 0){
            $trifem = "   Oddiy";
        }elseif($tarifmc == 1){
            $trifem = "Yulduzli";
        }elseif($tarifmc == 2){
            $trifem = "     VIP";
        }
        $emoji1 = 232 + strlen($balansmc);
        $emoji2 = 236 + strlen($balansmc);
        $emoji3 = 238 + strlen($balansmc);
        
        $tahrirlanganmct = ($tahrirlanganmc == 1) ? "on" : "off";
        $uchirilganmct = ($uchirilganmc == 1) ? "on" : "off";
        $replymct = ($replymc == 1) ? "on" : "off";
        $yozmoqdamct = ($yozmoqdamc == 1) ? "on" : "off";
        
        $akkbuyruqlarimct = ($akkbuyruqlarimc == 1) ? "o'zimga" : "hammaga";
        $chatgptmct = ($chatgptmc == 1) ? "Gemini" : "ChatGPT";
        $vipgptmct = ($vipgptmc == 1) ? "on" : "off";
    bot('editMessageText',[
        'business_connection_id'=>$bcal_id,
        'chat_id'=>$bcal_cid, 
        'message_id' => $bcal_mid,
            'text'=>"🤖 @MilliyChatBot sozlamalari ⚙️

✏️Tahrirlangan | 🎚
🗑O'chirlangan | 🎚

🤖ChatGPT | 🎚
✨Gemini | 🎚

⬅️Reply | 🎚
⌨️Yozmoqda | 🎚

📝Avto javob xabarlarni koʻrish
💬Avto javob uchun xabar qo'shish

⚡️Tarif: $trifem ✅
💰Balans: $balansmc ⭐️

👤Akaunt: $bcal_fname",
            'entities'=>"[{\"offset\":0,\"length\":32,\"type\":\"blockquote\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5251344246669070017\"},{\"offset\":3,\"length\":14,\"type\":\"mention\"},{\"offset\":3,\"length\":14,\"type\":\"bold\"},{\"offset\":17,\"length\":12,\"type\":\"bold\"},{\"offset\":30,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5339139919434498721\"},{\"offset\":34,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5334673106202010226\"},{\"offset\":36,\"length\":14,\"type\":\"bold\"},{\"offset\":51,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210881166499921911\"},{\"offset\":54,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5445267414562389170\"},{\"offset\":56,\"length\":14,\"type\":\"bold\"},{\"offset\":71,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210881166499921911\"},{\"offset\":75,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5445243568903961265\"},{\"offset\":77,\"length\":9,\"type\":\"bold\"},{\"offset\":87,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210881166499921911\"},{\"offset\":90,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5366045973988522066\"},{\"offset\":91,\"length\":9,\"type\":\"bold\"},{\"offset\":100,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210881166499921911\"},{\"offset\":104,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258236805890710909\"},{\"offset\":106,\"length\":8,\"type\":\"bold\"},{\"offset\":114,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210881166499921911\"},{\"offset\":117,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5841359499146825803\"},{\"offset\":119,\"length\":10,\"type\":\"bold\"},{\"offset\":130,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210881166499921911\"},{\"offset\":134,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5082613952479757015\"},{\"offset\":136,\"length\":29,\"type\":\"bold\"},{\"offset\":136,\"length\":29,\"type\":\"underline\"},{\"offset\":166,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5443038326535759644\"},{\"offset\":168,\"length\":31,\"type\":\"bold\"},{\"offset\":168,\"length\":31,\"type\":\"underline\"},{\"offset\":201,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258152182150077732\"},{\"offset\":203,\"length\":6,\"type\":\"bold\"},{\"offset\":219,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260726538302660868\"},{\"offset\":221,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258204546391351475\"},{\"offset\":223,\"length\":7,\"type\":\"bold\"},{\"offset\":$emoji1,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5954188131098956866\"},{\"offset\":$emoji2,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260399854500191689\"},{\"offset\":$emoji3,\"length\":7,\"type\":\"bold\"}]",
                'reply_markup'=>json_encode([
                    'inline_keyboard'=>[ 
                        [['text'=>"Edited messages | $tahrirlanganmct",'callback_data'=>"sozla#tahrirlangan"],['text'=>"Deleted messages | $uchirilganmct",'callback_data'=>"sozla#uchirilgan"]],
                        [['text'=>"Reply | $replymct",'callback_data'=>"sozla#reply"],['text'=>"Typing | $yozmoqdamct",'callback_data'=>"sozla#yozmoqda"]],
                        [['text'=>"Buyruqlar | $akkbuyruqlarimct",'callback_data'=>"sozla#buyruqlar"],['text'=>"Ai | $chatgptmct",'callback_data'=>"sozla#gpt"]],
                        [['text'=>"$chatgptmct auto reply | $vipgptmct",'callback_data'=>"sozla#vipgpt"]],
                        [['text'=>"Auto messages",'callback_data'=>"saqlangan"],['text'=>"Add message",'callback_data'=>"avtojavob"]],
                        [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                    ]
                ])
            ]);
    }
}

if($data == "avtojavob" or $data == "avtojavob2"){
    if($bcal_cid == $bcal_bid){
        chaptaraf();
    }else{
        if($akkxabarsonic < $xabarsonimc){
            if($data == "avtojavob"){
                $midc = bot('sendMessage',[
                    'business_connection_id'=>$bcal_id,
                    'chat_id'=>$bcal_cid, 
                    'text'=>"💬Avto javob uchun matn kiriting:✍️

❗️Misol uchun: Salom",
                    'entities'=>"[{\"offset\":0,\"length\":2,\"type\":\"bold\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260535596941582167\"},{\"offset\":2,\"length\":31,\"type\":\"bold\"},{\"offset\":33,\"length\":2,\"type\":\"bold\"},{\"offset\":33,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5470060791883374114\"},{\"offset\":37,\"length\":2,\"type\":\"bold\"},{\"offset\":37,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5274099962655816924\"},{\"offset\":39,\"length\":13,\"type\":\"bold\"},{\"offset\":52,\"length\":5,\"type\":\"code\"}]",
                ]);
            }else{
                $midc = bot('editMessageText',[
                    'business_connection_id'=>$bcal_id,
                    'chat_id'=>$bcal_cid, 
                    'message_id' => $bcal_mid,
                    'text'=>"💬Avto javob uchun matn kiriting:✍️

❗️Misol uchun: Salom",
                    'entities'=>"[{\"offset\":0,\"length\":2,\"type\":\"bold\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260535596941582167\"},{\"offset\":2,\"length\":31,\"type\":\"bold\"},{\"offset\":33,\"length\":2,\"type\":\"bold\"},{\"offset\":33,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5470060791883374114\"},{\"offset\":37,\"length\":2,\"type\":\"bold\"},{\"offset\":37,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5274099962655816924\"},{\"offset\":39,\"length\":13,\"type\":\"bold\"},{\"offset\":52,\"length\":5,\"type\":\"code\"}]",
                ]); 
            }
            $midce = $midc->result->message_id;
            mysqli_query($connect, "UPDATE milliy SET step='add_savol$midce' WHERE chat_id='$bcal_bid'");
        }else{
            bot('sendMessage',[
                'business_connection_id'=>$bcal_id,
                'chat_id'=>$bcal_cid, 
                'text'=>"👤Siz Oddiy tarifida $xabarsonimc ta avto xabar limitiga yetib keldingiz. Endi .auto_messages  orqali oldingi avto xabarlarni tahrirlashingiz mumkin✔️

🔒Imkonyatlarni➡️qilish uchun balansizngizni 50⭐️ga to'ldiring va Yulduzli tarifiga o'ting✅",
                'entities'=>"[{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258011929993026890\"},{\"offset\":69,\"length\":15,\"type\":\"code\"},{\"offset\":138,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5206607081334906820\"},{\"offset\":142,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5765140653029724793\"},{\"offset\":157,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5204189706237004154\"},{\"offset\":189,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5954188131098956866\"},{\"offset\":232,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5211112665237175703\"}]",
                'reply_markup'=>json_encode([
                    'inline_keyboard'=>[ 
                        [['text'=>"⭐️ xarid qilish",'url'=>"https://t.me/$botusername?start=yulduz"]],
                        [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                    ]
                ])
            ]);
        }
    }
}




if($data == "saqlangan" or $data == "saqlangan2"){
    if($bcal_cid == $bcal_bid){
        chaptaraf();
    }else{
        if($akkxabarsonic > 0){
            $akkxabarsonca = mysqli_query($connect, "SELECT * FROM akk$bcal_bid");
            $rowakka = mysqli_fetch_assoc($akkxabarsonca);
    
            $savolakka = $rowakka['savoltext'];
            $mediaurlakka = $rowakka['mediaurl'];
            $javobakka = $rowakka['javobtext'];
            $javobemojiakka = $rowakka['javobemoji'];
            $typeakka = $rowakka['type'];
            
            $editid = $rowakka['id'];
            
            $or = $akkxabarsonic;
            if($data == "saqlangan"){
                bot('sendMessage',[
                    'business_connection_id'=>$bcal_id,
                    'chat_id'=>$bcal_cid, 
                    'text'=>"$javobakka

$savolakka

1/$akkxabarsonic",
                    'entities'=>"$javobemojiakka",
                    'reply_markup'=>json_encode([
                        'inline_keyboard'=>[ 
                            [['text'=>"Edit message️",'callback_data'=>"tahrirla_$editid"]],
                            [['text'=>"«️",'callback_data'=>"orqaga_$or"],['text'=>"»",'callback_data'=>"oldinga_1"]],
                        ]
                    ])
                ]);
            }else{
                bot('editMessageText',[
                    'business_connection_id'=>$bcal_id,
                    'chat_id'=>$bcal_cid, 
                    'message_id' => $bcal_mid,
                    'text'=>"$javobakka

$savolakka

1/$akkxabarsonic",
                    'entities'=>"$javobemojiakka",
                    'reply_markup'=>json_encode([
                        'inline_keyboard'=>[ 
                            [['text'=>"Edit message️",'callback_data'=>"tahrirla_$editid"]],
                            [['text'=>"«️",'callback_data'=>"orqaga_$or"],['text'=>"»",'callback_data'=>"oldinga_1"]],
                            [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                        ]
                    ])
                ]); 
            }
            mysqli_query($connect, "UPDATE milliy SET step='0' WHERE chat_id='$bcal_bid'");
        }else{
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_id,
                'text' => "Siz avto xabar qo'shmagansiz .add_message buyrug'i orqali xabar qo'shing keyin bu tugma ishlaydi",
                'show_alert' => true,
            ]);
        }
    }
}
if(preg_match("/orqaga_/i", $data)){
    if($bcal_cid == $bcal_bid){
        chaptaraf();
    }else{
        $chiq = explode("orqaga_", $data)[1]-1;
        
        $akkxabarsonca = mysqli_query($connect, "SELECT * FROM akk$bcal_bid");
        $rows = mysqli_fetch_all($akkxabarsonca, MYSQLI_ASSOC);
        $fifthRow = $rows["$chiq"];
        $savolakka = $fifthRow['savoltext'];
        $mediaurlakka = $fifthRow['mediaurl'];
        $javobakka = $fifthRow['javobtext'];
        $javobemojiakka = $fifthRow['javobemoji'];
        $typeakka = $fifthRow['type'];
        
        $editid = $fifthRow['id'];

            if($chiq <= 0){
                $or = $akkxabarsonic;
                $ol = 1;
            }else{
                $or = $chiq;
                $ol = $chiq + 1;
            }
        bot('editMessageText',[
            'business_connection_id'=>$bcal_id,
            'chat_id'=>$bcal_cid, 
            'message_id' => $bcal_mid,
            'text'=>"$javobakka

$savolakka

$ol/$akkxabarsonic",
            'entities'=>"$javobemojiakka",
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[ 
                    [['text'=>"Edit message",'callback_data'=>"tahrirla_$editid"]],
                        [['text'=>"«️",'callback_data'=>"orqaga_$or"],['text'=>"»",'callback_data'=>"oldinga_$ol"]],
                ]
            ])
        ]);
    }
}
if(preg_match("/oldinga_/i", $data)){
    if($bcal_cid == $bcal_bid){
        chaptaraf();
    }else{
        $chiq = explode("oldinga_", $data)[1]+1;
        
        $akkxabarsonca = mysqli_query($connect, "SELECT * FROM akk$bcal_bid");
        $rows = mysqli_fetch_all($akkxabarsonca, MYSQLI_ASSOC);
        $fifthRow = $rows[$chiq-1];
        $savolakka = $fifthRow['savoltext'];
        $mediaurlakka = $fifthRow['mediaurl'];
        $javobakka = $fifthRow['javobtext'];
        $javobemojiakka = $fifthRow['javobemoji'];
        $typeakka = $fifthRow['type'];
        
        $editid = $fifthRow['id'];
        
        $nechi = $stepc + 1;
        
            if($chiq >= $akkxabarsonic){
                $or = $akkxabarsonic-1;
                $ol = 0;
            }else{
                $or = $chiq - 1;
                $ol = $chiq;
            }
            
        bot('editMessageText',[
            'business_connection_id'=>$bcal_id,
            'chat_id'=>$bcal_cid, 
            'message_id' => $bcal_mid,
            'text'=>"$javobakka

$savolakka

$chiq/$akkxabarsonic",
            'entities'=>"$javobemojiakka",
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[ 
                    [['text'=>"Edit message",'callback_data'=>"tahrirla_$editid"]],
                        [['text'=>"«️",'callback_data'=>"orqaga_$or"],['text'=>"»",'callback_data'=>"oldinga_$ol"]],
                ]
            ])
        ]);
    }
}
if(preg_match("/tahrirla_/i", $data)){
    if($bcal_cid == $bcal_bid){
        chaptaraf();
    }else{
        $chiq = explode("tahrirla_", $data)[1];
        bot('editMessageText',[
            'business_connection_id'=>$bcal_id,
            'chat_id'=>$bcal_cid, 
            'message_id' => $bcal_mid,
            'text'=>"💬 Avto javobni tahrirlash uchun matn kiriting:✍️

❗️Misol uchun: Assalomu alaykum",
            'entities'=>"[{\"offset\":0,\"length\":2,\"type\":\"bold\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260535596941582167\"},{\"offset\":2,\"length\":45,\"type\":\"bold\"},{\"offset\":47,\"length\":2,\"type\":\"bold\"},{\"offset\":47,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5470060791883374114\"},{\"offset\":51,\"length\":2,\"type\":\"bold\"},{\"offset\":51,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5274099962655816924\"},{\"offset\":53,\"length\":13,\"type\":\"bold\"},{\"offset\":66,\"length\":16,\"type\":\"code\"}]",
        ]);
        mysqli_query($connect, "UPDATE milliy SET step='addeditsavol#$chiq#$bcal_mid' WHERE chat_id='$bcal_bid'");
    }
}
if(preg_match("/addeditsavol#/i", $bstep)){
    if($bmessage_cid == $bmessage_fid){
    }else{
        $chiq = explode("#", $bstep)[1];
        $bmessage_midm = explode("#", $bstep)[2];
        $emoji = json_encode($bmessage_emojitext);
        bot('editMessageText',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid, 
            'message_id' => $bmessage_midm,
            'text'=>"$bmessage_text",
            'entities'=>"$emoji",
        ]);
        mysqli_query($connect, "UPDATE milliy SET addsavol='$bmessage_text' WHERE chat_id='$bmessage_fid'");
        bot('editMessageText',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid, 
            'reply_to_message_id' => $bmessage_midm,
            'message_id' => $bmessage_mid,
            'text'=>"💬 Ikkinchi javobni tahrirlash uchun matn kiriting:✍️
⭐Premium emojilarni qo'shib yuborsangiz ham bo'ladi✅

❗️Misol uchun: Voalaykum assalom👋",
            'entities'=>"[{\"offset\":0,\"length\":2,\"type\":\"bold\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260535596941582167\"},{\"offset\":2,\"length\":49,\"type\":\"bold\"},{\"offset\":51,\"length\":2,\"type\":\"bold\"},{\"offset\":51,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5470060791883374114\"},{\"offset\":53,\"length\":1,\"type\":\"bold\"},{\"offset\":54,\"length\":1,\"type\":\"bold\"},{\"offset\":54,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"6136464120779638846\"},{\"offset\":55,\"length\":50,\"type\":\"bold\"},{\"offset\":105,\"length\":1,\"type\":\"bold\"},{\"offset\":105,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"6296367896398399651\"},{\"offset\":106,\"length\":2,\"type\":\"bold\"},{\"offset\":108,\"length\":2,\"type\":\"bold\"},{\"offset\":108,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5274099962655816924\"},{\"offset\":110,\"length\":13,\"type\":\"bold\"},{\"offset\":123,\"length\":17,\"type\":\"code\"},{\"offset\":140,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5472055112702629499\"}]",
        ]);
        mysqli_query($connect, "UPDATE milliy SET step='addeditjavob#$chiq#$bmessage_mid' WHERE chat_id='$bmessage_fid'");
    }
}
if(preg_match("/addeditjavob#/i", $bstep)){
    if($bmessage_cid == $bmessage_fid){
    }else{
        $chiq = explode("#", $bstep)[1];
        $bmessage_midm = explode("#", $bstep)[2];
        $emoji = json_encode($bmessage_emojitext);
        bot('editMessageText',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid, 
            'message_id' => $bmessage_midm,
            'text'=>"$bmessage_text",
            'entities'=>"$emoji",
        ]);
        mysqli_query($connect, "UPDATE akk$bmessage_fid SET savoltext='$addsavolm', mediaurl='0', javobtext='$bmessage_text', javobemoji='$emoji', type='text' WHERE id='$chiq'");
        //mysqli_query($connect, "INSERT INTO akk$bmessage_fid (savoltext, mediaurl, javobtext, javobemoji, type) VALUES ('$addsavolm', '0', '$bmessage_text', '$emoji', 'text')");
        bot('editMessageText',[
            'business_connection_id'=>$bmessage_id,
            'chat_id'=>$bmessage_cid, 
            'reply_to_message_id' => $bmessage_midm,
            'message_id' => $bmessage_mid,
            'text'=>"💬Avto javoblar muvafaqqiyatli tahrirlandi✔️

➡️Qo'shimcha quyidagi tugmalarni bosing👇",
            'entities'=>"[{\"offset\":0,\"length\":2,\"type\":\"bold\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260535596941582167\"},{\"offset\":2,\"length\":40,\"type\":\"bold\"},{\"offset\":42,\"length\":2,\"type\":\"bold\"},{\"offset\":42,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5206607081334906820\"},{\"offset\":44,\"length\":2,\"type\":\"bold\"},{\"offset\":46,\"length\":2,\"type\":\"bold\"},{\"offset\":46,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258215850745275216\"},{\"offset\":48,\"length\":37,\"type\":\"bold\"},{\"offset\":85,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5470177992950946662\"}]",
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[ 
                    [['text'=>"View message",'callback_data'=>"saqlangan2"],['text'=>"Add message",'callback_data'=>"avtojavob2"]],
                    [['text'=>"🔙 Back",'callback_data'=>"sozlamalar"]],
                ]
            ])
        ]);
        mysqli_query($connect, "UPDATE milliy SET step='0', addsavol='0' WHERE chat_id='$bmessage_fid'");
    }
}




if($data == "tariflar"){
    if($bcal_cid == $bcal_bid){
        chaptaraf();
    }else{
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_id,
            'text' => "Oddiy tarifi: ✅

Yulduzli tarifi: 50 ⭐️

VIP tarifi: 100 ⭐️",
            'show_alert' => true,
        ]);
    }
}
/*if($data == "balans"){
    if($bcal_cid == $bcal_bid){
        chaptaraf();
    }else{
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_id,
            'text' => "Balansingiz: $balansmc ⭐️",
            'show_alert' => true,
        ]);
    }
}*/


if($data == "sozla#tahrirlangan"){
    if($bcal_cid == $bcal_bid){
        chaptaraf();
    }else{
        $tahrirlanganmca = ($tahrirlanganmc == 1) ? "o'chirildi" : "yoqildi";
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_id,
            'text' => "Tahrirlangan xabarlarni bildirish $tahrirlanganmca!",
            'show_alert' => false,
        ]);
        $tahrirlanganmct = ($tahrirlanganmc == 1) ? "off" : "on";
        $uchirilganmct = ($uchirilganmc == 1) ? "on" : "off";
        $replymct = ($replymc == 1) ? "on" : "off";
        $yozmoqdamct = ($yozmoqdamc == 1) ? "on" : "off";
        
        $akkbuyruqlarimct = ($akkbuyruqlarimc == 1) ? "o'zimga" : "hammaga";
        $chatgptmct = ($chatgptmc == 1) ? "Gemini" : "ChatGPT";
        $vipgptmct = ($vipgptmc == 1) ? "on" : "off";
        bot('editMessageReplyMarkup',[
            'business_connection_id'=>$bcal_id,
            'chat_id'=>$bcal_cid,
            'message_id'=>$bcal_mid,
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[ 
                    [['text'=>"Edited messages | $tahrirlanganmct",'callback_data'=>"sozla#tahrirlangan"],['text'=>"Deleted messages | $uchirilganmct",'callback_data'=>"sozla#uchirilgan"]],
                    [['text'=>"Reply | $replymct",'callback_data'=>"sozla#reply"],['text'=>"Typing | $yozmoqdamct",'callback_data'=>"sozla#yozmoqda"]],
                    [['text'=>"Buyruqlar | $akkbuyruqlarimct",'callback_data'=>"sozla#buyruqlar"],['text'=>"Ai | $chatgptmct",'callback_data'=>"sozla#gpt"]],
                    [['text'=>"$chatgptmct auto reply | $vipgptmct",'callback_data'=>"sozla#vipgpt"]],
                    [['text'=>"Auto messages",'callback_data'=>"saqlangan"],['text'=>"Add message",'callback_data'=>"avtojavob"]],
                    [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                ]
            ])
        ]);
        $saqla = ($tahrirlanganmc == 1) ? "0" : "1";
        mysqli_query($connect, "UPDATE milliy SET tahrirlangan='$saqla' WHERE chat_id='$bcal_fid'");
    }
}
if($data == "sozla#uchirilgan"){
    if($bcal_cid == $bcal_bid){
        chaptaraf();
    }else{
        $tahrirlanganmca = ($uchirilganmc == 1) ? "o'chirildi" : "yoqildi";
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_id,
            'text' => "O'chirilgan xabarlarni bildirish $tahrirlanganmca!",
            'show_alert' => false,
        ]);
        $uchirilganmct = ($uchirilganmc == 1) ? "off" : "on";
        $tahrirlanganmct = ($tahrirlanganmc == 1) ? "on" : "off";
        $replymct = ($replymc == 1) ? "on" : "off";
        $yozmoqdamct = ($yozmoqdamc == 1) ? "on" : "off";
        
        $akkbuyruqlarimct = ($akkbuyruqlarimc == 1) ? "o'zimga" : "hammaga";
        $chatgptmct = ($chatgptmc == 1) ? "Gemini" : "ChatGPT";
        $vipgptmct = ($vipgptmc == 1) ? "on" : "off";
        bot('editMessageReplyMarkup',[
            'business_connection_id'=>$bcal_id,
            'chat_id'=>$bcal_cid,
            'message_id'=>$bcal_mid,
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[ 
                    [['text'=>"Edited messages | $tahrirlanganmct",'callback_data'=>"sozla#tahrirlangan"],['text'=>"Deleted messages | $uchirilganmct",'callback_data'=>"sozla#uchirilgan"]],
                    [['text'=>"Reply | $replymct",'callback_data'=>"sozla#reply"],['text'=>"Typing | $yozmoqdamct",'callback_data'=>"sozla#yozmoqda"]],
                    [['text'=>"Buyruqlar | $akkbuyruqlarimct",'callback_data'=>"sozla#buyruqlar"],['text'=>"Ai | $chatgptmct",'callback_data'=>"sozla#gpt"]],
                    [['text'=>"$chatgptmct auto reply | $vipgptmct",'callback_data'=>"sozla#vipgpt"]],
                    [['text'=>"Auto messages",'callback_data'=>"saqlangan"],['text'=>"Add message",'callback_data'=>"avtojavob"]],
                    [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                ]
            ])
        ]);
        $saqla = ($uchirilganmc == 1) ? "0" : "1";
        mysqli_query($connect, "UPDATE milliy SET uchirilgan='$saqla' WHERE chat_id='$bcal_fid'");
    }
}
if($data == "sozla#reply"){
    if($bcal_cid == $bcal_bid){
        chaptaraf();
    }else{
        $tahrirlanganmca = ($replymc == 1) ? "o'chirildi" : "yoqildi";
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_id,
            'text' => "Reply rejimi $tahrirlanganmca!",
            'show_alert' => false,
        ]);
        $replymct = ($replymc == 1) ? "off" : "on";
        $uchirilganmct = ($uchirilganmc == 1) ? "on" : "off";
        $tahrirlanganmct = ($tahrirlanganmc == 1) ? "on" : "off";
        $yozmoqdamct = ($yozmoqdamc == 1) ? "on" : "off";
        
        $akkbuyruqlarimct = ($akkbuyruqlarimc == 1) ? "o'zimga" : "hammaga";
        $chatgptmct = ($chatgptmc == 1) ? "Gemini" : "ChatGPT";
        $vipgptmct = ($vipgptmc == 1) ? "on" : "off";
        bot('editMessageReplyMarkup',[
            'business_connection_id'=>$bcal_id,
            'chat_id'=>$bcal_cid,
            'message_id'=>$bcal_mid,
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[ 
                    [['text'=>"Edited messages | $tahrirlanganmct",'callback_data'=>"sozla#tahrirlangan"],['text'=>"Deleted messages | $uchirilganmct",'callback_data'=>"sozla#uchirilgan"]],
                    [['text'=>"Reply | $replymct",'callback_data'=>"sozla#reply"],['text'=>"Typing | $yozmoqdamct",'callback_data'=>"sozla#yozmoqda"]],
                    [['text'=>"Buyruqlar | $akkbuyruqlarimct",'callback_data'=>"sozla#buyruqlar"],['text'=>"Ai | $chatgptmct",'callback_data'=>"sozla#gpt"]],
                    [['text'=>"$chatgptmct auto reply | $vipgptmct",'callback_data'=>"sozla#vipgpt"]],
                    [['text'=>"Auto messages",'callback_data'=>"saqlangan"],['text'=>"Add message",'callback_data'=>"avtojavob"]],
                    [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                ]
            ])
        ]);
        $saqla = ($replymc == 1) ? "0" : "1";
        mysqli_query($connect, "UPDATE milliy SET reply='$saqla' WHERE chat_id='$bcal_fid'");
    }
}
if($data == "sozla#yozmoqda"){
    if($bcal_cid == $bcal_bid){
        chaptaraf();
    }else{
        $tahrirlanganmca = ($yozmoqdamc == 1) ? "o'chirildi" : "yoqildi";
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_id,
            'text' => "Yozmoqda rejimi $tahrirlanganmca!",
            'show_alert' => false,
        ]);
        $yozmoqdamct = ($yozmoqdamc == 1) ? "off" : "on";
        $replymct = ($replymc == 1) ? "on" : "off";
        $uchirilganmct = ($uchirilganmc == 1) ? "on" : "off";
        $tahrirlanganmct = ($tahrirlanganmc == 1) ? "on" : "off";
        
        $akkbuyruqlarimct = ($akkbuyruqlarimc == 1) ? "o'zimga" : "hammaga";
        $chatgptmct = ($chatgptmc == 1) ? "Gemini" : "ChatGPT";
        $vipgptmct = ($vipgptmc == 1) ? "on" : "off";
        bot('editMessageReplyMarkup',[
            'business_connection_id'=>$bcal_id,
            'chat_id'=>$bcal_cid,
            'message_id'=>$bcal_mid,
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[ 
                    [['text'=>"Edited messages | $tahrirlanganmct",'callback_data'=>"sozla#tahrirlangan"],['text'=>"Deleted messages | $uchirilganmct",'callback_data'=>"sozla#uchirilgan"]],
                    [['text'=>"Reply | $replymct",'callback_data'=>"sozla#reply"],['text'=>"Typing | $yozmoqdamct",'callback_data'=>"sozla#yozmoqda"]],
                    [['text'=>"Buyruqlar | $akkbuyruqlarimct",'callback_data'=>"sozla#buyruqlar"],['text'=>"Ai | $chatgptmct",'callback_data'=>"sozla#gpt"]],
                    [['text'=>"$chatgptmct auto reply | $vipgptmct",'callback_data'=>"sozla#vipgpt"]],
                    [['text'=>"Auto messages",'callback_data'=>"saqlangan"],['text'=>"Add message",'callback_data'=>"avtojavob"]],
                    [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                ]
            ])
        ]);
        $saqla = ($yozmoqdamc == 1) ? "0" : "1";
        mysqli_query($connect, "UPDATE milliy SET yozmoqda='$saqla' WHERE chat_id='$bcal_fid'");
    }
}

/*if(preg_match("/\_/i", $bmessage_text) and $bmessage_fid == $admin){
    $savol = explode("_", $bmessage_text)[1];
    $bmessage_text2 = json_encode($bmessage_text);
    $emoji = json_encode($bmessage_emojitext);
    $emoji2 = str_replace("\"", "\\\"", $emoji);
    
    mysqli_query($connect, "INSERT INTO akk$bmessage_fid (savoltext, mediaurl, javobtext, javobemoji, type) VALUES ('$savol', '0', '$bmessage_text', '$emoji', '$btexttype')");
    
    bot('editMessagetext',[
        'business_connection_id'=>$bmessage_id,
        'chat_id'=>$bmessage_cid,
        'message_id' => $bmessage_mid,
        'text'=>"$bmessage_text
        
$savol savol saqlandi ✅",
        'entities'=>"$emoji",
    ]);
}*/

if($bmessage_text == ".settings" or $bmessage_text=="#settings"){
    if($bmessage_cid == $bmessage_fid){
    }else{
        if($tarifm == 0){
            $trifem = "   Oddiy";
        }elseif($tarifm == 1){
            $trifem = "Yulduzli";
        }elseif($tarifm == 2){
            $trifem = "     VIP";
        }
        $emoji1 = 232 + strlen($balansm);
        $emoji2 = 236 + strlen($balansm);
        $emoji3 = 238 + strlen($balansm);
        
        $yozmoqdamt = ($yozmoqdam == 1) ? "on" : "off";
        $replymt = ($replym == 1) ? "on" : "off";
        $uchirilganmt = ($uchirilganm == 1) ? "on" : "off";
        $tahrirlanganmt = ($tahrirlanganm == 1) ? "on" : "off";
        
        $akkbuyruqlarimt = ($akkbuyruqlarim == 1) ? "o'zimga" : "hammaga";
        $chatgptmt = ($chatgptm == 1) ? "Gemini" : "ChatGPT";
        $vipgptmt = ($vipgptm == 1) ? "on" : "off";
    bot('editMessageText',[
        'business_connection_id'=>$bmessage_id,
        'chat_id'=>$bmessage_cid, 
        'message_id' => $bmessage_mid,
            'text'=>"🤖 @MilliyChatBot sozlamalari ⚙️

✏️Tahrirlangan | 🎚
🗑O'chirlangan | 🎚

🤖ChatGPT | 🎚
✨Gemini | 🎚

⬅️Reply | 🎚
⌨️Yozmoqda | 🎚

📝Avto javob xabarlarni koʻrish
💬Avto javob uchun xabar qo'shish

⚡️Tarif: $trifem ✅
💰Balans: $balansm ⭐️

👤Akaunt: $bmessage_fname",
            'entities'=>"[{\"offset\":0,\"length\":32,\"type\":\"blockquote\"},{\"offset\":0,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5251344246669070017\"},{\"offset\":3,\"length\":14,\"type\":\"mention\"},{\"offset\":3,\"length\":14,\"type\":\"bold\"},{\"offset\":17,\"length\":12,\"type\":\"bold\"},{\"offset\":30,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5339139919434498721\"},{\"offset\":34,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5334673106202010226\"},{\"offset\":36,\"length\":14,\"type\":\"bold\"},{\"offset\":51,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210881166499921911\"},{\"offset\":54,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5445267414562389170\"},{\"offset\":56,\"length\":14,\"type\":\"bold\"},{\"offset\":71,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210881166499921911\"},{\"offset\":75,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5445243568903961265\"},{\"offset\":77,\"length\":9,\"type\":\"bold\"},{\"offset\":87,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210881166499921911\"},{\"offset\":90,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5366045973988522066\"},{\"offset\":91,\"length\":9,\"type\":\"bold\"},{\"offset\":100,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210881166499921911\"},{\"offset\":104,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258236805890710909\"},{\"offset\":106,\"length\":8,\"type\":\"bold\"},{\"offset\":114,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210881166499921911\"},{\"offset\":117,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5841359499146825803\"},{\"offset\":119,\"length\":10,\"type\":\"bold\"},{\"offset\":130,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5210881166499921911\"},{\"offset\":134,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5082613952479757015\"},{\"offset\":136,\"length\":29,\"type\":\"bold\"},{\"offset\":136,\"length\":29,\"type\":\"underline\"},{\"offset\":166,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5443038326535759644\"},{\"offset\":168,\"length\":31,\"type\":\"bold\"},{\"offset\":168,\"length\":31,\"type\":\"underline\"},{\"offset\":201,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258152182150077732\"},{\"offset\":203,\"length\":6,\"type\":\"bold\"},{\"offset\":219,\"length\":1,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260726538302660868\"},{\"offset\":221,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5258204546391351475\"},{\"offset\":223,\"length\":7,\"type\":\"bold\"},{\"offset\":$emoji1,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5954188131098956866\"},{\"offset\":$emoji2,\"length\":2,\"type\":\"custom_emoji\",\"custom_emoji_id\":\"5260399854500191689\"},{\"offset\":$emoji3,\"length\":7,\"type\":\"bold\"}]",
                'reply_markup'=>json_encode([
                    'inline_keyboard'=>[ 
                        [['text'=>"Edited messages | $tahrirlanganmt",'callback_data'=>"sozla#tahrirlangan"],['text'=>"Deleted messages | $uchirilganmt",'callback_data'=>"sozla#uchirilgan"]],
                        [['text'=>"Reply | $replymt",'callback_data'=>"sozla#reply"],['text'=>"Typing | $yozmoqdamt",'callback_data'=>"sozla#yozmoqda"]],
                        [['text'=>"Buyruqlar | $akkbuyruqlarimt",'callback_data'=>"sozla#buyruqlar"],['text'=>"Ai | $chatgptmt",'callback_data'=>"sozla#gpt"]],
                        [['text'=>"$chatgptmt auto reply | $vipgptmt",'callback_data'=>"sozla#vipgpt"]],
                        [['text'=>"Auto messages",'callback_data'=>"saqlangan"],['text'=>"Add message",'callback_data'=>"avtojavob"]],
                        [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                    ]
                ])
            ]);
    }
}


if($data == "sozla#buyruqlar"){
    if($bcal_cid == $bcal_bid){
        chaptaraf();
    }else{
        $tahrirlanganmca = ($akkbuyruqlarimc == 1) ? "hammaga ishlaydigan qildingiz" : "faqat o'zingizga ishlaydigan qildingiz";
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_id,
            'text' => "Buyruqlarni $tahrirlanganmca!",
            'show_alert' => false,
        ]);
        $replymct = ($replymc == 1) ? "on" : "off";
        $uchirilganmct = ($uchirilganmc == 1) ? "on" : "off";
        $tahrirlanganmct = ($tahrirlanganmc == 1) ? "on" : "off";
        $yozmoqdamct = ($yozmoqdamc == 1) ? "on" : "off";
        
        $akkbuyruqlarimct = ($akkbuyruqlarimc == 1) ? "hammaga" : "o'zimga";
        $chatgptmct = ($chatgptmc == 1) ? "Gemini" : "ChatGPT";
        $vipgptmct = ($vipgptmc == 1) ? "on" : "off";
        bot('editMessageReplyMarkup',[
            'business_connection_id'=>$bcal_id,
            'chat_id'=>$bcal_cid,
            'message_id'=>$bcal_mid,
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[ 
                    [['text'=>"Edited messages | $tahrirlanganmct",'callback_data'=>"sozla#tahrirlangan"],['text'=>"Deleted messages | $uchirilganmct",'callback_data'=>"sozla#uchirilgan"]],
                    [['text'=>"Reply | $replymct",'callback_data'=>"sozla#reply"],['text'=>"Typing | $yozmoqdamct",'callback_data'=>"sozla#yozmoqda"]],
                    [['text'=>"Buyruqlar | $akkbuyruqlarimct",'callback_data'=>"sozla#buyruqlar"],['text'=>"Ai | $chatgptmct",'callback_data'=>"sozla#gpt"]],
                    [['text'=>"$chatgptmct auto reply | $vipgptmct",'callback_data'=>"sozla#vipgpt"]],
                    [['text'=>"Auto messages",'callback_data'=>"saqlangan"],['text'=>"Add message",'callback_data'=>"avtojavob"]],
                    [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                ]
            ])
        ]);
        $saqla = ($akkbuyruqlarimc == 1) ? "0" : "1";
        mysqli_query($connect, "UPDATE milliy SET akkbuyruqlari='$saqla' WHERE chat_id='$bcal_fid'");
    }
}
if($data == "sozla#gpt"){
    if($bcal_cid == $bcal_bid){
        chaptaraf();
    }else{
        /*if($tarifmc == 2){*/
        $tahrirlanganmca = ($chatgptmc == 1) ? "ChatGPT" : "Gemini";
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_id,
            'text' => "Ai $tahrirlanganmca ga o'zgartirdingiz!",
            'show_alert' => false,
        ]);
        $replymct = ($replymc == 1) ? "on" : "off";
        $uchirilganmct = ($uchirilganmc == 1) ? "on" : "off";
        $tahrirlanganmct = ($tahrirlanganmc == 1) ? "on" : "off";
        $yozmoqdamct = ($yozmoqdamc == 1) ? "on" : "off";
        
        $akkbuyruqlarimct = ($akkbuyruqlarimc == 1) ? "o'zimga" : "hammaga";
        $chatgptmct = ($chatgptmc == 1) ? "ChatGPT" : "Gemini";
        $vipgptmct = ($vipgptmc == 1) ? "on" : "off";
        bot('editMessageReplyMarkup',[
            'business_connection_id'=>$bcal_id,
            'chat_id'=>$bcal_cid,
            'message_id'=>$bcal_mid,
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[ 
                    [['text'=>"Edited messages | $tahrirlanganmct",'callback_data'=>"sozla#tahrirlangan"],['text'=>"Deleted messages | $uchirilganmct",'callback_data'=>"sozla#uchirilgan"]],
                    [['text'=>"Reply | $replymct",'callback_data'=>"sozla#reply"],['text'=>"Typing | $yozmoqdamct",'callback_data'=>"sozla#yozmoqda"]],
                    [['text'=>"Buyruqlar | $akkbuyruqlarimct",'callback_data'=>"sozla#buyruqlar"],['text'=>"Ai | $chatgptmct",'callback_data'=>"sozla#gpt"]],
                    [['text'=>"$chatgptmct auto reply | $vipgptmct",'callback_data'=>"sozla#vipgpt"]],
                    [['text'=>"Auto messages",'callback_data'=>"saqlangan"],['text'=>"Add message",'callback_data'=>"avtojavob"]],
                    [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                ]
            ])
        ]);
        $saqla = ($chatgptmc == 1) ? "0" : "1";
        mysqli_query($connect, "UPDATE milliy SET chatgpt='$saqla' WHERE chat_id='$bcal_fid'");
        /*}else{
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_id,
                'text' => "Bu funksiya faqat VIP tarifdagilar uchun!
                
Bu funksiyani yoqish uchun balansingizni to'ldiring",
                'show_alert' => false,
            ]);
        }*/
    }
}
if($data == "sozla#vipgpt"){
    if($bcal_cid == $bcal_bid){
        chaptaraf();
    }else{
        $tahrirlanganmca = ($vipgptmc == 1) ? "o'chirildi" : "yoqildi";
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_id,
            'text' => "ChatGPT rejimi $tahrirlanganmca!",
            'show_alert' => false,
        ]);
        $replymct = ($replymc == 1) ? "on" : "off";
        $uchirilganmct = ($uchirilganmc == 1) ? "on" : "off";
        $tahrirlanganmct = ($tahrirlanganmc == 1) ? "on" : "off";
        $yozmoqdamct = ($yozmoqdamc == 1) ? "on" : "off";
        
        $akkbuyruqlarimct = ($akkbuyruqlarimc == 1) ? "o'zimga" : "hammaga";
        $chatgptmct = ($chatgptmc == 1) ? "Gemini" : "ChatGPT";
        $vipgptmct = ($vipgptmc == 1) ? "off" : "on";
        bot('editMessageReplyMarkup',[
            'business_connection_id'=>$bcal_id,
            'chat_id'=>$bcal_cid,
            'message_id'=>$bcal_mid,
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[ 
                    [['text'=>"Edited messages | $tahrirlanganmct",'callback_data'=>"sozla#tahrirlangan"],['text'=>"Deleted messages | $uchirilganmct",'callback_data'=>"sozla#uchirilgan"]],
                    [['text'=>"Reply | $replymct",'callback_data'=>"sozla#reply"],['text'=>"Typing | $yozmoqdamct",'callback_data'=>"sozla#yozmoqda"]],
                    [['text'=>"Buyruqlar | $akkbuyruqlarimct",'callback_data'=>"sozla#buyruqlar"],['text'=>"Ai | $chatgptmct",'callback_data'=>"sozla#gpt"]],
                    [['text'=>"$chatgptmct auto reply | $vipgptmct",'callback_data'=>"sozla#vipgpt"]],
                    [['text'=>"Auto messages",'callback_data'=>"saqlangan"],['text'=>"Add message",'callback_data'=>"avtojavob"]],
                    [['text'=>"🔙 Back",'callback_data'=>"akkorqaga"]],
                ]
            ])
        ]);
        $saqla = ($vipgptmc == 1) ? "0" : "1";
        //console("$saqla");
        mysqli_query($connect, "UPDATE milliy SET vipgpt='$saqla' WHERE chat_id='$bcal_fid'");
    }
}


if(isset($calldice)){
    bot('answerCallbackQuery', [
        'callback_query_id' => $callback_id,
        'text' => "📊 Natijangiz: $calldicevalue",
        'show_alert' => true,
    ]);
}


if(preg_match("/\.dice/i", $bmessage_text) or preg_match("/\#dice/i", $bmessage_text)){
    if($bmessage_cid == $bmessage_fid and $akkbuyruqlarim == 0 or $bmessage_cid != $bmessage_fid){
    if($bmessage_cid == $bmessage_fid){
        if($yozmoqdam){
            bot('sendChatAction',[
                'business_connection_id'=>$bmessage_id,
                'chat_id'=>$bmessage_cid,
                'action'=>"choose_sticker",
            ]);
        }
    }
    $dicea = ["", "🎲","🎯","🎳","🎰","⚽️","🏀"];
    if(preg_match("/\.dice/i", $bmessage_text)){
        $dic = explode(".dice", $bmessage_text);
    }else{
        $dic = explode("#dice", $bmessage_text);
    }
    $dici = $dic[1];
    if(strlen($bmessage_text) == 5){
        $rand = rand(0, 7);
        $dice = $dicea[$rand];
    }else{
        $dice = $dicea[$dici];
    }
    //console("$dic d $dici");
    $url = bot('sendDice',[ 
        'business_connection_id'=>$bmessage_id,
        'chat_id'=>$bmessage_cid, 
        'message_effect_id'=>"5136788470928245857",
        'emoji'=>"$dice",
    ]);
    $natijasi = $url->result->dice->value;
    $dice_mid = $url->result->message_id;
    sleep(2);
    bot('editMessageReplyMarkup',[
        'business_connection_id'=>$bmessage_id,
        'chat_id'=>$bmessage_cid,
        'message_id'=>$dice_mid,
        'reply_markup'=>json_encode([
            'inline_keyboard'=>[ 
                [['text'=>"📊 Natijangiz: $natijasi",'callback_data'=>"dice#$natijasi"]],
            ] 
        ])
    ]);
    }
}







if(isset($biznesc)){
    if($biznesc_connect == true){
    bot('sendMessage',[
        'chat_id'=>$biznesc_cid,
        'text'=>"<b>👋Salom <a href='tg://user?id=$biznesc_cid'>$biznesc_name</a> siz Telegram biznes chatbotni ishga tushurdingiz🥳</b>
        
Endi boshqa chatga o'tib <code>.help</code> deb yuboring",
        'parse_mode'=>"html",
        'reply_markup'=>json_encode([
            'inline_keyboard'=>[
                [['text'=>"⚙️ Settings",'callback_data'=>"menyu"]],
            ]
        ])
    ]);
    bot('sendMessage',[
        'chat_id'=>$admin,
        'text'=>"<b><a href='tg://user?id=$biznesc_cid'>$biznesc_name</a> ChaBot ni ulandi
        
Ismi: $biznesc_name
Useri: @$biznesc_username
ID: <code>$biznesc_cid</code>
Replay: $biznesc_reply
Ulanishi: $biznesc_connect
Biznes ID: <code>$biznesc_id</code></b>",
        'parse_mode'=>"html",
    ]);
        mysqli_query($connect," create table akk$biznesc_cid(
        id int(20) auto_increment primary key,
        savoltext varchar(2048) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
        mediaurl varchar(500),
        javobtext varchar(2048) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
        javobemoji varchar(4096),
        type varchar(100)
        )");
        mysqli_query($connect, "UPDATE milliy SET biznesid='$biznesc_id' WHERE chat_id='$biznesc_cid'");
    }else{
        bot('sendMessage',[
            'chat_id'=>$biznesc_cid,
            'text'=>"<b><a href='tg://user?id=$biznesc_cid'>$biznesc_name</a> siz Telegram biznes chatbotni uzdingiz😕

🤖ChatBotni qayta ulash uchun tg://settings > Telegram Biznes > ChatBotlar ga kirib <code>@$botusername</code> deb yozib qo'shishni bosing😊</b>",
            'parse_mode'=>"html",
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[
                    [['text'=>"📝 Qo'llanma",'callback_data'=>"akkqollanma"]],
                ]
            ])
        ]);
        bot('sendMessage',[
            'chat_id'=>$admin,
            'text'=>"<b><a href='tg://user?id=$biznesc_cid'>$biznesc_name</a> ChatBotni uzdi
        
Ismi: $biznesc_name
Useri: @$biznesc_username
ID: <code>$biznesc_cid</code>
Replay: $biznesc_reply
Ulanishi: $biznesc_connect
Biznes ID: <code>$biznesc_id</code></b>",
            'parse_mode'=>"html",
        ]);
        mysqli_query($connect, "UPDATE milliy SET biznesid='0' WHERE chat_id='$biznesc_cid'");
    }
}








if(preg_match("/\/start yulduz/i", $text) and ($date-$datem>5)){
    if($ispremium){
    bot('sendMessage',[
        'chat_id'=>$chat_id,
        'text'=>"<b>🤖ChatBot imkonyatlarini 2X ga oshirish uchun yulduz xarid qiling👇

<blockquote>Tarif: Yulduzli
ChatGPT kunlik limit: 40 ta
Avto xabarlar soni: 20 ta</blockquote>

1 oyga - 50 ⭐️
3 oyga - 250 ⭐️
6 oyga - 350 ⭐️
12 oyga - 500 ⭐️

💳To'lov qilish uchun quyidagi tugmani bosing👇</b>",
        'parse_mode'=>'html',
        'reply_markup'=>json_encode([
            'inline_keyboard'=>[
                [['text'=>"50 ⭐️ to'lash",'callback_data'=>"yulduzi50"],['text'=>"250 ⭐️ to'lash",'callback_data'=>"yulduzi250"]],
                [['text'=>"350 ⭐️ to'lash",'callback_data'=>"yulduzi350"],['text'=>"500 ⭐️ to'lash",'callback_data'=>"yulduzi500"]],
                [['text'=>"🔙 Back",'callback_data'=>"tariforqaga"]],
            ]
        ])
    ]);
    }else{
        bot('sendMessage',[
            'chat_id'=>$chat_id,
            'text'=>"<b>Kechirasiz sizni ⭐️Premium obunangiz yo'q ekan. Premium oling keyin botdan to'liq foydalanishingiz mumkin bo'ladi!</b>",
            'parse_mode'=>'html',
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[
                    [['text'=>"⭐️ Premium olish",'url'=>"https://t.me/PremiumBot"]],
                ]
            ])
        ]);
    }
}
if($data == "tariforqaga"){
    if($tarifcc == 0){
        $tarif1 = " ✅";
        $tarif2 = "";
        $tarif3 = "";
    }elseif($tarifcc == 1){
        $tarif1 = "";
        $tarif2 = " ✅";
        $tarif3 = "";
    }elseif($tarifcc == 2){
        $tarif1 = "";
        $tarif2 = "";
        $tarif3 = " ✅";
    }
    bot('editMessageText',[
    'chat_id'=>$chat_id2,
    'message_id'=>$message_id2,
    'text'=>"<b>🤖ChatBot imkonyatlarini oshirish uchun tariflardan birini tanlang👇
    
<blockquote>Oddiy tarifi:

ChatGPT kunlik limit: 20 ta
Avto xabarlar soni: 10 ta</blockquote>

<blockquote>Yulduzli tarifi:

ChatGPT kunlik limit: 40 ta
Avto xabarlar soni: 20 ta</blockquote>

<blockquote>VIP tarifi:

ChatGPT kunlik limit: ♾
Avto xabarlar soni: ♾
Rasmli xbarlar qo'shish: ✔️
Videoli xbarlar qo'shish: ✔️
Ovozli xbarlar qo'shish: ✔️
Stikerli xbarlar qo'shish: ✔️</blockquote>

💳To'lov qilish uchun quyidagi tugmani bosing👇</b>",
    'parse_mode'=>'html',
    'reply_markup'=>json_encode([
        'inline_keyboard'=>[
            [['text'=>"Oddiy$tarif1",'callback_data'=>"Oddiytarifi"],['text'=>"Yulduzli$tarif2",'callback_data'=>"yulduzorqaga"],['text'=>"VIP$tarif3",'callback_data'=>"viporqaga"]],
            [['text'=>"🔙 Back",'callback_data'=>"menyu"]],
        ]
    ])
    ]);
}
if($data == "Oddiytarifi"){
    /*if($is_premium2){*/
        if($tarifcc == 0){
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_id,
                'text' => "Siz hozir shu tarifdasiz ⭐ imkonyatlarni oshirish uchun boshqa tarifni tanlang!",
                'show_alert' => true,
            ]);
        }else{
            $qoldi = $oxdatecc-$datee;
            $qoldim = (int)round($qoldi/86400);
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_id,
                'text' => "Bu tarifga $qoldim kundan keyin o'tadi!",
                'show_alert' => true,
            ]);
        }
    /*}else{
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_id,
            'text' => "Kechirasiz sizni ⭐️Premium obunangiz yo'q ekan. Premium oling keyin botdan to'liq foydalanishingiz mumkin bo'ladi!",
            'show_alert' => true,
        ]);
    }*/
}
if($data == "yulduzorqagapay"){
    bot('deleteMessage',[
        'chat_id'=>$chat_id2,
        'message_id'=>$message_id2,
    ]);
    bot('sendMessage',[
    'chat_id'=>$chat_id2,
    'text'=>"<b>🤖ChatBot imkonyatlarini 2X ga oshirish uchun yulduz xarid qiling👇

<blockquote>Tarif: Yulduzli
ChatGPT kunlik limit: 40 ta
Avto xabarlar soni: 20 ta</blockquote>

1 oyga - 50 ⭐️
3 oyga - 250 ⭐️
6 oyga - 350 ⭐️
12 oyga - 500 ⭐️

💳To'lov qilish uchun quyidagi tugmani bosing👇</b>",
    'parse_mode'=>'html',
    'reply_markup'=>json_encode([
        'inline_keyboard'=>[
            [['text'=>"50 ⭐️ to'lash",'callback_data'=>"yulduzi50"],['text'=>"250 ⭐️ to'lash",'callback_data'=>"yulduzi250"]],
            [['text'=>"350 ⭐️ to'lash",'callback_data'=>"yulduzi350"],['text'=>"500 ⭐️ to'lash",'callback_data'=>"yulduzi500"]],
            [['text'=>"🔙 Back",'callback_data'=>"tariforqaga"]],
        ]
    ])
    ]);
}
if($data == "yulduzorqaga"){
    if($tarifcc == 1){
        $qoldi = $oxdatecc-$datee;
        $qoldim = (int)round($qoldi/86400);
        
            $date1 = date('Y.m.d H:i', $oldatecc);
            $date2 = date('Y.m.d H:i', $oxdatecc);
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_id,
            'text' => "Siz hozir shu tarifdasiz Bu tarif tugashiga $qoldim kun qoldi.

Olingan: $date1
Tugashi: $date2

⭐ imkonyatlarni oshirish uchun boshqa tarifni tanlasangiz bo'ladi!",
            'show_alert' => true,
        ]);
    }else{
    bot('editMessageText',[
    'chat_id'=>$chat_id2,
    'message_id'=>$message_id2,
    'text'=>"<b>🤖ChatBot imkonyatlarini 2X ga oshirish uchun yulduz xarid qiling👇

<blockquote>Tarif: Yulduzli
ChatGPT kunlik limit: 40 ta
Avto xabarlar soni: 20 ta</blockquote>

1 oyga - 50 ⭐️
3 oyga - 250 ⭐️
6 oyga - 350 ⭐️
12 oyga - 500 ⭐️

💳To'lov qilish uchun quyidagi tugmani bosing👇</b>",
    'parse_mode'=>'html',
    'reply_markup'=>json_encode([
        'inline_keyboard'=>[
            [['text'=>"50 ⭐️ to'lash",'callback_data'=>"yulduzi50"],['text'=>"250 ⭐️ to'lash",'callback_data'=>"yulduzi250"]],
            [['text'=>"350 ⭐️ to'lash",'callback_data'=>"yulduzi350"],['text'=>"500 ⭐️ to'lash",'callback_data'=>"yulduzi500"]],
            [['text'=>"🔙 Back",'callback_data'=>"tariforqaga"]],
        ]
    ])
    ]);
    }
}
if(preg_match("/yulduzi/i", $data)){
    $nechtayulduz = explode("yulduzi", $data)[1];
    bot('deleteMessage',[
        'chat_id'=>$chat_id2,
        'message_id'=>$message_id2,
    ]);
    if($nechtayulduz == 50){
        $tmuddati = 2592000;
    }elseif($nechtayulduz == 250){
        $tmuddati = 2592000*3;
    }elseif($nechtayulduz == 350){
        $tmuddati = 2592000*6;
    }elseif($nechtayulduz == 500){
        $tmuddati = 2592000*12;
    }
    bot('sendInvoice',[
        'chat_id'=>$chat_id2,
        'title'=>"$botusername",
        'description'=>"Yulduzli tarifi uchun to'lov",
        'payload'=>"yulduzli_$tmuddati",
        'currency'=>"XTR",
        'prices'=>json_encode([
            ['label'=>"$", 'amount'=>"$nechtayulduz"]
        ]),
        'start_parameter'=>"Yulduze",
        'reply_markup'=>json_encode([
            'inline_keyboard'=>[
                [['text'=>"⭐️$nechtayulduz to'lash",'pay'=>"true"]],
                [['text'=>"🔙 Back",'callback_data'=>"yulduzorqagapay"]],
            ]
        ]),
        'photo_url'=>"https://example.com/milliy-chat-banner.jpg",
    ]);
}
if(preg_match("/\/stars/i", $text)){
    $nechtayulduz = explode("/stars ", $text)[1];
    bot('sendInvoice',[
        'chat_id'=>$chat_id,
        'title'=>"$botusername",
        'description'=>"Yulduzli tarifi uchun to'lov",
        'payload'=>"yulduz",
        'currency'=>"XTR",
        'prices'=>json_encode([
            ['label'=>"$", 'amount'=>"$nechtayulduz"]
        ]),
        'start_parameter'=>"Yulduze",
        'reply_markup'=>json_encode([
            'inline_keyboard'=>[
                [['text'=>"⭐️ ️$nechtayulduz to'lash",'pay'=>"true"]],
            ]
        ])
    ]);
}

if($data == "viporqagapay"){
    bot('deleteMessage',[
        'chat_id'=>$chat_id2,
        'message_id'=>$message_id2,
    ]);
    bot('sendMessage',[
    'chat_id'=>$chat_id2,
    'text'=>"<b>🤖ChatBot imkonyatlarini ♾ qilish uchun yulduz xarid qiling👇

<blockquote>Tarif: VIP
ChatGPT kunlik limit: ♾ 
Avto xabarlar soni: ♾ </blockquote>

1 oyga - 100 ⭐️
3 oyga - 400 ⭐️
6 oyga - 650 ⭐️
12 oyga - 1000 ⭐️

💳To'lov qilish uchun quyidagi tugmani bosing👇</b>",
    'parse_mode'=>'html',
    'reply_markup'=>json_encode([
        'inline_keyboard'=>[
            [['text'=>"100 ⭐️ to'lash",'callback_data'=>"vipi100"],['text'=>"400 ⭐️ to'lash",'callback_data'=>"vipi400"]],
            [['text'=>"650 ⭐️ to'lash",'callback_data'=>"vipi650"],['text'=>"1000 ⭐️ to'lash",'callback_data'=>"vipi1000"]],
            [['text'=>"🔙 Back",'callback_data'=>"tariforqaga"]],
        ]
    ])
    ]);
}
if($data == "viporqaga"){
    if($tarifcc == 2){
        $qoldi = $oxdatecc-$datee;
        $qoldim = (int)round($qoldi/86400);
        
            $date1 = date('Y.m.d H:i', $oldatecc);
            $date2 = date('Y.m.d H:i', $oxdatecc);
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_id,
            'text' => "Siz hozir shu tarifdasiz Bu tarif tugashiga $qoldim kun qoldi.

Olingan: $date1
Tugashi: $date2

⭐ imkonyatlarni oshirish uchun boshqa tarifni tanlasangiz bo'ladi!",
            'show_alert' => true,
        ]);
    }else{
    bot('editMessageText',[
    'chat_id'=>$chat_id2,
    'message_id'=>$message_id2,
    'text'=>"<b>🤖ChatBot imkonyatlarini ♾ qilish uchun yulduz xarid qiling👇

<blockquote>Tarif: VIP
ChatGPT kunlik limit: ♾ 
Avto xabarlar soni: ♾ </blockquote>

1 oyga - 100 ⭐️
3 oyga - 400 ⭐️
6 oyga - 650 ⭐️
12 oyga - 1000 ⭐️

💳To'lov qilish uchun quyidagi tugmani bosing👇</b>",
    'parse_mode'=>'html',
    'reply_markup'=>json_encode([
        'inline_keyboard'=>[
            [['text'=>"100 ⭐️ to'lash",'callback_data'=>"vipi100"],['text'=>"400 ⭐️ to'lash",'callback_data'=>"vipi400"]],
            [['text'=>"650 ⭐️ to'lash",'callback_data'=>"vipi650"],['text'=>"1000 ⭐️ to'lash",'callback_data'=>"vipi1000"]],
            [['text'=>"🔙 Back",'callback_data'=>"tariforqaga"]],
        ]
    ])
    ]);
    }
}
if(preg_match("/vipi/i", $data)){
    $nechtayulduz = explode("vipi", $data)[1];
    bot('deleteMessage',[
        'chat_id'=>$chat_id2,
        'message_id'=>$message_id2,
    ]);
    if($nechtayulduz == 100){
        $tmuddati = 2592000;
    }elseif($nechtayulduz == 400){
        $tmuddati = 2592000*3;
    }elseif($nechtayulduz == 650){
        $tmuddati = 2592000*6;
    }elseif($nechtayulduz == 1000){
        $tmuddati = 2592000*12;
    }
    bot('sendInvoice',[
        'chat_id'=>$chat_id2,
        'title'=>"$botusername",
        'description'=>"VIP tarifi uchun to'lov",
        'payload'=>"vip_$tmuddati",
        'currency'=>"XTR",
        'prices'=>json_encode([
            ['label'=>"$", 'amount'=>"$nechtayulduz"]
        ]),
        'start_parameter'=>"Yulduze",
        'reply_markup'=>json_encode([
            'inline_keyboard'=>[
                [['text'=>"⭐️$nechtayulduz to'lash",'pay'=>"true"]],
                [['text'=>"🔙 Back",'callback_data'=>"viporqagapay"]],
            ]
        ]),
        'photo_url'=>"https://example.com/milliy-chat-banner.jpg",
    ]);
}
if(preg_match("/\/start bizChat/i", $text) and ($date-$datem>5)){
    $bizChat = explode("/start bizChat", $text)[1];
    bot('sendMessage',[
        'chat_id'=>$chat_id,
            'text'=>"<blockquote>🤖 @MilliyChatBot sozlamalari ⚙️</blockquote>

✏️Tahrirlangan | 🎚
🗑O'chirlangan | 🎚

🤖ChatGPT | 🎚
✨Gemini | 🎚

⬅️Reply | 🎚
••• ️Yozmoqda | 🎚

📝Avto javob xabarlarni koʻrish
💬Avto javob uchun xabar qo'shish

👤Akaunt: $name",
            'parse_mode'=>'html',
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[
                    [['text'=>"💰 Balans",'callback_data'=>"balans"],['text'=>"🔑 Tariflar",'callback_data'=>"tariforqaga"]],
                    [['text'=>"🔙 Back",'callback_data'=>"akkqollanma"]],
                ]
            ])
    ]);
    mysqli_query($connect, "UPDATE milliy SET date='$date' WHERE chat_id='$chat_id'");
}
if(($text == ".help" or $text == ".ping" or $text == ".settings" or $text == ".add_message" or $text == ".saved_messages" or $text == ".auto_messages" or $text == ".info" or $text == ".crypto" or $text == ".dice1" or $text == ".dice2" or $text == ".dice3" or $text == ".dice4" or $text == ".dice5") and ($date-$datem>5)){
    bot('sendMessage',[
        'chat_id'=>$chat_id,
            'reply_to_message_id' => $message_id,
            'text'=>"<blockquote>Bu buyruq botda ishlamaydi. iltimos ChatBot ulagan bo'lsangiz boshqa chatga shu buyruqni yuborsangiz bo'ladi!❗️</blockquote>",
            'parse_mode'=>'html',
    ]);
}
if(preg_match("/toldi/i", $data)){
    $nechtayulduz = explode("toldi", $data)[1];
    bot('deleteMessage',[
        'chat_id'=>$chat_id2,
        'message_id'=>$message_id2,
    ]);
    bot('sendInvoice',[
        'chat_id'=>$chat_id2,
        'title'=>"$botusername",
        'description'=>"Balansni to'ldirish uchun to'lov",
        'payload'=>"toldrish",
        'currency'=>"XTR",
        'prices'=>json_encode([
            ['label'=>"$", 'amount'=>"$nechtayulduz"]
        ]),
        'start_parameter'=>"Yulduze",
        'reply_markup'=>json_encode([
            'inline_keyboard'=>[
                [['text'=>"⭐️$nechtayulduz to'lash",'pay'=>"true"]],
                [['text'=>"🔙 Back",'callback_data'=>"toldr2"]],
            ]
        ]),
        'photo_url'=>"https://example.com/milliy-chat-banner.jpg",
    ]);
}


//  and (joinchat($chat_id)
if(($text=="/start" or $text=="/start start") and ($date-$datem>5)){
    $nameh = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
       bot("sendMessage",[
        "chat_id"=>$chat_id,
        'link_preview_options'=>json_encode(['url'=>"https://telegra.ph/file/dc740c72949ff9299fda8.jpg", 'show_above_text'=>true]),
        //'protect_content'=>true,
        "text"=>"<b>👋Assalomu alaykum, $nameh
🇺🇿Oʻzbekistondagi eng zamonaviy biznes chatbotga xush kelibsiz😊</b>
        
<b>🤖Botdan foydalanish qoʻllanmasi👇</b>
<blockquote expandable><b>1.</b> tg://settings > Telegram biznes boʻlimiga kirasiz.
<b>2.</b> Chatbotlar boʻlimiga kirib <code>@MilliyChatBot</code> deb qidirib qo'shishni bosasiz.
<b>3.</b> Boshqa chatga o'tib <code>.help</code> buyrug'ini yuborasiz chatbotni boshqarish qo'llanmasi chiqadi.
<b>4.</b> Kimdir sizga yozsa unga avto javob berish va avto javob xabarlar qo'shishingiz mumkin.
<b>5.</b> Boshqa chatlarda premium emojilar va tugmalarni qoʻllab-quvvatlaydi.
<b>6.</b> Avto javob berishi kerak boʻlgan soʻzlarni qoʻlda kiritishingiz yoki ChatGPT va Gemini funksiyani yoqish orqali siz offline boʻlganingizda avto javob beradigan qilishingiz mumkin.
<b>7.</b> Yana boshqa funksiyalarni ChatBot ni o'rnatganingizdan keyin bilib olasiz ✅</blockquote>

Kanalimiz: @ismoillooff",
        "parse_mode"=>"html",
        'reply_markup'=>json_encode([
            'inline_keyboard'=>[
                //[['text'=>"🤖 ChatBot share link",'url'=>"https://t.me/share/url?url=https://t.me/$botusername?start=start"]],
                [['text'=>"🖥 Menyu",'callback_data'=>"menyu"]],
                [['text'=>"📹 Video qo'llanma",'callback_data'=>"vqollanman"]],
            ]
        ])
    ]);
    if($ispremium){
        mysqli_query($connect, "UPDATE milliy SET ispremium='1' WHERE chat_id='$chat_id'");
    }
    mysqli_query($connect, "UPDATE milliy SET date='$date' WHERE chat_id='$chat_id'");
    if($step != "0"){
        mysqli_query($connect, "UPDATE milliy SET step='0' WHERE chat_id='$chat_id'");
    }
    if($blok != "0"){
        mysqli_query($connect, "UPDATE milliy SET blok='0' WHERE chat_id='$chat_id'");
    }
}


/*if(($botholati=="on") or ($botholati=="off" and $chat_id==$admin)){
    
}else{
    bot("sendMessage",[
        "chat_id"=>$chat_id,
        "text"=>"Botga texnik xizmat ko‘rsatilmoqda, Iltimos keyinroq qayta urinib ko‘ring.",
    ]);
}*/


if($data == "menyu"){
    /*if($is_premium2){*/
        /*if($biznesidcc != "0"){*/
        bot('editMessageText',[
            'chat_id'=>$chat_id2,
            'message_id'=>$message_id2,
            'text'=>"<blockquote>🤖 @MilliyChatBot sozlamalari ⚙️</blockquote>

✏️Tahrirlangan | 🎚
🗑O'chirlangan | 🎚

🤖ChatGPT | 🎚
✨Gemini | 🎚

⬅️Reply | 🎚
••• ️Yozmoqda | 🎚

📝Avto javob xabarlarni koʻrish
💬Avto javob uchun xabar qo'shish

👤Akaunt: $name2",
            'parse_mode'=>'html',
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[
                    [['text'=>"💰 Balans",'callback_data'=>"balans"],['text'=>"🔑 Tariflar",'callback_data'=>"tariforqaga"]],
                    [['text'=>"🔙 Back",'callback_data'=>"akkqollanma"]],
                ]
            ])
        ]);/*
        }else{
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_id,
                'text' => "Siz ChatBotni ulamagansiz. ❗️
                
Telegram biznes chatbotlar bo'limidan @MilliyChatBot deb qidirib ulang keyin bu tugma ishladi",
                'show_alert' => true,
            ]);
        }*/
    /*}else{
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_id,
            'text' => "Kechirasiz sizni ⭐️Premium obunangiz yo'q ekan. Premium oling keyin botdan to'liq foydalanishingiz mumkin bo'ladi!",
            'show_alert' => true,
        ]);
    }*/
}
if($data == "balans"){
    /*if($is_premium2){*/
        if($tarifcc == 0){
            $tarifim = "Oddiy";
            $tarifimlimit = 20;
        }elseif($tarifcc == 1){
            $tarifim = "Yulduzli";
            $tarifimlimit = 40;
        }elseif($tarifcc == 2){
            $tarifim = "VIP";
            $tarifimlimit = 100;
        }
        $akkxabarsonc = mysqli_query($connect, "SELECT * FROM akk$chat_id2");
        $akkxabarsonic = mysqli_num_rows($akkxabarsonc);
        bot('editMessageText',[
            'chat_id'=>$chat_id2,
            'message_id'=>$message_id2,
            'text'=>"<blockquote>🤖 Bugungi ⭐️Balans qoldig'i</blockquote>

🔑 Tarif:  $tarifim
🤖 ChatGPT limit: $gptlimitcc/$tarifimlimit
📝 Avto javob xabarlari: $akkxabarsonic/$xabarsonicc

💰 Balans: $balanscc ⭐️",
            'parse_mode'=>'html',
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[
                    [['text'=>"Hisobni to'ldirish",'callback_data'=>"toldr"]],
                    [['text'=>"🔙 Back",'callback_data'=>"menyu"]],
                ]
            ])
        ]);
    /*}else{
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_id,
            'text' => "Kechirasiz sizni ⭐️Premium obunangiz yo'q ekan. Premium oling keyin botdan to'liq foydalanishingiz mumkin bo'ladi!",
            'show_alert' => true,
        ]);
    }*/
}
if($data == "toldr"){
    bot('editMessageText',[
    'chat_id'=>$chat_id2,
    'message_id'=>$message_id2,
    'text'=>"<b>🤖ChatBot imkonyatlarini ♾ qilish uchun hisobingizni to'ldiring👇

💳To'lov qilish uchun quyidagi tugmani bosing👇</b>",
    'parse_mode'=>'html',
    'reply_markup'=>json_encode([
        'inline_keyboard'=>[
            [['text'=>"50 ⭐️ to'lash",'callback_data'=>"toldi50"],['text'=>"75 ⭐️ to'lash",'callback_data'=>"toldi75"]],
            [['text'=>"100 ⭐️ to'lash",'callback_data'=>"toldi100"],['text'=>"150 ⭐️ to'lash",'callback_data'=>"toldi150"]],
            [['text'=>"250 ⭐️ to'lash",'callback_data'=>"toldi250"],['text'=>"350⭐️ to'lash",'callback_data'=>"toldi350"]],
            [['text'=>"500 ⭐️ to'lash",'callback_data'=>"toldi500"],['text'=>"750 ⭐️ to'lash",'callback_data'=>"toldi750"]],
            [['text'=>"1000 ⭐️ to'lash",'callback_data'=>"toldi1000"],['text'=>"1500⭐️ to'lash",'callback_data'=>"toldi1500"]],
            [['text'=>"2500 ⭐️ to'lash",'callback_data'=>"toldi2500"]],
            [['text'=>"🔙 Back",'callback_data'=>"balans"]],
        ]
    ])
    ]);
}
if($data == "toldr2"){
    bot('deleteMessage',[
        'chat_id'=>$chat_id2,
        'message_id'=>$message_id2,
    ]);
    bot('sendMessage',[
    'chat_id'=>$chat_id2,
    'text'=>"<b>🤖ChatBot imkonyatlarini ♾ qilish uchun hisobingizni to'ldiring👇

💳To'lov qilish uchun quyidagi tugmani bosing👇</b>",
    'parse_mode'=>'html',
    'reply_markup'=>json_encode([
        'inline_keyboard'=>[
            [['text'=>"50 ⭐️ to'lash",'callback_data'=>"toldi50"],['text'=>"75 ⭐️ to'lash",'callback_data'=>"toldi75"]],
            [['text'=>"100 ⭐️ to'lash",'callback_data'=>"toldi100"],['text'=>"150 ⭐️ to'lash",'callback_data'=>"toldi150"]],
            [['text'=>"250 ⭐️ to'lash",'callback_data'=>"toldi250"],['text'=>"350⭐️ to'lash",'callback_data'=>"toldi350"]],
            [['text'=>"500 ⭐️ to'lash",'callback_data'=>"toldi500"],['text'=>"750 ⭐️ to'lash",'callback_data'=>"toldi750"]],
            [['text'=>"1000 ⭐️ to'lash",'callback_data'=>"toldi1000"],['text'=>"1500⭐️ to'lash",'callback_data'=>"toldi1500"]],
            [['text'=>"2500 ⭐️ to'lash",'callback_data'=>"toldi2500"]],
            [['text'=>"🔙 Back",'callback_data'=>"balans"]],
        ]
    ])
    ]);
}
if($data == "akkqollanma"){
    /*if($is_premium2){*/
        bot('editMessageText',[
            'chat_id'=>$chat_id2,
            'message_id'=>$message_id2,
            'link_preview_options'=>json_encode(['url'=>"https://telegra.ph/file/dc740c72949ff9299fda8.jpg", 'show_above_text'=>true]),
            //'protect_content'=>true,
        "text"=>"<b>👋Assalomu alaykum, $name2
🇺🇿Oʻzbekistondagi eng zamonaviy biznes chatbotga xush kelibsiz😊</b>
        
<b>🤖Botdan foydalanish qoʻllanmasi👇</b>
<blockquote expandable><b>1.</b> tg://settings > Telegram biznes boʻlimiga kirasiz.
<b>2.</b> Chatbotlar boʻlimiga kirib <code>@MilliyChatBot</code> deb qidirib qo'shishni bosasiz.
<b>3.</b> Boshqa chatga o'tib <code>.help</code> buyrug'ini yuborasiz chatbotni boshqarish qo'llanmasi chiqadi.
<b>4.</b> Kimdir sizga yozsa unga avto javob berish va avto javob xabarlar qo'shishingiz mumkin.
<b>5.</b> Boshqa chatlarda premium emojilar va tugmalarni qoʻllab-quvvatlaydi.
<b>6.</b> Avto javob berishi kerak boʻlgan soʻzlarni qoʻlda kiritishingiz yoki ChatGPT va Gemini funksiyani yoqish orqali siz offline boʻlganingizda avto javob beradigan qilishingiz mumkin.
<b>7.</b> Yana boshqa funksiyalarni ChatBot ni o'rnatganingizdan keyin bilib olasiz ✅</blockquote>

Kanalimiz: @ismoillooff",
        "parse_mode"=>"html",
        'reply_markup'=>json_encode([
            'inline_keyboard'=>[
                [['text'=>"🖥 Menyu",'callback_data'=>"menyu"]],
                [['text'=>"📹 Video qo'llanma",'callback_data'=>"vqollanman"]],
            ]
        ])
        ]);
    /*}else{
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_id,
            'text' => "Kechirasiz sizni ⭐️Premium obunangiz yo'q ekan. Premium oling keyin botdan to'liq foydalanishingiz mumkin bo'ladi!",
            'show_alert' => true,
        ]);
    }*/
}


if($data == "vqollanman"){
    bot('forwardMessage',[
        'chat_id'=>$chat_id2,
        'from_chat_id'=>"0",
        'message_id'=>"18",
    ]);
}

if($text=="/t"){
    if($chat_id=="$admin" or (string)$chat_id === (string)$admin){
       bot("sendMessage",[
        "chat_id"=>$chat_id,
        "text"=>"<b>Test</b>",
        "parse_mode"=>"html",
        'reply_markup'=>json_encode([
            'inline_keyboard'=>[
                [['text'=>"⭐️1 to'lash",'copy'=>"true"]],
            ]
        ])
        ]);   
    }
}

$panel = json_encode([
"resize_keyboard"=>true,
    "keyboard"=>[
        [["text"=>"/referal"],["text"=>"/stat"]],
        [["text"=>"/bot_off"],["text"=>"/bot_on"]],
        [["text"=>"/start"]],
    ]
]);
if($text=="/panel" or $text=="/cancel"){
    if($chat_id=="$admin" or (string)$chat_id === (string)$admin){
       bot("sendMessage",[
        "chat_id"=>$chat_id,
        "text"=>"<b>$test️ Panelga xush kelibsiz</b>",
        "parse_mode"=>"html",
        "reply_markup"=>$panel
        ]);   
    }
    mysqli_query($connect, "UPDATE milliy SET step='0' WHERE chat_id='$chat_id'");
}

if(($text=="/stat") and ($chat_id=="$admin" or (string)$chat_id === (string)$admin)){
    $bizazolar = mysqli_query($connect, "SELECT * FROM milliy WHERE biznesid='0'");
    $bizstat = mysqli_num_rows($bizazolar);
    
    $pazolar = mysqli_query($connect, "SELECT * FROM milliy WHERE ispremium='1'");
    $pstat = mysqli_num_rows($pazolar);
    $bazolar = mysqli_query($connect, "SELECT * FROM milliy WHERE blok='1'");
    $bstat = mysqli_num_rows($bazolar);
    $azolar = mysqli_query($connect, "SELECT * FROM milliy");
    $stat = mysqli_num_rows($azolar);
    $jstat = $stat-$pstat-$bstat;
    
    $bizazolari = $stat-$bizstat;
    
    $start_time = round(microtime(true) * 1000);
    bot('sendMessage',[
        'chat_id'=>$chat_id,
        'text'=>"",
        'parse_mode'=>'html',
    ]);
    $end_time = round(microtime(true) * 1000);
    $ping = $end_time - $start_time;
    bot("sendMessage",[
        "chat_id"=>$chat_id,
        "text"=>"💡O'rtacha yuklanish: $ping 
    
⭐️Premium a'zolar: $pstat ta
👤Oddiy a'zolar: $jstat ta
✖Bloklagan a'zolar: $bstat ta
🤖ChatBot o'rnatganlar: $bizazolari ta

♻️ Hammasi: $stat ta",
        'parse_mode'=>'html',
    ]);
}
if(($text == "/bot_off") and ($chat_id=="$admin" or (string)$chat_id === (string)$admin)){
    bot("sendMessage",[
        "chat_id"=>$chat_id,
        "text"=>"Bot o'chirildi

Bot holati: off",
    ]);
    mysqli_query($connect, "UPDATE panel SET botholati='off' WHERE botadmin='$admin'");
}
if(($text == "/bot_on") and ($chat_id=="$admin" or (string)$chat_id === (string)$admin)){
    bot("sendMessage",[
        "chat_id"=>$chat_id,
        "text"=>"Bot yoqildi

Bot holati: on",
    ]);
    mysqli_query($connect, "UPDATE panel SET botholati='on' WHERE botadmin='$admin'");
}
if(($text == "/referal") and ($chat_id=="$admin" or (string)$chat_id === (string)$admin)){
    bot("sendMessage",[
        "chat_id"=>$chat_id,
        "text"=>"Referal miqdorini kiriting",
        'reply_markup'=>$menyu3
    ]);
        mysqli_query($connect, "UPDATE milliy SET step='ref' WHERE chat_id='$chat_id'");
}
if($step == "ref" and $text!="/cancel" and (string)$chat_id === (string)$admin){
        bot("sendMessage",[
            "chat_id"=>$chat_id,
            "text"=>"Qabul qilindi $text \$SHIBA",
        'reply_markup'=>$panel
        ]);
        mysqli_query($connect, "UPDATE milliy SET step='0' WHERE chat_id='$chat_id'");
    mysqli_query($connect, "UPDATE panel SET referalmiqdori='$text' WHERE botadmin='$admin'");
}


if($botdel){
if($userstatus=="kicked"){
    mysqli_query($connect, "UPDATE milliy SET blok='1' WHERE chat_id='$botdelid'");
bot('sendMessage',[
'chat_id'=>$admin, 
'text'=>"👤 Bitta yaramas Botni blokladi😐.

🆔 ID: <code>$botdelid</code>
✅ User: @$botdelusername
✉️ Lichkasi: <a href = 'tg://user?id=$botdelid'>$botdelname</a>",
'parse_mode' =>'html',
]);
} 
}
