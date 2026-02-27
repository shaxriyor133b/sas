<?php
include("token.php");
include("db.php");
/*
Ushbu kod @Raizen_Garant ga tegishli.
manbani o'zgartirganlaringni ko'rib qolsam xafa qilaman!
@CreateSmm va @Education_Coders kanali uchun
*/
function formatSize($bytes, $decimalPlaces = 2) {
    $sizes = array('Bytes', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB');
    if ($bytes == 0) {
        return '0 Bytes';
    }
    $i = floor(log($bytes) / log(1024));
    $size = $bytes / pow(1024, $i);
    return round($size, $decimalPlaces) . ' ' . $sizes[$i];
}

function getAdmin($chat){
$url = "https://api.telegram.org/bot".API_KEY."/getChatAdministrators?chat_id=@".$chat;
$result = file_get_contents($url);
$result = json_decode ($result);
return $result->ok;
}
/*
Ushbu kod @Raizen_Garant ga tegishli.
manbani o'zgartirganlaringni ko'rib qolsam xafa qilaman!
@CreateSmm va @Education_Coders kanali uchun
*/
function getAdmins($chat){
$url = "https://api.telegram.org/bot".API_KEY."/getChatAdministrators?chat_id=$chat";
$result = file_get_contents($url);
$result = json_decode ($result);
return $result->ok;
}

function enc($var,$exception) {
if($var=="encode"){
return base64_encode($exception);
}elseif($var=="decode"){
return base64_decode($exception);
}}

function senvd($video,$text,$menu){
global $cid;
bot('sendVideo',[
'chat_id'=>$cid,
'video'=>$video,
'caption'=>$text,
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>$menu
]);
}

function sendc($doc,$text,$menu){
global $cid;
bot('SendDocument',[
'chat_id'=>$cid,
'document'=>$doc,
'caption'=>$text,
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>$menu
]);
}
/*
Ushbu kod @Raizen_Garant ga tegishli.
manbani o'zgartirganlaringni ko'rib qolsam xafa qilaman!
@CreateSmm va @Education_Coders kanali uchun
*/
function send($text,$menu){
global $cid;
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>$text,
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>$menu
]);
}

function edit($text,$key){
	global $cid,$mid;
return bot('editMessageText',[
'chat_id'=>$cid,
'message_id'=>$mid,
'text'=>$text,
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>$key
]);
}

function del(){
global $cid,$mid;
return bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$mid,
]);
}

function ans($text){
	global $qid;
return bot('answerCallbackQuery',[
'callback_query_id'=>$qid,
'text'=>$text,
'show_alert'=>true
]);
}

function random_code($length = 6) {
    $characters = 'abcdefghijklmnopqrstuvwxyz0123456789'; // Kichik harflar va raqamlar
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}
/*
Ushbu kod @Raizen_Garant ga tegishli.
manbani o'zgartirganlaringni ko'rib qolsam xafa qilaman!
@CreateSmm va @Education_Coders kanali uchun
*/
function step($step,$n){
	global $cid;
global $connect;
$sql = "UPDATE `steps` SET `step$n` = '$step' WHERE `user` = '$cid'";
$connect->query($sql);
}

function joinchat(){
    global $connect,$cid;
    $result = $connect->query("SELECT * FROM `kanallar`");  
    if($result->num_rows > 0) {
        $no_subs = 0;
        $button = [];  
        while($row = $result->fetch_assoc()){
            $type = $row['type'];
            $link = $row['link'];
            $channelID = $row['channelID'];
            $gettitle = bot('getchat',['chat_id'=>$channelID])->result->title;
            
            if($type == "lock" or $type == "request" or $type == "other"){
                
                if($type == "other"){
                    $button[] = ['text'=>"📢 Obuna boʻlish",'url'=>$link];
                }
                elseif($type == "request"){
                    $check = $connect->query("SELECT * FROM `request` WHERE user = '$cid' AND channel = '$channelID'");
                    if($check->num_rows > 0){
                        $button[] = ['text'=>"✅ Obuna boʻlish",'url'=>$link];
                    } else {
                        $button[] = ['text'=>"📢 Obuna boʻlish",'url'=>$link];
                        $no_subs++;
                    }
                }
                elseif($type == "lock"){
                    $check = bot('getChatMember',['chat_id'=>$channelID,'user_id'=>$cid])->result->status;
                    if($check == "left"){
                        $button[] = ['text'=>"📢 Obuna boʻlish",'url'=>$link];
                        $no_subs++;
                    } else {
                        $button[] = ['text'=>"✅ Obuna boʻlish",'url'=>$link];
                    }
                }
            }
        }
        
        if($no_subs > 0) {
            $button[] = ['text'=>"✅ Tekshirish",'callback_data' => "check"];
            $keyboard2 = array_chunk($button, 1);
            $keyboard = json_encode([
                'inline_keyboard' => $keyboard2,
            ]);
            bot('sendMessage',[
                'chat_id' => $cid,
                'text' => "<b>❌ Kechirasiz botimizdan foydalanishdan oldin ushbu kanallarga a'zo bo'lishingiz kerak.</b>",
                'parse_mode' => 'html',
                'reply_markup' => $keyboard
            ]);
            exit();
        } else {
            return true;
        }
    } else {
        return true;
    }
}
?>