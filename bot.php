<?php
ob_start();
error_reporting(0);
date_Default_timezone_set('Asia/Tashkent');
$sana = date("d.m.Y");

include("include/config.php");
include("include/db.php");
include("include/function.php");
/*
Ushbu kod @Raizen_Garant ga tegishli.
manbani o'zgartirganlaringni ko'rib qolsam xafa qilaman!
@CreateSmm va @Education_Coders kanali uchun
*/
#====
$update = json_decode(file_get_contents('php://input'));
$message=$update->message;
$qid = $update->callback_query->id;
$type = $message->chat->type;
$photo = $message->photo;
$file = $photo[count($photo)-1]->file_id;
$bot=bot('getme',['bot'])->result->username;
#==VIDEO==
$video = $update->message->video;
$file_id = $video->file_id;
$duration = $video->duration; 
$file_name = $video->file_name;
$file_size = formatSize($video->file_size);
#==VIDEO==
if(!empty($update->message)){
if(!empty($update->message->text)) $text=$update->message->text;
if(!empty($update->message->chat->first_name)) $name=$update->message->chat->first_name;
if(!empty($update->message->text)) $tx=$update->message->text;
if(!empty($update->message->reply_to_message_id)) $reply=$update->message->reply_to_message_id;
if(!empty($update->message->chat->id)) $cid = $update->message->chat->id;
if(!empty($update->message->from->id)) $from_id = $update->message->from->id;
if(!empty($update->message->forward_from->username)) $fromUS = $update->message->forward_from->username;
if(!empty($update->message->message_id)) $mid = $update->message->message_id; }
if(!empty($update->callback_query)){
if(!empty($update->callback_query->message->chat->first_name)) $name = $update->callback_query->message->chat->first_name;
if(!empty($update->callback_query->data)) $data = $update->callback_query->data;
if(!empty($update->callback_query->message->chat->id)) $cid = $update->callback_query->message->chat->id;
if(!empty($update->callback_query->from->id)) $from_id = $update->callback_query->from->id;
if(!empty($update->callback_query->message->message_id)) $mid = $update->callback_query->message->message_id;}

#====
$botdel = $update->my_chat_member->new_chat_member; 
$botdelid = $update->my_chat_member->from->id; 
$userstatus = $update->my_chat_member->new_chat_member->status; 

if ($botdel) { 
    if ($userstatus == "kicked") { 
        mysqli_query($connect, "UPDATE users SET holat = 'off' WHERE user = $botdelid");
    }
}
/*
Ushbu kod @Raizen_Garant ga tegishli.
manbani o'zgartirganlaringni ko'rib qolsam xafa qilaman!
@CreateSmm va @Education_Coders kanali uchun
*/
if (isset($message)) {
    $cid = $message->from->id;
    mysqli_query($connect, "UPDATE users SET holat = 'on' WHERE user = $cid");
}

$result = mysqli_query($connect, "SELECT * FROM `steps` WHERE `user` = '$cid'"); 
$row = mysqli_fetch_assoc($result);
$step5 = $row['step5'];
$step1 = $row['step1'];
$step2 = $row['step2'];
$step3 = $row['step3'];
$step4 = $row['step4'];

$result = mysqli_query($connect, "SELECT * FROM `sozlamalar`"); 
$row = mysqli_fetch_assoc($result);
$botholat = $row['holat'];
$kanalcha = $row['kino'];
$yuklangan = $row['down'];

if(isset($message)){
$result = mysqli_query($connect, "SELECT * FROM `sozlamalar`"); 
$row = mysqli_fetch_assoc($result);
if($row){
}else{
mysqli_query($connect, "INSERT INTO `sozlamalar` (`holat`,`kino`,`down`) VALUES ('on','t.me/bombakinolarkod','0')");
}
}

if(isset($message)){
$result = mysqli_query($connect, "SELECT * FROM `steps` WHERE `user` = '$cid'"); 
$row = mysqli_fetch_assoc($result);
if($row){
}else{
mysqli_query($connect, "INSERT INTO `steps` (`user`,`step4`,`step1`,`step2`,`step3`,`step5`) VALUES ('$cid','null','null','null','null','null')");
}}

if(isset($message)){
$result = mysqli_query($connect,"SELECT * FROM users WHERE user_id = $cid");
$row = mysqli_fetch_assoc($result);
if(!$row){
mysqli_query($connect,"INSERT INTO users(`user_id`,`holat`,`vaqt`) VALUES ('$cid','on','$sana')");
}
}

if(isset($message)){
$result = mysqli_query($connect, "SELECT * FROM `admins` WHERE `user`='$Raizen_Garant'");
$row = mysqli_fetch_assoc($result);
if($row){
}else{
mysqli_query($connect, "INSERT INTO `admins` (`user`,`status`) VALUES ('$Raizen_Garant','admin')");
}}

$admins = mysqli_fetch_assoc(mysqli_query($connect,"SELECT * FROM `admins` WHERE `user` = '$cid'"));
if(isset($text)){
 if($botholat == "off"){
	if(admins){
}else{
	send("⛔️ <b>Bot vaqtinchalik o'chirilgan!</b>

<i>Botda ta'mirlash ishlari olib borilayotgan bo'lishi mumkin!</i>");}}}

if($data){
 if($botholat == "off"){
	if($admins){
}else{
	ans("⛔️ Bot vaqtinchalik o'chirilgan!

Botda ta'mirlash ishlari olib borilayotgan bo'lishi mumkin!");}}}

$hour = date('H:i');
$send = mysqli_query($connect, "SELECT * FROM send"); 
$send1 = mysqli_fetch_assoc($send); 
if(isset($_GET['send'])){
$xabar = $send1['message']; 
$type = $send1['type']; 
$member = $send1['start']; 
$limit = $send1['limit']; 
$succes = $send1['succes']; 
$left = $send1['left']; 
$time1 = $send1['time1']; 
$time2 = $send1['time2']; 
$time3 = $send1['time3']; 
$time4 = $send1['time4']; 
$time5 = $send1['time5']; 
$admin = $send1['admin']; 
$infosend = $send1['mesid']; 
if($hour==$time1 or $hour==$time2 or $hour==$time3 or $hour==$time4 or $hour==$time5){ 
$sql="SELECT * FROM users LIMIT $succes,$limit"; 
$res = mysqli_query($connect,$sql); 
while($a = mysqli_fetch_assoc($res)){ 
$id =  $a['user_id']; 
if($id==$left){ 
bot('deleteMessage',[ 
'chat_id'=>$admin, 
'message_id'=>$infosend, 
]); 
bot("$type",[ 
'from_chat_id'=>$admin, 
'chat_id'=>$left, 
'message_id'=>$xabar, 
'disable_web_page_preview'=>true, 
]); 
bot('sendMessage',[ 
'chat_id'=>$admin, 
'text'=>"<b>Xabar yuborish jarayoni:</b> Yakunlandi! 
 
<b>Yuborildi:</b> ($member) - <b>Kutilmoqda:</b> (0)", 
'parse_mode'=>'html', 
]); 
mysqli_query($connect, "DELETE FROM send"); 
exit(); 
}else{ 
bot("$type",[ 
'from_chat_id'=>$admin, 
'chat_id'=>$id, 
'message_id'=>$xabar, 
'disable_web_page_preview'=>true, 
]); 
} 
$time1 = date('H:i', strtotime('+1 minutes')); 
$time2 = date('H:i', strtotime('+2 minutes')); 
$time3 = date('H:i', strtotime('+3 minutes')); 
$time4 = date('H:i', strtotime('+4 minutes')); 
$time5 = date('H:i', strtotime('+5 minutes')); 
mysqli_query($connect, "UPDATE send SET time1 = '$time1', time2 = '$time2', time3 = '$time3', time4 = '$time4', time5 = '$time5'"); 
$plus=$succes+$limit; 
mysqli_query($connect, "UPDATE send SET succes = '$plus'");  
}}}
$reklama = "🔰| Kanal: $kanalcha";

$shoxid = $update->chat_join_request->chat->id;
$qb= $update->chat_join_request->from->id;
$ty = $update->chat_join_request->chat->type;
if($ty == "channel" or $ty == "supergroup"){
$result = mysqli_query($connect, "SELECT * FROM `request` WHERE `user`='$qb' AND `channel`='$shoxid'");
$row = mysqli_fetch_assoc($result);
if(!$row){
$connect->query("INSERT INTO request (user, channel) VALUES ('$qb', '$shoxid')");
}}

#===[MENULAR]===

$panel = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"📢 Kanallarni sozlash"]],
[['text'=>"📊 Statistika"],['text'=>"✉️ Xabar Yuborish"]],
[['text'=>"🎬 Kino yuklash"]],
[['text'=>"🤖 Bot holati"],['text'=>"👥 Adminlar"]],
[['text'=>"◀️ Orqaga"]],
]
]);

$back = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"◀️ Orqaga"]],
]
]);

