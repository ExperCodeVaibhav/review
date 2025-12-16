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
         <div class="cms-main-bg">
            <div class="cms-title">CMS / Static Pages</div>
            <button class="cms-btn-create" onclick="cmsShowPopup('create')">+ Create New Page</button>
            <div class="cms-header">Content Management System</div>
            <div class="cms-table-box">
               <table class="cms-table">
                  <thead class="cms-table-head">
                     <tr>
                        <th class="cms-table-th">Page Title</th>
                        <th class="cms-table-th">URL Slug</th>
                        <th class="cms-table-th">Last Updated By</th>
                        <th class="cms-table-th">Status</th>
                        <th class="cms-table-th">Action</th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <td class="cms-table-td">Privacy Policy</td>
                        <td class="cms-table-td">/legal/privacy</td>
                        <td class="cms-table-td">Admin Alpha</td>
                        <td class="cms-table-td cms-status-pub">Published</td>
                        <td class="cms-table-td"><a class="cms-action-link" href="#">Edit Content</a></td>
                     </tr>
                     <tr>
                        <td class="cms-table-td">Terms of Service</td>
                        <td class="cms-table-td">/legal/terms</td>
                        <td class="cms-table-td">Super Admin</td>
                        <td class="cms-table-td cms-status-pub">Published</td>
                        <td class="cms-table-td"><a class="cms-action-link" href="#">Edit Content</a></td>
                     </tr>
                     <tr>
                        <td class="cms-table-td">About Us</td>
                        <td class="cms-table-td">/about</td>
                        <td class="cms-table-td">Manager B</td>
                        <td class="cms-table-td cms-status-draft">Draft</td>
                        <td class="cms-table-td"><a class="cms-action-link" href="#">Edit Content</a></td>
                     </tr>
                  </tbody>
               </table>
            </div>
            <!-- Popup for filter, bulk action, and create page -->
            <div id="cms-popup" style="display:none;">
               <div class="cms-popup-bg" onclick="cmsHidePopup(event)">
                  <div class="cms-popup-box" id="cms-popup-content" onclick="event.stopPropagation();">
                     <!-- Content will be dynamically injected -->
                  </div>
               </div>
            </div>
         </div>
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script>
         // Opens popup with animated content
             function cmsShowPopup(type) {
               const popup = document.getElementById('cms-popup');
               const content = document.getElementById('cms-popup-content');
               let html = '';
               if(type === 'filter') {
                 html = `
                   <div style="font-weight:700; font-size:1.35rem; margin-bottom:20px;">Filter Pages</div>
                   <div class="cms-form-row">
                     <label class="cms-form-label">Status</label>
                     <select class="cms-form-select">
                       <option value="">All</option>
                       <option value="published">Published</option>
                       <option value="draft">Draft</option>
                     </select>
                     <label class="cms-form-label">Last Updated By</label>
                     <input class="cms-form-input" type="text" placeholder="Type admin name">
                   </div>
                   <div class="cms-form-btns">
                     <button class="cms-form-btn-cancel" onclick="cmsHidePopup()">Cancel</button>
                     <button class="cms-form-btn-save">Apply Filter</button>
                   </div>
                 `;
               } else if(type === 'bulk') {
                 html = `
                   <div style="font-weight:700; font-size:1.35rem; margin-bottom:20px;">Bulk Action</div>
                   <div class="cms-form-row">
                     <label class="cms-form-label">Select Action</label>
                     <select class="cms-form-select">
                       <option value="">Choose</option>
                       <option value="publish">Publish Selected</option>
                       <option value="draft">Mark as Draft</option>
                       <option value="delete">Delete Selected</option>
                     </select>
                   </div>
                   <div class="cms-form-btns">
                     <button class="cms-form-btn-cancel" onclick="cmsHidePopup()">Cancel</button>
                     <button class="cms-form-btn-save">Apply</button>
                   </div>
                 `;
               } else if(type === 'create') {
                 html = `
                   <div style="font-weight:700; font-size:1.35rem; margin-bottom:20px;">Create New Page</div>
                   <form>
                     <div class="cms-form-row">
                       <label class="cms-form-label">Page Title</label>
                       <input class="cms-form-input" type="text" required>
                       <label class="cms-form-label">URL Slug</label>
                       <input class="cms-form-input" type="text" required>
                       <label class="cms-form-label">Last Updated By</label>
                       <input class="cms-form-input" type="text" required>
                       <label class="cms-form-label">Status</label>
                       <select class="cms-form-select" required>
                         <option value="draft">Draft</option>
                         <option value="published">Published</option>
                       </select>
                     </div>
                     <div class="cms-form-btns">
                       <button type="button" class="cms-form-btn-cancel" onclick="cmsHidePopup()">Cancel</button>
                       <button type="submit" class="cms-form-btn-save">Save Page</button>
                     </div>
                   </form>
                 `;
               }
               content.innerHTML = html;
               popup.style.display = 'block';
             }
             // Hide popup with click-out and button
             function cmsHidePopup(e) {
               if(!e || e.target.classList.contains('cms-popup-bg')) {
                 document.getElementById('cms-popup').style.display = 'none';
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