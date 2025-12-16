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
         <!-- Profile List Monitoring -->
         <div class="plm-container" style="display:block;">
            <h2 class="plm-title">Profiles List (Monitoring)</h2>
            <p class="plm-desc">List and status of all profiles active for PSI rating across different categories.</p>
            <div class="plm-filters">
               <input type="text" class="plm-search" placeholder="Search by Profile Name...">
               <select class="plm-dropdown">
                  <option>Filter by Category</option>
               </select>
               <select class="plm-dropdown">
                  <option>Filter by Region</option>
               </select>
               <select class="plm-dropdown">
                  <option>Filter by Status</option>
               </select>
            </div>
            <div class="plm-table-wrap">
               <table class="plm-table">
                  <thead>
                     <tr>
                        <th>Profile Name</th>
                        <th>Category</th>
                        <th>Position/Title</th>
                        <th>Region</th>
                        <th>Overall PSI</th>
                        <th>Total Ratings</th>
                        <th>Status</th>
                        <th>Actions</th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <td>Arvind Kumar</td>
                        <td>Politician</td>
                        <td>MP, North Block</td>
                        <td>Maharashtra</td>
                        <td><b>8.2</b></td>
                        <td>1,245</td>
                        <td></td>
                        <td><a href="#" class="plm-details-link">View PSI Details</a></td>
                     </tr>
                     <tr>
                        <td>Virat Singh</td>
                        <td>Sportsman</td>
                        <td>Cricketer</td>
                        <td>Global</td>
                        <td><b>9.5</b></td>
                        <td>5,890</td>
                        <td></td>
                        <td><a href="#" class="plm-details-link">View PSI Details</a></td>
                     </tr>
                     <tr>
                        <td>Riya Sharma</td>
                        <td class="plm-purple">Influencer</td>
                        <td>Tech Reviewer</td>
                        <td>Delhi</td>
                        <td><b>6.1</b></td>
                        <td>480</td>
                        <td><span class="plm-pill">Inactive</span></td>
                        <td><a href="#" class="plm-details-link">View PSI Details</a></td>
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
      <!-- End of Scripts -->
   </body>
</html>