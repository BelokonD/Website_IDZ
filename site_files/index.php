<html>

  <head>
   <meta charset='utf-8'>
   <title>
     Електронний магазин
   </title>
<!--
   <link rel='stylesheet' type='text/css' href='main.css?version=7'>
-->
   <style>
html, body {
  height: 100%;
  margin: 0;
}

.page {
  display: grid;
  grid-template-rows: 100px minmax(0, 1fr) 60px;
  min-height: 100vh;
}

.head {
  background: #D8FCAB;
  display: flex;
}

.head div {
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
}

.logo-img {
  width: 100px;
  height: 100px;
}

.cart-img {
  width: 35px;
  height: 35px;
}

.cart-link {
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

a:link { color: black; text-decoration: none; }
a:visited { color: black; }
a:hover { color: black; text-decoration: underline; }
a:active { color: black; }

a.buy-link:link {
  color: blue;
  text-decoration: none;
}

a.buy-link:visited {
  color: blue;
}

a.buy-link:hover {
  color: purple;
  text-decoration: underline;
}

.head div:nth-child(1) {
  width: calc(30%);
}

.head div:nth-child(2) {
  flex: 1;
}

.head div:nth-child(3) {
  text-align: right;
  padding-right: 20px;
  width: calc(30%);
}

.bottom {
  display: flex;
  background: #B2D87F;
}

.bottom div {
  heignt: 100%;
  align-content: center;
  text-align: center;
}

.bottom div img {
  width: 50px;
  height: 50px;
}

.bottom div:nth-child(1) {
  width: calc(30%);
}

.bottom div:nth-child(2) {
  flex: 1;
}

.bottom div:nth-child(3) {
  width: calc(30%);
}

.logo-block {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo-block img {
    width: 50px;
    height: auto;
}

.center {
  display: grid;
  grid-template-columns: 250px minmax(0, 1fr);
  min-height: 0;
}

.left {
  background: #C1DD9F;
}

.right {
  background: #E6FECA;
  display: flex;
  flex-direction: column;
  min-height: 0;
}

.items {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 16px;
  padding: 16px;
  overflow: auto;
}

.item {
  background: #C1DD9F;
  border-radius: 8px;
  padding: 16px;
  max-width: 400px;
}

.item img {
  width: calc(50% - 5px);
  display: inline-block;
  margin-bottom: 10px;
  margin-right: 5px;
}

.item p {
  width: calc(50% - 5px);
  display: inline-block;
  margin-bottom: 10px;
  text-align: right;
}

.item p b {
  font-size: 20px;
}

.total {
  padding: 16px;
  margin: 16px;
  display: block;
  justify-content: right;
  background: #eee;
  border-radius: 8px;
  gap: 8px;
}

.total p {
  display: block;
  width: 100%;
  text-align: right;
  padding: 0px;
  margin: 0px 0px 10px 0px;
}

.total a {
  display: block;
  width: 100%;
  background: black;
  border: 1px solid #B4BCC2;
  text-align: center;
  border-radius: 8px;
  padding: 10px 0px;
  color: white;
}

.pagination {
  padding: 16px;
  display: flex;
  justify-content: center;
  gap: 8px;
}

.pagination a {
  padding: 8px 12px;
  background: #eee;
  border-radius: 6px;
  text-decoration: none;
  text-align: center;
  width: 28px;
  color: #333;
}

.pagination a.active {
  background: black;
  color: white;
}

.pagination a.active:hover {
  background: gray;
  color: white;
}

.pagination a:hover {
  background: #FFF;
  color: black;
}
   </style>

   <meta charset='utf-8'>

   <title>
     Електроний магазин
   </title>
  </head>

<?php
  $db            = "store_website";

  $mysqlUser     = "BilokonD";
  $mysqlPassword = "223118denja";
  $mysqlAdress   = "localhost";

  $link = mysqli_connect($mysqlAdress, $mysqlUser, $mysqlPassword, $db);
  $res  = @mysqli_query($GLOBALS["link"], "set names 'utf8'");

  session_start();
  date_default_timezone_set('Europe/Helsinki');
  ob_end_flush();

  if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
  }

  if (isset($_GET["buy"])) {
    print "<script>alert('Товар сплачено! Дякуємо за покупку!');</script>\n";
    $_SESSION["cart"] = [];
  }

  if (isset($_GET["cart"])) {
    if (isset($_GET["viewcart"])) {
      @--$_SESSION["cart"][(int) $_GET["cart"]];
      if ($_SESSION["cart"][(int) $_GET["cart"]] == 0) {
        unset($_SESSION["cart"][(int) $_GET["cart"]]);
      }
    }
    else {
      @++$_SESSION["cart"][(int) $_GET["cart"]];
    }
  }
?>

  <body>
    <div class="page">
      <header class="head">
       <div>
         <a href='about.php'>Про нас</a>
       </div>
       <div>
        <a href='index.php'><img src='img/logo.png' class='logo-img'></a>
       </div>
       <div>
         <?php
           if (count($_SESSION["cart"]) != 0)
           print "
           <a href='index.php?viewcart=1' class='cart-link'>
           <span>Кошик</span>
           <img src='img/cart.png' class='cart-img'>
           </a>";
         ?>
       </div>
      </header>
      <main class="center">
        <div class="left">
         <ul>

<?php
  $res = mysqli_query($link, "select * from `menu` where `subitem` = '0' order by `id`");
  while ($row = mysqli_fetch_assoc($res)) {
    print "<li><a href='?item=".$row["id"]."'>".$row["item"]."</a></li>\n";
    $rez = mysqli_query($link, "select * from `menu` where `subitem` = '".$row["id"]."' order by `subitem`");
    print "<ul>\n";
    while ($roz = mysqli_fetch_assoc($rez)) {
      print "<li><a href='?item=".$roz["subitem"]."&subitem=".$roz["id"]."'>".$roz["item"]."</a></li>\n";
    }
    print "</ul>\n";
  }
?>

         </ul>
        </div>
        <div class="right">
         <div class="items">

<?php
  $query = "";
  $cart = "?";
  if (isset($_GET["item"])) {
    $query = "where `item` = '".(int) $_GET["item"]."'";
    $cart .= "item=".(int) $_GET["item"];
    if (isset($_GET["subitem"])) {
      $query .= " and `subitem` = '".(int) $_GET["subitem"]."'";
      $cart .= "&subitem=".(int) $_GET["subitem"];
    }
  }

  $list = "";
  if (isset($_GET["viewcart"])) {
    if (count($_SESSION["cart"]) > 0) {
      $mas = array();
      foreach ($_SESSION["cart"] as $key => $value) {
        $mas = array_merge($mas, array($key));
      }
      $list = "`product_id` in (".implode(",", $mas).")";
      if ($query == "") {
        $query = "where ".$list;
      } else {
        $query = $query.", ".$list;
      }
    } else {
      unset($_GET["viewcart"]);
    }
  }

  $lenpage = 15;
  $n = mysqli_fetch_assoc(mysqli_query($link, "select count(*) as `count` from `product_list` ".$query))["count"];
  $maxpage = ($n - 1) / $lenpage + 1;


  $page = 1;
  if (isset($_GET["page"])) {
   $page = (int) $_GET["page"];
  }

  if ($page < 1) {
   $page = 1;
  }

  $res = mysqli_query($link, "select * from `product_list` ".$query." limit ".(($page - 1) * $lenpage).", ".$lenpage);

  $start = ($page - 1) * $lenpage;
  $finish = $start + $lenpage;

  while ($row = mysqli_fetch_assoc($res)) {
    print "    <div class='item'>\n";
    if (strlen($row["pictures"]) > 0) {
      print "<img src='img/pictures.php?id=".$row["product_id"]."'></img>\n";
    } else {
      print "<img src='img/nopictures.png' width='50%'></img>\n";
    }
    print "  <p>\n";
    print "     <b>".$row["price"]." &#x20B4;</b><br>\n";
    print "     ".$row["size"]."<br>\n";
    print "     ".$row["body_type"]."<br>\n";
    if (isset($_GET["viewcart"])) {
      print "    <a href='".$cart."&cart=".$row["product_id"]."&viewcart=1' class='buy-link'>Видалити</a> (".@$_SESSION["cart"][$row["product_id"]].")<br>\n";

    } else {
      if ($row["count_product"] == 0) {
        print "    Немає в наявності<br>\n";
      } else {
        if ($row["count_product"] - @$_SESSION["cart"][$row["product_id"]] > 0) {
          print "    В наявності<br>\n";
          print "    <a href='".$cart."&cart=".$row["product_id"]."' class='buy-link'>У кошик</a><br>\n";
        } else {
          print "    Закінчився<br>\n";
        }
      }
    }
    print "  </p>\n";
    print "     ".$row["product_name"]."\n";
    print "    </div>\n";
  }
?>

         </div>
<?php
  if (isset($_GET["viewcart"])) {
    print " <div class='total'>\n";
    $total = 0;
    $res = @mysqli_query($link, "select `price`, `product_id` from `product_list` where ".$list);
    while ($row = mysqli_fetch_assoc($res)) {
      $total += $row["price"] * $_SESSION["cart"][$row["product_id"]];
    }
    print "  <p>Загальна сума для сплати: ".$total." &#x20B4;</p>\n";
    print "  <a href='?buy=1'>Купити</a>\n";
    print " </div>\n";
  }
?>
         <div class="pagination">

<?php
    $delta = 5;
    for ($i = max(1, $page - $delta); $i <= min($maxpage, max(1, $page - $delta) + 9); ++$i) {
      print "<a ".($i == $page ? "class='active'" : "")." href='?page=".$i."'>".$i."</a>\n";
    }
?>

         </div>
        </div>
      </main>

      <footer class="bottom">
        <div class="logo-block">
          <img src="img/logo.png" alt="Логотип">
          <span>©2024-2026 Bright Company. Усі права захищені</span>
        </div>

        <div>
          <a href="form.php">Напишіть нам</a>
        </div>

        <div >
          <a href="https://www.instagram.com/bright.company_official?igsh=YmwyNmJ2Z2JkOHM=">
            <img src="img/instagram_logo.png" alt="Instagram">
          </a>
          <a href="https://www.tiktok.com/@bright14305?_r=1&_t=ZS-95aSPM1YezY">
            <img src="img/tiktok_logo.png" alt="TikTok">
          </a>
        </div>
      </footer>
    </div>
  </body>
</html>
