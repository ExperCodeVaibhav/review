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
         <div class="main-container container">
            <div class="acx-root">
               <div class="acx-header-bar">
                  <div class="acx-header-title">My Account</div>
               </div>
               <!-- Personal Information -->
               <div class="acx-section">
                  <div class="acx-sec-title">Personal Information</div>
                  <div class="acx-row">
                     <span class="acx-label-title">Full Name</span><span class="acx-meta-value">Jane Doe</span>
                  </div>
                  <div class="acx-row">
                     <span class="acx-label-title">Phone Number</span>
                     <span class="acx-phone-value"><i class="fas fa-phone-alt acx-icon" aria-hidden="true"></i>+1 (XXX) XXX-5678</span>
                  </div>
                  <div class="acx-row">
                     <span class="acx-label-title">Location</span>
                     <span class="acx-meta-value"><i class="fas fa-map-marker-alt acx-icon" aria-hidden="true"></i>India</span>
                  </div>
                  <div class="acx-account-info">To update information, please go to settings or contact support.</div>
               </div>
               <!-- Verification Status -->
               <div class="acx-section">
                  <div class="acx-sec-title">Verification Status</div>
                  <div class="acx-row">
                     <span class="acx-label-title"><i class="fas fa-user-check acx-icon" aria-hidden="true"></i>Account Status</span>
                     <span class="acx-status-value">Unverified</span>
                  </div>
                  <button class="acx-verify-btn">Submit for verification</button>
               </div>
               <!-- Preferences -->
               <div class="acx-section">
                  <div class="acx-sec-title">Preferences</div>
                  <div class="acx-row">
                     <span class="acx-label-title"><i class="fas fa-bell acx-icon" aria-hidden="true"></i>Notification Preferences</span>
                     <span class="acx-input-switch">
                     <input type="checkbox" checked="" id="acx-notif-pref"><span class="acx-switch-bg"></span>
                     <span class="acx-slider"></span>
                     </span>
                  </div>
                  <div class="acx-row">
                     <span class="acx-label-title"><i class="fas fa-globe acx-icon" aria-hidden="true"></i>Language &amp; Region</span>
                     <span class="acx-meta-value">English (US)</span>
                  </div>
               </div>
               <!-- Privacy & Security -->
               <div class="acx-section">
                  <div class="acx-sec-title">Privacy &amp; Security</div>
                  <div class="acx-row">
                     <span class="acx-label-title"><i class="fas fa-user-secret acx-icon" aria-hidden="true"></i>Anonymity</span>
                     <span class="acx-meta-value">Always ON</span>
                  </div>
                  <div class="acx-account-info">Your votes are never publicly linked to your identity.</div>
                  <div class="acx-action"><i class="fas fa-lock acx-icon" aria-hidden="true"></i>Privacy Settings</div>
                  <div class="acx-action"><i class="fas fa-key acx-icon" aria-hidden="true"></i>Change Password</div>
                  <div class="acx-action"><i class="fas fa-shield-alt acx-icon" aria-hidden="true"></i>Two-Factor Authentication (2FA)</div>
               </div>
               <!-- App Management -->
               <div class="acx-section acx-app-actions">
                  <div class="acx-sec-title">App Management</div>
                  <div class="acx-action"><i class="fas fa-question-circle acx-icon" aria-hidden="true"></i>Help &amp; Support</div>
                  <div class="acx-action"><i class="fas fa-cog acx-icon" aria-hidden="true"></i>Settings</div>
               </div>
               <!-- Appearance -->
               <div class="acx-section">
                  <div class="acx-sec-title">Appearance</div>
                  <div class="acx-row">
                     <span class="acx-label-title"><i class="fas fa-moon acx-icon" aria-hidden="true"></i>Dark Mode</span>
                     <span class="acx-input-switch">
                     <input type="checkbox" id="acx-darkmode"><span class="acx-switch-bg"></span>
                     <span class="acx-slider"></span>
                     </span>
                  </div>
               </div>
               <!-- Notifications -->
               <div class="acx-section">
                  <div class="acx-sec-title">Notifications</div>
                  <div class="acx-row">
                     <span class="acx-notif-sound-label"><i class="fas fa-volume-up acx-icon" aria-hidden="true"></i>Notification Sounds</span>
                     <span class="acx-input-switch">
                     <input type="checkbox" checked="" id="acx-sound"><span class="acx-switch-bg"></span>
                     <span class="acx-slider"></span>
                     </span>
                  </div>
               </div>
               <!-- Danger Zone -->
               <div class="acx-danger-zone">
                  <div class="acx-danger-title">Danger Zone</div>
                  <div class="acx-danger-desc">Deleting your account is a permanent action and cannot be undone.</div>
                  <button class="acx-delete-btn"><i class="fas fa-trash" aria-hidden="true"></i> Delete Account</button>
               </div>
            </div>
         </div>
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script src="static/metronic/tailwind/dist/assets/js/claimjs.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
      <!-- End of Scripts -->
   </body>
</html>