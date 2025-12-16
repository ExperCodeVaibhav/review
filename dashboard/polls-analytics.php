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
         <div class="smps2-dashboard">
            <div class="smps2-header">
               <div class="smps2-card smps2-blue">
                  <span class="smps2-card-label">57,984%</span>
                  <div class="smps2-card-desc">Average engagement rate<br>per post</div>
                  <span class="smps2-card-foot smps2-green">+30%</span>
               </div>
               <div class="smps2-card smps2-purple">
                  <span class="smps2-card-label">5,473,433</span>
                  <div class="smps2-card-desc">Impressions</div>
                  <span class="smps2-card-foot smps2-blue">+30%</span>
               </div>
               <div class="smps2-card smps2-darkblue">
                  <span class="smps2-card-label">15,487%</span>
                  <div class="smps2-card-desc">Average engagement reach<br>per post</div>
                  <span class="smps2-card-foot smps2-blue">+30%</span>
               </div>
               <div class="smps2-card smps2-orange">
                  <span class="smps2-card-label">12,473,474</span>
                  <div class="smps2-card-desc">Reach</div>
                  <span class="smps2-card-foot smps2-red">-30%</span>
               </div>
            </div>
            <div class="grid lg:grid-cols-3 gap-5 lg:gap-7.5 items-stretch">
               <div class="lg:col-span-1">
                  <div class="kt-card h-full">
                     <div class="kt-card-header">
                        <h3 class="kt-card-title">
                           Highlights
                        </h3>
                        <div class="kt-menu" data-kt-menu="true">
                           <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                              <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                              <i class="ki-filled ki-dots-vertical text-lg">
                              </i>
                              </button>
                              <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true">
                                 <div class="kt-menu-item">
                                    <a class="kt-menu-link" href="account/activity.php">
                                    <span class="kt-menu-icon">
                                    <i class="ki-filled ki-cloud-change">
                                    </i>
                                    </span>
                                    <span class="kt-menu-title">
                                    Activity
                                    </span>
                                    </a>
                                 </div>
                                 <div class="kt-menu-item">
                                    <a class="kt-menu-link" data-kt-modal-toggle="#share_profile_modal" href="#">
                                    <span class="kt-menu-icon">
                                    <i class="ki-filled ki-share">
                                    </i>
                                    </span>
                                    <span class="kt-menu-title">
                                    Share
                                    </span>
                                    </a>
                                 </div>
                                 <div class="kt-menu-item" data-kt-menu-item-offset="-15px, 0" data-kt-menu-item-placement="right-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click|lg:hover">
                                    <div class="kt-menu-link">
                                       <span class="kt-menu-icon">
                                       <i class="ki-filled ki-notification-status">
                                       </i>
                                       </span>
                                       <span class="kt-menu-title">
                                       Notifications
                                       </span>
                                       <span class="kt-menu-arrow">
                                       <i class="ki-filled ki-right text-xs rtl:transform rtl:rotate-180">
                                       </i>
                                       </span>
                                    </div>
                                    <div class="kt-menu-dropdown kt-menu-default w-full max-w-[175px]">
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="account/home/settings-sidebar.php">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-sms">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Email
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="account/home/settings-sidebar.php">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-message-notify">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          SMS
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="account/home/settings-sidebar.php">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-notification-status">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Push
                                          </span>
                                          </a>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="kt-menu-item">
                                    <a class="kt-menu-link" data-kt-modal-toggle="#report_user_modal" href="#">
                                    <span class="kt-menu-icon">
                                    <i class="ki-filled ki-dislike">
                                    </i>
                                    </span>
                                    <span class="kt-menu-title">
                                    Report
                                    </span>
                                    </a>
                                 </div>
                                 <div class="kt-menu-separator">
                                 </div>
                                 <div class="kt-menu-item">
                                    <a class="kt-menu-link" href="account/home/settings-enterprise.php">
                                    <span class="kt-menu-icon">
                                    <i class="ki-filled ki-setting-3">
                                    </i>
                                    </span>
                                    <span class="kt-menu-title">
                                    Settings
                                    </span>
                                    </a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card-content flex flex-col gap-4 p-5 lg:p-7.5 lg:pt-4">
                        <div class="flex flex-col gap-0.5">
                           <span class="text-sm font-normal text-secondary-foreground">
                           All time sales
                           </span>
                           <div class="flex items-center gap-2.5">
                              <span class="text-3xl font-semibold text-mono">
                              $295.7k
                              </span>
                              <span class="kt-badge kt-badge-outline kt-badge-success kt-badge-sm">
                              +2.7%
                              </span>
                           </div>
                        </div>
                        <div class="flex items-center gap-1 mb-1.5">
                           <div class="bg-green-500 h-2 w-full max-w-[60%] rounded-xs">
                           </div>
                           <div class="bg-destructive h-2 w-full max-w-[25%] rounded-xs">
                           </div>
                           <div class="bg-violet-500 h-2 w-full max-w-[15%] rounded-xs">
                           </div>
                        </div>
                        <div class="flex items-center flex-wrap gap-4 mb-1">
                           <div class="flex items-center gap-1.5">
                              <span class="rounded-full size-2 rounded-full kt-badge-success">
                              </span>
                              <span class="text-sm font-normal text-foreground">
                              Metronic
                              </span>
                           </div>
                           <div class="flex items-center gap-1.5">
                              <span class="rounded-full size-2 rounded-full kt-badge-destructive">
                              </span>
                              <span class="text-sm font-normal text-foreground">
                              Bundle
                              </span>
                           </div>
                           <div class="flex items-center gap-1.5">
                              <span class="rounded-full size-2 rounded-full kt-badge-info">
                              </span>
                              <span class="text-sm font-normal text-foreground">
                              MetronicNest
                              </span>
                           </div>
                        </div>
                        <div class="border-b border-input">
                        </div>
                        <div class="grid gap-3">
                           <div class="flex items-center justify-between flex-wrap gap-2">
                              <div class="flex items-center gap-1.5">
                                 <i class="ki-filled ki-shop text-base text-muted-foreground">
                                 </i>
                                 <span class="text-sm font-normal text-mono">
                                 Online Store
                                 </span>
                              </div>
                              <div class="flex items-center text-sm font-medium text-foreground gap-6">
                                 <span class="lg:text-right">
                                 $172k
                                 </span>
                                 <span class="lg:text-right">
                                 <i class="ki-filled ki-arrow-up text-green-500">
                                 </i>
                                 3.9%
                                 </span>
                              </div>
                           </div>
                           <div class="flex items-center justify-between flex-wrap gap-2">
                              <div class="flex items-center gap-1.5">
                                 <i class="ki-filled ki-facebook text-base text-muted-foreground">
                                 </i>
                                 <span class="text-sm font-normal text-mono">
                                 Facebook
                                 </span>
                              </div>
                              <div class="flex items-center text-sm font-medium text-foreground gap-6">
                                 <span class="lg:text-right">
                                 $85k
                                 </span>
                                 <span class="lg:text-right">
                                 <i class="ki-filled ki-arrow-down text-destructive">
                                 </i>
                                 0.7%
                                 </span>
                              </div>
                           </div>
                           <div class="flex items-center justify-between flex-wrap gap-2">
                              <div class="flex items-center gap-1.5">
                                 <i class="ki-filled ki-instagram text-base text-muted-foreground">
                                 </i>
                                 <span class="text-sm font-normal text-mono">
                                 Instagram
                                 </span>
                              </div>
                              <div class="flex items-center text-sm font-medium text-foreground gap-6">
                                 <span class="lg:text-right">
                                 $36k
                                 </span>
                                 <span class="lg:text-right">
                                 <i class="ki-filled ki-arrow-up text-green-500">
                                 </i>
                                 8.2%
                                 </span>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="lg:col-span-2">
                  <div class="kt-card h-full">
                     <div class="kt-card-header">
                        <h3 class="kt-card-title">
                           Overview
                        </h3>
                        <div class="flex gap-5">
                           <label class="flex items-center gap-2">
                           <input class="kt-switch" name="check" type="checkbox" value="1"/>
                           <span class="kt-label">
                           Referrals only
                           </span>
                           </label>
                           <select class="kt-select w-36" data-kt-select="true" data-kt-select-placeholder="Select period" name="kt-select">
                              <option>
                                 None
                              </option>
                              <option value="1">
                                 1 month
                              </option>
                              <option value="2">
                                 3 month
                              </option>
                              <option value="3">
                                 6 month
                              </option>
                              <option value="4">
                                 12 month
                              </option>
                           </select>
                        </div>
                     </div>
                     <div class="kt-card-content flex flex-col justify-end items-stretch grow px-3 py-1">
                        <div id="earnings_chart">
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="smps2-channels">
               <table>
                  <thead>
                     <tr>
                        <th>Channels</th>
                        <th>Responses</th>
                        <th>Series</th>
                        <th>Audience</th>
                        <th>Actions</th>
                        <th>Reach</th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <td>UIHUT</td>
                        <td>Active <span class="smps2-green">+2% ↑</span></td>
                        <td>4</td>
                        <td>31k</td>
                        <td>1,302</td>
                        <td>1,202</td>
                     </tr>
                     <tr>
                        <td>Behance</td>
                        <td>Inactive</td>
                        <td>3</td>
                        <td>12k</td>
                        <td>2,451</td>
                        <td>524</td>
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         <script>
            document.querySelectorAll('.smps2-filter').forEach(btn => {
            btn.onclick = function() {
            document.querySelectorAll('.smps2-filter').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            // Implement sales/chart update logic here
            };
            });
            
         </script>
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