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
         <div class="mon-bg">
            <div class="mon-title">System Monitoring</div>
            <div class="mon-tabs-row">
               <div class="mon-tab mon-tab-active">Service Health</div>
               <div class="mon-tab">Performance Metrics</div>
               <div class="mon-tab">Active Alerts (2)</div>
            </div>
            <div class="mon-section-ttl">Core Service Status</div>
            <div class="mon-service-row">
               <div class="mon-service-card"><span class="mon-service-icon">&#128246;</span><span>API Gateway</span><span class="mon-status-green">Operational</span></div>
               <div class="mon-service-card"><span class="mon-service-icon">&#128248;</span><span>Database (MySQL)</span><span class="mon-status-green">Operational</span></div>
               <div class="mon-service-card"><span class="mon-service-icon">&#9888;</span><span>SMPS Data Sync</span><span class="mon-status-yellow">Degraded Performance</span></div>
               <div class="mon-service-card"><span class="mon-service-icon">&#128246;</span><span>Poll Processing Queue</span><span class="mon-status-red">Error/Offline</span></div>
            </div>
            <div class="mon-latency-box">
               <div class="mon-latency-label">Database Query Latency (P95)</div>
               <div class="mon-latency-num">45ms</div>
               <div class="mon-latency-desc">Historical trends will be shown here via a chart.</div>
            </div>
            <div class="mon-alert-box">
               <div class="mon-alert-txt">Alert 1: High CPU Load on Worker Node 3</div>
               <div class="mon-alert-txt">Alert 2: Database Connection Pool Exhausted</div>
            </div>
            <!-- Popup base -->
            <div id="mon-popup" style="display:none;">
               <div class="mon-popup-bg" onclick="monHidePopup(event)">
                  <div class="mon-popup-box" id="mon-popup-content" onclick="event.stopPropagation();">
                     <!-- Content gets set here -->
                  </div>
               </div>
            </div>
         </div>
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script>
         function monShowPopup(type) {
           const popup = document.getElementById('mon-popup');
           const content = document.getElementById('mon-popup-content');
           let html = '';
           if(type==='filter'){
             html = `
               <div style="font-weight:700;font-size:1.19rem;margin-bottom:18px;">Filter Services</div>
               <div class="mon-form-row">
                 <label class="mon-form-label">Operational Status</label>
                 <select class="mon-form-select">
                   <option value="">All</option>
                   <option value="green">Operational</option>
                   <option value="yellow">Degraded</option>
                   <option value="red">Error/Offline</option>
                 </select>
                 <label class="mon-form-label">Service Name</label>
                 <input class="mon-form-input" type="text" placeholder="Enter service name">
               </div>
               <div class="mon-form-btns">
                 <button class="mon-form-btn-cancel" onclick="monHidePopup()">Cancel</button>
                 <button class="mon-form-btn-save">Apply Filter</button>
               </div>
             `;
           } else if(type==='bulk'){
             html = `
               <div style="font-weight:700;font-size:1.19rem;margin-bottom:18px;">Bulk Action</div>
               <div class="mon-form-row">
                 <label class="mon-form-label">Action</label>
                 <select class="mon-form-select">
                   <option value="">Select</option>
                   <option value="restart">Restart Selected</option>
                   <option value="disable">Disable Selected</option>
                   <option value="alert">Alert Admin</option>
                 </select>
               </div>
               <div class="mon-form-btns">
                 <button class="mon-form-btn-cancel" onclick="monHidePopup()">Cancel</button>
                 <button class="mon-form-btn-save">Apply</button>
               </div>
             `;
           } else if(type==='create'){
             html = `
               <div style="font-weight:700;font-size:1.17rem;margin-bottom:17px;">Create New Page</div>
               <form>
                 <div class="mon-form-row">
                   <label class="mon-form-label">Page Title</label>
                   <input class="mon-form-input" type="text" required>
                   <label class="mon-form-label">URL Slug</label>
                   <input class="mon-form-input" type="text" required>
                   <label class="mon-form-label">Service Name</label>
                   <input class="mon-form-input" type="text" required>
                   <label class="mon-form-label">Operational Status</label>
                   <select class="mon-form-select" required>
                     <option value="green">Operational</option>
                     <option value="yellow">Degraded</option>
                     <option value="red">Error/Offline</option>
                   </select>
                 </div>
                 <div class="mon-form-btns">
                   <button type="button" class="mon-form-btn-cancel" onclick="monHidePopup()">Cancel</button>
                   <button type="submit" class="mon-form-btn-save">Save Page</button>
                 </div>
               </form>
             `;
           }
           content.innerHTML = html;
           popup.style.display = 'block';
         }
         function monHidePopup(e) {
           if(!e || e.target.classList.contains('mon-popup-bg')){
             document.getElementById('mon-popup').style.display='none';
           }
         }
      </script>
      <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
      <!-- End of Scripts -->
   </body>
</html>