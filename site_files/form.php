<html>
   <head>
      <meta charset='utf-8'>
      <title>
         Про нас
      </title>
      
      <style>

         body {
         width: 100%;
         height: 100%;
         padding: 0px;
         margin: 0px;
         background-image: url("img/about_bg.png");
         background-position: center;
         background-repeat: no-repeat;
         background-size: cover;
         background-attachment: fixed;
         color: #000000;
         }

         div {
         padding: 0px;
         margin: 0px;
         font-size: 20px;
         }

         div.body {
         display: flex;
         justify-content: center;
         align-items: center;
         min-height: calc(100vh - 270px);
         }

         div.body div.center {
         width: 60%;
         min-width: 300px;
         max-width: 700px;
         background-color: rgba(0, 0, 0, 0.5);
         border: 7px solid #D8FCAB;
         box-sizing: border-box;
         padding: 20px;
         color: white;
         }

         input, textarea {
         width: 100%;
         max-width: 100%;
         box-sizing: border-box;
         margin-top: 5px;
         }

         .bottom {
         display: flex;
         background: #B2D87F;
         min-width: 0;
         }

         .bottom div {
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

      </style>
      
   </head>

   <body>
      <div>
         <div>
            
         </div>

         <div style="display: flex; justify-content: center; align-items: center; height: 200px;">
            <a href='index.php'><img src="img/logo.png" alt="" style="width: 140px; height: 140px;"></a>
         </div>

         <div class="bottom-left">
            
         </div>
      </div>


      <div class="body">

         <div class="center" style="display: flex; flex-direction: column; justify-content: center; align-items: center; color: white; padding-left: 20px; padding-right: 20px; box-sizing: border-box;">
            <p style="font-size: 30px; margin: 0;">Напишіть нам</p>

            <form action="save_message.php" method="POST" style="text-align: center; width: 80%;">
               <br>

               <label for="t1">Ім'я</label><br>
               <input name="t1" type="text" maxlength="40" style="width: 35%"><br><br>

               <label for="mail">Пошта</label><br>
               <input type="email" id="mail" name="mail" required maxlength="40" style="width: 35%"><br><br>

               <label for="title">Тема</label><br>
               <input name="title" type="text" maxlength="40" style="width: 55%"><br><br>

               <label for="textar1">Коментар</label><br>
               <textarea name="textar1" maxlength="1000" style="width: 100%; height: 200px; box-sizing: border-box; resize: none;"></textarea> <br> <br>

               <button type="submit" style="width: 35%"> Надіслати </button>
            </form>

         </div>

      </div>

      <div style="display: flex; justify-content: center; align-items: center; height: 30px;">
      </div>

      <footer class="bottom">
         <div>
            <img src='img/logo.png'></img>
         </div>
      
         <div style="font-size: 16px">
            Copyright 2026
         </div>
       
         <div>
            <a href='https://www.instagram.com/bright.company_official?igsh=YmwyNmJ2Z2JkOHM='><img src='img/instagram_logo.png'></img></a>
            <a href='https://www.tiktok.com/@bright14305?_r=1&_t=ZS-95aSPM1YezY'><img src='img/tiktok_logo.png'></img></a>
         </div>
      </footer>

   </body>

</html>