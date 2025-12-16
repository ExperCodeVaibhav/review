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
        <div class="al-panel" id="smps8">
            <div class="al-header-row">
               <div class="al-title">Audit Log</div>
            </div>
            <div class="al-desc">
               Review all sensitive actions, configuration changes, and job history by admins and the system.
            </div>
            <div class="al-search-row">
               <div class="al-search-box">
                  <input class="al-search-inp" type="text" placeholder="Search admin, action, or profile...">
               </div>
            </div>
            <div class="al-log-list">
               <div class="al-log-card">
                  <div class="al-log-dot"></div>
                  <div class="al-log-main">
                     <div class="al-log-header">Modified global platform weights (Mapping &amp; Weighting)</div>
                     <div class="al-log-meta">Super Admin (A) at 2025-11-25 09:05</div>
                     <div class="al-log-info">YouTube weight: 0.25 -&gt; 0.30. Reason: Prioritizing video engagement metrics.</div>
                  </div>
               </div>
               <div class="al-log-card">
                  <div class="al-log-dot"></div>
                  <div class="al-log-main">
                     <div class="al-log-header">Force Refreshed Profile: LocalFoodie Reviews</div>
                     <div class="al-log-meta">SMPS Analyst (B) at 2025-11-25 08:01</div>
                     <div class="al-log-info">Profile owner disputed data freshness.</div>
                  </div>
               </div>
               <div class="al-log-card">
                  <div class="al-log-dot"></div>
                  <div class="al-log-main">
                     <div class="al-log-header">Raised Flag: Sudden follower spike (ID 201)</div>
                     <div class="al-log-meta">Support Agent (C) at 2025-11-24 16:30</div>
                     <div class="al-log-info">Alert triggered by 120k follower jump on InnovateTech Global.</div>
                  </div>
               </div>
               <div class="al-log-card">
                  <div class="al-log-dot"></div>
                  <div class="al-log-main">
                     <div class="al-log-header">Job Run Succeeded: Full Recalculation (ID J-1201)</div>
                     <div class="al-log-meta">System at 2025-11-24 10:00</div>
                     <div class="al-log-info">Completed 54,000 profile updates.</div>
                  </div>
               </div>
            </div>
         </div>
         <!-- POPUP -->
         <div id="al-popup" class="al-popup">
            <div class="al-popup-content">
               <div id="al-popup-title" class="al-popup-title"></div>
               <div id="al-popup-form" class="al-popup-form"></div>
               <button onclick="closeALPopup()" class="al-popup-close">Close</button>
            </div>
         </div>
         <!-- Filter Tab Logic -->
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