$boshqarish = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqarish"]],
]
]);

$forch=json_encode([
    'inline_keyboard'=>[          
[['text'=>"🔎 Kodlarni qidirish",'url'=> $kanalcha]],
]
]);

if($data=="check" && joinchat()==true){
edit("<b><i>👋 Assalomu alaykum <a href = 'tg://user?id=$cid'>$name</a>

🍿 Kino kodi yoki nomini yuboring:</i></b>",$forch);
}

if($text=="/start"){
	if(joinchat()==true){
$text = "<b><i>👋 Assalomu alaykum <a href = 'tg://user?id=$cid'>$name</a>

🍿 Kino kodi yoki nomini yuboring:</i></b>";
send($text,$forch);
step("null",1);step("null",2);step("null",3);step("null",4);
exit();
}}

if($text=="◀️ Orqaga"){
	bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$del,
]);
$del = bot('sendMessage', [
'chat_id'=>$cid,
'text'=>"Kuting...",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'remove_keyboard'=>true
])
])->result->message_id;
sleep(0.1);
bot('deleteMessage',[
'chat_id'=>$cid,
'message_id'=>$del,
]);
$text = "<b><i>👋 Assalomu alaykum <a href = 'tg://user?id=$cid'>$name</a>

🍿 Kino kodi yoki nomini yuboring:</i></b>";
send($text,$forch);
step("null",1);step("null",2);step("null",3);step("null",4);
exit();
}

if($text=="/help"){
	if(joinchat()==true){
	send("<b>📑Savol va Takliflar bo'lsa pastdagi manzilimizga murojaat qilishingiz mumkin!</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"☎️ Qoʻllab Quvvatlash",'url'=>"tg://user?id=$Raizen_Garant"]],
]
]));
step("null",1);step("null",2);step("null",3);step("null",4);
}}

