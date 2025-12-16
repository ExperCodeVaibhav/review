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
      <!-- Sidebar -->
      <?php include('sidebar.php'); ?>
      <!-- End of Sidebar -->
      <?php include('header.php'); ?>
      <!-- Content -->
      <main class="grow pt-5" id="content" role="content">
         
         <body class="pps-body">
            
            <!-- PSI Audit Log -->
            <div class="psi-audit-container" style="display:block;">
               <h2 class="psi-audit-title">PSI Audit Log</h2>
               <p class="psi-audit-desc">Immutable record of actions taken by which admin.</p>
               <div class="psi-audit-filters">
                  <input type="text" class="psi-audit-filter" placeholder="Filter by Admin ID/Name...">
                  <select class="psi-audit-filter">
                     <option>Filter by Action Type</option>
                  </select>
                  <button class="psi-audit-export">Export CSV</button>
               </div>
               <div class="psi-audit-table-wrap">
                  <table class="psi-audit-table">
                     <thead>
                        <tr>
                           <th>Timestamp</th>
                           <th>Admin ID/Name</th>
                           <th>Action Type</th>
                           <th>Detail</th>
                        </tr>
                     </thead>
                     <tbody>
                        <tr>
                           <td>2023-11-23 10:45 AM</td>
                           <td>Admin_901</td>
                           <td>Settings Change</td>
                           <td>Changed Min Threshold from 50 to 100.</td>
                        </tr>
                        <tr>
                           <td>2023-11-23 09:12 AM</td>
                           <td>Admin_901</td>
                           <td>Rating Flag</td>
                           <td>Flagged suspicious cluster #C101 (Profile: Arvind Kumar).</td>
                        </tr>
                        <tr>
                           <td>2023-11-22 03:00 PM</td>
                           <td>Super_God</td>
                           <td>Parameter Add</td>
                           <td>Added new parameter: 'Accessibility'.</td>
                        </tr>
                     </tbody>
                  </table>
               </div>
            </div>
            <!-- End of Container -->
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script>
         document.addEventListener("DOMContentLoaded", () => {
         
         const menuItems = document.querySelectorAll(".kt-menu-item");
         const sections = document.querySelectorAll("[id^='section']");
         
         // By default only section0 visible
         sections.forEach(sec => sec.style.display = "none");
         document.getElementById("section0").style.display = "block";
         
         menuItems.forEach(item => {
         item.addEventListener("click", () => {
         
             // pehle sab hide
             sections.forEach(sec => sec.style.display = "none");
         
             // jis item pe click hua usme data-target hoga
             const target = item.getAttribute("data-target");
         
             // wo show karo
             document.getElementById(target).style.display = "block";
         
             // active class update
             menuItems.forEach(i => i.classList.remove("active"));
             item.classList.add("active");
         });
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