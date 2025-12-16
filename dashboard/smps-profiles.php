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
         <div class="profiles-container">
            <div class="profiles-top-bar">
               <div class="profiles-title">Profiles SMPS List</div>
               <div class="profiles-user-info">
                  <span>Super Admin</span>
                  <span>A</span>
               </div>
            </div>
            <div class="profiles-search-section">
               <div class="profiles-search-box">
                  <span class="profiles-search-icon">🔍</span>
                  <input type="text" class="profiles-search-input" placeholder="Search profile name, category, or SMPS">
               </div>
               <div class="profiles-action-buttons">
                  <button class="profiles-btn" id="filtersBtn">
                  <span>⚙️</span>
                  <span>Filters</span>
                  </button>
                  <button class="profiles-btn" id="bulkActionsBtn">
                  <span>⚡</span>
                  <span>Bulk Actions</span>
                  </button>
               </div>
            </div>
            <div class="profiles-table-wrapper">
               <table class="profiles-table">
                  <thead class="profiles-table-head">
                     <tr>
                        <th class="profiles-table-header-cell">
                           <input type="checkbox" class="profiles-checkbox" id="selectAll">
                        </th>
                        <th class="profiles-table-header-cell">Profile / Category</th>
                        <th class="profiles-table-header-cell">SMPS</th>
                        <th class="profiles-table-header-cell">Confidence</th>
                        <th class="profiles-table-header-cell">Linked Platforms</th>
                        <th class="profiles-table-header-cell">Last Updated</th>
                        <th class="profiles-table-header-cell">Trend (7d)</th>
                        <th class="profiles-table-header-cell">Actions</th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr class="profiles-table-row">
                        <td class="profiles-table-cell">
                           <input type="checkbox" class="profiles-checkbox">
                        </td>
                        <td class="profiles-table-cell">
                           <div class="profiles-name-cell">
                              <span class="profiles-company-name">InnovateTech Global</span>
                              <span class="profiles-category">Technology (APAC)</span>
                           </div>
                        </td>
                        <td class="profiles-table-cell">
                           <span class="profiles-smps-score profiles-score-high">88.2</span>
                        </td>
                        <td class="profiles-table-cell">
                           <span class="profiles-confidence-badge profiles-confidence-high">95%</span>
                        </td>
                        <td class="profiles-table-cell">
                           <a href="#" class="profiles-platforms-link">🔗 4 platforms</a>
                        </td>
                        <td class="profiles-table-cell">
                           <span class="profiles-time-text">Nov</span>
                        </td>
                        <td class="profiles-table-cell">
                           <span class="profiles-trend-badge profiles-trend-up">UP</span>
                        </td>
                        <td class="profiles-table-cell">...</td>
                     </tr>
                     <tr class="profiles-table-row">
                        <td class="profiles-table-cell">
                           <input type="checkbox" class="profiles-checkbox">
                        </td>
                        <td class="profiles-table-cell">
                           <div class="profiles-name-cell">
                              <span class="profiles-company-name">FashionForward</span>
                              <span class="profiles-category">Retail (EMEA)</span>
                           </div>
                        </td>
                        <td class="profiles-table-cell">
                           <span class="profiles-smps-score profiles-score-medium">65.5</span>
                        </td>
                        <td class="profiles-table-cell">
                           <span class="profiles-confidence-badge profiles-confidence-medium">78%</span>
                        </td>
                        <td class="profiles-table-cell">
                           <a href="#" class="profiles-platforms-link">🔗 2 platforms</a>
                        </td>
                        <td class="profiles-table-cell">
                           <span class="profiles-time-text">1h ago</span>
                        </td>
                        <td class="profiles-table-cell">
                           <span class="profiles-trend-badge profiles-trend-down">DOWN</span>
                        </td>
                        <td class="profiles-table-cell">...</td>
                     </tr>
                     <tr class="profiles-table-row">
                        <td class="profiles-table-cell">
                           <input type="checkbox" class="profiles-checkbox">
                        </td>
                        <td class="profiles-table-cell">
                           <div class="profiles-name-cell">
                              <span class="profiles-company-name">LocalFoodie Reviews</span>
                              <span class="profiles-category">F&B (NA)</span>
                           </div>
                        </td>
                        <td class="profiles-table-cell">
                           <span class="profiles-smps-score profiles-score-low">72.1</span>
                        </td>
                        <td class="profiles-table-cell">
                           <span class="profiles-confidence-badge profiles-confidence-low">89%</span>
                        </td>
                        <td class="profiles-table-cell">
                           <a href="#" class="profiles-platforms-link">🔗 3 platforms</a>
                        </td>
                        <td class="profiles-table-cell">
                           <span class="profiles-time-text">2h ago</span>
                        </td>
                        <td class="profiles-table-cell">
                           <span class="profiles-trend-badge profiles-trend-flat">FLAT</span>
                        </td>
                        <td class="profiles-table-cell">...</td>
                     </tr>
                  </tbody>
               </table>
            </div>
            <div class="profiles-popup-overlay" id="filtersPopup">
               <div class="profiles-popup-content">
                  <div class="profiles-popup-header">
                     <div class="profiles-popup-title">Filters</div>
                     <button class="profiles-popup-close" onclick="closeFiltersPopup()">&times;</button>
                  </div>
                  <div class="profiles-popup-body">
                     <div class="profiles-popup-section">
                        <div class="profiles-popup-label">Category</div>
                        <div class="profiles-popup-text">Filter profiles by business category such as Technology, Retail, F&B, and more.</div>
                     </div>
                     <div class="profiles-popup-section">
                        <div class="profiles-popup-label">SMPS Score Range</div>
                        <div class="profiles-popup-text">Select minimum and maximum SMPS score values to narrow down results.</div>
                     </div>
                     <div class="profiles-popup-section">
                        <div class="profiles-popup-label">Confidence Level</div>
                        <div class="profiles-popup-text">Filter by confidence percentage: High (90%+), Medium (70-89%), or Low (below 70%).</div>
                     </div>
                     <div class="profiles-popup-section">
                        <div class="profiles-popup-label">Linked Platforms</div>
                        <div class="profiles-popup-text">Filter by number of connected platforms or specific platform types.</div>
                     </div>
                     <div class="profiles-popup-section">
                        <div class="profiles-popup-label">Trend Direction</div>
                        <div class="profiles-popup-text">Show profiles with upward, downward, or flat trends over the last 7 days.</div>
                     </div>
                  </div>
                  <div class="profiles-popup-actions">
                     <button class="profiles-popup-btn profiles-popup-btn-secondary" onclick="closeFiltersPopup()">Cancel</button>
                     <button class="profiles-popup-btn profiles-popup-btn-primary" onclick="applyFilters()">Apply Filters</button>
                  </div>
               </div>
            </div>
            <div class="profiles-popup-overlay" id="bulkActionsPopup">
               <div class="profiles-popup-content">
                  <div class="profiles-popup-header">
                     <div class="profiles-popup-title">Bulk Actions</div>
                     <button class="profiles-popup-close" onclick="closeBulkActionsPopup()">&times;</button>
                  </div>
                  <div class="profiles-popup-body">
                     <div class="profiles-popup-section">
                        <div class="profiles-popup-label">Export Selected</div>
                        <div class="profiles-popup-text">Download selected profiles as CSV, Excel, or PDF format for offline analysis.</div>
                     </div>
                     <div class="profiles-popup-section">
                        <div class="profiles-popup-label">Update Category</div>
                        <div class="profiles-popup-text">Change the category assignment for all selected profiles at once.</div>
                     </div>
                     <div class="profiles-popup-section">
                        <div class="profiles-popup-label">Archive Profiles</div>
                        <div class="profiles-popup-text">Move selected profiles to archive for record keeping without deletion.</div>
                     </div>
                     <div class="profiles-popup-section">
                        <div class="profiles-popup-label">Delete Profiles</div>
                        <div class="profiles-popup-text">Permanently remove selected profiles from the system. This action cannot be undone.</div>
                     </div>
                     <div class="profiles-popup-section">
                        <div class="profiles-popup-label">Send Notifications</div>
                        <div class="profiles-popup-text">Send email or in-app notifications to stakeholders about selected profiles.</div>
                     </div>
                  </div>
                  <div class="profiles-popup-actions">
                     <button class="profiles-popup-btn profiles-popup-btn-secondary" onclick="closeBulkActionsPopup()">Cancel</button>
                     <button class="profiles-popup-btn profiles-popup-btn-primary" onclick="executeBulkAction()">Execute Action</button>
                  </div>
               </div>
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