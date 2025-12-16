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
         <div class="sac-wrap">
            <div class="sac-header">Security & Access Control</div>
            <div class="sac-tabs-row">
               <div class="sac-tab sac-tab-active" onclick="showSACTab(0)">12.1 Admin Roles & Permissions</div>
               <div class="sac-tab" onclick="showSACTab(1)">12.2 Admin User Management</div>
               <div class="sac-tab" onclick="showSACTab(2)">12.3 Access Logs</div>
               <div class="sac-tab" onclick="showSACTab(3)">12.4 Security Policies</div>
            </div>
            <div class="sac-tab-contents">
               <!-- Tab 1 -->
               <div id="sac-tab0" class="sac-tab-panel sac-tab-active-panel">
                  <div class="sac-section">
                     <div class="sac-list-title">Role List</div>
                     <button class="sac-btn-primary" onclick="openSACPopup('create')">+ Create New Role</button>
                     <div class="sac-table">
                        <div class="sac-thead sac-row">
                           <div class="sac-cell wide">Role</div>
                           <div class="sac-cell">Users Assigned</div>
                           <div class="sac-cell">Permission Matrix</div>
                           <div class="sac-cell act">Action</div>
                        </div>
                        <div class="sac-trow sac-row">
                           <div class="sac-cell wide">Super Admin</div>
                           <div class="sac-cell">2</div>
                           <div class="sac-cell purple">Full System Access</div>
                           <div class="sac-cell act"><span class="sac-lock">Locked</span></div>
                        </div>
                        <div class="sac-trow sac-row">
                           <div class="sac-cell wide">Moderator</div>
                           <div class="sac-cell">5</div>
                           <div class="sac-cell orange">Moderation, Claims Read/Write</div>
                           <div class="sac-cell act"><button class="sac-btn-link" onclick="openSACPopup('edit')">Edit</button></div>
                        </div>
                     </div>
                  </div>
                  <div class="sac-section">
                     <div class="sac-list-title">Admin Accounts</div>
                     <div class="sac-accounts-row">
                        <div class="sac-acc-item">Admin User A (Super Admin) <button class="sac-btn-link red" onclick="openSACPopup('revoke')">Revoke</button></div>
                        <div class="sac-acc-item">Manager B (Moderator) <button class="sac-btn-link" onclick="openSACPopup('changeRole')">Change Role</button></div>
                     </div>
                  </div>
               </div>
               <!-- Tab 2 -->
               <div id="sac-tab1" class="sac-tab-panel">
                  <div class="sac-section">
                     <div class="sac-table">
                        <div class="sac-thead sac-row">
                           <div class="sac-cell wide">User ID</div>
                           <div class="sac-cell">Event</div>
                           <div class="sac-cell">IP Address</div>
                           <div class="sac-cell">Timestamp</div>
                        </div>
                        <div class="sac-trow sac-row">
                           <div class="sac-cell wide">USR-001</div>
                           <div class="sac-cell">Login Success</div>
                           <div class="sac-cell">103.1.2.3</div>
                           <div class="sac-cell">2023-11-25 10:35:00</div>
                        </div>
                        <div class="sac-trow sac-row">
                           <div class="sac-cell wide">USR-005</div>
                           <div class="sac-cell">Login Failure (Bad Password)</div>
                           <div class="sac-cell">201.5.6.7</div>
                           <div class="sac-cell">2023-11-25 10:32:00</div>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- Tab 3 -->
               <div id="sac-tab2" class="sac-tab-panel">
                  <div class="sac-empty-row">Access logs and audit events for all administrators.</div>
               </div>
               <!-- Tab 4 -->
               <div id="sac-tab3" class="sac-tab-panel">
                  <div class="sac-section">
                     <div class="sac-list-title">Security Policies</div>
                     <div class="sac-policies-card">
                        <div class="sac-policy-row">
                           <div>
                              <div class="sac-policy-label">Two-Factor Authentication (2FA)</div>
                              <div class="sac-policy-note">Mandate 2FA for all administrator accounts</div>
                           </div>
                           <button class="sac-toggle" onclick="openSACPopup('toggle2fa')"><span class="sac-toggle-knob"></span></button>
                        </div>
                        <div class="sac-policy-row">
                           <div class="sac-policy-label">Password & Session Policy</div>
                           <div class="sac-policy-meta">
                              <input class="sac-input" type="text" value="30" /> Session Timeout (minutes)
                              <select class="sac-select">
                                 <option>Strong (Alpha, Numeric, Symbol)</option>
                                 <option>Alpha + Numeric</option>
                                 <option>Any</option>
                              </select>
                           </div>
                           <button class="sac-btn-primary" onclick="openSACPopup('savePolicy')">Save Security Policies</button>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div id="sac-popup" class="sac-popup">
            <div class="sac-popup-content">
               <div id="sac-popup-title" class="sac-popup-title"></div>
               <div id="sac-popup-form" class="sac-popup-form"></div>
               <button onclick="closeSACPopup()" class="sac-popup-close">Close</button>
            </div>
         </div>
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script>
         let sacTab = 0;
         function showSACTab(tab){
         sacTab = tab;
         for(let i=0;i<4;i++){
         document.getElementById('sac-tab'+i).classList.remove('sac-tab-active-panel');
         document.querySelectorAll('.sac-tab')[i].classList.remove('sac-tab-active');
         }
         document.getElementById('sac-tab'+tab).classList.add('sac-tab-active-panel');
         document.querySelectorAll('.sac-tab')[tab].classList.add('sac-tab-active');
         }
         function openSACPopup(act){
         document.getElementById('sac-popup').classList.add('active');
         let titles=["Filter Roles","Filter Users","Filter Logs","Filter Policies"];
         if(act==='edit'){document.getElementById('sac-popup-title').textContent="Edit Role";}
         else if(act==='create'){document.getElementById('sac-popup-title').textContent="Create Role";}
         else if(act==='revoke'){document.getElementById('sac-popup-title').textContent="Revoke Admin";}
         else if(act==='changeRole'){document.getElementById('sac-popup-title').textContent="Change Role";}
         else if(act==='toggle2fa'){document.getElementById('sac-popup-title').textContent="Toggle 2FA";}
         else if(act==='savePolicy'){document.getElementById('sac-popup-title').textContent="Save Policy";}
         else{document.getElementById('sac-popup-title').textContent = titles[sacTab];}
         document.getElementById('sac-popup-form').innerHTML=
         act==='edit'?`
         <div><input class="sac-input" type="text" value="Moderator"></div>
         <button class="sac-btn-primary" style="margin-top:11px;">Save Changes</button>
         `:act==='create'?`
         <div><input class="sac-input" type="text" placeholder="Role Name"></div>
         <button class="sac-btn-primary" style="margin-top:11px;">Create Role</button>
         `:act==='revoke'?`
         <div><div style="font-size:16px;">Revoke admin account access?</div></div>
         <button class="sac-btn-primary" style="margin-top:11px;">Revoke</button>
         `:act==='changeRole'?`
         <div><input class="sac-input" type="text" value="Moderator"></div>
         <button class="sac-btn-primary" style="margin-top:11px;">Change Role</button>
         `:act==='toggle2fa'?`
         <div><div style="font-size:16px;">Toggle Two-Factor Authentication (2FA).</div></div>
         <button class="sac-btn-primary" style="margin-top:11px;">Toggle 2FA</button>
         `:act==='savePolicy'?`
         <div><div style="font-size:16px;">Save updated security policies?</div></div>
         <button class="sac-btn-primary" style="margin-top:11px;">Save Policy</button>
         `:`
         <div><input class="sac-input" type="text" placeholder="Search or filter"></div>
         <button class="sac-btn-primary" style="margin-top:11px;">Apply Filter</button>
         `;
         }
         function closeSACPopup(){document.getElementById('sac-popup').classList.remove('active');}
         
      </script>
      <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
      <!-- End of Scripts -->
   </body>
</html>