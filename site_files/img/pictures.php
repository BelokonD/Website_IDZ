<?php

  $db            = "store_website";

  $mysqlUser     = "BilokonD";
  $mysqlPassword = "223118denja";
  $mysqlAdress   = "localhost";

  $link = mysqli_connect($mysqlAdress, $mysqlUser, $mysqlPassword, $db);
  $res  = @mysqli_query($GLOBALS["link"], "set names 'utf8'");

  @header("Content-type: image/jpeg");

  $res = mysqli_query($link, "select * from `product_list` where `product_id` = '".(int) $_GET["id"]."' limit 1");
  $row = mysqli_fetch_assoc($res);

  print $row["pictures"];

  return;

?>
