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
      <!-- End of Sidebar -->
      <?php include('header.php'); ?>
      <!-- Content -->
      <main class="grow pt-5" id="content" role="content">
         <div class="al-panel">
            <div class="al-row al-topbar">
               <div class="al-title">Audit Logs</div>
               <div class="al-topuser"><span class="al-usericon">SA</span> Super Admin</div>
            </div>
            <div class="al-main al-shadow">
               <div class="al-heading">System Activity and Compliance Logs</div>
               <div class="al-desc">
                  Detailed chronological record of all critical administrative actions and system events.
               </div>
               <div class="al-action-row">
                  <input class="al-search-inp" type="text" placeholder="Filter by User or Action...">
                  <button class="al-btn" onclick="openALPopup('filter')">Filter</button>
                  <button class="al-btn purple" onclick="openALPopup('bulk')">Bulk Action</button>
                  <button class="al-btn purple" style="margin-left:auto;" onclick="openALPopup('export')">Export Logs (CSV)</button>
               </div>
               <div class="al-table">
                  <div class="al-thead al-row">
                     <div class="al-cell">Timestamp</div>
                     <div class="al-cell">User</div>
                     <div class="al-cell">Action</div>
                     <div class="al-cell">Target</div>
                     <div class="al-cell">Status</div>
                  </div>
                  <div class="al-trow al-row">
                     <div class="al-cell">2025-11-23 15:30:22</div>
                     <div class="al-cell"><a class="al-link" href="#">AD-100</a></div>
                     <div class="al-cell"><b>Profile Updated</b></div>
                     <div class="al-cell">PF-1001 (R. Verma)</div>
                     <div class="al-cell"><span class="al-status green">Success</span></div>
                  </div>
                  <div class="al-trow al-row">
                     <div class="al-cell">2025-11-23 15:25:01</div>
                     <div class="al-cell"><a class="al-link" href="#">ED-205</a></div>
                     <div class="al-cell"><b>User Creation Attempt</b></div>
                     <div class="al-cell">new_agent@team.com</div>
                     <div class="al-cell"><span class="al-status red">Failure</span></div>
                  </div>
                  <div class="al-trow al-row">
                     <div class="al-cell">2025-11-23 15:00:10</div>
                     <div class="al-cell">System</div>
                     <div class="al-cell"><b>Data Merge Process</b></div>
                     <div class="al-cell">Batch 2025-11-23</div>
                     <div class="al-cell"><span class="al-status green">Success</span></div>
                  </div>
                  <div class="al-trow al-row">
                     <div class="al-cell">2025-11-23 14:45:50</div>
                     <div class="al-cell"><a class="al-link" href="#">AD-100</a></div>
                     <div class="al-cell"><b>Role Change</b></div>
                     <div class="al-cell">ED-205 to Admin</div>
                     <div class="al-cell"><span class="al-status red">Failure</span></div>
                  </div>
               </div>
            </div>
         </div>
         <div id="al-popup" class="al-popup">
            <div class="al-popup-content">
               <div id="al-popup-title" class="al-popup-title"></div>
               <div id="al-popup-form" class="al-popup-form"></div>
               <button onclick="closeALPopup()" class="al-popup-close">Close</button>
            </div>
         </div>
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script src="static/metronic/tailwind/dist/assets/js/superjs.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
      <!-- End of Scripts -->
   </body>
</html>