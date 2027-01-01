<?php
define("DB_SERVER", getenv("DB_SERVER") ?: ""); 
define("DB_USERNAME", getenv("DB_USERNAME") ?: ""); 
define("DB_PASSWORD", getenv("DB_PASSWORD") ?: ""); 
define("DB_NAME", getenv("DB_NAME") ?: ""); 

$connect = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
mysqli_set_charset($connect, "utf8mb4");
if($connect){
    //echo "Ulandi.";
}else{
 echo "Ulanmadi.";
}

mysqli_query($connect," CREATE TABLE IF NOT EXISTS milliy(
id int(12) auto_increment primary key,
chat_id varchar(12),
step varchar(100),
biznesid varchar(100),
balans int(12),
referallink varchar(100),
referalsoni int(12),
reply int(1),
yozmoqda int(1),
chatgpt int(1),
online24 int(1),
uchirilgan int(1),
tahrirlangan int(1),
ispremium int(1),
date varchar(20),
oldate varchar(20),
oxdate varchar(20),
blok int(1),
tarif int(1),
xabarsoni int(3),
gptlimit int(3),
gptlimitkun int(2),
vipgpt int(1),
addsavol varchar(2048) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
tariftugashkuni int(1),
akkbuyruqlari int(1)
)");

mysqli_query($connect," CREATE TABLE IF NOT EXISTS panel(
id int(20) auto_increment primary key,
botadmin varchar(100),
botholati varchar(100),
referalmiqdori varchar(100)
)");
