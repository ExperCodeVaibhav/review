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
         
      <!-- Control/Action panel -->
         <div class="cf-panel" id="smps4">
            <div class="profiles-top-bar">
               <div class="profiles-title">Confidence & Flags (Anomalies)</div>
               <div class="profiles-user-info">
                  <span>Super Admin</span>
                  <span>A</span>
               </div>
            </div>
            <div class="cf-desc">
               Review suspicious data, anomalies, and system flags to ensure data integrity.
            </div>
            <!-- Main Anomalies List -->
            <div class="cf-anom-list">
               <div class="cf-anom-card cf-anom-new">
                  <div class="cf-anom-icon cf-anom-red"></div>
                  <div class="cf-anom-main">
                     <div class="cf-anom-title">Sudden follower spike</div>
                     <div class="cf-anom-desc">+120k in 1h (InnovateTech Global)</div>
                     <div class="cf-anom-time">Occurred at: 2025-11-24 14:30</div>
                     <div class="cf-anom-actions">
                        <button class="cf-anom-btn">Mark as Resolved</button>
                        <button class="cf-anom-btn">Notify Manager</button>
                        <button class="cf-anom-btn red">Exclude Data Window</button>
                     </div>
                  </div>
                  <div class="cf-anom-side">
                     <span class="cf-tag-new">NEW</span>
                     <span class="cf-view-icon"></span>
                  </div>
               </div>
               <div class="cf-anom-card cf-anom-investigate">
                  <div class="cf-anom-icon cf-anom-yellow"></div>
                  <div class="cf-anom-main">
                     <div class="cf-anom-title">Sync failures</div>
                     <div class="cf-anom-desc">Instagram API key expired (N/A)</div>
                     <div class="cf-anom-time">Occurred at: 2025-11-25 08:00</div>
                     <div class="cf-anom-actions">
                        <button class="cf-anom-btn">Mark as Resolved</button>
                        <button class="cf-anom-btn">Notify Manager</button>
                        <button class="cf-anom-btn red">Exclude Data Window</button>
                     </div>
                  </div>
                  <div class="cf-anom-side">
                     <span class="cf-tag-inv">INVESTIGATE</span>
                     <span class="cf-view-icon"></span>
                  </div>
               </div>
               <div class="cf-anom-card cf-anom-resolved">
                  <div class="cf-anom-icon cf-anom-green"></div>
                  <div class="cf-anom-main">
                     <div class="cf-anom-title">Followers drop</div>
                     <div class="cf-anom-desc">-5k in 24h (LocalFoodie Reviews)</div>
                     <div class="cf-anom-time">Occurred at: 2025-11-23 18:00</div>
                     <div class="cf-anom-actions">
                        <button class="cf-anom-btn">Mark as Resolved</button>
                        <button class="cf-anom-btn">Notify Manager</button>
                        <button class="cf-anom-btn red">Exclude Data Window</button>
                     </div>
                  </div>
                  <div class="cf-anom-side">
                     <span class="cf-tag-res">RESOLVED</span>
                     <span class="cf-view-icon"></span>
                  </div>
               </div>
            </div>
         </div>
         <!-- Popup -->
         <div id="cf-popup" class="cf-popup">
            <div class="cf-popup-content">
               <div id="cf-popup-title" class="cf-popup-title"></div>
               <!-- Add your fields here -->
               <button onclick="closePopup()" class="cf-popup-close">Close</button>
            </div>
         </div>
         
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script src="static/metronic/tailwind/dist/assets/js/newjs.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
      <!-- End of Scripts -->
   </body>
</html>