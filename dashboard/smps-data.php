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
         
      <div class="dj-panel" id="smps3">
            <div class="profiles-top-bar">
               <div class="profiles-title">Data Jobs / Syncs</div>
               <div class="profiles-user-info">
                  <span>Super Admin</span>
                  <span>A</span>
               </div>
            </div>
            <div class="dj-desc">Recent and Active Data Sync Jobs</div>
            <!-- Jobs Table -->
            <div class="dj-table-wrap">
               <div class="dj-table">
                  <div class="dj-row dj-table-head">
                     <div class="dj-cell wide">Job ID / Target</div>
                     <div class="dj-cell">Type</div>
                     <div class="dj-cell">Started At</div>
                     <div class="dj-cell">Duration</div>
                     <div class="dj-cell">Status</div>
                     <div class="dj-cell">Errors</div>
                  </div>
                  <div class="dj-row">
                     <div class="dj-cell wide"><span class="dj-jobid">J-1201</span><br><span class="dj-target">All Profiles</span></div>
                     <div class="dj-cell">Full</div>
                     <div class="dj-cell">2025-11-24 10:00</div>
                     <div class="dj-cell">5h 12m</div>
                     <div class="dj-cell"><span class="dj-badge dj-success">Succeeded</span></div>
                     <div class="dj-cell">0</div>
                  </div>
                  <div class="dj-row">
                     <div class="dj-cell wide"><span class="dj-jobid">J-1202</span><br><span class="dj-target">FashionForward</span></div>
                     <div class="dj-cell">Profile</div>
                     <div class="dj-cell">2025-11-25 09:15</div>
                     <div class="dj-cell">Running</div>
                     <div class="dj-cell"><span class="dj-badge dj-running">Running</span></div>
                     <div class="dj-cell">0</div>
                  </div>
                  <div class="dj-row">
                     <div class="dj-cell wide"><span class="dj-jobid">J-1203</span><br><span class="dj-target">Instagram</span></div>
                     <div class="dj-cell">Platform</div>
                     <div class="dj-cell">2025-11-24 23:00</div>
                     <div class="dj-cell">20m 3s</div>
                     <div class="dj-cell"><span class="dj-badge dj-failed">Failed</span></div>
                     <div class="dj-cell dj-error">12</div>
                  </div>
               </div>
               <div class="dj-createjob">
                  <button class="dj-btn-create" onclick="openPopup('create')">+ Create Job</button>
               </div>
            </div>
         </div>
         <div id="dj-popup" class="dj-popup">
            <div class="dj-popup-content">
               <div id="dj-popup-title" class="dj-popup-title"></div>
               <!-- Add your form fields here -->
               <button onclick="closePopup()" class="dj-popup-close">Close</button>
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