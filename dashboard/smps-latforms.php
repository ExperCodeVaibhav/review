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
         
      <div class="platform-main-container" id="smps2">
            <div class="profiles-top-bar">
               <div class="profiles-title">Platforms (Config)</div>
               <div class="profiles-user-info">
                  <span>Super Admin</span>
                  <span>A</span>
               </div>
            </div>
            <div class="platform-description-section">
               Manage which social platforms feed the SMPS calculation, configure API access, and set data integration rules.
            </div>
            <div class="platform-cards-container">
               <div class="platform-card">
                  <div class="platform-card-left">
                     <div class="platform-icon-wrapper">▶️</div>
                     <div class="platform-card-info">
                        <div class="platform-card-title">YouTube</div>
                        <div class="platform-card-subtitle">API | Weight: 0.25</div>
                     </div>
                  </div>
                  <div class="platform-card-right">
                     <div class="platform-status-group">
                        <div class="platform-status-item">
                           <span class="platform-status-label">Status:</span>
                           <span class="platform-status-value platform-status-success">Healthy</span>
                        </div>
                        <div class="platform-status-item">
                           <span class="platform-status-label">Last Sync:</span>
                           <span class="platform-status-value">2 min ago</span>
                        </div>
                     </div>
                     <div class="platform-actions-group">
                        <div class="platform-toggle-switch platform-active" onclick="togglePlatform(this)">
                           <div class="platform-toggle-slider"></div>
                        </div>
                        <button class="platform-configure-btn" onclick="openConfigPopup('YouTube')">Configure</button>
                        <div class="platform-menu-icon">⋮</div>
                     </div>
                  </div>
               </div>
               <div class="platform-card">
                  <div class="platform-card-left">
                     <div class="platform-icon-wrapper">📷</div>
                     <div class="platform-card-info">
                        <div class="platform-card-title">Instagram</div>
                        <div class="platform-card-subtitle">API | Weight: 0.2</div>
                     </div>
                  </div>
                  <div class="platform-card-right">
                     <div class="platform-status-group">
                        <div class="platform-status-item">
                           <span class="platform-status-label">Status:</span>
                           <span class="platform-status-value platform-status-warning">Rate-limited</span>
                        </div>
                        <div class="platform-status-item">
                           <span class="platform-status-label">Last Sync:</span>
                           <span class="platform-status-value">1h ago</span>
                        </div>
                     </div>
                     <div class="platform-actions-group">
                        <div class="platform-toggle-switch platform-active" onclick="togglePlatform(this)">
                           <div class="platform-toggle-slider"></div>
                        </div>
                        <button class="platform-configure-btn" onclick="openConfigPopup('Instagram')">Configure</button>
                        <div class="platform-menu-icon">⋮</div>
                     </div>
                  </div>
               </div>
               <div class="platform-card">
                  <div class="platform-card-left">
                     <div class="platform-icon-wrapper">𝕏</div>
                     <div class="platform-card-info">
                        <div class="platform-card-title">X (Twitter)</div>
                        <div class="platform-card-subtitle">Scraper | Weight: 0.15</div>
                     </div>
                  </div>
                  <div class="platform-card-right">
                     <div class="platform-status-group">
                        <div class="platform-status-item">
                           <span class="platform-status-label">Status:</span>
                           <span class="platform-status-value platform-status-danger">Needs Keys</span>
                        </div>
                        <div class="platform-status-item">
                           <span class="platform-status-label">Last Sync:</span>
                           <span class="platform-status-value">N/A</span>
                        </div>
                     </div>
                     <div class="platform-actions-group">
                        <div class="platform-toggle-switch" onclick="togglePlatform(this)">
                           <div class="platform-toggle-slider"></div>
                        </div>
                        <button class="platform-configure-btn" onclick="openConfigPopup('X (Twitter)')">Configure</button>
                        <div class="platform-menu-icon">⋮</div>
                     </div>
                  </div>
               </div>
               <div class="platform-card">
                  <div class="platform-card-left">
                     <div class="platform-icon-wrapper">📈</div>
                     <div class="platform-card-info">
                        <div class="platform-card-title">Google Trends</div>
                        <div class="platform-card-subtitle">3rd-party | Weight: 0.15</div>
                     </div>
                  </div>
                  <div class="platform-card-right">
                     <div class="platform-status-group">
                        <div class="platform-status-item">
                           <span class="platform-status-label">Status:</span>
                           <span class="platform-status-value platform-status-success">Healthy</span>
                        </div>
                        <div class="platform-status-item">
                           <span class="platform-status-label">Last Sync:</span>
                           <span class="platform-status-value">1 day ago</span>
                        </div>
                     </div>
                     <div class="platform-actions-group">
                        <div class="platform-toggle-switch platform-active" onclick="togglePlatform(this)">
                           <div class="platform-toggle-slider"></div>
                        </div>
                        <button class="platform-configure-btn" onclick="openConfigPopup('Google Trends')">Configure</button>
                        <div class="platform-menu-icon">⋮</div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="platform-popup-overlay" id="configPopup">
               <div class="platform-popup-content">
                  <div class="platform-popup-header">
                     <div class="platform-popup-title" id="popupTitle">Configure Platform</div>
                     <button class="platform-popup-close" onclick="closeConfigPopup()">&times;</button>
                  </div>
                  <div class="platform-popup-body">
                     <div class="platform-form-group">
                        <div class="platform-form-label">Platform Name</div>
                        <input type="text" class="platform-form-input" placeholder="Enter platform name" id="platformName">
                     </div>
                     <div class="platform-form-group">
                        <div class="platform-form-label">API Key</div>
                        <input type="text" class="platform-form-input" placeholder="Enter API key" id="apiKey">
                     </div>
                     <div class="platform-form-group">
                        <div class="platform-form-label">API Secret</div>
                        <input type="password" class="platform-form-input" placeholder="Enter API secret" id="apiSecret">
                     </div>
                     <div class="platform-form-group">
                        <div class="platform-form-label">Weight (0-1)</div>
                        <input type="number" class="platform-form-input" placeholder="0.25" step="0.01" min="0" max="1" id="weight">
                     </div>
                     <div class="platform-form-group">
                        <div class="platform-form-label">Integration Type</div>
                        <select class="platform-form-select" id="integrationType">
                           <option value="api">API</option>
                           <option value="scraper">Scraper</option>
                           <option value="3rd-party">3rd-party</option>
                        </select>
                     </div>
                     <div class="platform-form-group">
                        <div class="platform-form-label">Sync Frequency</div>
                        <select class="platform-form-select" id="syncFrequency">
                           <option value="realtime">Real-time</option>
                           <option value="15min">Every 15 minutes</option>
                           <option value="1hour">Every hour</option>
                           <option value="daily">Daily</option>
                        </select>
                     </div>
                     <div class="platform-form-group">
                        <div class="platform-form-label">Data Fields</div>
                        <textarea class="platform-form-input platform-form-textarea" placeholder="Enter comma-separated data fields (e.g., views, likes, comments)" id="dataFields"></textarea>
                     </div>
                     <div class="platform-form-group">
                        <div class="platform-form-label">Notes</div>
                        <textarea class="platform-form-input platform-form-textarea" placeholder="Additional configuration notes" id="notes"></textarea>
                     </div>
                  </div>
                  <div class="platform-popup-actions">
                     <button class="platform-popup-btn platform-popup-btn-secondary" onclick="closeConfigPopup()">Cancel</button>
                     <button class="platform-popup-btn platform-popup-btn-primary" onclick="saveConfiguration()">Save Configuration</button>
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