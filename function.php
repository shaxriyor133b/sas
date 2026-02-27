<?php
$servername = "localhost";
$username = "name"; //mysql baza nomi
$password = "password"; //mysql baza paroli
$connect = new mysqli($servername, $username, $password, $username);
mysqli_set_charset($connect,"utf8mb4");
/*
Ushbu kod @Raizen_Garant ga tegishli.
manbani o'zgartirganlaringni ko'rib qolsam xafa qilaman!
@CreateSmm va @Education_Coders kanali uchun
*/
mysqli_query($connect,"CREATE TABLE `kanallar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` text NOT NULL,
  `link` text NOT NULL,
  `channelID` text NOT NULL,
  `status` text NOT NULL,
  PRIMARY KEY (`id`)
)");

mysqli_query($connect,"CREATE TABLE `request` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` text NOT NULL,
  `channel` text NOT NULL,
  PRIMARY KEY (`id`)
)");

mysqli_query($connect,"CREATE TABLE `sozlamalar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `holat` text NOT NULL,
  `kino` text NOT NULL,
  `down` text NOT NULL,
  PRIMARY KEY (`id`)
)");

mysqli_query($connect,"CREATE TABLE `users` (
  `users_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` text NOT NULL,
  `holat` text NOT NULL,
  `vaqt` text NOT NULL,
  PRIMARY KEY (`users_id`)
)");

mysqli_query($connect,"CREATE TABLE `kinolar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `file_id` text NOT NULL,
  `caption` text NOT NULL,
  `down` text NOT NULL,
  `code` text NOT NULL,
  `date` text NOT NULL,
  PRIMARY KEY (`id`)
)");

mysqli_query($connect,"CREATE TABLE `send` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
`message` text NOT NULL,
 `start` text NOT NULL,
 `limit` text NOT NULL,
 `succes` text NOT NULL,
 `left` text NOT NULL,
 `time1` text NOT NULL,
 `time2` text NOT NULL,
 `time3` text NOT NULL,
 `time4` text NOT NULL,
 `time5` text NOT NULL,
 `mesid` text NOT NULL,
 `mesid2` text NOT NULL,
 `holat` text NOT NULL,
 `type` text NOT NULL,
 `admin` text NOT NULL,
  PRIMARY KEY (`id`)
)");

mysqli_query($connect,"CREATE TABLE `steps` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` text NOT NULL,
  `step1` text NOT NULL,
  `step2` text NOT NULL,
  `step3` text NOT NULL,
  `step4` text NOT NULL,
  `step5` text NOT NULL,
  PRIMARY KEY (`id`)
)");

mysqli_query($connect,"CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` text NOT NULL,
  `status` text NOT NULL,
  PRIMARY KEY (`id`)
)");

?>