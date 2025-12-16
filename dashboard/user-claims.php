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
         <div class="cq-panel">
            <div class="cq-row cq-topbar">
               <div class="cq-title">Claims Queue</div>
               <div class="cq-topuser"><span class="cq-usericon">SA</span> Super Admin</div>
            </div>
            <div class="cq-main cq-shadow">
               <div class="cq-heading">Verification Claims Queue (3 Pending)</div>
               <div class="cq-desc">
                  Review submitted claims for profile ownership verification against established criteria.
               </div>
               <div class="cq-action-row">
                  <button class="cq-btn" onclick="openCQPopup('filter')">Filter</button>
                  <button class="cq-btn grpc" onclick="openCQPopup('bulk')">Bulk Action</button>
               </div>
               <div class="cq-table">
                  <div class="cq-thead cq-row">
                     <div class="cq-cell claimid">Claim ID</div>
                     <div class="cq-cell profile">Profile Target</div>
                     <div class="cq-cell user">Claimant User</div>
                     <div class="cq-cell proof">Submitted Proof</div>
                     <div class="cq-cell score">Confidence Score</div>
                     <div class="cq-cell actions">Actions</div>
                  </div>
                  <!-- ROW 1 -->
                  <div class="cq-trow cq-row">
                     <div class="cq-cell claimid"><span class="cq-cid gold">#CLM-9021</span></div>
                     <div class="cq-cell profile">Rahul Verma (PF-1001)</div>
                     <div class="cq-cell user"><a class="cq-link" href="#">rahul_manager_01</a></div>
                     <div class="cq-cell proof">Official Website Match</div>
                     <div class="cq-cell score">
                        <div class="cq-bar green"></div>
                        92%
                     </div>
                     <div class="cq-cell actions">
                        <button class="cq-act" onclick="openCQPopup('details')">Review Details</button>
                        <button class="cq-act green" onclick="openCQPopup('approve')">Approve</button>
                     </div>
                  </div>
                  <!-- ROW 2 -->
                  <div class="cq-trow cq-row">
                     <div class="cq-cell claimid"><span class="cq-cid gold">#CLM-9022</span></div>
                     <div class="cq-cell profile">TechCorp India (PF-2005)</div>
                     <div class="cq-cell user"><a class="cq-link" href="#">pr_lead_tech</a></div>
                     <div class="cq-cell proof">Org Email Match</div>
                     <div class="cq-cell score">
                        <div class="cq-bar yellow"></div>
                        78%
                     </div>
                     <div class="cq-cell actions">
                        <button class="cq-act" onclick="openCQPopup('details')">Review Details</button>
                        <button class="cq-act green" onclick="openCQPopup('approve')">Approve</button>
                     </div>
                  </div>
                  <!-- ROW 3 -->
                  <div class="cq-trow cq-row">
                     <div class="cq-cell claimid"><span class="cq-cid gold">#CLM-9023</span></div>
                     <div class="cq-cell profile">Local Charity Trust (PF-5501)</div>
                     <div class="cq-cell user"><a class="cq-link" href="#">agent_44</a></div>
                     <div class="cq-cell proof">Social Media Message</div>
                     <div class="cq-cell score">
                        <div class="cq-bar red"></div>
                        45%
                     </div>
                     <div class="cq-cell actions">
                        <button class="cq-act" onclick="openCQPopup('details')">Review Details</button>
                        <button class="cq-act green" onclick="openCQPopup('approve')">Approve</button>
                     </div>
                  </div>
               </div>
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