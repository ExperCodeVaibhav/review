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
      <div class="fixed z-20 hidden lg:flex items-stretch shrink-0 w-(--sidebar-width) bg-muted [--kt-drawer-enable:true] lg:[--kt-drawer-enable:false]" data-kt-drawer="true" data-kt-drawer-class="kt-drawer kt-drawer-start flex flex-row top-0 bottom-0" id="sidebar" data-kt-drawer-initialized="true">
         <!-- Sidebar Primary -->
         <div class="flex flex-col items-stretch shrink-0 gap-5 py-5 w-[70px] border-e border-input" id="sidebar_primary">
            <div class="hidden lg:flex items-center justify-center shrink-0" id="sidebar_primary_header">
               <a href="index.php">
               <img class="dark:hidden min-h-[30px]" src="static/metronic/tailwind/dist/assets/media/app/mini-logo-gray.svg">
               <img class="hidden dark:block min-h-[30px]" src="static/metronic/tailwind/dist/assets/media/app/mini-logo-gray-dark.svg">
               </a>
            </div>
            <div class="flex grow shrink-0" id="sidebar_primary_content">
               <div class="kt-scrollable-y-hover grow gap-2.5 shrink-0 flex ps-4 flex-col" data-kt-scrollable="true" data-kt-scrollable-dependencies="#sidebar_primary_header,#sidebar_primary_footer" data-kt-scrollable-height="auto" data-kt-scrollable-offset="80px" data-kt-scrollable-wrappers="#sidebar_primary_content" data-kt-scrollable-initialized="true" style="height: 491px;">
                  <a class="kt-btn kt-btn-icon kt-btn-ghost rounded-md size-9 border border-transparent hover:bg-background hover:[&amp;_i]:text-primary hover:border-border [.active&amp;]:bg-background [.active&amp;]:[&amp;_i]:text-primary [.active&amp;]:border-border" data-kt-tooltip="" data-kt-tooltip-placement="right" href="index.php" data-kt-tooltip-initialized="true">
                  <span class="kt-menu-icon">
                  <i class="ki-filled ki-chart-line-star text-lg">
                  </i>
                  </span>
                  <span class="kt-tooltip hidden" data-kt-tooltip-content="true" style="z-index: 100;">
                  Dashboard
                  </span>
                  </a>
                  <a class="kt-btn kt-btn-icon kt-btn-ghost rounded-md size-9 border border-transparent hover:bg-background hover:[&amp;_i]:text-primary hover:border-border [.active&amp;]:bg-background [.active&amp;]:[&amp;_i]:text-primary [.active&amp;]:border-border" data-kt-tooltip="" data-kt-tooltip-placement="right" href="profile.php" data-kt-tooltip-initialized="true">
                  <span class="kt-menu-icon">
                  <i class="ki-filled ki-profile-circle text-lg">
                  </i>
                  </span>
                  <span class="kt-tooltip hidden" data-kt-tooltip-content="true" style="z-index: 100;">
                  Profile
                  </span>
                  </a>
                  <a class="kt-btn kt-btn-icon kt-btn-ghost rounded-md size-9 border border-transparent hover:bg-background hover:[&amp;_i]:text-primary hover:border-border [.active&amp;]:bg-background [.active&amp;]:[&amp;_i]:text-primary [.active&amp;]:border-border" data-kt-tooltip="" data-kt-tooltip-placement="right" href="settings.php" data-kt-tooltip-initialized="true">
                  <span class="kt-menu-icon">
                  <i class="ki-filled ki-setting-2 text-lg">
                  </i>
                  </span>
                  <span class="kt-tooltip" data-kt-tooltip-content="true">
                  Account
                  </span>
                  </a>
                  <a class="kt-btn kt-btn-icon kt-btn-ghost rounded-md size-9 border border-transparent hover:bg-background hover:[&amp;_i]:text-primary hover:border-border [.active&amp;]:bg-background [.active&amp;]:[&amp;_i]:text-primary [.active&amp;]:border-border active" data-kt-tooltip="" data-kt-tooltip-placement="right" href="polls-analytics.php" data-kt-tooltip-initialized="true">
                  <span class="kt-menu-icon">
                  <i class="ki-filled ki-chart-pie-4 text-lg">
                  </i>
                  </span>
                  <span class="kt-tooltip" data-kt-tooltip-content="true">
                  My Polls
                  </span>
                  </a>
                  <a class="kt-btn kt-btn-icon kt-btn-ghost rounded-md size-9 border border-transparent hover:bg-background hover:[&amp;_i]:text-primary hover:border-border [.active&amp;]:bg-background [.active&amp;]:[&amp;_i]:text-primary [.active&amp;]:border-border" data-kt-tooltip="" data-kt-tooltip-placement="right" href="super-admin.php" data-kt-tooltip-initialized="true">
                  <span class="kt-menu-icon">
                  <i class="ki-filled ki-chart-line-star text-lg">
                  </i>
                  </span>
                  <span class="kt-tooltip" data-kt-tooltip-content="true">
                  Super Admin
                  </span>
                  </a>
               </div>
            </div>
            <div class="flex flex-col gap-5 items-center shrink-0" id="sidebar_primary_footer">
               <!-- User -->
               <div data-kt-dropdown="true" data-kt-dropdown-offset="10px, 10px" data-kt-dropdown-offset-rtl="-20px, 10px" data-kt-dropdown-placement="bottom-start" data-kt-dropdown-placement-rtl="bottom-end" data-kt-dropdown-trigger="click" data-kt-dropdown-initialized="true">
                  <div class="cursor-pointer shrink-0" data-kt-dropdown-toggle="true">
                     <img alt="" class="size-9 rounded-full shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png">
                  </div>
                  <div class="kt-dropdown-menu w-[250px]" data-kt-dropdown-menu="true">
                     <div class="flex items-center justify-between px-2.5 py-1.5 gap-1.5">
                        <div class="flex items-center gap-2">
                           <img alt="" class="size-9 shrink-0 rounded-full border-2 border-green-500" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png"/>
                           <div class="flex flex-col gap-1.5">
                              <span class="text-sm text-foreground font-semibold leading-none">
                              Cody Fisher
                              </span>
                              <a class="text-xs text-secondary-foreground hover:text-primary font-medium leading-none" href="profile.php">
                              Voter Profile
                              </a>
                           </div>
                        </div>
                        <span class="kt-badge kt-badge-sm kt-badge-primary kt-badge-outline">
                        verified
                        </span>
                     </div>
                     <div class="flex items-center justify-between px-2.5 py-1.5 gap-1.5">
                        <div class="flex items-center gap-2">
                           <img alt="" class="size-9 shrink-0 rounded-full border-2 border-green-500" src="https://randomuser.me/api/portraits/men/32.jpg"/>
                           <div class="flex flex-col gap-1.5">
                              <span class="text-sm text-foreground font-semibold leading-none">
                              Tyler Hero
                              </span>
                              <a class="text-xs text-secondary-foreground hover:text-primary font-medium leading-none" href="profile.php">
                              Public Profile
                              </a>
                           </div>
                        </div>
                        <span class="kt-badge kt-badge-sm kt-badge-destructive kt-badge-outline">
                        unverified
                        </span>
                     </div>
                     <div class="flex items-center justify-between px-2.5 py-1.5 gap-1.5">
                        <div class="flex items-center gap-2">
                           <img alt="" class="size-9 shrink-0 rounded-full border-2 border-green-500" src="https://randomuser.me/api/portraits/men/22.jpg"/>
                           <div class="flex flex-col gap-1.5">
                              <span class="text-sm text-foreground font-semibold leading-none">
                              Cody Fisher
                              </span>
                              <a class="text-xs text-secondary-foreground hover:text-primary font-medium leading-none" href="profile.php">
                              Business Profile
                              </a>
                           </div>
                        </div>
                        <span class="kt-badge kt-badge-sm kt-badge-primary kt-badge-outline">
                        verified
                        </span>
                     </div>
                     <div class="flex items-center justify-between px-2.5 py-1.5 gap-1.5">
                        <div class="flex items-center gap-2">
                           <img alt="" class="size-9 shrink-0 rounded-full border-2 border-green-500" src="https://randomuser.me/api/portraits/women/10.jpg"/>
                           <div class="flex flex-col gap-1.5">
                              <span class="text-sm text-foreground font-semibold leading-none">
                              Arlene McCoy
                              </span>
                              <a class="text-xs text-secondary-foreground hover:text-primary font-medium leading-none" href="profile.php">
                              Personal Profile
                              </a>
                           </div>
                        </div>
                        <span class="kt-badge kt-badge-sm kt-badge-destructive kt-badge-outline">
                        unverified
                        </span>
                     </div>
                     <ul class="kt-dropdown-menu-sub">
                        <li>
                           <div class="kt-dropdown-menu-separator">
                           </div>
                        </li>
                        <li>
                           <a class="kt-dropdown-menu-link" href="../index.php">
                           <i class="ki-filled ki-category text-lg"></i>
                           Back To Website
                           </a>
                        </li>
                        <li>
                           <a class="kt-dropdown-menu-link" href="sign-in.php">
                           <i class="ki-filled ki-exit-right text-lg"></i>
                           Log Out
                           </a>
                        </li>
                        <li>
                           <div class="kt-dropdown-menu-separator">
                           </div>
                        </li>
                     </ul>
                     <div class="px-2.5 pt-1.5 mb-2.5 flex flex-col gap-3.5">
                        <div class="flex items-center gap-2 justify-between">
                           <span class="flex items-center gap-2">
                           <i class="ki-filled ki-moon text-base text-muted-foreground">
                           </i>
                           <span class="font-medium text-2sm">
                           Dark Mode
                           </span>
                           </span>
                           <input class="kt-switch" data-kt-theme-switch-state="dark" data-kt-theme-switch-toggle="true" name="check" type="checkbox" value="1"/>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- End of User -->
            </div>
         </div>
         <!-- End of Sidebar Primary -->
         <!-- Sidebar Secondary -->
         <div class="flex items-stretch grow shrink-0 justify-center ps-1.5 my-5 me-1.5" id="sidebar_secondary">
            <div class="kt-scrollable-y-auto grow" data-kt-scrollable="true" data-kt-scrollable-height="auto" data-kt-scrollable-offset="0px" data-kt-scrollable-wrappers="#sidebar_secondary" data-kt-scrollable-initialized="true" style="height: 695px;">
               <div class="flex flex-col gap-7.5 px-2">
                  <!-- Dropdown -->
                  <div class="kt-menu kt-menu-default p-0 w-full px-2" data-kt-menu="true">
                     <div class="kt-menu-item w-full px-0.5" data-kt-menu-item-offset="-4px, 0" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="hover">
                        <button class="kt-menu-toggle w-full kt-btn kt-btn-outline justify-between flex-nowrap">
                        <span class="flex items-center gap-1.5">
                        <i class="ki-filled ki-code text-base!">
                        </i>
                        SMPS Admin
                        </span>
                        </button>
                     </div>
                  </div>
                  <!-- End of Dropdown -->
                  <!-- Menu -->
                  <div class="kt-menu flex-col gap-5" data-kt-menu="true">
                     <div class="flex flex-col gap-px">
                        <div class="kt-menu-item active" data-target="smps0">
                           <a class="kt-menu-link py-2 px-2.5 rounded-md border border-transparent kt-menu-item-active:border-border kt-menu-item-active:bg-background kt-menu-link-hover:bg-background kt-menu-link-hover:border-border">
                           <span class="kt-menu-icon">
                           <i class="ki-filled ki-">
                           </i>
                           </span>
                           <span class="kt-menu-title text-sm text-foreground kt-menu-item-active:font-medium kt-menu-item-active:text-primary kt-menu-link-hover:text-primary">
                           Overview (Dashboard)
                           </span>
                           </a>
                        </div>
                        <div class="kt-menu-item" data-target="smps1">
                           <a class="kt-menu-link py-2 px-2.5 rounded-md border border-transparent kt-menu-item-active:border-border kt-menu-item-active:bg-background kt-menu-link-hover:bg-background kt-menu-link-hover:border-border">
                           <span class="kt-menu-icon">
                           <i class="ki-filled ki-">
                           </i>
                           </span>
                           <span class="kt-menu-title text-sm text-foreground kt-menu-item-active:font-medium kt-menu-item-active:text-primary kt-menu-link-hover:text-primary">
                           Profiles SMPS List
                           </span>
                           </a>
                        </div>
                        <div class="kt-menu-item" data-target="smps2">
                           <a class="kt-menu-link py-2 px-2.5 rounded-md border border-transparent kt-menu-item-active:border-border kt-menu-item-active:bg-background kt-menu-link-hover:bg-background kt-menu-link-hover:border-border">
                           <span class="kt-menu-icon">
                           <i class="ki-filled ki-">
                           </i>
                           </span>
                           <span class="kt-menu-title text-sm text-foreground kt-menu-item-active:font-medium kt-menu-item-active:text-primary kt-menu-link-hover:text-primary">
                           Platforms (Config)
                           </span>
                           </a>
                        </div>
                        <div class="kt-menu-item" data-target="smps3">
                           <a class="kt-menu-link py-2 px-2.5 rounded-md border border-transparent kt-menu-item-active:border-border kt-menu-item-active:bg-background kt-menu-link-hover:bg-background kt-menu-link-hover:border-border">
                           <span class="kt-menu-icon">
                           <i class="ki-filled ki-">
                           </i>
                           </span>
                           <span class="kt-menu-title text-sm text-foreground kt-menu-item-active:font-medium kt-menu-item-active:text-primary kt-menu-link-hover:text-primary">
                           Data Jobs / Syncs
                           </span>
                           </a>
                        </div>
                        <div class="kt-menu-item" data-target="smps4">
                           <a class="kt-menu-link py-2 px-2.5 rounded-md border border-transparent kt-menu-item-active:border-border kt-menu-item-active:bg-background kt-menu-link-hover:bg-background kt-menu-link-hover:border-border">
                           <span class="kt-menu-icon">
                           <i class="ki-filled ki-">
                           </i>
                           </span>
                           <span class="kt-menu-title text-sm text-foreground kt-menu-item-active:font-medium kt-menu-item-active:text-primary kt-menu-link-hover:text-primary">
                           Confidence & Flags <br> (Anomalies)
                           </span>
                           </a>
                        </div>
                        <div class="kt-menu-item" data-target="smps5">
                           <a class="kt-menu-link py-2 px-2.5 rounded-md border border-transparent kt-menu-item-active:border-border kt-menu-item-active:bg-background kt-menu-link-hover:bg-background kt-menu-link-hover:border-border">
                           <span class="kt-menu-icon">
                           <i class="ki-filled ki-">
                           </i>
                           </span>
                           <span class="kt-menu-title text-sm text-foreground kt-menu-item-active:font-medium kt-menu-item-active:text-primary kt-menu-link-hover:text-primary">
                           Mapping & Weighting
                           </span>
                           </a>
                        </div>
                        <div class="kt-menu-item" data-target="smps6">
                           <a class="kt-menu-link py-2 px-2.5 rounded-md border border-transparent kt-menu-item-active:border-border kt-menu-item-active:bg-background kt-menu-link-hover:bg-background kt-menu-link-hover:border-border">
                           <span class="kt-menu-icon">
                           <i class="ki-filled ki-">
                           </i>
                           </span>
                           <span class="kt-menu-title text-sm text-foreground kt-menu-item-active:font-medium kt-menu-item-active:text-primary kt-menu-link-hover:text-primary">
                           Reports & Exports
                           </span>
                           </a>
                        </div>
                        <div class="kt-menu-item" data-target="smps7">
                           <a class="kt-menu-link py-2 px-2.5 rounded-md border border-transparent kt-menu-item-active:border-border kt-menu-item-active:bg-background kt-menu-link-hover:bg-background kt-menu-link-hover:border-border">
                           <span class="kt-menu-icon">
                           <i class="ki-filled ki-">
                           </i>
                           </span>
                           <span class="kt-menu-title text-sm text-foreground kt-menu-item-active:font-medium kt-menu-item-active:text-primary kt-menu-link-hover:text-primary">
                           Integrations & API Keys
                           </span>
                           </a>
                        </div>
                        <div class="kt-menu-item" data-target="smps8">
                           <a class="kt-menu-link py-2 px-2.5 rounded-md border border-transparent kt-menu-item-active:border-border kt-menu-item-active:bg-background kt-menu-link-hover:bg-background kt-menu-link-hover:border-border">
                           <span class="kt-menu-icon">
                           <i class="ki-filled ki-">
                           </i>
                           </span>
                           <span class="kt-menu-title text-sm text-foreground kt-menu-item-active:font-medium kt-menu-item-active:text-primary kt-menu-link-hover:text-primary">
                           Audit Log
                           </span>
                           </a>
                        </div>
                     </div>
                  </div>
                  <!-- End of Menu -->
               </div>
            </div>
         </div>
         <!-- End of Sidebar Secondary-->
      </div>
      <!-- End of Sidebar -->
      <?php include('sidebar.php'); ?>
      <?php include('header.php'); ?>
      <!-- Content -->
      <main class="grow pt-5" id="content" role="content">
         <div class="ch-wrap">
            <div class="ch-header">Communication Hub</div>
            <div class="ch-tabs-row">
               <div class="ch-tab ch-tab-active" onclick="showCHTab(0)">System Broadcasts</div>
               <div class="ch-tab" onclick="showCHTab(1)">Email Templates</div>
               <div class="ch-tab" onclick="showCHTab(2)">Notification Triggers</div>
            </div>
            <div class="ch-tab-contents">
               <!-- System Broadcasts -->
               <div id="ch-tab0" class="ch-tab-panel ch-tab-active-panel">
                  <div class="ch-card ch-broadcast">
                     <div class="ch-sec-title">Send System-Wide Alert</div>
                     <div class="ch-form-row">
                        <label>Message Title</label>
                        <input class="ch-input" type="text" placeholder="e.g., Scheduled Maintenance" />
                     </div>
                     <div class="ch-form-row">
                        <label>Message Content</label>
                        <textarea class="ch-textarea" placeholder="Details of the update or alert."></textarea>
                     </div>
                     <button class="ch-btn ch-broadcast-btn" onclick="openCHPopup('send')">Send Broadcast</button>
                  </div>
               </div>
               <!-- Email Templates -->
               <div id="ch-tab1" class="ch-tab-panel">
                  <div class="ch-empty-row">Template editor for automated system emails (e.g., Claim Approval).</div>
               </div>
               <!-- Notification Triggers -->
               <div id="ch-tab2" class="ch-tab-panel">
                  <div class="ch-empty-row">Configure rules for in-app notifications (e.g., New Poll Created).</div>
               </div>
            </div>
         </div>
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script>
         let chTab = 0;
         function showCHTab(tab){
         chTab = tab;
         for(let i=0;i<3;i++){
         document.getElementById('ch-tab'+i).classList.remove('ch-tab-active-panel');
         document.querySelectorAll('.ch-tab')[i].classList.remove('ch-tab-active');
         }
         document.getElementById('ch-tab'+tab).classList.add('ch-tab-active-panel');
         document.querySelectorAll('.ch-tab')[tab].classList.add('ch-tab-active');
         }
         function openCHPopup(act){
         document.getElementById('ch-popup').classList.add('active');
         let titles = ["Filter Broadcasts", "Filter Templates", "Filter Triggers"];
         if(act==='send'){document.getElementById('ch-popup-title').textContent="Send Broadcast";}
         else if(chTab===0){document.getElementById('ch-popup-title').textContent=titles[0];}
         else if(chTab===1){document.getElementById('ch-popup-title').textContent=titles[1];}
         else if(chTab===2){document.getElementById('ch-popup-title').textContent=titles[2];}
         document.getElementById('ch-popup-form').innerHTML=
         act==='send'?`
         <div><div style="font-size:16px;">Broadcast message sent (mockup).</div></div>
         <button class="ch-btn" style="margin-top:10px;">Close</button>
         `:`
         <div><input class="ch-input" type="text" placeholder="Search or filter"></div>
         <button class="ch-btn" style="margin-top:10px;">Apply Filter</button>
         `;
         }
         function closeCHPopup(){document.getElementById('ch-popup').classList.remove('active');}
         
      </script>
      <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
      <!-- End of Scripts -->
   </body>
</html>