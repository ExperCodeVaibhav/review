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
         <div class="ia-wrap">
            <div class="ia-header">Integrations &amp; API</div>
            <div class="ia-tabs-row">
               <div class="ia-tab ia-tab-active" onclick="showIATab(0)">External Services</div>
               <div class="ia-tab" onclick="showIATab(1)">Internal API Keys</div>
               <div class="ia-tab" onclick="showIATab(2)">Webhook Management</div>
            </div>
            <div class="ia-tab-contents">
               <!-- External Services -->
               <div id="ia-tab0" class="ia-tab-panel ia-tab-active-panel">
                  <div class="ia-service-list">
                     <div class="ia-service-card ia-serv-ok">
                        <div class="ia-service-ic"><i class="fa-solid fa-money-bill"></i></div>
                        <div class="ia-service-title">Payment Gateway A</div>
                        <span class="ia-status blue">Connected</span>
                        <button class="ia-btn-link" onclick="openIAPopup('configure','Payment Gateway A')">Configure</button>
                     </div>
                     <div class="ia-service-card ia-serv-err">
                        <div class="ia-service-ic"><i class="fa-solid fa-globe"></i></div>
                        <div class="ia-service-title">Social Data Provider B</div>
                        <span class="ia-status red">Error</span>
                        <button class="ia-btn-link" onclick="openIAPopup('configure','Social Data Provider B')">Configure</button>
                     </div>
                     <div class="ia-service-card ia-serv-active">
                        <div class="ia-service-ic"><i class="fa-solid fa-comment-sms"></i></div>
                        <div class="ia-service-title">SMS Service C</div>
                        <span class="ia-status green">Active</span>
                     </div>
                  </div>
                  <div class="ia-keypanel">
                     <div class="ia-key-title">System API Keys</div>
                     <div class="ia-key-card">
                        Key-1004 (Read-Only)
                        <button class="ia-btn-revoke" onclick="openIAPopup('revoke','Key-1004')">Revoke</button>
                     </div>
                  </div>
               </div>
               <!-- Internal API Keys -->
               <div id="ia-tab1" class="ia-tab-panel">
                  <div class="ia-empty-row">Internal API keys and permissions table here.</div>
               </div>
               <!-- Webhook Management -->
               <div id="ia-tab2" class="ia-tab-panel">
                  <div class="ia-empty-row">Configuration and logs for real-time data webhooks.</div>
               </div>
            </div>
         </div>
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script>
         let iaTab = 0;
         function showIATab(tab){
           iaTab = tab;
           for(let i=0;i<3;i++){
             document.getElementById('ia-tab'+i).classList.remove('ia-tab-active-panel');
             document.querySelectorAll('.ia-tab')[i].classList.remove('ia-tab-active');
           }
           document.getElementById('ia-tab'+tab).classList.add('ia-tab-active-panel');
           document.querySelectorAll('.ia-tab')[tab].classList.add('ia-tab-active');
         }
         function openIAPopup(act,srv){
           document.getElementById('ia-popup').classList.add('active');
           let titles = ["Filter Services", "Filter Internal Keys", "Filter Webhooks"];
           if(act==='configure'){document.getElementById('ia-popup-title').textContent=srv+" Configuration";}
           else if(act==='revoke'){document.getElementById('ia-popup-title').textContent="Revoke API Key";}
           else if(iaTab===0){document.getElementById('ia-popup-title').textContent=titles[0];}
           else if(iaTab===1){document.getElementById('ia-popup-title').textContent=titles[1];}
           else if(iaTab===2){document.getElementById('ia-popup-title').textContent=titles[2];}
           
         }
         function closeIAPopup(){document.getElementById('ia-popup').classList.remove('active');}
         
                
      </script>
      <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
      <!-- End of Scripts -->
   </body>
</html>