if(isset($text) && joinchat()==true){
if($text != "/help" && $text != "/rand" &&  $text != "/last" && $text!="/top" && $text != "/start" && $text !="/kats" && $text != "/panel" && $text != "🗄 Boshqarish" && $text !="◀️ Orqaga" && $text !="🤖 Bot holati" && $text != "📢 Kanallarni sozlash" && $text !="📊 Statistika" && $text !="✉️ Xabar Yuborish" && $text !="👥 Adminlar"  && $text !="🎬 Kino yuklash"  && $step1 != "send" && $step1 !="qo'shish" && $step1 != "add_admin" && $step1 !="name" && $step1 !="url" && $step1 != "add3" && $step1 !="channel-add" && $step1 !="kino_1" && $step1 !="kino_2" && $step1!="new_cinema" && $step1!="file_ids" && $step1!="continue_cinema" && $step1!="royhat_cinema"){
if((mb_stripos($text, "/start") !== false) and (mb_stripos($text, "/start") !== false)){
}else{
if(is_numeric($text) == true){
$res = mysqli_query($connect,"SELECT * FROM kinolar WHERE code = '$text'");
$row = mysqli_fetch_assoc($res);
if(!$row){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"$text <b>kino topilmadi!</b>

Qayta urinib ko'ring:",
'parse_mode'=>'html',
'reply_markup'=>$forch,
'reply_to_message_id'=>$mid,
]);
exit();
}else{
$res = mysqli_query($connect,"SELECT * FROM kinolar WHERE code = '$text' LIMIT 0,20");
while($a = mysqli_fetch_assoc($res)){
$vid = $a['file_id'];
$f = $a['name'];
$id = $a['id'];
$k .= "$f\n";
$u .= "$id\n";
}
$stat = mysqli_num_rows($res);
$g = substr_count($k,"\n");
$g = $g - 1;
for ($i=0; $i <=$g; $i++){
$ii = $i + 1;
$a = explode("\n",$k);
$a1 = explode("\n",$u);
$b .="$ii. $a[$i]\n";
$b1 .="$a1[$i]\n";
$so .= "$ii\n";
}
$r = substr_count($b,"\n");
$knopka = explode("\n", $b1);
$so = explode("\n", $so);
$f = count($knopka);
$f = $f - 1;
for($s=0;$s<$f;$s++){
$uz[] = ["text" => "$so[$s]", "callback_data" => "mp3_$knopka[$s]"];
}
$key=array_chunk($uz, 5);
$key[]=[["text"=>"⬅️","callback_data"=>"backk=0=$text"],["text"=>"❌","callback_data"=>"check"],["text"=>"➡️","callback_data"=>"nextt=20=$text"]];
$keyboard=json_encode([
'inline_keyboard'=>$key,
]);
send("<b>🔍 Natijalar - $stat ta

$b</b>",$keyboard);exit();
}}else{
	$res = mysqli_query($connect,"SELECT * FROM `kinolar` WHERE `name`  LIKE '%$text%'");
$row = mysqli_fetch_assoc($res);
if(!$row){
	send("$text <b>kino topilmadi!</b>

Qayta urinib ko'ring:",$forch);exit();}else{
		$res = mysqli_query($connect,"SELECT * FROM `kinolar` WHERE `name`  LIKE '%$text%' LIMIT 0,20");
while($a = mysqli_fetch_assoc($res)){
$vid = $a['file_id'];
$f = $a['name'];
$id = $a['id'];
$k .= "$f\n";
$u .= "$id\n";
}
$stat = mysqli_num_rows($res);
$g = substr_count($k,"\n");
$g = $g - 1;
for ($i=0; $i <=$g; $i++){
$ii = $i + 1;
$a = explode("\n",$k);
$a1 = explode("\n",$u);
$b .="$ii. $a[$i]\n";
$b1 .="$a1[$i]\n";
$so .= "$ii\n";
}
$r = substr_count($b,"\n");
$knopka = explode("\n", $b1);
$so = explode("\n", $so);
$f = count($knopka);
$f = $f - 1;
for($s=0;$s<$f;$s++){
$uz[] = ["text" => "$so[$s]", "callback_data" => "mp3_$knopka[$s]"];
}
$key=array_chunk($uz, 5);
$key[]=[["text"=>"⬅️","callback_data"=>"back"],["text"=>"❌","callback_data"=>"check"],["text"=>"➡️","callback_data"=>"next"]];
$keyboard=json_encode([
'inline_keyboard'=>$key,
]);
send("<b>🔍 Natijalar - $stat ta

$b</b>",$keyboard);exit();}}}}}


if(mb_stripos($data, "backk=")!==false && joinchat()==true){
$explode = explode("=",$data);
$explode = $explode[1];
$code = $explode[2];
if($explode == "0"){
	ans("⚠️ Boshqa qator qolmadi siz oxirgi qatordasiz");}else{
$explode1 = $explode - 20;
$key = [];
$res = mysqli_query($connect,"SELECT * FROM kinolar WHERE code = '$code' LIMIT $explode1,20");
while($a = mysqli_fetch_assoc($res)){
$vid = $a['file_id'];
$f = $a['name'];
$id = $a['id'];
$k .= "$f\n";
$u .= "$id\n";
}
$stat = mysqli_num_rows($res);
$g = substr_count($k,"\n");
$g = $g - 1;
for ($i=0; $i <=$g; $i++){
$ii = $i + 1;
$a = explode("\n",$k);
$a1 = explode("\n",$u);
$b .="$ii. $a[$i]\n";
$b1 .="$a1[$i]\n";
$so .= "$ii\n";
}
$r = substr_count($b,"\n");
$knopka = explode("\n", $b1);
$so = explode("\n", $so);
$f = count($knopka);
$f = $f - 1;
for($s=0;$s<$f;$s++){
$uz[] = ["text" => "$so[$s]", "callback_data" => "mp3_$knopka[$s]"];
}
$key=array_chunk($uz, 5);
$key[]=[["text"=>"⬅️","callback_data"=>"backk=$explode1=$code"],["text"=>"❌","callback_data"=>"check"],["text"=>"➡️","callback_data"=>"nextt=$explode=$code"]];
$keyboard=json_encode([
'inline_keyboard'=>$key,
]);
$result = mysqli_query($connect, "SELECT * FROM kinolar WHERE code = '$code' LIMIT $explode1,20");
$row = mysqli_fetch_assoc($result);
if($row){
edit("<b>🔍 Natijalar - $stat ta

$b</b>",$keyboard);exit();}else{ans("⚠️ Boshqa qator qolmadi siz oxirgi qatordasiz");}}}

if(mb_stripos($data, "nextt=")!==false && joinchat()==true){
$ex = explode("=",$data);
$explode = $ex[1];
$code = $ex[2];
$explode1 = $explode + 20;
$key = [];
$res = mysqli_query($connect,"SELECT * FROM kinolar WHERE code = '$code' LIMIT $explode,20");
while($a = mysqli_fetch_assoc($res)){
$vid = $a['file_id'];
$f = $a['name'];
$id = $a['id'];
$k .= "$f\n";
$u .= "$id\n";
}
$stat = mysqli_num_rows($res);
$g = substr_count($k,"\n");
$g = $g - 1;
for ($i=0; $i <=$g; $i++){
$ii = $i + 1;
$a = explode("\n",$k);
$a1 = explode("\n",$u);
$b .="$ii. $a[$i]\n";
$b1 .="$a1[$i]\n";
$so .= "$ii\n";
}
$r = substr_count($b,"\n");
$knopka = explode("\n", $b1);
$so = explode("\n", $so);
$f = count($knopka);
$f = $f - 1;
for($s=0;$s<$f;$s++){
$uz[] = ["text" => "$so[$s]", "callback_data" => "mp3_$knopka[$s]"];
}
$key=array_chunk($uz, 5);
$key[]=[["text"=>"⬅️","callback_data"=>"backk=$explode=$code"],["text"=>"❌","callback_data"=>"check"],["text"=>"➡️","callback_data"=>"nextt=$explode1=$code"]];
$keyboard=json_encode([
'inline_keyboard'=>$key,
]);
$result = mysqli_query($connect, "SELECT * FROM kinolar WHERE code = '$code' LIMIT $explode,20");
$row = mysqli_fetch_assoc($result);
if($row){
edit("<b>🔍 Natijalar - $stat ta

$b</b>",$keyboard);}else{ans("⚠️ Boshqa qator qolmadi siz oxirgi qatordasiz");}}

    if($data=="back" && joinchat()==true){
	ans("⚠️ Boshqa qator qolmadi siz oxirgi qatordasiz");
}else if($data=="next" && joinchat()==true){
	ans("⚠️ Boshqa qator qolmadi siz oxirgi qatordasiz");
	}
	
	if($text=="/rand" && joinchat()==true){
$res = mysqli_query($connect,"SELECT * FROM kinolar ORDER BY RAND() LIMIT 15");
$row = mysqli_fetch_assoc($res);
if(!$row){
	send("❌ Kinolar mavjud emas",$forch);
exit();
}else{
$res = mysqli_query($connect,"SELECT * FROM kinolar ORDER BY RAND() LIMIT 15");
while($a = mysqli_fetch_assoc($res)){
$vid = $a['file_id'];
$f = $a['name'];
$id = $a['id'];
$k .= "$f\n";
$u .= "$id\n";
}
$stat = mysqli_num_rows($res);
$g = substr_count($k,"\n");
$g = $g - 1;
for ($i=0; $i <=$g; $i++){
$ii = $i + 1;
$a = explode("\n",$k);
$a1 = explode("\n",$u);
$b .="$ii. $a[$i]\n";
$b1 .="$a1[$i]\n";
$so .= "$ii\n";
}
$r = substr_count($b,"\n");
$knopka = explode("\n", $b1);
$so = explode("\n", $so);
$f = count($knopka);
$f = $f - 1;
for($s=0;$s<$f;$s++){
$uz[] = ["text" => "$so[$s]", "callback_data" => "mp3_$knopka[$s]"];
}
$key=array_chunk($uz, 5);
$key[]=[["text"=>"❌","callback_data"=>"check"]];
$keyboard=json_encode([
'inline_keyboard'=>$key,
]);
send("<b>🔍 Natijalar - $stat ta

$b</b>",$keyboard);
exit();
}}
/*
Ushbu kod @Raizen_Garant ga tegishli.
manbani o'zgartirganlaringni ko'rib qolsam xafa qilaman!
@CreateSmm va @Education_Coders kanali uchun
*/
if($text=="/last" && joinchat()==true){
$res = mysqli_query($connect, "SELECT * FROM kinolar ORDER BY id DESC LIMIT 15");
$row = mysqli_fetch_assoc($res);
if(!$row){
	send("❌ Kinolar mavjud emas",$forch);
exit();
}else{
$res = mysqli_query($connect, "SELECT * FROM kinolar ORDER BY id DESC LIMIT 15");
while($a = mysqli_fetch_assoc($res)){
$vid = $a['file_id'];
$f = $a['name'];
$id = $a['id'];
$k .= "$f\n";
$u .= "$id\n";
}
$stat = mysqli_num_rows($res);
$g = substr_count($k,"\n");
$g = $g - 1;
for ($i=0; $i <=$g; $i++){
$ii = $i + 1;
$a = explode("\n",$k);
$a1 = explode("\n",$u);
$b .="$ii. $a[$i]\n";
$b1 .="$a1[$i]\n";
$so .= "$ii\n";
}
$r = substr_count($b,"\n");
$knopka = explode("\n", $b1);
$so = explode("\n", $so);
$f = count($knopka);
$f = $f - 1;
for($s=0;$s<$f;$s++){
$uz[] = ["text" => "$so[$s]", "callback_data" => "mp3_$knopka[$s]"];
}
$key=array_chunk($uz, 5);
$key[]=[["text"=>"❌","callback_data"=>"check"]];
$keyboard=json_encode([
'inline_keyboard'=>$key,
]);
send("<b>🔍 Natijalar - $stat ta

$b</b>",$keyboard);
exit();
}}

if($text=="/top" && joinchat()==true){
$res = mysqli_query($connect, "SELECT * FROM kinolar ORDER BY down DESC LIMIT 15");
$row = mysqli_fetch_assoc($res);
if(!$row){
	send("❌ Kinolar mavjud emas",$forch);
exit();
}else{
$res = mysqli_query($connect, "SELECT * FROM kinolar ORDER BY down DESC LIMIT 15");
while($a = mysqli_fetch_assoc($res)){
$vid = $a['file_id'];
$f = $a['name'];
$id = $a['id'];
$k .= "$f\n";
$u .= "$id\n";
}
$stat = mysqli_num_rows($res);
$g = substr_count($k,"\n");
$g = $g - 1;
for ($i=0; $i <=$g; $i++){
$ii = $i + 1;
$a = explode("\n",$k);
$a1 = explode("\n",$u);
$b .="$ii. $a[$i]\n";
$b1 .="$a1[$i]\n";
$so .= "$ii\n";
}
$r = substr_count($b,"\n");
$knopka = explode("\n", $b1);
$so = explode("\n", $so);
$f = count($knopka);
$f = $f - 1;
for($s=0;$s<$f;$s++){
$uz[] = ["text" => "$so[$s]", "callback_data" => "mp3_$knopka[$s]"];
}
$key=array_chunk($uz, 5);
$key[]=[["text"=>"❌","callback_data"=>"check"]];
$keyboard=json_encode([
'inline_keyboard'=>$key,
]);
send("<b>🔍 Natijalar - $stat ta

$b</b>",$keyboard);
exit();
}}

if (mb_stripos($data,"mp3_")!==false && joinchat()==true){
$d = explode("_", $data);
$dgh = $d[1];
$dh = explode("_",$dgh);
$d1 = $dh[0];
$sql = "SELECT * FROM `kinolar` WHERE id = '$d1'";
$result = mysqli_query($connect,$sql);
$row = mysqli_fetch_assoc($result);
$id = $row["file_id"];
$f = $row["name"];
$t = $row["down"];
$caption1 = $row["caption"];
$c = $row["id"];
$code = $row["code"];
$pls = $t + 1;
$caption = enc("decode",$caption1);
mysqli_query($connect,"UPDATE kinolar SET  down = '$pls' WHERE id = '$d1'");
$get= bot ('getChat', [
'chat_id'=>$c,
]);
$g = $get->result->first_name;
senvd($id,"#🍿| Kino Nomi: $f
$caption

$reklama
<b>📁 Yuklash: $pls ta</b>

🤖 Bizning bot: @$bot",json_encode([
    'inline_keyboard'=>[          
[['text'=>"🖇️ Filmni ulashish",'url'=>"https://t.me/share/url?url=https://t.me/$bot?start=$code"]],
[['text'=>"🍿 Koʻproq Filmlar",'url'=> $kanalcha]],
]
]));
exit();
}


#=={PANEL}==
if($text=="🗄 Boshqarish" || $text=="/panel"){
	if($admins){
	send("<b>🖥️ Boshqaruv paneliga xush kelibsiz!</b>",$panel);
	step("null",1);step("null",2);step("null",3);step("null",4);
	}}

if($data=="boshqarish" && $admins){
	del();
	send("<b>🖥️ Boshqaruv paneliga xush kelibsiz!</b>",$panel);
	step("null",1);step("null",2);step("null",3);step("null",4);
	}

if($data == "kino_1" && $admins){
del();
send("<i>Kanalingiz manzilini yuborishdan avval botni kanalingizga admin qilib olishingiz kerak!</i>

📢 Hozirgi kanal: $kanalcha

<b>Namuna:</b> @CreateSmm",$boshqarish);
step("kino_1",1);
}

if($step1 == "kino_1" && $admins){
	if ($text == "🗄 Boshqarish" || $text == "/start" || $text == "/rand" || $text == "help") { 
        step("null",1);
    } else { 
if(mb_stripos($text,"@")!==false){
$get = bot('getChat',[
'chat_id'=>$text
]);
$types = $get->result->type;
$ch_name = $get->result->title;
$ch_user = $get->result->username;
if(getAdmin($ch_user)== true){
mysqli_query($connect, "UPDATE sozlamalar SET kino='t.me/$ch_user'");
send("<b>$text - Kanal qabul qilindi!</b>",$boshqarish);
step("null",1);
exit();
}else{
	send("<b>Bot ushbu kanalda admin emas yoki noto'g'ri kanal manzili yuborildi!</b>",$boshqarish);}
}else{
	send("⚠️ <b>Kanal manzili kiritishda xatolik!</b>

Qayta urinib ko'ring:",$boshqarish);exit();}}}

if($text == "📢 Kanallarni sozlash" && $admins){
	send("<b>Quyidagilardan birini tanlang:</b>",json_encode([
	'inline_keyboard'=>[
	[['text'=>"🔐 Majburiy obunalar",'callback_data'=>"majburiy"]],
	[['text'=>"*️⃣ Qoʻshimcha kanallar",'callback_data'=>"dds"]],
	[['text'=>"Orqaga",'callback_data'=>"boshqarish"]]]]));exit();}
	
	if($data == "kanallar" && $admins){
	edit("<b>📋 Quyidagilardan birini tanlang:</b>",json_encode([
	'inline_keyboard'=>[
	[['text'=>"🔐 Majburiy obunalar",'callback_data'=>"majburiy"]],
	[['text'=>"*️⃣ Qoʻshimcha kanallar",'callback_data'=>"dds"]],
	[['text'=>"Orqaga",'callback_data'=>"boshqarish"]]]]));exit();}
	
	if($data == "dds" && $admins){
	edit("<b>📋 Quyidagilardan birini tanlang:

1. Kino yuboriladigan kanal.

➡️ Kerakli menyuni tanlang:</b>",json_encode([
	'inline_keyboard'=>[
	[['text'=>"1️⃣",'callback_data'=>"kino_1"]],
	[['text'=>"Orqaga",'callback_data'=>"boshqarish"]]]]));exit();}
	
	if($data == "majburiy" && $admins){	
	edit("<b>Majburiy obunalarni sozlash bo'limidasiz:</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"📋 Roʻyhat",'callback_data'=>"royhat_kanallar"]],
[['text'=>"➕ Qo'shish",'callback_data'=>"qoʻshish"],['text'=>"➖ O'chirish",'callback_data'=>"deletsch"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"kanallar"]]]]));}


if($data == "royhat_kanallar" && $admins){
	$key = [];
$yukla = mysqli_query($connect, "SELECT * FROM `kanallar` WHERE status = 'majburiy'");
while($us = mysqli_fetch_assoc($yukla)){
$user = $us['link'];
$id = $us['id'];
$key[] = ["text"=>"$user (📋)","callback_data"=>"#"];
}
$keyboard2 = array_chunk($key, 1);
$keyboard2[] = [['text'=>"◀️ Orqaga",'callback_data'=>"majburiy"]];
$kanals = json_encode([
'inline_keyboard'=>$keyboard2
]);
$result = mysqli_query($connect, "SELECT * FROM `kanallar` WHERE status = 'majburiy'");
$row = mysqli_fetch_assoc($result);
if($row){
	edit("<b>📢 Quyidagilardan birini tanlang:</b>",$kanals);}else{edit("<b>❌ Hech qanday kanallar ulanmagan.!</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"majburiy"]]]]));}}

if($data == "deletsch" && $admins){
	$key = [];
$yukla = mysqli_query($connect, "SELECT * FROM `kanallar` WHERE status = 'majburiy'");
while($us = mysqli_fetch_assoc($yukla)){
$user = $us['link'];
$id = $us['id'];
$key[] = ["text"=>"$user (🗑️)","callback_data"=>"deletss=$id"];
}
$keyboard2 = array_chunk($key, 1);
$keyboard2[] = [['text'=>"◀️ Orqaga",'callback_data'=>"majburiy"]];
$kanals = json_encode([
'inline_keyboard'=>$keyboard2
]);
$result = mysqli_query($connect, "SELECT * FROM `kanallar` WHERE status = 'majburiy'");
$row = mysqli_fetch_assoc($result);
if($row){
	edit("<b>📢 Quyidagilardan birini tanlang:</b>",$kanals);}else{edit("<b>❌ Hech qanday kanallar ulanmagan.!</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"majburiy"]]]]));}}
	
if(stripos($data,"deletss=")!==false){
$ex = explode("=",$data);
$id = $ex[1];
mysqli_query($connect, "DELETE FROM kanallar WHERE id = '$id'"); 
edit("<b>🗑️ Kanal muvafiqiyatli ochirildi.</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"kanallar"]],]]));}


if($data == "qoʻshish" && $admins){	
	edit("<b>📋 Quyidagilardan birini tanlang</b>

1- Telegram kanal va guruhlar qoʻshish (ochiq va cheksiz)
2- Telegram kanal va guruhlar qoʻshish (maxfiy va soʻrovli)
3- Boshqa turdagi kanallar uchun (Instagram va boshqalar)

➡️ Kerakli menyulardan foydalaning:",json_encode([
'inline_keyboard'=>[
[['text'=>"1️⃣",'callback_data'=>"add1"],['text'=>"2️⃣",'callback_data'=>"add2"],['text'=>"3️⃣",'callback_data'=>"add3"]],
[['text'=>"◀️ Orqaga",'callback_data'=>"kanallar"]]]]));}

if($data == "add3" && $admins){
del();
send("<i>Kanalingiz manzilini yuboring!</i>

<b>Namuna:</b> https://",$boshqarish);
step("add3",1);
}

if($step1=="add3" && $admins){
	if ($text == "🗄 Boshqarish" || $text == "/start" || $text == "/rand" || $text == "help") { 
        step("null",1);
    } else { 
if(mb_stripos($text,"http")!==false){
send("<b>$text - Kanal qabul qilindi!</b>",$boshqarish);
mysqli_query($connect, "INSERT INTO `kanallar`(`link`,`type`,`channelID`,`status`) VALUES ('$text','other','','majburiy')");
step("null",1);
    }else{
    	send("⚠️ <b>Kanal manzili kiritishda xatolik!</b>

Qayta urinib ko'ring:",$boshqarish);exit();
}}}

if($data == "add1" or $data=="add2"){
	if($admins){
del();
if($data=="add1"){
$ch_type="lock";
step("$ch_type",2);
}elseif($data=="add2"){
$ch_type="request";
step("$ch_type",2);
}
send("<b>Majbur obuna ulamoqchi bo'lgan kanaldan (forward) shaklida habar olib yuboring.</b>",$boshqarish);
step("channel-add",1);exit();}}

if ($step1 == "channel-add" && $admins) {
    if ($text == "🗄 Boshqarish" || $text == "/start" || $text == "/rand" || $text == "help") { 
        step("null",1);
    } else { 
        $channel_id = $update->message->forward_from_chat->id;
        $channel_name = bot('getChat', ['chat_id' => $channel_id])->result->title;
        $get = bot('getChat', ['chat_id' => $channel_id]);
        if ($channel_id) {
            if (getAdmins($channel_id) != true) {
                send("<b>⚠️ Bot ushbu kanalda admin emas</b>", $boshqarish);
            } else {
                send("<b>✅ $channel_name - qabul qilindi, endi usha kanalni havolasini kiriting!</b>", $boshqarish);
               step("$channel_id",3);
                step("url",1);
            }
        } else {
            send("<b>Majbur obuna ulamoqchi bo'lgan kanaldan (forward) shaklida habar olib yuboring.</b>", $cancel);
        }
        exit();
    }
}

if($step1 == "url" and $text){
	if($text=="🗄 Boshqarish" || $text=="/start" || $text=="/rand" || $text=="help"){ 
step("null",1);
}else{ 
	if($step2=="request"){
	$connect->query("INSERT INTO request (user, channel) VALUES ('$cid', '$step3')");}
mysqli_query($connect, "INSERT INTO `kanallar`(`link`,`type`,`channelID`,`status`) VALUES ('$text','$step2','$step3','majburiy')");
send("<b>✅ Qabul qilindi!</b>", $panel);
step("null",1);
}}
	
if($text == "🤖 Bot holati"){
	if($admins){
		if($botholat == "on"){$xolat = "❌";$xolat1 = "✅";}if($botholat == "off"){$xolat = "✅";$xolat1 = "❌";}
	send("<b>Hozirgi holat:</b> $xolat1",json_encode([
	'inline_keyboard'=>[
[['text'=>"($xolat)",'callback_data'=>"bot"]],
[['text'=>"Orqaga",'callback_data'=>"boshqarish"]]]]));exit();
mysqli_query($connect, "UPDATE user SET step = 'null' WHERE user = $cid");}}

if($data == "xolat" && $admins){
	del();
	if($botholat == "on"){$xolat = "❌";$xolat1 = "✅";}if($botholat == "off"){$xolat = "✅";$xolat1 = "❌";}
	send("<b>Hozirgi holat:</b> $xolat1",json_encode([
	'inline_keyboard'=>[
[['text'=>"($xolat)",'callback_data'=>"bot"]],
[['text'=>"Orqaga",'callback_data'=>"boshqarish"]]]]));exit();}

if($data == "bot" && $admins){
if($botholat == "on"){
mysqli_query($connect,"UPDATE sozlamalar SET holat = 'off'");
    edit("<b>Muvaffaqiyatli o'zgartirildi!</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"xolat"]],]]));
}else{
mysqli_query($connect,"UPDATE sozlamalar SET holat = 'on'");
     edit("<b>Muvaffaqiyatli o'zgartirildi!</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"xolat"]],]]));}}

if($text == "✉️ Xabar Yuborish" && $admins){
send("<b>📤 Foydalanuvchilarga yuboriladigan xabarni botga yuboring!</b>",json_encode([
  'inline_keyboard'=>[
  [['text'=>"↪️ Foward xabar",'callback_data'=>"send-ForwardMessage"]],
  [['text'=>"📤 Userlarga xabar",'callback_data'=>"send-CopyMessage"]],
  [['text'=>"💡 Xabar holati",'callback_data'=>"holaat"]],]]));}
  
  if($data=="holaat" && $admins){
$result = mysqli_query($connect, "SELECT * FROM `send`");
$row = mysqli_fetch_assoc($result);
if(!$row){
	ans("Xabar mavjud emas ❗");}else{ans("♻️ Yangilandi...");
$send = mysqli_query($connect, "SELECT * FROM send"); 
$send1 = mysqli_fetch_assoc($send); 
$xabar = $send1['message']; 
$member = $send1['start']; 
$limit = $send1['limit']; 
$succes = $send1['succes']; 
$time1 = $send1['time1']; 
$holatiii = $send1['holat']; 
$type = $send1['type']; 
edit("<b>🔔 Xabar xaqida
⏱️ Boshlangan vaqti: $time1
👤 Kimga: Userlarga
📤 Yuborildi: $succes ta
📧 Xabar turi: $type
💎 Status: $holatiii </b>",json_encode([
  'inline_keyboard'=>[
  [['text'=>"🔄 Yangilash",'callback_data'=>"holaat"]],
  [['text'=>"⛔ Xabarni yakunlash",'callback_data'=>"off"]],
  ]]));exit();}}
/*
Ushbu kod @Raizen_Garant ga tegishli.
manbani o'zgartirganlaringni ko'rib qolsam xafa qilaman!
@CreateSmm va @Education_Coders kanali uchun
*/  
  
if($data =="off"){
edit("<b>⏱️ Xabar yuborish toʻxtatilsinmi </b>",json_encode([
  'inline_keyboard'=>[
[['text'=>"⛔ Toʻxtatish", 'callback_data'=>"sendP"]],
  ]]));exit ();}
  
  if($data =="sendP" && $admins){
$result = mysqli_query($connect, "SELECT * FROM `send`");
$row = mysqli_fetch_assoc($result);
if(!$row){
	ans("Xabar mavjud emas ❗");exit ();}else{
mysqli_query($connect, "DELETE FROM send"); 
edit("<b>🛑 Muvaffaqiyatli yakunlandi. </b>",json_encode([
  'inline_keyboard'=>[
[['text'=>"⛔ Bosh Menu", 'callback_data'=>"boshqarish"]],
  ]]));exit ();}}
  
  if(mb_stripos($data,"send-")!==false){
	$ex = explode("-",$data)[1];
	$result = mysqli_query($connect, "SELECT * FROM `send`");
$row = mysqli_fetch_assoc($result);
if(!$row){
$memSQL = mysqli_query($connect, "SELECT * FROM users"); 
$mem_ta = mysqli_num_rows($memSQL); 
del();
send("<b>$mem_ta ta foydalanuvchiga yuboriladigan xabarni yuboring:</b>",$boshqarish);
step("send",1);step("$ex",2);
}else{
del();
send("<b>🔵 Botda habar yuborish davom etmoqda..</b>",$panel);}}

if($step1 == "send" && $admins){ 
if($text=="🗄 Boshqarish"){ 
step("null",1);
}else{ 
$res = mysqli_query($connect,"SELECT * FROM users"); 
$mem_ta = mysqli_num_rows($res); 
$resmem = mysqli_query($connect,"SELECT * FROM users ORDER BY users_id DESC LIMIT 1"); 
$row = mysqli_fetch_assoc($resmem); 
$left = $row['user_id'];
send("<b>Qabul qilindi. 
 
Minutiga yuboriladi:</b>150 (odamga) 
 
Diqqat, Xabar yuborish jarayonida muammo chiqmasligi uchun miqdorni kamroq belgilash tavsiya etiladi!",json_encode([  
'inline_keyboard'=>[  
[['text'=>"✉️ Xabarni boshlash",'callback_data'=>"startsend"]], 
]]));
mysqli_query($connect, "INSERT INTO send (`message`,`start`,`limit`,`succes`,`left`,`time1`,`time2`,`time3`,`time4`,`time5`,`mesid`,`mesid2`,`holat`,`type`,`admin`) VALUES ('$mid','$mem_ta','150','0','$left','null','null','null','null','null','null','null','active','null','$cid')"); 
step("null",1);exit(); }} 

if($data=="startsend"){ 
$time1 = date('H:i', strtotime('+1 minutes')); 
$time2 = date('H:i', strtotime('+2 minutes')); 
$time3 = date('H:i', strtotime('+3 minutes')); 
$time4 = date('H:i', strtotime('+4 minutes')); 
$time5 = date('H:i', strtotime('+5 minutes')); 
mysqli_query($connect, "UPDATE `send` SET time1 = '$time1', time2 = '$time2', time3 = '$time3', time4 = '$time4', time5 = '$time5'"); 
mysqli_query($connect, "UPDATE `send` SET type = '$step2'"); 
del();
$send = mysqli_query($connect, "SELECT * FROM `send`"); 
$send1 = mysqli_fetch_assoc($send); 
$member = $send1['start']; 
$info=bot('SendMessage',[ 
'chat_id'=>$cid, 
'text'=>"<b>Xabar yuborish jarayoni:</b> Kutilmoqda.. 
 
<b>Yuborildi:</b> (0) - <b>Kutilmoqda:</b> ($member)", 
'parse_mode'=>'html', 
])->result->message_id; 
mysqli_query($connect, "UPDATE `send` SET mesid2 = '$info'"); 
}

if($text=="👥 Adminlar"){
if($admins){
if($Raizen_Garant==$cid){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📋 Ro'yxat",'callback_data'=>"list"]],
[['text'=>"➕ Qo'shish",'callback_data'=>"add"],['text'=>"🗑 O'chirish",'callback_data'=>"udalit"]],
]])
]);
exit();
}else{
send("⚠️ <b><i>Sizda admin sozlash huquqi mavjud emas!</i></b>",$panel);
exit();
}}}

if($data=="admins"){
if($Raizen_Garant==$cid){
bot('editMessageText',[
'chat_id'=>$cid,
'message_id'=>$mid,
'text'=>"<b>Quyidagilardan birini tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"📋 Ro'yxat",'callback_data'=>"list"]],
[['text'=>"➕ Qo'shish",'callback_data'=>"add"],['text'=>"🗑 O'chirish",'callback_data'=>"udalit"]],
]])
]);
}else{
del();
ans("⚠️ Sizda admin sozlash huquqi mavjud emas!");
}}

if($data == "list"){
if($Raizen_Garant==$cid){
$res = mysqli_query($connect,"SELECT*FROM `admins`");
$s = mysqli_num_rows($res);
if($s > 1){
while($c = mysqli_fetch_assoc($res)){
$ids = $c['user'];
if($ids==$Raizen_Garant){
$id=null;}else{$id="🧾 $ids";}
$k[]=['text'=>"$id",'callback_data'=>"#"];
}
$keyboard2=array_chunk($k,1);
$keyboard2[]=[['text'=>"◀️ Orqaga",'callback_data'=>"admins"]];
$reply=json_encode([
'inline_keyboard'=>$keyboard2,
]);
bot('editMessageText',[
'chat_id'=>$cid,
'message_id'=>$mid,
'text'=>"<b>📋 Botdagi barcha adminlar ro'yxati:</b>",
'parse_mode'=>'html',
'reply_markup'=>$reply,
]);
exit();
}else{
ans("⚠ Qo'shimcha adminlar topilmadi!");
}}else{
del();
ans("⚠️ Sizda admin sozlash huquqi mavjud emas!");
}}

if($data == "udalit"){
if($Raizen_Garant==$cid){
$res = mysqli_query($connect,"SELECT*FROM `admins`");
$s = mysqli_num_rows($res);
if($s > 1){
while($c = mysqli_fetch_assoc($res)){
$ids = $c['user'];
if($ids==$Raizen_Garant){
$id=null;}else{$id="⛔️ $ids";}
$k[]=['text'=>"$id",'callback_data'=>"deladmin=$ids"];
}
$keyboard2=array_chunk($k,1);
$keyboard2[]=[['text'=>"◀️ Orqaga",'callback_data'=>"admins"]];
$reply=json_encode([
'inline_keyboard'=>$keyboard2,
]);
bot('editMessageText',[
'chat_id'=>$cid,
'message_id'=>$mid,
'text'=>"<b>📋 O'chiriladigan ID raqamni tanlang:</b>",
'parse_mode'=>'html',
'reply_markup'=>$reply,
]);
exit();
}else{
ans("⚠ Qo'shimcha adminlar topilmadi!");
}}else{
del();
ans("⚠️ Sizda admin sozlash huquqi mavjud emas!");
}}

if(mb_stripos($data,"deladmin=")!==false){
$id = explode("=",$data)[1];
if($Raizen_Garant==$cid){
bot('editMessageText',[
'chat_id'=>$cid,
'message_id'=>$mid,
'text'=>"<b>⏳ O'chirilmoqda...</b>",
'parse_mode'=>'html',
]);
sleep(0.5);
mysqli_query($connect, "DELETE FROM `admins` WHERE `user` = '$id'");
bot('editMessageText',[
'chat_id'=>$cid,
'message_id'=>$mid,
'text'=>"⛔️ <a href='tg://user?id=$id'>$id</a> — <b>botdan o'chirildi!</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"admins"]]
]])
]);
bot('SendMessage',[
'chat_id'=>$id,
'text'=>"🖥",
'parse_mode'=>'html',
'reply_markup'=>$home,
]);
}else{
del();
ans("⚠️ Sizda admin sozlash huquqi mavjud emas!");
}}

if($data == "add"){
if($Raizen_Garant==$cid){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Kerakli foydalanuvchining ID raqamini yuboring:</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄 Boshqarish"]],
]])
]);
step("add_admin",1);
exit();
}else{
del();
ans("⚠️ Sizda admin sozlash huquqi mavjud emas!");
}}

if($step1 == "add_admin"){
	if($text=="🗄 Boshqarish" || $text=="/start"){ 
step("null",1);
}else{ 
$ress = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM `users` WHERE `user_id` = '$text'"));
if($ress){
$res = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM `admins` WHERE `user` = '$text'"));
if($res){
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"📛 <b>Ushbu</b> <a href='tg://user?id=$text'>$text</a> <b> kiritilgan!

Boshqa ID raqam yuboring:</b>",
'parse_mode'=>"html",
]);
exit();
}else{
mysqli_query($connect, "INSERT INTO `admins` (`user`,`status`) VALUES ('$text','admin')");
bot('sendMessage',[
'chat_id'=>$cid,
'text'=>"✅ <a href='tg://user?id=$text'>$text</a> — <b>admin qilib tayinlandi!</b>",
'parse_mode'=>"html",
'reply_markup'=>$panel,
]);
step("null",1);
exit();
}}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Ushbu foydalanuvchi botdan foydalanmaydi!</b>

<i>Qayta yuboring:</i>",
'parse_mode'=>'html',
]);
exit();
}}}

if($text == "📊 Statistika" && $admins){
$res = mysqli_query($connect, "SELECT * FROM `users`");
$stat = mysqli_num_rows($res);
$res = mysqli_query($connect, "SELECT * FROM `users` WHERE holat = 'off'");
$stat3 = mysqli_num_rows($res);
$ress = mysqli_query($connect, "SELECT * FROM `kinolar`");
$stats = mysqli_num_rows($ress);
$load = sys_getloadavg();
send("💡 <b>O'rtacha yuklanish:</b> <code>$load[0]</code>

👥 <b>Foydalanuvchilar:</b> $stat ta
➖ <b>Tark etganlar:</b> $stat3 ta

🎥 <b>Yuklangan kinolar:</b> $stats ta",json_encode([
	'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"boshqarish"]]]]));}

if($text == "🎬 Kino yuklash"){
	if($admins){
		send("📋 Quyidagiladan birini tanlang:",json_encode([
'inline_keyboard'=>[
[['text'=>"➕ Kino Yuklash",'callback_data'=>"downcinema"]],
[['text'=>"📋 Kinolar roʻyhati",'callback_data'=>"royhatiki"]],]]));}}

if($data == "kinolars" && $admins){
	del();
	send("📋 Quyidagiladan birini tanlang:",json_encode([
'inline_keyboard'=>[
[['text'=>"➕ Kino Yuklash",'callback_data'=>"downcinema"]],
[['text'=>"📋 Kinolar roʻyhati",'callback_data'=>"royhatiki"]],]]));}


if(mb_stripos($data, "editback=")!==false){
$explode = explode("=",$data);
$explode = $explode[1];
$code = $explode[2];
if($explode == "0"){
	ans("⚠️ Boshqa qator qolmadi siz oxirgi qatordasiz");}else{
$explode1 = $explode - 20;
$key = [];
$res = mysqli_query($connect,"SELECT * FROM kinolar WHERE code = '$code' LIMIT $explode1,20");
while($a = mysqli_fetch_assoc($res)){
$vid = $a['file_id'];
$f = $a['name'];
$id = $a['id'];
$k .= "$f\n";
$u .= "$id\n";
}
$stat = mysqli_num_rows($res);
$g = substr_count($k,"\n");
$g = $g - 1;
for ($i=0; $i <=$g; $i++){
$ii = $i + 1;
$a = explode("\n",$k);
$a1 = explode("\n",$u);
$b .="$ii. $a[$i]\n";
$b1 .="$a1[$i]\n";
$so .= "$ii\n";
}
$r = substr_count($b,"\n");
$knopka = explode("\n", $b1);
$so = explode("\n", $so);
$f = count($knopka);
$f = $f - 1;
for($s=0;$s<$f;$s++){
$uz[] = ["text" => "$so[$s]", "callback_data" => "videoeditor_$knopka[$s]"];
}
$key=array_chunk($uz, 5);
$key[]=[["text"=>"⬅️","callback_data"=>"backk=$explode1=$code"],["text"=>"❌","callback_data"=>"check"],["text"=>"➡️","callback_data"=>"nextt=$explode=$code"]];
$keyboard=json_encode([
'inline_keyboard'=>$key,
]);
$result = mysqli_query($connect, "SELECT * FROM kinolar WHERE code = '$code' LIMIT $explode1,20");
$row = mysqli_fetch_assoc($result);
if($row){
edit("<b>🔍 Natijalar - $stat ta

$b</b>",$keyboard);exit();}else{ans("⚠️ Boshqa qator qolmadi siz oxirgi qatordasiz");}}}

if(mb_stripos($data, "editgo=")!==false){
$ex = explode("=",$data);
$explode = $ex[1];
$code = $ex[2];
$explode1 = $explode + 20;
$key = [];
$res = mysqli_query($connect,"SELECT * FROM kinolar WHERE code = '$code' LIMIT $explode,20");
while($a = mysqli_fetch_assoc($res)){
$vid = $a['file_id'];
$f = $a['name'];
$id = $a['id'];
$k .= "$f\n";
$u .= "$id\n";
}
$stat = mysqli_num_rows($res);
$g = substr_count($k,"\n");
$g = $g - 1;
for ($i=0; $i <=$g; $i++){
$ii = $i + 1;
$a = explode("\n",$k);
$a1 = explode("\n",$u);
$b .="$ii. $a[$i]\n";
$b1 .="$a1[$i]\n";
$so .= "$ii\n";
}
$r = substr_count($b,"\n");
$knopka = explode("\n", $b1);
$so = explode("\n", $so);
$f = count($knopka);
$f = $f - 1;
for($s=0;$s<$f;$s++){
$uz[] = ["text" => "$so[$s]", "callback_data" => "videoeditor_$knopka[$s]"];
}
$key=array_chunk($uz, 5);
$key[]=[["text"=>"⬅️","callback_data"=>"backk=$explode=$code"],["text"=>"❌","callback_data"=>"check"],["text"=>"➡️","callback_data"=>"nextt=$explode1=$code"]];
$keyboard=json_encode([
'inline_keyboard'=>$key,
]);
$result = mysqli_query($connect, "SELECT * FROM kinolar WHERE code = '$code' LIMIT $explode,20");
$row = mysqli_fetch_assoc($result);
if($row){
edit($cid,"<b>🔍 Natijalar - $stat ta

$b</b>",$keyboard);}else{ans("⚠️ Boshqa qator qolmadi siz oxirgi qatordasiz");}}

if (mb_stripos($data,"videoeditor_")!==false && joinchat()==true){
$d = explode("_", $data);
$dgh = $d[1];
$dh = explode("_",$dgh);
$d1 = $dh[0];
$sql = "SELECT * FROM `kinolar` WHERE id = '$d1'";
$result = mysqli_query($connect,$sql);
$row = mysqli_fetch_assoc($result);
$id = $row["file_id"];
$f = $row["name"];
$t = $row["down"];
$code = $row["code"];
$caption1 = $row["caption"];
$c = $row["id"];
$caption = enc("decode",$caption1);
senvd($id,"#🍿| Kino Nomi: $f
$caption

$reklama
<b>📁 Yuklash: $t ta</b>",json_encode([
    'inline_keyboard'=>[          
[['text'=>"🗑️ Oʻchirib tashlash",'callback_data'=>"deletes=$code"]],
[['text'=>"🔲 Boshqaruv sahifa",'callback_data'=>"boshqarish"]],
]
]));
step("null",1);step("null",2);step("null",3);step("null",4);
exit();}

if(mb_stripos($data, "deletes=")!==false){
$ex = explode("=",$data);
$explodee = $ex[1];
	del();
	mysqli_query($connect, "DELETE FROM `kinolar` WHERE `code` = '$explodee'");
	send("<b>🎥 #$explodee Kino bazadan oʻchirildi.</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"◀️ Orqaga",'callback_data'=>"kinolars"]],]]));}

if($data == "downcinema" && $admins){
	edit("<b>🔽 Quyidagilardan birini tanlang:</b>

✅ Botga kino qoʻshmoqchi boʻlsangiz <b>«📤 Kino yuklash»</b> ni bosing va kino yuklang.
✅ Agar botga bita kodga kino qoʻshmoqchi boʻlsangiz <b>«🔍 Qidirish»</b> ni bosing:",json_encode([
'inline_keyboard'=>[
[['text'=>"🔍 Qidirish",'callback_data'=>"newcin=continue"]],
[['text'=>"📤 Kino yuklash",'callback_data'=>"newcin=new"]],
]]));
}

if(mb_stripos($data, "newcin=")!==false){
$ex = explode("=",$data);
$type = $ex[1];
del();
if($type=="continue"){
send("<b>✍️ Kinoni qolgan qismini yuklash uchun, quyidagi narslarga eʼtibor bering!
<blockquote>
1. Siz bita kodga kino yuklamoqchi boʻlsangiz oldin ushbu kod bazada mavjud ekanligini tekshirin✓
2. U kod bazada mavjud boʻlsa demak siz usha kodga yana kino yuklashingiz mumkin✓
3. Agar usha kod bazada boʻlmasa unga kino yuklashingiz kerak boʻladi uni qilish uchun <b>«📤 Kino yuklash»</b> menusidan foydalanishingiz kerak boʻladi✓
4. Kino yuklashga tushunmasangiz ushbu havoladagi videoni koʻring <a href='https://t.me/DonateGamesNews/111'>video qoʻllanma</a>
</blockquote>

⬆️ Tepadagi narsalar bilan tanishgan boʻlsangiz unda davom etish uchun qaysi kodga kino yuklashimizni bilish uchun usha kodni botga yuboring:</b>",$boshqarish);
step("continue_cinema",1);
}elseif($type=="new"){
send("<b>✍️ Yuklamoqchi bolgan kino nomini yuboring</b>",$boshqarish);
step("new_cinema",1);
}}

if($step1 == "continue_cinema"){
	if($text=="🗄 Boshqarish" || $text=="/start"){ 
step("null",1);
}else{ 
$res = mysqli_query($connect,"SELECT * FROM kinolar WHERE code = '$text'");
$row = mysqli_fetch_assoc($res);
if($row){
	send("<b>✅ $text kodli topildi</b>

🔜 Ushbu kodga yuklamoqchi bolgan kinongizni nomini yuboring: ",$boshqarish);
step("$text",3);step("name",1);
}else{
	send("<b>❌ $text kodga yuklanmagan!</b>

✍️ Iltimos batafsil bilish uchun <a href='https://t.me/DonateGamesNews/111'>qoʻllanma</a> bilan tanishing!

✅ Qoʻllanma bilan tanishgan boʻlsangiz yuklangan kino kodini yuboring",$boshqarish);
}}}

if($step1 == "name"){
	if($text=="🗄 Boshqarish" || $text=="/start"){ 
step("null",1);
}else{ 
if(isset($text)){
	send("<b>✅ $text Qabul Qilindi!</b>

🎥 Kinoni yuboring: ",$boshqarish);
step("$text",2);step("file_ids",1);
}}}

if($step1 == "file_ids" && $admins){
	if($text=="🗄 Boshqarish" || $text=="/start"){ 
step("null",1);
}else{ 
        if($video){
$file_id = $message->video->file_id;
$query = mysqli_query($connect, "SELECT * FROM `kinolar` WHERE `file_id` = '$file_id'");
if(mysqli_num_rows($query) == 0) {
	$caption1 = $message->caption; 
$caption = enc("encode",$caption1);
    mysqli_query($connect, "INSERT INTO `kinolar`(`name`,`file_id`,`down`,`caption`,`code`,`date`) VALUES ('$step2','$file_id','0','$caption','$step3','$sana')");
 $top=mysqli_query($connect,"SELECT * FROM kinolar ORDER BY id DESC LIMIT 1");
$a = mysqli_fetch_assoc($top);
$s=$a['id'];
send("➕ Kino botga joylandi.

🔢 Kino kodi: <code>$step3</code>
🎬 Kino nomi: <code>$step2</code>",$boshqarish);
} else {
	send("<b>⚠️ Ushbu kino allaqachon mavjud.

🔄 Boshqa kino yuboring:</b>",$boshqarish);
}
   step("null",1);step("null",2);step("null",3);step("null",4);}else{send("<b>⚠️ Faqat video yuboring:</b>",$boshqarish);}}}
   
/*
Ushbu kod @Raizen_Garant ga tegishli.
manbani o'zgartirganlaringni ko'rib qolsam xafa qilaman!
@CreateSmm va @Education_Coders kanali uchun
*/
if($step1 == "new_cinema"){
	if($text=="🗄 Boshqarish" || $text=="/start"){ 
step("null",1);
}else{ 
if(isset($text)){
	send("<b>$text Qabul Qilindi!</b>

🎥 Kinoni yuboring: ",$boshqarish);
step("$text",2);step("file_id",1);
}}}

if($step1 == "file_id" && $admins){
	if($text=="🗄 Boshqarish" || $text=="/start"){ 
step("null",1);
}else{ 
        if($video){
$file_id = $message->video->file_id;
$query = mysqli_query($connect, "SELECT * FROM `kinolar` WHERE `file_id` = '$file_id'");
if(mysqli_num_rows($query) == 0) {
$pls = $yuklangan + 1;
mysqli_query($connect,"UPDATE sozlamalar SET  down = '$pls'");
$caption1 = $message->caption; 
$caption = enc("encode",$caption1);
mysqli_query($connect, "INSERT INTO `kinolar`(`name`,`file_id`,`down`,`caption`,`code`,`date`) VALUES ('$step2','$file_id','0','$caption','$pls','$sana')");
$top=mysqli_query($connect,"SELECT * FROM sozlamalar ORDER BY id DESC LIMIT 1");
$a = mysqli_fetch_assoc($top);
$s=$a['down'];
send("➕ Kino botga joylandi.

🔢 Kino kodi: <code>$s</code>
🎬 Kino nomi: <code>$step2</code>",$boshqarish);
} else {
	send("<b>⚠️ Ushbu kino allaqachon mavjud.

🔄 Boshqa kino yuboring:</b>",$boshqarish);
}
step("null",1);step("null",2);step("null",3);step("null",4);}else{send("<b>⚠️ Faqat video yuboring:</b>",$boshqarish);}}}

if ($data == "royhatiki" && $admins) {
    del();
    send("🔍 Roʻyhatdi koʻrish uchun kino kodini yuboring:", $boshqarish);
    step("royhat_cinema", 1);
    exit();
}

if ($step1 == "royhat_cinema" && $admins) {
	if ($text == "🗄 Boshqarish" || $text == "/start") {
        step("null", 1);
    } else {
$res = mysqli_query($connect, "SELECT * FROM kinolar WHERE code = '$text'");
$row = mysqli_fetch_assoc($res);
if(!$row){
	send("❌ $text kino mavjud emas.

🔄 Qayta urinib koʻring:",$boshqarish);
exit();
}else{
$res = mysqli_query($connect, "SELECT * FROM kinolar WHERE code = '$text' LIMIT 0,20");
while($a = mysqli_fetch_assoc($res)){
$vid = $a['file_id'];
$f = $a['name'];
$id = $a['id'];
$k .= "$f\n";
$u .= "$id\n";
}
$stat = mysqli_num_rows($res);
$g = substr_count($k,"\n");
$g = $g - 1;
for ($i=0; $i <=$g; $i++){
$ii = $i + 1;
$a = explode("\n",$k);
$a1 = explode("\n",$u);
$b .="$ii. $a[$i]\n";
$b1 .="$a1[$i]\n";
$so .= "$ii\n";
}
$r = substr_count($b,"\n");
$knopka = explode("\n", $b1);
$so = explode("\n", $so);
$f = count($knopka);
$f = $f - 1;
for($s=0;$s<$f;$s++){
$uz[] = ["text" => "$so[$s]", "callback_data" => "videoeditor_$knopka[$s]"];
}
$key=array_chunk($uz, 5);
$key[] = [
                ["text" => "⬅️", "callback_data" => "editback=0=$exe"],
                ["text" => "❌", "callback_data" => "boshqarish"],
                ["text" => "➡️", "callback_data" => "editgo=20=$exe"]
            ];
$keyboard=json_encode([
'inline_keyboard'=>$key,
]);
send("<b>🔍 Natijalar - $stat ta

$b</b>",$keyboard);
exit();step("null", 1);
}}}


if(mb_stripos($text,"/start")!==false && joinchat()==true){
$exp=explode(" ",$text);
$link=$exp[1];
$res = mysqli_query($connect,"SELECT * FROM kinolar WHERE code = '$link'");
$row = mysqli_fetch_assoc($res);
if(!$row){
	send("❌ Kino mavjud emas",$forch);
exit();
}else{
$res = mysqli_query($connect,"SELECT * FROM kinolar WHERE code = '$link' LIMIT 0,20");
while($a = mysqli_fetch_assoc($res)){
$vid = $a['file_id'];
$f = $a['name'];
$id = $a['id'];
$k .= "$f\n";
$u .= "$id\n";
}
$stat = mysqli_num_rows($res);
$g = substr_count($k,"\n");
$g = $g - 1;
for ($i=0; $i <=$g; $i++){
$ii = $i + 1;
$a = explode("\n",$k);
$a1 = explode("\n",$u);
$b .="$ii. $a[$i]\n";
$b1 .="$a1[$i]\n";
$so .= "$ii\n";
}
$r = substr_count($b,"\n");
$knopka = explode("\n", $b1);
$so = explode("\n", $so);
$f = count($knopka);
$f = $f - 1;
for($s=0;$s<$f;$s++){
$uz[] = ["text" => "$so[$s]", "callback_data" => "mp3_$knopka[$s]"];
}
$key=array_chunk($uz, 5);
$key[]=[["text"=>"⬅️","callback_data"=>"backk=0=$text"],["text"=>"❌","callback_data"=>"check"],["text"=>"➡️","callback_data"=>"nextt=20=$text"]];
$keyboard=json_encode([
'inline_keyboard'=>$key,
]);
send("<b>🔍 Natijalar - $stat ta

$b</b>",$keyboard);exit();
}}

/*
Ushbu kod @Raizen_Garant ga tegishli.
manbani o'zgartirganlaringni ko'rib qolsam xafa qilaman!
@CreateSmm va @Education_Coders kanali uchun
*/
?>