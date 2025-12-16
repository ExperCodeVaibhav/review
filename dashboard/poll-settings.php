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
         <body class="settings-body">
            <div class="settings-wrapper">
               <h2 class="settings-title">Settings</h2>
               <div class="settings-card">
                  <div class="settings-section-title">Global Configuration</div>
                  <div class="settings-section-desc">
                     Control default behaviors for all polls.
                  </div>
                  <div class="settings-list-item">
                     <div>
                        <div class="settings-label">Strict IP Restriction</div>
                        <div class="settings-sub">
                           Limit 1 vote per IP address globally.
                        </div>
                     </div>
                     <button class="settings-switch" id="ip-switch"></button>
                  </div>
                  <div class="settings-list-item">
                     <div>
                        <div class="settings-label">Auto-Moderation AI</div>
                        <div class="settings-sub">
                           Automatically flag polls with offensive keywords.
                        </div>
                     </div>
                     <button class="settings-switch" id="mod-switch"></button>
                  </div>
                  <div class="settings-save-wrap">
                     <button class="settings-save-btn">Save Changes</button>
                  </div>
               </div>
            </div>
            <!-- Popup Notification -->
            <div class="settings-popup" id="settings-popup">
               <span id="settings-popup-text">Settings updated successfully!</span>
            </div>
   </body>
   </main>
   <!-- End of Content -->
   <?php include('footer.php'); ?>
   <!-- Scripts -->
   <script>
      document.addEventListener('DOMContentLoaded', function() {
      // Toggle switches
      document.querySelectorAll('.settings-switch').forEach(function(btn) {
      btn.addEventListener('click', function() {
          btn.classList.toggle('active');
          showPopup(btn.id === "ip-switch"
              ? "IP Restriction Setting Updated!"
              : "Auto-Moderation Setting Updated!"
          );
      });
      });
      
      function showPopup(msg) {
      const popup = document.getElementById('settings-popup');
      document.getElementById('settings-popup-text').textContent = msg;
      popup.classList.add('show');
      // Remove after animation completes
      setTimeout(() => {
          popup.classList.remove('show');
      }, 2100);
      }
      });
      
      
   </script>
   <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
   <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
   <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
   <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
   <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
   <!-- End of Scripts -->
   </body>
</html>