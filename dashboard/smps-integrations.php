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
        <div class="ik-panel" id="smps7">
            <div class="ik-header-row">
               <div class="ik-title">Integrations & API Keys</div>
            </div>
            <div class="ik-desc">
               Manage platform API keys, OAuth credentials, and configure third-party data providers.
            </div>
            <!-- Platforms List -->
            <div class="ik-platforms-list">
               <div class="ik-plat-card">
                  <div class="ik-plat-icon yt"><i class="fa-brands fa-youtube"></i></div>
                  <div class="ik-plat-detail">
                     <div class="ik-plat-title">YouTube API Credentials</div>
                     <div class="ik-plat-update">Last updated: 2 min ago</div>
                  </div>
                  <div class="ik-plat-status">Keys Set</div>
                  <button class="ik-plat-edit" onclick="editIntegrationPopup('YouTube')">Edit Credentials</button>
               </div>
               <div class="ik-plat-card">
                  <div class="ik-plat-icon ig"><i class="fa-brands fa-instagram"></i></div>
                  <div class="ik-plat-detail">
                     <div class="ik-plat-title">Instagram API Credentials</div>
                     <div class="ik-plat-update">Last updated: 1h ago</div>
                  </div>
                  <div class="ik-plat-status">Keys Missing</div>
                  <button class="ik-plat-edit" onclick="editIntegrationPopup('Instagram')">Edit Credentials</button>
               </div>
               <div class="ik-plat-card">
                  <div class="ik-plat-icon tw"><i class="fa-brands fa-twitter"></i></div>
                  <div class="ik-plat-detail">
                     <div class="ik-plat-title">X (Twitter) API Credentials</div>
                     <div class="ik-plat-update">Last updated: Never</div>
                  </div>
                  <div class="ik-plat-status">Keys Missing</div>
                  <button class="ik-plat-edit" onclick="editIntegrationPopup('Twitter')">Edit Credentials</button>
               </div>
               <div class="ik-plat-card">
                  <div class="ik-plat-icon gt"><i class="fa-brands fa-google"></i></div>
                  <div class="ik-plat-detail">
                     <div class="ik-plat-title">GoogleTrends API Credentials</div>
                     <div class="ik-plat-update">Last updated: 1 day ago</div>
                  </div>
                  <div class="ik-plat-status">Keys Set</div>
                  <button class="ik-plat-edit" onclick="editIntegrationPopup('GoogleTrends')">Edit Credentials</button>
               </div>
            </div>
            <!-- Webhooks/Third-Party List -->
            <div class="ik-thirdparty-section">
               <div class="ik-thirdparty-title">Webhooks & Third-Party Providers</div>
               <div class="ik-thirdparty-list">
                  <div class="ik-thirdparty-row">
                     <div>
                        <div class="ik-thirdparty-name">Webhook Configuration</div>
                        <div class="ik-thirdparty-desc">Push data to external systems when SMPS changes by &gt; X%.</div>
                     </div>
                     <button class="ik-thirdparty-btn" onclick="editIntegrationPopup('Webhook')">Configure</button>
                  </div>
                  <div class="ik-thirdparty-row">
                     <div>
                        <div class="ik-thirdparty-name">CrowdTangle Integration</div>
                        <div class="ik-thirdparty-desc">Used for deep historical data and competitive analysis.</div>
                     </div>
                     <div class="ik-thirdparty-status green">Active</div>
                  </div>
               </div>
            </div>
         </div>
         <!-- Popup for Filter/Bulk and Integrations -->
         <div id="ik-popup" class="ik-popup">
            <div class="ik-popup-content">
               <div id="ik-popup-title" class="ik-popup-title"></div>
               <div id="ik-popup-form" class="ik-popup-form"></div>
               <button onclick="closePopup()" class="ik-popup-close">Close</button>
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