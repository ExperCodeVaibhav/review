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
        <div class="re-panel" id="smps6">
            <div class="re-header-row">
               <div class="re-title">Reports & Exports</div>
            </div>
            <div class="re-desc">Report Generation and API Access</div>
            <div class="re-main-columns">
               <div class="re-col-left">
                  <div class="re-block">
                     <div class="re-block-title">Prebuilt Reports</div>
                     <div class="re-report-list">
                        <div class="re-report-row">
                           <div class="re-report-name">Profile Monthly SMPS History</div>
                           <div class="re-report-export re-link">Export CSV</div>
                        </div>
                        <div class="re-report-row">
                           <div class="re-report-name">Platform Comparison (Q3 2025)</div>
                           <div class="re-report-export re-link">Export PDF</div>
                        </div>
                        <div class="re-report-row">
                           <div class="re-report-name">Suspicious Events Summary (Last 30d)</div>
                           <div class="re-report-export re-link">Export Excel</div>
                        </div>
                     </div>
                     <div class="re-report-schedule-row">
                        <div class="re-sched-btn">
                           <span class="re-sched-icon"></span>
                           Schedule New Report
                        </div>
                     </div>
                  </div>
               </div>
               <div class="re-col-right">
                  <div class="re-block">
                     <div class="re-block-title">Custom Report Builder</div>
                     <div class="re-form-row">
                        <div class="re-form-label">Select Profiles</div>
                        <div class="re-form-input">
                           <div class="re-dropdown">All Active Profiles</div>
                        </div>
                     </div>
                     <div class="re-form-row">
                        <div class="re-form-label">Date Range</div>
                        <div class="re-form-input">
                           <div class="re-date-input">dd-mm-yyyy</div>
                           <!-- <span class="re-datecal-icon"></span> -->
                        </div>
                     </div>
                     <div class="re-form-row">
                        <div class="re-form-label">Metrics to Include</div>
                        <div class="re-form-tags">
                           <span class="re-form-tag blue">SMPS Score</span>
                           <span class="re-form-tag">Followers</span>
                           <span class="re-form-tag">Engagement Rate</span>
                           <span class="re-form-tag">Confidence %</span>
                        </div>
                     </div>
                     <div class="re-form-row">
                        <button class="re-gen-btn green">Generate & Export</button>
                     </div>
                  </div>
               </div>
            </div>
            <div class="re-api-block">
               <div class="re-api-title">External SMPS API Endpoint</div>
               <div class="re-api-desc">Provide access to SMPS data for external systems using an API token.</div>
               <div class="re-api-row">
                  <div class="re-api-url">https://api.smps.co/v1/profile/data?token=***MASKED***</div>
                  <button class="re-token-btn">Manage Tokens</button>
               </div>
            </div>
         </div>
         <!-- Popup -->
         <div id="re-popup" class="re-popup">
            <div class="re-popup-content">
               <div id="re-popup-title" class="re-popup-title"></div>
               <button onclick="closePopup()" class="re-popup-close">Close</button>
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