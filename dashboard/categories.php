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
         <body class="categories-body">
            <div class="categories-main">
               <h2 class="categories-title">Categories</h2>
               <div class="categories-card">
                  <div class="categories-input-row">
                     <input type="text" class="categories-input" placeholder="New Category Name...">
                     <button class="categories-add-btn">+ Add</button>
                  </div>
                  <div class="categories-list">
                     <div class="categories-list-item">
                        <span class="categories-icon cat-icon-tech"></span>
                        <div>
                           <div class="categories-list-title">Technology</div>
                           <div class="categories-list-sub">45 Active Polls</div>
                        </div>
                     </div>
                     <div class="categories-list-item">
                        <span class="categories-icon cat-icon-fin"></span>
                        <div>
                           <div class="categories-list-title">Finance</div>
                           <div class="categories-list-sub">21 Active Polls</div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- Category Add Popup Overlay -->
            <div class="categories-popup-overlay" id="categories-popup-overlay">
               <div class="categories-popup">
                  <div class="categories-popup-header">
                     <span>Add New Category</span>
                     <button class="categories-popup-close" id="categories-popup-close">&times;</button>
                  </div>
                  <form class="categories-popup-form">
                     <div class="categories-popup-field">
                        <label>Category Name</label>
                        <input type="text" class="categories-popup-input" required>
                     </div>
                     <div class="categories-popup-field">
                        <label>Icon</label>
                        <select class="categories-popup-input">
                           <option value="tech">Technology (Blue)</option>
                           <option value="fin">Finance (Green)</option>
                        </select>
                     </div>
                     <div class="categories-popup-footer">
                        <button type="submit" class="categories-popup-save">Add Category</button>
                     </div>
                  </form>
               </div>
            </div>
   </body>
   </main>
   <!-- End of Content -->
   <?php include('footer.php'); ?>
   <!-- Scripts -->
   <script>
      document.addEventListener('DOMContentLoaded', function() {
      // Existing popup code remains...
      
      // SEARCH/FILTER CODE
      const searchInput = document.querySelector('.categories-input');
      const categoryItems = document.querySelectorAll('.categories-list-item');
      
      searchInput.addEventListener('input', function() {
      const filter = this.value.toLowerCase();
      categoryItems.forEach(function(item) {
          const title = item.querySelector('.categories-list-title').textContent.toLowerCase();
          if (title.includes(filter)) {
              item.style.display = 'flex';
          } else {
              item.style.display = 'none';
          }
      });
      });
      });
      
      
      document.addEventListener('DOMContentLoaded', function() {
      const popupOverlay = document.getElementById('categories-popup-overlay');
      const popupClose = document.getElementById('categories-popup-close');
      const addBtn = document.querySelector('.categories-add-btn');
      const inputField = document.querySelector('.categories-input');
      
      addBtn.addEventListener('click', function(e) {
      e.preventDefault();
      popupOverlay.style.display = 'flex';
      document.body.style.overflow = 'hidden';
      // Set popup input value to current
      document.querySelector('.categories-popup-input').value = inputField.value.trim();
      });
      
      popupClose.addEventListener('click', function(e) {
      e.preventDefault();
      popupOverlay.style.display = 'none';
      document.body.style.overflow = '';
      });
      
      popupOverlay.addEventListener('click', function(e) {
      if (e.target === popupOverlay) {
          popupOverlay.style.display = 'none';
          document.body.style.overflow = '';
      }
      });
      
      document.querySelector('.categories-popup-form').addEventListener('submit', function(e) {
      e.preventDefault();
      popupOverlay.style.display = 'none';
      document.body.style.overflow = '';
      // You can add the new category logic here.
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