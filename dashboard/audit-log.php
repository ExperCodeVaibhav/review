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
         <div class="agl-wrap">
            <div class="agl-header">Audit Logs (Global)</div>
            <div class="agl-row-top">
               <div class="agl-title-main">Global System Audit Trail</div>
               <button class="agl-btn-export" onclick="openAGLPopup('export')">Export All Logs</button>
            </div>
            <div class="agl-tablebox">
               <div class="agl-table">
                  <div class="agl-thead agl-row">
                     <div class="agl-cell">Log ID</div>
                     <div class="agl-cell">Admin User</div>
                     <div class="agl-cell">Action Performed</div>
                     <div class="agl-cell">Timestamp</div>
                     <div class="agl-cell">Details</div>
                  </div>
                  <div class="agl-trow agl-row">
                     <div class="agl-cell">1</div>
                     <div class="agl-cell">Super Admin</div>
                     <div class="agl-cell">Modified PSI setting (Recency)</div>
                     <div class="agl-cell">2023-11-25 10:30:00</div>
                     <div class="agl-cell"><button class="agl-btn-link" onclick="openAGLPopup('payload')">View Payload</button></div>
                  </div>
                  <div class="agl-trow agl-row">
                     <div class="agl-cell">2</div>
                     <div class="agl-cell">Moderator Alpha</div>
                     <div class="agl-cell">Rejected Claim CL-1005</div>
                     <div class="agl-cell">2023-11-25 09:15:00</div>
                     <div class="agl-cell"><button class="agl-btn-link" onclick="openAGLPopup('payload')">View Payload</button></div>
                  </div>
                  <div class="agl-trow agl-row">
                     <div class="agl-cell">3</div>
                     <div class="agl-cell">Super Admin</div>
                     <div class="agl-cell">Updated CMS page: Privacy Policy</div>
                     <div class="agl-cell">2023-11-24 18:00:00</div>
                     <div class="agl-cell"><button class="agl-btn-link" onclick="openAGLPopup('payload')">View Payload</button></div>
                  </div>
               </div>
               <div class="agl-note-card">
                  <span class="agl-note-title">Note:</span>
                  <span class="agl-note-text">This log is immutable. Modifications are restricted to Super Admin roles only.</span>
               </div>
            </div>
         </div>
         <div id="agl-popup" class="agl-popup">
            <div class="agl-popup-content">
               <div id="agl-popup-title" class="agl-popup-title"></div>
               <div id="agl-popup-form" class="agl-popup-form"></div>
               <button onclick="closeAGLPopup()" class="agl-popup-close">Close</button>
            </div>
         </div>
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script>
         function openAGLPopup(act){
         document.getElementById('agl-popup').classList.add('active');
         if(act==='export'){document.getElementById('agl-popup-title').textContent="Export Audit Logs";}
         else if(act==='payload'){document.getElementById('agl-popup-title').textContent="View Log Payload";}
         else{document.getElementById('agl-popup-title').textContent="Filter Logs";}
         document.getElementById('agl-popup-form').innerHTML=
         act==='export'?`
         <div><div style="font-size:16px;">Export logs in CSV format?</div></div>
         <button class="agl-btn-export" style="margin-top:10px;">Export Now</button>
         `:act==='payload'?`
         <div><div style="font-size:16px;">Payload details for this log (mockup).</div></div>
         <button class="agl-btn-filter" style="margin-top:10px;">Close</button>
         `:`
         <div><input class="agl-btn-link" type="text" placeholder="Search/filter logs"></div>
         <button class="agl-btn-filter" style="margin-top:10px;">Apply Filter</button>
         `;
         }
         function closeAGLPopup(){document.getElementById('agl-popup').classList.remove('active');}
         
         
      </script>
      <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
      <!-- End of Scripts -->
   </body>
</html>