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
         <div class="mt-panel">
            <div class="mt-row mt-topbar">
               <div class="mt-title">Managers & Teams</div>
               <div class="mt-topuser"><span class="mt-usericon">SA</span> Super Admin</div>
            </div>
            <div class="mt-main mt-shadow">
               <div class="mt-heading">Managers and Team Assignment</div>
               <div class="mt-desc">
                  Manage the staff responsible for maintaining groups of public profiles. Use this to assign profiles to specific teams/managers.
               </div>
               <div class="mt-action-row">
                  <div class="mt-searchbox">
                     <input class="mt-search-inp" type="text" placeholder="Search managers...">
                  </div>
                  <button class="mt-btn" onclick="openMTPopup('filter')">Filter</button>
                  <button class="mt-btn mt-primary" onclick="openMTPopup('bulk')">Bulk Action</button>
                  <button class="mt-btn mt-primary" style="margin-left:auto;" onclick="openMTPopup('add')">Add New Manager</button>
               </div>
               <div class="mt-table">
                  <div class="mt-thead mt-row">
                     <div class="mt-cell wide">Manager Name</div>
                     <div class="mt-cell">Email / ID</div>
                     <div class="mt-cell">Profiles Managed</div>
                     <div class="mt-cell">Status</div>
                     <div class="mt-cell">Actions</div>
                  </div>
                  <div class="mt-trow mt-row">
                     <div class="mt-cell wide">Alok Sharma</div>
                     <div class="mt-cell">alok@team.com</div>
                     <div class="mt-cell">450 Profiles</div>
                     <div class="mt-cell"><span class="mt-status green">Active</span></div>
                     <div class="mt-cell">
                        <button class="mt-act" onclick="openMTPopup('view')">View Profiles</button>
                        <button class="mt-act" onclick="openMTPopup('edit')">Edit</button>
                     </div>
                  </div>
                  <div class="mt-trow mt-row">
                     <div class="mt-cell wide">Priya Verma</div>
                     <div class="mt-cell">priya@team.com</div>
                     <div class="mt-cell">310 Profiles</div>
                     <div class="mt-cell"><span class="mt-status green">Active</span></div>
                     <div class="mt-cell">
                        <button class="mt-act" onclick="openMTPopup('view')">View Profiles</button>
                        <button class="mt-act" onclick="openMTPopup('edit')">Edit</button>
                     </div>
                  </div>
                  <div class="mt-trow mt-row">
                     <div class="mt-cell wide">Karan Singh</div>
                     <div class="mt-cell">karan@team.com</div>
                     <div class="mt-cell">0 Profiles</div>
                     <div class="mt-cell"><span class="mt-status red">Inactive</span></div>
                     <div class="mt-cell">
                        <button class="mt-act" onclick="openMTPopup('view')">View Profiles</button>
                        <button class="mt-act" onclick="openMTPopup('edit')">Edit</button>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div id="mt-popup" class="mt-popup">
            <div class="mt-popup-content">
               <div id="mt-popup-title" class="mt-popup-title"></div>
               <div id="mt-popup-form" class="mt-popup-form"></div>
               <button onclick="closeMTPopup()" class="mt-popup-close">Close</button>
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