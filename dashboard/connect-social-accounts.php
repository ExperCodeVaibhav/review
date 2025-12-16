<!DOCTYPE html>
<html class="h-full" data-kt-theme="true" data-kt-theme-mode="light" dir="ltr" lang="en">
   <meta http-equiv="content-type" content="text/html;charset=utf-8" />
   <head>
      <title>
         Metronic - Tailwind CSS Light Sidebar
      </title>
      <meta charset="utf-8"/>
      <meta content="follow, index" name="robots"/>
      <link href="index.php" rel="canonical"/>
      <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport"/>
      <meta content="Tailwind CSS based HTML and JavaScript toolkit for building modern and scalable web applications" name="description"/>
      <meta content="@keenthemes" name="twitter:site"/>
      <meta content="@keenthemes" name="twitter:creator"/>
      <meta content="summary_large_image" name="twitter:card"/>
      <meta content="Metronic - Tailwind CSS Light Sidebar" name="twitter:title"/>
      <meta content="Tailwind CSS based HTML and JavaScript toolkit for building modern and scalable web applications" name="twitter:description"/>
      <meta content="/static/metronic/tailwind/dist/assets/media/app/og-image.png" name="twitter:image"/>
      <meta content="https://keenthemes.com/metronic/tailwind/demo1/" property="og:url"/>
      <meta content="en_US" property="og:locale"/>
      <meta content="website" property="og:type"/>
      <meta content="@keenthemes" property="og:site_name"/>
      <meta content="Metronic - Tailwind CSS Light Sidebar" property="og:title"/>
      <meta content="Tailwind CSS based HTML and JavaScript toolkit for building modern and scalable web applications" property="og:description"/>
      <meta content="/static/metronic/tailwind/dist/assets/media/app/og-image.png" property="og:image"/>
      <link href="static/metronic/tailwind/dist/assets/media/app/apple-touch-icon.png" rel="apple-touch-icon" sizes="180x180"/>
      <link href="static/metronic/tailwind/dist/assets/media/app/favicon-32x32.png" rel="icon" sizes="32x32" type="image/png"/>
      <link href="static/metronic/tailwind/dist/assets/media/app/favicon-16x16.png" rel="icon" sizes="16x16" type="image/png"/>
      <link href="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/app/favicon.ico" rel="shortcut icon"/>
      <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
      <link href="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.css" rel="stylesheet"/>
      <link href="static/metronic/tailwind/dist/assets/vendors/keenicons/styles.bundle.css" rel="stylesheet"/>
      <link href="static/metronic/tailwind/dist/assets/css/styles.css" rel="stylesheet"/>
      <!-- Google tag (gtag.js) -->
      <script async="" src="https://www.googletagmanager.com/gtag/js?id=G-52YZ3XGZJ6"></script>
      <script>
         window.dataLayer = window.dataLayer || [];
         function gtag(){dataLayer.push(arguments);}
         gtag('js', new Date());
         
         gtag('config', 'G-52YZ3XGZJ6');
      </script>
   </head>
   <body class="antialiased flex h-full text-base text-foreground bg-background demo1 kt-sidebar-fixed kt-header-fixed">
      <!-- Theme Mode -->
      <script>
         const defaultThemeMode = 'light'; // light|dark|system
         let themeMode;
         
         if (document.documentElement) {
         	if (localStorage.getItem('kt-theme')) {
         		themeMode = localStorage.getItem('kt-theme');
         	} else if (
         		document.documentElement.hasAttribute('data-kt-theme-mode')
         	) {
         		themeMode =
         			document.documentElement.getAttribute('data-kt-theme-mode');
         	} else {
         		themeMode = defaultThemeMode;
         	}
         
         	if (themeMode === 'system') {
         		themeMode = window.matchMedia('(prefers-color-scheme: dark)').matches
         			? 'dark'
         			: 'light';
         	}
         
         	document.documentElement.classList.add(themeMode);
         }
      </script>
      <!-- End of Theme Mode -->
      <!-- Page -->
      <!-- Main -->
      <div class="flex grow">
      <?php include('sidebar.php'); ?>
      <?php include('header.php'); ?>
      <!-- Content -->
      <main class="grow pt-5" id="content" role="content">
         <div class="kt-container-fixed">
            <div class="flex flex-wrap items-center lg:items-end justify-between gap-5 pb-7.5">
               <div class="flex flex-col justify-center gap-2">
                  <h1 class="text-xl font-medium leading-none text-mono ogss">
                     Manage Social Accounts
                  </h1>
                  <div class="flex items-center gap-2 text-sm font-normal text-secondary-foreground ogss">
                     Central Hub for Personal Customization
                  </div>
                  <a class="kt-btn kt-btn-primary newbuttsdajshdjasdasd" href="profile.php">
                  <i class="fa-solid fa-angle-left"></i>
                  </a>
               </div>
            </div>
         </div>
         <!-- Social Accounts List -->
         <div class="social-list-unik">
            <div class="social-item-unik" onclick="openConnectForm('instagram')">
               <div class="social-left-unik">
                  <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" class="social-icon-unik">
                  <div>
                     <p class="social-name-unik">Instagram</p>
                     <p class="social-status-unik connected-unik">Connected</p>
                  </div>
               </div>
               <span class="arrow-unik">›</span>
            </div>
            <div class="social-item-unik" onclick="openConnectForm('youtube')">
               <div class="social-left-unik">
                  <img src="https://cdn-icons-png.flaticon.com/512/1384/1384060.png" class="social-icon-unik">
                  <div>
                     <p class="social-name-unik">YouTube</p>
                     <p class="social-status-unik notconnected-unik">Not Connected</p>
                  </div>
               </div>
               <span class="arrow-unik">›</span>
            </div>
            <div class="social-item-unik" onclick="openConnectForm('facebook')">
               <div class="social-left-unik">
                  <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" class="social-icon-unik">
                  <div>
                     <p class="social-name-unik">Facebook</p>
                     <p class="social-status-unik connected-unik">Connected</p>
                  </div>
               </div>
               <span class="arrow-unik">›</span>
            </div>
            <div class="social-item-unik" onclick="openConnectForm('twitter')">
               <div class="social-left-unik">
                  <img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" class="social-icon-unik">
                  <div>
                     <p class="social-name-unik">Twitter (X)</p>
                     <p class="social-status-unik connected-unik">Connected</p>
                  </div>
               </div>
               <span class="arrow-unik">›</span>
            </div>
            <div class="social-item-unik" onclick="openConnectForm('linkedin')">
               <div class="social-left-unik">
                  <img src="https://cdn-icons-png.flaticon.com/512/3536/3536505.png" class="social-icon-unik">
                  <div>
                     <p class="social-name-unik">LinkedIn</p>
                     <p class="social-status-unik notconnected-unik">Not Connected</p>
                  </div>
               </div>
               <span class="arrow-unik">›</span>
            </div>
         </div>
         <!-- Popup Form Wrapper (initially hidden) -->
         <div class="connect-popup-unik">
            <form id="connectFormUnik" class="connect-form-unik">
               <span class="close-unik" onclick="closeConnectFormUnik()">&times;</span>
               <h2 id="formTitleUnik"></h2>
               <input type="text" placeholder="Enter username or email" class="input-unik" />
               <input type="password" placeholder="Enter password" class="input-unik" />
               <button type="submit" class="btn-connect-unik">Connect</button>
            </form>
         </div>
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script>
         function openConnectForm(platform) {
         var popup = document.querySelector('.connect-popup-unik');
         var form = document.getElementById('connectFormUnik');
         popup.classList.add('active');
         form.className = 'connect-form-unik ' + platform;
         var title = '';
         switch(platform){
         case 'instagram': title = 'Connect Instagram Account'; break;
         case 'youtube': title = 'Connect YouTube Account'; break;
         case 'facebook': title = 'Connect Facebook Account'; break;
         case 'twitter': title = 'Connect Twitter (X) Account'; break;
         case 'linkedin': title = 'Connect LinkedIn Account'; break;
         default: title = 'Connect Account';
         }
         document.getElementById('formTitleUnik').innerText = title;
         }
         function closeConnectFormUnik() {
         var popup = document.querySelector('.connect-popup-unik');
         popup.classList.remove('active');
         }
         document.getElementById('connectFormUnik').onsubmit = function(e) {
         e.preventDefault();
         // Custom submit logic
         closeConnectFormUnik();
         };
         
      </script>
      <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
      <!-- End of Scripts -->
   </body>
</html>