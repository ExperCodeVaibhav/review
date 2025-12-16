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
         <div class="smps-dashboard-main" id="smps0">
            <!-- Top row - metric cards -->
            <div class="smps-stats-row">
               <div class="smps-stat-card">
                  <span class="smps-stat-icon">🛒</span>
                  <div class="smps-stat-val-row">
                     <span class="smps-stat-value">12,124.00k</span>
                     <span class="smps-stat-change green">+12%</span>
                  </div>
                  <span class="smps-stat-title">Total Orders</span>
               </div>
               <div class="smps-stat-card">
                  <span class="smps-stat-icon">🛍️</span>
                  <div class="smps-stat-val-row">
                     <span class="smps-stat-value">2,124.00k</span>
                     <span class="smps-stat-change red">+1%</span>
                  </div>
                  <span class="smps-stat-title">Return Orders</span>
               </div>
               <div class="smps-stat-card">
                  <span class="smps-stat-icon">👥</span>
                  <div class="smps-stat-val-row">
                     <span class="smps-stat-value">42,745.00k</span>
                     <span class="smps-stat-change orange">+37%</span>
                  </div>
                  <span class="smps-stat-title">Total Visitors</span>
               </div>
               <div class="smps-stat-card">
                  <span class="smps-stat-icon">⚠️</span>
                  <div class="smps-stat-val-row">
                     <span class="smps-stat-value">124.00</span>
                     <span class="smps-stat-change purple">+2%</span>
                  </div>
                  <span class="smps-stat-title">Total Complaints</span>
               </div>
               <!-- Monthly Sales Card -->
               <!-- End Monthly Sales -->
            </div>
            <!-- Main graph and right profit donut -->
            <div class="row">
               <div class="smps-main-card">
                  <div class="smps-filter-tabs">
                     <button class="smps-tab-btn smps-active" id="smps-tab-income">Income</button>
                     <button class="smps-tab-btn" id="smps-tab-expense">Expense</button>
                  </div>
                  <div id="smps-income-graph" style="display:block;">
                     <div class="smps-chart-graph">
                        <span class="smps-bar" style="height:45px"></span>
                        <span class="smps-bar" style="height:88px"></span>
                        <span class="smps-bar" style="height:59px"></span>
                        <span class="smps-bar" style="height:24px"></span>
                        <span class="smps-bar" style="height:70px"></span>
                        <span class="smps-bar" style="height:58px"></span>
                        <span class="smps-bar" style="height:46px"></span>
                        <span class="smps-bar" style="height:59px"></span>
                        <span class="smps-bar" style="height:38px"></span>
                        <span class="smps-bar" style="height:65px"></span>
                        <span class="smps-bar" style="height:54px"></span>
                        <span class="smps-bar" style="height:81px"></span>
                     </div>
                     <div class="smps-label-row">
                        <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span>
                        <span>Jul</span><span>Aug</span><span>Sep</span><span>Oct</span><span>Nov</span><span>Dec</span>
                     </div>
                  </div>
                  <div id="smps-expense-graph" style="display:none;">
                     <div class="smps-chart-graph">
                        <span class="smps-bar" style="height:28px;"></span>
                        <span class="smps-bar" style="height:49px;"></span>
                        <span class="smps-bar" style="height:47px;"></span>
                        <span class="smps-bar" style="height:81px;"></span>
                        <span class="smps-bar" style="height:30px;"></span>
                        <span class="smps-bar" style="height:15px;"></span>
                        <span class="smps-bar" style="height:57px;"></span>
                        <span class="smps-bar" style="height:49px;"></span>
                        <span class="smps-bar" style="height:80px;"></span>
                        <span class="smps-bar" style="height:38px;"></span>
                        <span class="smps-bar" style="height:54px;"></span>
                        <span class="smps-bar" style="height:49px;"></span>
                     </div>
                     <div class="smps-label-row">
                        <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span>
                        <span>Jul</span><span>Aug</span><span>Sep</span><span>Oct</span><span>Nov</span><span>Dec</span>
                     </div>
                  </div>
               </div>
               <div class="smps-side-col">
                  <div class="smps-profit-card">
                     <div class="smps-profit-title">Profit Value</div>
                     <div class="smps-donut-row">
                        <div class="smps-donut-chart">
                           <div class="smps-donut-inner">
                              <span class="smps-donut-val"></span>
                           </div>
                        </div>
                        <div>
                           <div class="smps-channels-row">
                              <div class="smps-channel-label"><span class="smps-dot blue"></span> Direct&nbsp; <span>40%</span></div>
                              <div class="smps-channel-label"><span class="smps-dot orange"></span> Sponsored&nbsp; <span>24%</span></div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- Lower cards: products table + review -->
            <div class="smps-bottom-row">
               <div class="smps-products-card">
                  <div class="smps-products-title">Popular Products</div>
                  <table class="smps-table">
                     <tr>
                        <th>Photos</th>
                        <th>Name</th>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Status</th>
                     </tr>
                     <tr>
                        <td><img src="https://cdn-icons-png.flaticon.com/512/9049/9049112.png" class="smps-photo"></td>
                        <td>Dress<br><span style="color:#8fa0be;font-size:13px;">#2154823</span></td>
                        <td>24/Aug/2021</td>
                        <td>Fashion</td>
                        <td>Swallow</td>
                        <td class="smps-price">$99.89</td>
                        <td class="smps-status">Available <span class="smps-view">18k view</span></td>
                     </tr>
                     <tr>
                        <td><img src="https://cdn-icons-png.flaticon.com/512/9502/9502397.png" class="smps-photo"></td>
                        <td>Dress<br><span style="color:#8fa0be;font-size:13px;">#2154823</span></td>
                        <td>24/Aug/2021</td>
                        <td>Fashion</td>
                        <td>Swallow</td>
                        <td class="smps-price">$99.89</td>
                        <td class="smps-status">Available <span class="smps-view">18k view</span></td>
                     </tr>
                  </table>
               </div>
               <div class="smps-review-card">
                  <div class="smps-review-title">Customer Review</div>
                  <div class="smps-rating-row">
                     <span class="smps-star">★</span>
                     <span class="smps-rating-value">4.0 out of 5</span>
                  </div>
                  <div style="font-size:13px;color:#889abe;margin-bottom:10px;">Total 415 review</div>
                  <div class="smps-reviews-bar-list">
                     <div class="smps-reviews-bar-row">
                        <div class="smps-reviews-bar-label">5 star</div>
                        <span class="smps-bar-meter smps-meter1"></span><span class="smps-reviews-bar-val">350</span>
                     </div>
                     <div class="smps-reviews-bar-row">
                        <div class="smps-reviews-bar-label">4 star</div>
                        <span class="smps-bar-meter smps-meter2"></span><span class="smps-reviews-bar-val">250</span>
                     </div>
                     <div class="smps-reviews-bar-row">
                        <div class="smps-reviews-bar-label">3 star</div>
                        <span class="smps-bar-meter smps-meter3"></span><span class="smps-reviews-bar-val">100</span>
                     </div>
                     <div class="smps-reviews-bar-row">
                        <div class="smps-reviews-bar-label">2 star</div>
                        <span class="smps-bar-meter smps-meter4"></span><span class="smps-reviews-bar-val">70</span>
                     </div>
                     <div class="smps-reviews-bar-row">
                        <div class="smps-reviews-bar-label">1 star</div>
                        <span class="smps-bar-meter smps-meter5"></span><span class="smps-reviews-bar-val">45</span>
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