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
         
      <div class="mw-panel" id="smps5">
            <div class="mw-header-row">
               <div class="profiles-title">Mapping & Weighting</div>
               <div class="profiles-user-info">
                  <span>Super Admin</span>
                  <span>A</span>
               </div>
            </div>
            <div class="mw-desc">
               Define global platform weights, normalization rules, and test the composite SMPS calculation formula.
               <span class="mw-note">Note: Edits require 2FA + Audit Log entry.</span>
            </div>
            <div class="mw-columns">
               <div class="mw-col mw-col-left">
                  <div class="mw-block-t">
                     <div class="mw-block-title">Global Platform Weights (Default)</div>
                     <div class="mw-weight-list">
                        <div class="mw-weight-row">
                           <div class="mw-list-icon yt"><i class="fa-brands fa-youtube"></i></div>
                           <div class="mw-list-label">YouTube</div>
                           <div class="mw-list-weight">0.25</div>
                        </div>
                        <div class="mw-weight-row">
                           <div class="mw-list-icon ig"><i class="fa-brands fa-instagram"></i></div>
                           <div class="mw-list-label">Instagram</div>
                           <div class="mw-list-weight">0.20</div>
                        </div>
                        <div class="mw-weight-row">
                           <div class="mw-list-icon fb"><i class="fa-brands fa-facebook"></i></div>
                           <div class="mw-list-label">Facebook</div>
                           <div class="mw-list-weight">0.15</div>
                        </div>
                        <div class="mw-weight-row">
                           <div class="mw-list-icon tw"><i class="fa-brands fa-twitter"></i></div>
                           <div class="mw-list-label">X (Twitter)</div>
                           <div class="mw-list-weight">0.15</div>
                        </div>
                        <div class="mw-weight-row">
                           <div class="mw-list-icon li"><i class="fa-brands fa-linkedin"></i></div>
                           <div class="mw-list-label">LinkedIn</div>
                           <div class="mw-list-weight">0.10</div>
                        </div>
                        <div class="mw-weight-row">
                           <div class="mw-list-icon gt"><i class="fa-brands fa-google"></i></div>
                           <div class="mw-list-label">GoogleTrends</div>
                           <div class="mw-list-weight">0.15</div>
                        </div>
                     </div>
                     <div class="mw-block-link">Add Category Override →</div>
                  </div>
               </div>
               <div class="mw-col mw-col-right">
                  <div class="mw-block-t">
                     <div class="mw-block-title">Normalization & Rules</div>
                     <div class="mw-form-row">
                        <div class="mw-form-label">Log Scaling Base</div>
                        <div class="mw-form-input">
                           <div class="mw-input">10</div>
                        </div>
                     </div>
                     <div class="mw-form-row">
                        <div class="mw-form-hint">Log-scale applied to large metric counts (e.g., followers).</div>
                     </div>
                     <div class="mw-form-row">
                        <div class="mw-form-label">Verified Multiplier</div>
                        <div class="mw-form-input">
                           <div class="mw-input">1.20</div>
                        </div>
                     </div>
                     <div class="mw-form-row">
                        <div class="mw-form-hint">Weight multiplier applied to SMPS contribution from verified accounts.</div>
                     </div>
                     <div class="mw-form-row">
                        <button class="mw-form-btn">⚗ Formula Preview & Test</button>
                     </div>
                  </div>
               </div>
            </div>
            <div class="mw-footer">
               <button class="mw-footer-btn">Save & Audit Changes</button>
            </div>
         </div>
         <!-- Popup -->
         <div id="mw-popup" class="mw-popup">
            <div class="mw-popup-content">
               <div id="mw-popup-title" class="mw-popup-title"></div>
               <button onclick="closePopup()" class="mw-popup-close">Close</button>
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