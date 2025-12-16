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
      <script src="https://kit.fontawesome.com/033428e28c.js" crossorigin="anonymous"></script>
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
      <!-- End of Sidebar -->
      <?php include('sidebar.php'); ?>
      <?php include('header.php'); ?>
      <!-- Content -->
      <main class="grow pt-5" id="content" role="content">
         <style>
            .hero-bg {
            background-image: url('static/metronic/tailwind/dist/assets/media/images/2600x1200/bg-1.png');
            }
            .dark .hero-bg {
            background-image: url('static/metronic/tailwind/dist/assets/media/images/2600x1200/bg-1-dark.png');
            }
         </style>
         <div class="bg-center bg-cover bg-no-repeat hero-bg">
            <!-- Container -->
            <div class="kt-container-fixed">
               <div class="flex flex-col items-center gap-2 lg:gap-3.5 py-4 lg:pt-5 lg:pb-10">
                  <img class="rounded-full border-3 border-green-500 size-[100px] shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-1.png">
                  <div class="flex items-center gap-1.5">
                     <div class="text-lg leading-5 font-semibold text-mono">
                        Jenny Klabber
                     </div>
                     <span class="kt-badge kt-badge-sm kt-badge-primary kt-badge-outline">
                     verified
                     </span><span class="kt-badge kt-badge-sm kt-badge-destructive kt-badge-outline">
                     unverified
                     </span>
                  </div>
                  <div class="flex flex-wrap justify-center gap-1 lg:gap-4.5 text-sm">
                     <div class="flex gap-1.25 items-center">
                        <i class="ki-filled ki-abstract-41 text-muted-foreground text-sm">
                        </i>
                        <span class="text-secondary-foreground font-medium">
                        KeenThemes
                        </span>
                     </div>
                     <div class="flex gap-1.25 items-center">
                        <i class="ki-filled ki-geolocation text-muted-foreground text-sm">
                        </i>
                        <span class="text-secondary-foreground font-medium">
                        SF, Bay Area
                        </span>
                     </div>
                     <div class="flex gap-1.25 items-center">
                        <i class="ki-filled ki-sms text-muted-foreground text-sm">
                        </i>
                        <a class="text-secondary-foreground font-medium hover:text-primary" href="mailto: jenny@kteam.com">
                        jenny@kteam.com
                        </a>
                     </div>
                  </div>
                  </img>
               </div>
            </div>
            <!-- End of Container -->
         </div>
         <!-- Container -->
         <div class="kt-container-fixed">
            <div class="flex items-center flex-wrap md:flex-nowrap lg:items-end justify-between border-b border-b-border gap-3 lg:gap-6 mb-5 lg:mb-10">
               <div class="grid">
                  <div class="kt-scrollable-x-auto">
                     <div class="kt-menu gap-3" data-kt-menu="true">
                        <div class="kt-menu-item border-b-2 border-b-transparent kt-menu-item-active:border-b-primary kt-menu-item-here:border-b-primary">
                           <a class="kt-menu-link gap-1.5 pb-2 lg:pb-4 px-2" href="#">
                           <span class="kt-menu-title text-nowrap font-medium text-sm text-secondary-foreground kt-menu-item-active:text-primary kt-menu-item-active:font-semibold kt-menu-item-here:text-primary kt-menu-item-here:font-semibold kt-menu-item-show:text-primary kt-menu-link-hover:text-primary">
                           Overview
                           </span>
                           </a>
                        </div>
                        <div class="kt-menu-item border-b-2 border-b-transparent kt-menu-item-active:border-b-primary kt-menu-item-here:border-b-primary">
                           <a class="kt-menu-link gap-1.5 pb-2 lg:pb-4 px-2" href="manage-media.php">
                           <span class="kt-menu-title text-nowrap font-medium text-sm text-secondary-foreground kt-menu-item-active:text-primary kt-menu-item-active:font-semibold kt-menu-item-here:text-primary kt-menu-item-here:font-semibold kt-menu-item-show:text-primary kt-menu-link-hover:text-primary">
                           Manage Media
                           </span>
                           </a>
                        </div>
                        <div class="kt-menu-item border-b-2 border-b-transparent kt-menu-item-active:border-b-primary kt-menu-item-here:border-b-primary">
                           <a class="kt-menu-link gap-1.5 pb-2 lg:pb-4 px-2" href="connect-social-accounts.php">
                           <span class="kt-menu-title text-nowrap font-medium text-sm text-secondary-foreground kt-menu-item-active:text-primary kt-menu-item-active:font-semibold kt-menu-item-here:text-primary kt-menu-item-here:font-semibold kt-menu-item-show:text-primary kt-menu-link-hover:text-primary">
                           Manage Social Accounts
                           </span>
                           </a>
                        </div>
                        <div class="kt-menu-item border-b-2 border-b-transparent kt-menu-item-active:border-b-primary kt-menu-item-here:border-b-primary">
                           <a class="kt-menu-link gap-1.5 pb-2 lg:pb-4 px-2" href="add-achievement.php">
                           <span class="kt-menu-title text-nowrap font-medium text-sm text-secondary-foreground kt-menu-item-active:text-primary kt-menu-item-active:font-semibold kt-menu-item-here:text-primary kt-menu-item-here:font-semibold kt-menu-item-show:text-primary kt-menu-link-hover:text-primary">
                           Manage Achievements
                           </span>
                           </a>
                        </div>
                        <div class="kt-menu-item border-b-2 border-b-transparent kt-menu-item-active:border-b-primary kt-menu-item-here:border-b-primary">
                           <a class="kt-menu-link gap-1.5 pb-2 lg:pb-4 px-2" href="add-announcement.php">
                           <span class="kt-menu-title text-nowrap font-medium text-sm text-secondary-foreground kt-menu-item-active:text-primary kt-menu-item-active:font-semibold kt-menu-item-here:text-primary kt-menu-item-here:font-semibold kt-menu-item-show:text-primary kt-menu-link-hover:text-primary">
                           Manage Announcements
                           </span>
                           </a>
                        </div>
                        <div class="kt-menu-item border-b-2 border-b-transparent kt-menu-item-active:border-b-primary kt-menu-item-here:border-b-primary">
                           <a class="kt-menu-link gap-1.5 pb-2 lg:pb-4 px-2" href="managers-list.php">
                           <span class="kt-menu-title text-nowrap font-medium text-sm text-secondary-foreground kt-menu-item-active:text-primary kt-menu-item-active:font-semibold kt-menu-item-here:text-primary kt-menu-item-here:font-semibold kt-menu-item-show:text-primary kt-menu-link-hover:text-primary">
                           Managers List
                           </span>
                           </a>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="flex items-center justify-end grow lg:grow-0 lg:pb-4 gap-2.5 mb-3 lg:mb-0">
                  <button class="kt-btn kt-btn-primary" onclick="window.location='profile-claim.php'">
                  <i class="ki-filled ki-users">
                  </i>
                  Approve Claim
                  </button>
               </div>
            </div>
         </div>
         <!-- End of Container -->
         <!-- Container -->
         <div class="kt-container-fixed">
            <!-- begin: grid -->
            <div class="grid lg:grid-cols-2 gap-5 lg:gap-7.5 items-stretch">
               <div class="lg:col-span-1">
                  <div class="ovw-card">
                     <div class="ovw-title">PSI Snapshot</div>
                     <div class="ovw-psi-top">
                        <div class="ovw-psi-score-circle">
                           <div class="ovw-psi-score-text">8.7</div>
                           <div class="ovw-psi-sub">/10</div>
                        </div>
                        <div class="ovw-psi-list">
                           <p class="ovw-green">✔ Rank #50</p>
                           <p class="ovw-green">✔ Top 10% globally</p>
                           <p class="ovw-red">⬇ Moved down 2 spots</p>
                        </div>
                     </div>
                     <div class="ovw-chart-box">
                        <div class="ovw-chart-box">
                           <canvas id="ovwChart"></canvas>
                        </div>
                     </div>
                     <div class="ovw-bottom-stats">
                        <div class="ovw-stat-item">
                           <div class="ovw-stat-title">Top 5%</div>
                           <div style="font-size:12px;color:#777;">Overall Rank</div>
                        </div>
                        <div class="ovw-stat-item">
                           <div class="ovw-stat-title">Rank #1</div>
                           <div style="font-size:12px;color:#777;">Sports Cat.</div>
                        </div>
                        <div class="ovw-stat-item">
                           <div class="ovw-stat-title">+0.3</div>
                           <div style="font-size:12px;color:#777;">30-Day Change</div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="lg:col-span-1">
                  <div class="smps-card-uniq">
                     <div class="smps-score-header-uniq">
                        <span class="smps-meta-uniq">SOCIAL MEDIA POPULARITY SCORE</span>
                        <span class="smps-score-change-uniq"><i class="fas fa-arrow-down"></i> 0.3</span>
                     </div>
                     <div class="smps-score-main-uniq">SMPS: <span class="smps-score-num-uniq">64/100</span></div>
                     <div class="smps-icons-row-uniq">
                        <span class="smps-icon-uniq"><i class="fas fa-globe"></i> <i class="fas fa-wave-square fa-lg jdjhjsdf" style="color:#38a1f7; margin:0 10px;"></i></span>
                        <span class="smps-icon-uniq"><i class="fab fa-youtube"></i> <i class="fas fa-minus fa-lg jdjhjsdf" style="color:#cd7373; margin:0 10px;"></i></span>
                        <span class="smps-icon-uniq"><i class="fab fa-instagram"></i> <i class="fas fa-wave-square fa-lg jdjhjsdf" style="color:#38a1f7; margin:0 10px;"></i></span>
                        <span class="smps-icon-uniq"><i class="fab fa-facebook-f"></i> <i class="fas fa-minus fa-lg jdjhjsdf" style="color:#cd7373; margin:0 10px;"></i></span>
                        <span class="smps-icon-uniq"><i class="fab fa-x-twitter"></i> <i class="fas fa-minus fa-lg jdjhjsdf" style="color:#cd7373; margin:0 10px;"></i></span>
                        <span class="smps-icon-uniq"><i class="fab fa-linkedin-in"></i> <i class="fas fa-minus fa-lg jdjhjsdf" style="color:#cd7373; margin:0 10px;"></i></span>
                        <span class="smps-icon-uniq"><i class="fas fa-chart-line"></i> <i class="fas fa-minus fa-lg jdjhjsdf" style="color:#cd7373; margin:0 10px;"></i></span>
                     </div>
                     <div class="smps-reliability-row-uniq">
                        <div class="smps-reliability-pie-uniq">
                           <svg viewBox="0 0 36 36">
                              <circle class="reli-chart-bg-uniq" cx="18" cy="18" r="16" />
                              <path class="reli-chart-fg-uniq"
                                 d="M18 2
                                 a 16 16 0 0 1 0 32"
                                 />
                           </svg>
                           <span class="smps-reli-perc-uniq">34%</span>
                        </div>
                        <span class="smps-reli-label-uniq">Reliability</span>
                        <span class="smps-last-update-uniq">Last Updated: 24.11.25</span>
                     </div>
                     <div class="crypto-card">
                        <fieldset class="crypto-switch">
                           <div class="smps-radio-wrap-uniq">
                              <input type="radio" id="bitcoin" name="crypto" checked />
                              <label for="bitcoin">1D</label>
                              <input type="radio" id="ethereum" name="crypto" />
                              <label for="ethereum">1M</label>
                              <input type="radio" id="solana" name="crypto" />
                              <label for="solana">3M</label>
                              <input type="radio" id="tether" name="crypto" />
                              <label for="tether">6M</label>
                           </div>
                           <!-- <div class="slider"></div> -->
                        </fieldset>
                        <canvas id="cryptoChart" height="120"></canvas>
                     </div>
                     <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                     <div class="smps-metrics-row-uniq">
                        <div class="smps-metric-uniq">
                           <span class="smps-metric-main-uniq">Top 5%</span>
                           <span class="smps-metric-sub-uniq">Overall Rank</span>
                        </div>
                        <div class="smps-metric-uniq">
                           <span class="smps-metric-main-uniq">#1</span>
                           <span class="smps-metric-sub-uniq">Sports Category Rank</span>
                        </div>
                        <div class="smps-metric-uniq">
                           <span class="smps-metric-main-uniq">+0.3</span>
                           <span class="smps-metric-sub-uniq">30-Day Change</span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-5 lg:gap-7.5">
               <div class="col-span-1">
                  <div class="grid gap-5 lg:gap-7.5">
                     <div class="kt-card">
                        <div class="kt-card-header">
                           <h3 class="kt-card-title">
                              About
                           </h3>
                        </div>
                        <div class="kt-card-content pt-4 pb-3">
                           <table class="kt-table-auto">
                              <tbody>
                                 <tr>
                                    <td class="text-sm text-secondary-foreground pb-3.5 pe-3">
                                       Age
                                    </td>
                                    <td class="text-sm text-mono pb-3.5">
                                       32
                                    </td>
                                 </tr>
                                 <tr>
                                    <td class="text-sm text-secondary-foreground pb-3.5 pe-3">
                                       City:
                                    </td>
                                    <td class="text-sm text-mono pb-3.5">
                                       Amsterdam
                                    </td>
                                 </tr>
                                 <tr>
                                    <td class="text-sm text-secondary-foreground pb-3.5 pe-3">
                                       State:
                                    </td>
                                    <td class="text-sm text-mono pb-3.5">
                                       North Holland
                                    </td>
                                 </tr>
                                 <tr>
                                    <td class="text-sm text-secondary-foreground pb-3.5 pe-3">
                                       Country:
                                    </td>
                                    <td class="text-sm text-mono pb-3.5">
                                       Netherlands
                                    </td>
                                 </tr>
                                 <tr>
                                    <td class="text-sm text-secondary-foreground pb-3.5 pe-3">
                                       Postcode:
                                    </td>
                                    <td class="text-sm text-mono pb-3.5">
                                       1092 NL
                                    </td>
                                 </tr>
                                 <tr>
                                    <td class="text-sm text-secondary-foreground pb-3.5 pe-3">
                                       Phone:
                                    </td>
                                    <td class="text-sm text-mono pb-3.5">
                                       +31 6 1234 56 78
                                    </td>
                                 </tr>
                                 <tr>
                                    <td class="text-sm text-secondary-foreground pb-3.5 pe-3">
                                       Email:
                                    </td>
                                    <td class="text-sm text-mono pb-3.5">
                                       <a class="text-foreground hover:text-primary" href="#">
                                       jenny@ktstudio.com
                                       </a>
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                        </div>
                     </div>
                     <div class="kt-card">
                        <div class="kt-card-header">
                           <h3 class="kt-card-title">
                              All Following
                           </h3>
                        </div>
                        <div class="kt-card-content">
                           <div class="grid gap-y-5">
                              <div class="flex align-start gap-3.5">
                                 <img alt="" class="h-9" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/jira.svg"/>
                                 <div class="flex flex-col gap-1">
                                    <a class="text-sm font-medium text-primary leading-none hover:text-primary" href="#">
                                    Esprito Studios
                                    </a>
                                    <span class="text-sm font-medium text-mono">
                                    Senior Project Manager
                                    </span>
                                    <span class="text-xs text-secondary-foreground leading-none">
                                    2019 - Present
                                    </span>
                                 </div>
                              </div>
                              <div class="flex align-start gap-3.5">
                                 <img alt="" class="h-9" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/weave.svg"/>
                                 <div class="flex flex-col gap-1">
                                    <a class="text-sm font-medium text-primary leading-none hover:text-primary" href="#">
                                    Pesto Plus
                                    </a>
                                    <span class="text-sm font-medium text-mono">
                                    CRM Product Lead
                                    </span>
                                    <span class="text-xs text-secondary-foreground leading-none">
                                    2012 - 2019
                                    </span>
                                 </div>
                              </div>
                              <div class="flex align-start gap-3.5">
                                 <img alt="" class="h-9" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/perrier.svg"/>
                                 <div class="flex flex-col gap-1">
                                    <a class="text-sm font-medium text-primary leading-none hover:text-primary" href="#">
                                    Perrier Technologies
                                    </a>
                                    <span class="text-sm font-medium text-mono">
                                    UX Research
                                    </span>
                                    <span class="text-xs text-secondary-foreground leading-none">
                                    2010 - 2012
                                    </span>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <!-- <div class="kt-card-footer justify-center">
                           <a class="kt-link kt-link-underlined kt-link-dashed" href="../works.html">
                           Open to Work
                           </a>
                           </div> -->
                     </div>
                  </div>
               </div>
               <div class="col-span-2">
                  <div class="flex flex-col gap-5 lg:gap-7.5">
                     <div class="flex flex-col gap-5 lg:gap-7.5">
                        <div class="kt-card">
                           <div class="kt-card-header">
                              <h3 class="kt-card-title">
                                 Media Uploads
                              </h3>
                              <div class="kt-menu" data-kt-menu="true">
                                 <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                    <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                    <i class="ki-filled ki-dots-vertical text-lg">
                                    </i>
                                    </button>
                                    <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true">
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="../../account/home/settings-enterprise.html">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-setting-3">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Settings
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="../../account/members/import-members.html">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-some-files">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Import
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="../../account/activity.html">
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
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="px-3 py-1">
                              <div id="media_uploads_chart">
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-7.5">
                        <div class="kt-card">
                           <div class="kt-card-header gap-2">
                              <h3 class="kt-card-title">
                                 All Accounts
                              </h3>
                              <div class="kt-menu" data-kt-menu="true">
                                 <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                    <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                    <i class="ki-filled ki-dots-vertical text-lg">
                                    </i>
                                    </button>
                                    <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true">
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="../../account/activity.html">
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
                                                <a class="kt-menu-link" href="../../account/home/settings-sidebar.html">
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
                                                <a class="kt-menu-link" href="../../account/home/settings-sidebar.html">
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
                                                <a class="kt-menu-link" href="../../account/home/settings-sidebar.html">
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
                                          <a class="kt-menu-link" href="../../account/home/settings-enterprise.html">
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
                           <div class="kt-card-content">
                              <div class="flex flex-col gap-2 lg:gap-5">
                                 <div class="flex items-center gap-2">
                                    <div class="flex items-center grow gap-2.5">
                                       <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-3.png">
                                       <div class="flex flex-col">
                                          <a class="text-sm font-semibold text-mono hover:text-primary mb-px" href="#">
                                          Tyler Hero
                                          </a>
                                          <span class="text-xs font-semibold text-secondary-foreground">
                                          6 contributors
                                          </span>
                                       </div>
                                       </img>
                                    </div>
                                    <div class="kt-menu" data-kt-menu="true">
                                       <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                          <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                          <i class="ki-filled ki-dots-vertical text-lg">
                                          </i>
                                          </button>
                                          <div class="kt-menu-dropdown kt-menu-default w-full max-w-[175px]" data-kt-menu-dismiss="true">
                                             <div class="kt-menu-item">
                                                <a class="kt-menu-link" href="#">
                                                <span class="kt-menu-icon">
                                                <i class="ki-filled ki-document">
                                                </i>
                                                </span>
                                                <span class="kt-menu-title">
                                                Details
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
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="flex items-center gap-2">
                                    <div class="flex items-center grow gap-2.5">
                                       <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-1.png">
                                       <div class="flex flex-col">
                                          <a class="text-sm font-semibold text-mono hover:text-primary mb-px" href="#">
                                          Esther Howard
                                          </a>
                                          <span class="text-xs font-semibold text-secondary-foreground">
                                          29 contributors
                                          </span>
                                       </div>
                                       </img>
                                    </div>
                                    <div class="kt-menu" data-kt-menu="true">
                                       <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                          <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                          <i class="ki-filled ki-dots-vertical text-lg">
                                          </i>
                                          </button>
                                          <div class="kt-menu-dropdown kt-menu-default w-full max-w-[175px]" data-kt-menu-dismiss="true">
                                             <div class="kt-menu-item">
                                                <a class="kt-menu-link" href="#">
                                                <span class="kt-menu-icon">
                                                <i class="ki-filled ki-document">
                                                </i>
                                                </span>
                                                <span class="kt-menu-title">
                                                Details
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
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="flex items-center gap-2">
                                    <div class="flex items-center grow gap-2.5">
                                       <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-14.png">
                                       <div class="flex flex-col">
                                          <a class="text-sm font-semibold text-mono hover:text-primary mb-px" href="#">
                                          Cody Fisher
                                          </a>
                                          <span class="text-xs font-semibold text-secondary-foreground">
                                          34 contributors
                                          </span>
                                       </div>
                                       </img>
                                    </div>
                                    <div class="kt-menu" data-kt-menu="true">
                                       <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                          <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                          <i class="ki-filled ki-dots-vertical text-lg">
                                          </i>
                                          </button>
                                          <div class="kt-menu-dropdown kt-menu-default w-full max-w-[175px]" data-kt-menu-dismiss="true">
                                             <div class="kt-menu-item">
                                                <a class="kt-menu-link" href="#">
                                                <span class="kt-menu-icon">
                                                <i class="ki-filled ki-document">
                                                </i>
                                                </span>
                                                <span class="kt-menu-title">
                                                Details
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
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="flex items-center gap-2">
                                    <div class="flex items-center grow gap-2.5">
                                       <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-7.png">
                                       <div class="flex flex-col">
                                          <a class="text-sm font-semibold text-mono hover:text-primary mb-px" href="#">
                                          Arlene McCoy
                                          </a>
                                          <span class="text-xs font-semibold text-secondary-foreground">
                                          1 contributors
                                          </span>
                                       </div>
                                       </img>
                                    </div>
                                    <div class="kt-menu" data-kt-menu="true">
                                       <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                          <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                          <i class="ki-filled ki-dots-vertical text-lg">
                                          </i>
                                          </button>
                                          <div class="kt-menu-dropdown kt-menu-default w-full max-w-[175px]" data-kt-menu-dismiss="true">
                                             <div class="kt-menu-item">
                                                <a class="kt-menu-link" href="#">
                                                <span class="kt-menu-icon">
                                                <i class="ki-filled ki-document">
                                                </i>
                                                </span>
                                                <span class="kt-menu-title">
                                                Details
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
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <!-- <div class="kt-card-footer justify-center">
                              <a class="kt-link kt-link-underlined kt-link-dashed" href="../network.html">
                              All Accounts
                              </a>
                              </div> -->
                        </div>
                        <div class="kt-card">
                           <div class="kt-card-header">
                              <h3 class="kt-card-title">
                                 Overview
                              </h3>
                              <div class="kt-menu" data-kt-menu="true">
                                 <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                    <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                    <i class="ki-filled ki-dots-vertical text-lg">
                                    </i>
                                    </button>
                                    <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true">
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="../../account/home/settings-enterprise.html">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-setting-3">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Settings
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="../../account/members/import-members.html">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-some-files">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Import
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="../../account/activity.html">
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
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="kt-card-content flex justify-center items-center px-3 py-1">
                              <div id="contributions_chart">
                              </div>
                           </div>
                        </div>
                     </div>
                     <!-- Projects Table -->
                     <!-- End of Projects Table -->
                  </div>
               </div>
            </div>
            <div class="kt-card" style="margin-top:30px;">
               <div class="kt-card-header">
                  <h3 class="kt-card-title">
                     My Polls
                  </h3>
                  <div class="kt-menu" data-kt-menu="true">
                     <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                        <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                        <i class="ki-filled ki-dots-vertical text-lg">
                        </i>
                        </button>
                        <div class="kt-menu-dropdown kt-menu-default w-full max-w-[175px]" data-kt-menu-dismiss="true">
                           <div class="kt-menu-item">
                              <a class="kt-menu-link" href="../../account/home/settings-plain.html">
                              <span class="kt-menu-icon">
                              <i class="ki-filled ki-add-files">
                              </i>
                              </span>
                              <span class="kt-menu-title">
                              Add
                              </span>
                              </a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="kt-card-table kt-scrollable-x-auto">
                  <table class="kt-table table-fixed">
                     <thead>
                        <tr>
                           <th class="text-start w-52">
                              Polls List
                           </th>
                           <th class="w-56 text-end">
                              Progress
                           </th>
                           <th class="w-36 text-end">
                              People
                           </th>
                           <th class="w-36 text-end">
                              Due Date
                           </th>
                           <th class="w-16">
                           </th>
                        </tr>
                     </thead>
                     <tbody>
                        <tr>
                           <td class="text-start">
                              <a class="text-sm font-medium text-mono hover:text-primary" href="#">
                              Acme software development
                              </a>
                           </td>
                           <td>
                              <div class="kt-progress kt-progress-primary h-[4px]">
                                 <div class="kt-progress-indicator" style="width: 60%">
                                 </div>
                              </div>
                           </td>
                           <td>
                              <div class="flex justify-end rtl:justify-start shrink-0">
                                 <div class="flex -space-x-2">
                                    <div class="flex">
                                       <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-6" src="static/metronic/tailwind/dist/assets/media/avatars/300-4.png"/>
                                    </div>
                                    <div class="flex">
                                       <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-6" src="static/metronic/tailwind/dist/assets/media/avatars/300-1.png"/>
                                    </div>
                                    <div class="flex">
                                       <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-6" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png"/>
                                    </div>
                                    <div class="flex">
                                       <span class="relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-6 text-white ring-background bg-green-500">
                                       +3
                                       </span>
                                    </div>
                                 </div>
                              </div>
                           </td>
                           <td class="text-sm font-medium text-secondary-foreground text-end">
                              24 Aug, 2024
                           </td>
                           <td class="text-start">
                              <div class="kt-menu" data-kt-menu="true">
                                 <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                    <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                    <i class="ki-filled ki-dots-vertical text-lg">
                                    </i>
                                    </button>
                                    <div class="kt-menu-dropdown kt-menu-default w-full max-w-[175px]" data-kt-menu-dismiss="true">
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-search-list">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          View
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-separator">
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-pencil">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Edit
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-copy">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Make a copy
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-separator">
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-trash">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Remove
                                          </span>
                                          </a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr>
                           <td class="text-start">
                              <a class="text-sm font-medium text-mono hover:text-primary" href="#">
                              Strategic Partnership Deal
                              </a>
                           </td>
                           <td>
                              <div class="kt-progress h-[4px]">
                                 <div class="kt-progress-indicator" style="width: 100%">
                                 </div>
                              </div>
                           </td>
                           <td>
                              <div class="flex justify-end rtl:justify-start shrink-0">
                                 <div class="flex -space-x-2">
                                    <div class="flex">
                                       <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-6" src="static/metronic/tailwind/dist/assets/media/avatars/300-1.png"/>
                                    </div>
                                    <div class="flex">
                                       <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-6" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png"/>
                                    </div>
                                    <div class="flex">
                                       <span class="hover:z-5 relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-6 text-white ring-background bg-destructive">
                                       M
                                       </span>
                                    </div>
                                 </div>
                              </div>
                           </td>
                           <td class="text-sm font-medium text-secondary-foreground text-end">
                              10 Sep, 2024
                           </td>
                           <td class="text-start">
                              <div class="kt-menu" data-kt-menu="true">
                                 <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                    <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                    <i class="ki-filled ki-dots-vertical text-lg">
                                    </i>
                                    </button>
                                    <div class="kt-menu-dropdown kt-menu-default w-full max-w-[175px]" data-kt-menu-dismiss="true">
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-search-list">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          View
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-separator">
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-pencil">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Edit
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-copy">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Make a copy
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-separator">
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-trash">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Remove
                                          </span>
                                          </a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr>
                           <td class="text-start">
                              <a class="text-sm font-medium text-mono hover:text-primary" href="#">
                              Client Onboarding
                              </a>
                           </td>
                           <td>
                              <div class="kt-progress kt-progress-primary h-[4px]">
                                 <div class="kt-progress-indicator" style="width: 20%">
                                 </div>
                              </div>
                           </td>
                           <td>
                              <div class="flex justify-end rtl:justify-start shrink-0">
                                 <div class="flex -space-x-2">
                                    <div class="flex">
                                       <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-6" src="static/metronic/tailwind/dist/assets/media/avatars/300-20.png"/>
                                    </div>
                                    <div class="flex">
                                       <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-6" src="static/metronic/tailwind/dist/assets/media/avatars/300-7.png"/>
                                    </div>
                                 </div>
                              </div>
                           </td>
                           <td class="text-sm font-medium text-secondary-foreground text-end">
                              19 Sep, 2024
                           </td>
                           <td class="text-start">
                              <div class="kt-menu" data-kt-menu="true">
                                 <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                    <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                    <i class="ki-filled ki-dots-vertical text-lg">
                                    </i>
                                    </button>
                                    <div class="kt-menu-dropdown kt-menu-default w-full max-w-[175px]" data-kt-menu-dismiss="true">
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-search-list">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          View
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-separator">
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-pencil">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Edit
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-copy">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Make a copy
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-separator">
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-trash">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Remove
                                          </span>
                                          </a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr>
                           <td class="text-start">
                              <a class="text-sm font-medium text-mono hover:text-primary" href="#">
                              Widget Supply Agreement
                              </a>
                           </td>
                           <td>
                              <div class="kt-progress kt-progress-success h-[4px]">
                                 <div class="kt-progress-indicator" style="width: 100%">
                                 </div>
                              </div>
                           </td>
                           <td>
                              <div class="flex justify-end rtl:justify-start shrink-0">
                                 <div class="flex -space-x-2">
                                    <div class="flex">
                                       <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-6" src="static/metronic/tailwind/dist/assets/media/avatars/300-6.png"/>
                                    </div>
                                    <div class="flex">
                                       <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-6" src="static/metronic/tailwind/dist/assets/media/avatars/300-23.png"/>
                                    </div>
                                    <div class="flex">
                                       <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-6" src="static/metronic/tailwind/dist/assets/media/avatars/300-12.png"/>
                                    </div>
                                    <div class="flex">
                                       <span class="relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-6 text-primary-foreground ring-background bg-primary">
                                       +1
                                       </span>
                                    </div>
                                 </div>
                              </div>
                           </td>
                           <td class="text-sm font-medium text-secondary-foreground text-end">
                              5 May, 2024
                           </td>
                           <td class="text-start">
                              <div class="kt-menu" data-kt-menu="true">
                                 <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                    <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                    <i class="ki-filled ki-dots-vertical text-lg">
                                    </i>
                                    </button>
                                    <div class="kt-menu-dropdown kt-menu-default w-full max-w-[175px]" data-kt-menu-dismiss="true">
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-search-list">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          View
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-separator">
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-pencil">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Edit
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-copy">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Make a copy
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-separator">
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-trash">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Remove
                                          </span>
                                          </a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <tr>
                           <td class="text-start">
                              <a class="text-sm font-medium text-mono hover:text-primary" href="#">
                              Project X Redesign
                              </a>
                           </td>
                           <td>
                              <div class="kt-progress kt-progress-primary h-[4px]">
                                 <div class="kt-progress-indicator" style="width: 80%">
                                 </div>
                              </div>
                           </td>
                           <td>
                              <div class="flex justify-end rtl:justify-start shrink-0">
                                 <div class="flex -space-x-2">
                                    <div class="flex">
                                       <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-6" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png"/>
                                    </div>
                                    <div class="flex">
                                       <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-6" src="static/metronic/tailwind/dist/assets/media/avatars/300-15.png"/>
                                    </div>
                                    <div class="flex">
                                       <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-6" src="static/metronic/tailwind/dist/assets/media/avatars/300-18.png"/>
                                    </div>
                                    <div class="flex">
                                       <span class="relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-6 text-white ring-background bg-green-500">
                                       +2
                                       </span>
                                    </div>
                                 </div>
                              </div>
                           </td>
                           <td class="text-sm font-medium text-secondary-foreground text-end">
                              1 Feb, 2025
                           </td>
                           <td class="text-start">
                              <div class="kt-menu" data-kt-menu="true">
                                 <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                    <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                    <i class="ki-filled ki-dots-vertical text-lg">
                                    </i>
                                    </button>
                                    <div class="kt-menu-dropdown kt-menu-default w-full max-w-[175px]" data-kt-menu-dismiss="true">
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-search-list">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          View
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-separator">
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-pencil">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Edit
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-copy">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Make a copy
                                          </span>
                                          </a>
                                       </div>
                                       <div class="kt-menu-separator">
                                       </div>
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="#">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-trash">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          Remove
                                          </span>
                                          </a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </td>
                        </tr>
                     </tbody>
                  </table>
               </div>
               <div class="kt-card-footer justify-center">
                  <a class="kt-link kt-link-underlined kt-link-dashed" href="#">
                  All Polls
                  </a>
               </div>
            </div>
            <!-- end: grid -->
         </div>
         <!-- End of Container -->
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script src="static/metronic/tailwind/dist/assets/js/nextjs.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
      <!-- End of Scripts -->
   </body>
</html>