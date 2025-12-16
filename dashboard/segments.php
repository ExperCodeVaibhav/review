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
         <body class="segment-body">
            <div class="segment-wrapper">
               <div class="segment-header">
                  <div>
                     <div class="segment-label">SEGMENT NAME</div>
                     <h1 class="segment-title">Verified Tech Enthusiasts - Mumbai</h1>
                  </div>
                  <div class="segment-audience">
                     <span class="segment-audience-label">AUDIENCE SIZE</span>
                     <span class="segment-audience-value"><span class="segment-audience-icon">👥</span> 12,450</span>
                  </div>
               </div>
               <div class="group-card group-and-card">
                  <div class="group-head group-head-and">MATCH ALL (AND)</div>
                  <div class="group-condition-row">
                     <select class="group-select">
                        <option>Location (State)</option>
                     </select>
                     <select class="group-select">
                        <option>is in</option>
                     </select>
                     <input type="text" class="group-input" value="Maharashtra, Gujarat">
                     <button class="group-remove-btn">&times;</button>
                  </div>
                  <div class="group-condition-row">
                     <select class="group-select">
                        <option>Custom Tag</option>
                     </select>
                     <select class="group-select">
                        <option>contains</option>
                     </select>
                     <input type="text" class="group-input" value="Verified User">
                     <button class="group-remove-btn">&times;</button>
                  </div>
                  <div class="group-add-cond">
                     <button class="group-add-cond-btn"><span class="group-add-cond-icon">+</span> Add Condition</button>
                  </div>
               </div>
               <div class="group-or-separator">
                  <span>OR</span>
               </div>
               <div class="group-card group-or-card">
                  <div class="group-head group-head-or">MATCH ANY (OR)</div>
                  <div class="group-condition-row">
                     <select class="group-select">
                        <option>Age</option>
                     </select>
                     <select class="group-select">
                        <option>is &gt;</option>
                     </select>
                     <input type="text" class="group-input" value="50">
                     <button class="group-remove-btn">&times;</button>
                  </div>
                  <div class="group-add-cond">
                     <button class="group-add-cond-btn"><span class="group-add-cond-icon">+</span> Add Condition</button>
                  </div>
               </div>
               <div class="group-add-group-buttons">
                  <button class="group-add-group-btn group-add-and-group">+ Add AND Group</button>
                  <button class="group-add-group-btn group-add-or-group">+ Add OR Group</button>
               </div>
            </div>
            <!-- Popup Overlay -->
            <div class="group-popup-overlay" id="group-popup-overlay">
               <div class="group-popup">
                  <div class="group-popup-header">
                     <span>Add New Group</span>
                     <button class="group-popup-close" id="group-popup-close">&times;</button>
                  </div>
                  <form class="group-popup-form">
                     <div class="group-popup-fields">
                        <!-- 20 Example Fields -->
                        <div class="group-popup-field">
                           <label>Field 01</label>
                           <input type="text" class="group-popup-input">
                        </div>
                        <div class="group-popup-field">
                           <label>Field 02</label>
                           <input type="text" class="group-popup-input">
                        </div>
                        <!-- Repeat similar fields for up to 20 -->
                        <div class="group-popup-field">
                           <label>Field 20</label>
                           <input type="text" class="group-popup-input">
                        </div>
                     </div>
                     <div class="group-popup-footer">
                        <button type="submit" class="group-popup-save">Save Group</button>
                     </div>
                  </form>
               </div>
            </div>
            <script src="segment-unique.js"></script>
   </body>
   </main>
   <!-- End of Content -->
   <?php include('footer.php'); ?>
   <!-- Scripts -->
   <script>
      document.addEventListener('DOMContentLoaded', function() {
      const popupOverlay = document.getElementById('group-popup-overlay');
      const popupClose = document.getElementById('group-popup-close');
      const addAndGroupBtn = document.querySelector('.group-add-and-group');
      const addOrGroupBtn = document.querySelector('.group-add-or-group');
      
      function openPopup() {
      popupOverlay.style.display = 'flex';
      document.body.style.overflow = 'hidden';
      }
      function closePopup() {
      popupOverlay.style.display = 'none';
      document.body.style.overflow = '';
      }
      addAndGroupBtn.addEventListener('click', function(e) {
      e.preventDefault();
      openPopup();
      });
      addOrGroupBtn.addEventListener('click', function(e) {
      e.preventDefault();
      openPopup();
      });
      popupClose.addEventListener('click', function(e) {
      e.preventDefault();
      closePopup();
      });
      popupOverlay.addEventListener('click', function(e) {
      if (e.target === popupOverlay) closePopup();
      });
      document.querySelector('.group-popup-form').addEventListener('submit', function(e) {
      e.preventDefault();
      closePopup();
      // Optional: Add your custom form logic here.
      });
      });
      
   </script>
   <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
   <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
   <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
   <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
   <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
   <!-- End of Scripts -->
   </body>
</html>