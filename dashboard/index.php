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
      <div id="popupContributorsOverlay" class="popup-contributors-overlay">
         <div class="popup-contributors-content">
            <h2 class="popup-contributors-heading">Switch Account</h2>
            <ul class="popup-contributors-list">
               <li class="popup-contributor" onclick="hidePopupContributors()">
                  <img src="https://randomuser.me/api/portraits/men/32.jpg" class="popup-contributor-avatar" alt="Profile 1">
                  <div class="popup-contributor-info">
                     <span class="popup-contributor-name">Tyler Hero</span>
                     <span class="popup-contributor-count">Voter Profile</span>
                  </div>
               </li>
               <li class="popup-contributor" onclick="hidePopupContributors()">
                  <img src="https://randomuser.me/api/portraits/women/44.jpg" class="popup-contributor-avatar" alt="Profile 2">
                  <div class="popup-contributor-info">
                     <span class="popup-contributor-name">Esther Howard</span>
                     <span class="popup-contributor-count">Public Profile</span>
                  </div>
               </li>
               <li class="popup-contributor" onclick="hidePopupContributors()">
                  <img src="https://randomuser.me/api/portraits/men/22.jpg" class="popup-contributor-avatar" alt="Profile 3">
                  <div class="popup-contributor-info">
                     <span class="popup-contributor-name">Cody Fisher</span>
                     <span class="popup-contributor-count">Business Profile</span>
                  </div>
               </li>
               <li class="popup-contributor" onclick="hidePopupContributors()">
                  <img src="https://randomuser.me/api/portraits/women/10.jpg" class="popup-contributor-avatar" alt="Profile 4">
                  <div class="popup-contributor-info">
                     <span class="popup-contributor-name">Arlene McCoy</span>
                     <span class="popup-contributor-count">Personal Profile</span>
                  </div>
               </li>
            </ul>
         </div>
      </div>
      <!-- Main -->
      <div class="flex grow">
      <?php include('sidebar.php'); ?> 
      <?php include('header.php'); ?>
      <!-- Content -->
      <main class="grow pt-5" id="content" role="content">
         <!-- Container -->
         <div class="kt-container-fixed" id="contentContainer">
         </div>
         <!-- End of Container -->
         <!-- Container -->
         <div class="kt-container-fixed">
            <div class="flex flex-wrap items-center lg:items-end justify-between gap-5 pb-7.5">
               <div class="flex flex-col justify-center gap-2">
                  <h1 class="text-xl font-medium leading-none text-mono">
                     Dashboard
                  </h1>
                  <div class="flex items-center gap-2 text-sm font-normal text-secondary-foreground">
                     Central Hub for Personal Customization
                  </div>
               </div>
               <div class="flex items-center gap-2.5">
                  <a class="kt-btn kt-btn-outline" href="profile.php">
                  View Profile
                  </a>
               </div>
            </div>
         </div>
         <!-- End of Container -->
         <!-- Container -->
         <div class="container mnbhsdhsgjsfsdf">
            <div class="row">
               <div class="col-lg-2 col-6 mb-4">
                  <div class="dashboard-card" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/2600x1600/bg-3.png');">
                     <img src="https://cdn-icons-png.flaticon.com/512/1280/1280177.png" class="icon">
                     <div class="card-value">9.3k</div>
                     <div class="card-label">My Polls</div>
                  </div>
               </div>
               <div class="col-lg-2 col-6 mb-4">
                  <div class="dashboard-card" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/2600x1600/bg-3.png');">
                     <img src="https://static.thenounproject.com/png/1480869-200.png" class="icon">
                     <div class="card-value">24k</div>
                     <div class="card-label">My Polls Vote</div>
                  </div>
               </div>
               <div class="col-lg-2 col-6 mb-4">
                  <div class="dashboard-card" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/2600x1600/bg-3.png');">
                     <img src="https://cdn-icons-png.flaticon.com/512/5951/5951752.png" class="icon">
                     <div class="card-value">608</div>
                     <div class="card-label">All Accounts Profile</div>
                  </div>
               </div>
               <div class="col-lg-2 col-6 mb-4">
                  <div class="dashboard-card" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/2600x1600/bg-3.png');">
                     <img src="https://cdn-icons-png.flaticon.com/512/3893/3893258.png" class="icon">
                     <div class="card-value">2.5k</div>
                     <div class="card-label">My Following</div>
                  </div>
               </div>
               <div class="col-lg-2 col-6 mb-4">
                  <div class="dashboard-card" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/2600x1600/bg-3.png');">
                     <img src="https://cdn-icons-png.flaticon.com/512/9485/9485846.png" class="icon">
                     <div class="card-value">2.5k</div>
                     <div class="card-label">Total Users</div>
                  </div>
               </div>
               <div class="col-lg-2 col-6 mb-4">
                  <div class="dashboard-card" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/2600x1600/bg-3.png');">
                     <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRKwk-hJUiiDOt3U95KtcYdn97g_0r6qKs57Q&s" class="icon">
                     <div class="card-value">2.5k</div>
                     <div class="card-label">All Managers</div>
                  </div>
               </div>
               <!-- Repeat above block for each dashboard item below -->
               <div class="col-lg-2 col-6 mb-4">
                  <div class="dashboard-card" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/2600x1600/bg-3.png');">
                     <img src="https://cdn4.iconfinder.com/data/icons/business-marketing-and-management-round/128/1-512.png" class="icon">
                     <div class="card-value">2.5k</div>
                     <div class="card-label">All Announcement</div>
                  </div>
               </div>
               <div class="col-lg-2 col-6 mb-4">
                  <div class="dashboard-card" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/2600x1600/bg-3.png');">
                     <img src="https://cdn-icons-png.flaticon.com/512/1055/1055644.png" class="icon">
                     <div class="card-value">2.5k</div>
                     <div class="card-label">Total Reports</div>
                  </div>
               </div>
               <div class="col-lg-2 col-6 mb-4">
                  <div class="dashboard-card" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/2600x1600/bg-3.png');">
                     <img src="https://cdn-icons-png.flaticon.com/512/10295/10295601.png" class="icon">
                     <div class="card-value">2.5k</div>
                     <div class="card-label">Total Complains</div>
                  </div>
               </div>
               <div class="col-lg-2 col-6 mb-4">
                  <div class="dashboard-card" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/2600x1600/bg-3.png');">
                     <img src="https://cdn-icons-png.flaticon.com/512/8434/8434467.png" class="icon">
                     <div class="card-value">2.5k</div>
                     <div class="card-label">All Verification List</div>
                  </div>
               </div>
               <div class="col-lg-2 col-6 mb-4">
                  <div class="dashboard-card" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/2600x1600/bg-3.png');">
                     <img src="https://static.vecteezy.com/system/resources/thumbnails/047/309/930/small/verified-badge-profile-icon-png.png" class="icon">
                     <div class="card-value">2.5k</div>
                     <div class="card-label">All Verified Accounts</div>
                  </div>
               </div>
               <div class="col-lg-2 col-6 mb-4">
                  <div class="dashboard-card" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/2600x1600/bg-3.png');">
                     <img src="https://cdn3d.iconscout.com/3d/premium/thumb/unverified-security-3d-icon-png-download-7516457.png" class="icon">
                     <div class="card-value">2.5k</div>
                     <div class="card-label">Unverified Accounts</div>
                  </div>
               </div>
            </div>
         </div>
         <div class="kt-container-fixed">
            <div class="grid gap-5 lg:gap-7.5">
               <!-- begin: grid -->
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
               <!-- end: grid -->
               <!-- Container -->
               <div class="">
                  <div class="grid gap-5 lg:gap-7.5">
                     <div class="kt-card kt-card-grid min-w-full">
                        <div class="kt-card-header py-5 flex-wrap gap-2">
                           <h3 class="kt-card-title">
                              Trending Profiles
                           </h3>
                           <div class="flex items-center gap-6">
                              <label class="kt-input" style="display: flex;" >
                              <i class="ki-filled ki-magnifier">
                              </i>
                              <input data-kt-datatable-search="#team_members_table" placeholder="Search users" type="text" value="" />
                              </label>
                              <label class="kt-label whitespace-nowrap">
                              Active Users
                              <input class="kt-switch kt-switch-sm" name="check" type="checkbox" value="1"/>
                              </label>
                           </div>
                        </div>
                        <div class="kt-card-content">
                           <div class="grid" data-kt-datatable="true" data-kt-datatable-page-size="10" id="team_members_table">
                              <div class="kt-scrollable-x-auto">
                                 <table class="kt-table kt-table-border" data-kt-datatable-table="true" id="members_table">
                                    <thead>
                                       <tr>
                                          <th class="w-[60px] text-center">
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-check="true" type="checkbox">
                                             </input>
                                          </th>
                                          <th class="min-w-[300px]">
                                             <span class="kt-table-col">
                                             <span class="kt-table-col-label">
                                             Member
                                             </span>
                                             <span class="kt-table-col-sort">
                                             </span>
                                             </span>
                                          </th>
                                          <th class="text-secondary-foreground font-normal min-w-[220px]">
                                             Roles
                                          </th>
                                          <th class="min-w-[165px]">
                                             <span class="kt-table-col">
                                             <span class="kt-table-col-label">
                                             Location
                                             </span>
                                             <span class="kt-table-col-sort">
                                             </span>
                                             </span>
                                          </th>
                                          <th class="min-w-[165px]">
                                             <span class="kt-table-col">
                                             <span class="kt-table-col-label">
                                             Status
                                             </span>
                                             <span class="kt-table-col-sort">
                                             </span>
                                             </span>
                                          </th>
                                          <th class="min-w-[165px]">
                                             <span class="kt-table-col">
                                             <span class="kt-table-col-label">
                                             Recent activity
                                             </span>
                                             <span class="kt-table-col-sort">
                                             </span>
                                             </span>
                                          </th>
                                          <th class="w-[60px]">
                                          </th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <tr>
                                          <td class="text-center">
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="1"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-3.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Tyler Hero
                                                   </a>
                                                   <span class="text-xs text-secondary-foreground font-normal">
                                                   26 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex flex-wrap gap-2.5 mb-2">
                                                <span class="kt-badge kt-badge-outline">
                                                Admin
                                                </span>
                                                <span class="kt-badge kt-badge-outline">
                                                Support
                                                </span>
                                                <span class="kt-badge kt-badge-outline">
                                                Editor
                                                </span>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/estonia.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Estonia
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge kt-badge-outline kt-badge-success">
                                             Active
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Current session
                                          </td>
                                          <td class="w-[60px]">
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
                                                      <div class="kt-menu-item">
                                                         <a class="kt-menu-link" href="#">
                                                         <span class="kt-menu-icon">
                                                         <i class="ki-filled ki-file-up">
                                                         </i>
                                                         </span>
                                                         <span class="kt-menu-title">
                                                         Export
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
                                          <td class="text-center">
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="2"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Esther Howard
                                                   </a>
                                                   <span class="text-xs text-secondary-foreground font-normal">
                                                   639 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex flex-wrap gap-2.5 mb-2">
                                                <span class="kt-badge kt-badge-outline">
                                                Chat
                                                </span>
                                                <span class="kt-badge kt-badge-outline">
                                                Tester
                                                </span>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/malaysia.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Malaysia
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge kt-badge-outline kt-badge-warning">
                                             Pending
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             -
                                          </td>
                                          <td class="w-[60px]">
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
                                                      <div class="kt-menu-item">
                                                         <a class="kt-menu-link" href="#">
                                                         <span class="kt-menu-icon">
                                                         <i class="ki-filled ki-file-up">
                                                         </i>
                                                         </span>
                                                         <span class="kt-menu-title">
                                                         Export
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
                                          <td class="text-center">
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="3"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-11.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Jacob Jones
                                                   </a>
                                                   <span class="text-xs text-secondary-foreground font-normal">
                                                   125 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex flex-wrap gap-2.5 mb-2">
                                                <span class="kt-badge kt-badge-outline">
                                                Visitor
                                                </span>
                                                <span class="kt-badge kt-badge-outline">
                                                Developer
                                                </span>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/ukraine.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Ukraine
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge kt-badge-outline kt-badge-primary">
                                             Active
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Today, 9:53 am
                                          </td>
                                          <td class="w-[60px]">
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
                                                      <div class="kt-menu-item">
                                                         <a class="kt-menu-link" href="#">
                                                         <span class="kt-menu-icon">
                                                         <i class="ki-filled ki-file-up">
                                                         </i>
                                                         </span>
                                                         <span class="kt-menu-title">
                                                         Export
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
                              <div class="kt-card-footer justify-center md:justify-between flex-col md:flex-row gap-5 text-secondary-foreground text-sm font-medium">
                                 <div class="flex items-center gap-2 order-2 md:order-1">
                                    Show
                                    <select class="kt-select w-16" data-kt-datatable-size="true" data-kt-select="" name="perpage">
                                    </select>
                                    per page
                                 </div>
                                 <div class="flex items-center gap-4 order-1 md:order-2">
                                    <span data-kt-datatable-info="true">
                                    </span>
                                    <div class="kt-datatable-pagination" data-kt-datatable-pagination="true">
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- End of Container -->
               <!-- Container -->
               <div class="kt-container-fixed">
                  <div class="flex flex-wrap items-center lg:items-end justify-between gap-5">
                     <div class="flex flex-col justify-center gap-2">
                        <h1 class="text-xl font-medium leading-none text-mono">
                           Recent Activity Feed
                        </h1>
                     </div>
                     <div class="flex items-center gap-2.5">
                        <a class="kt-btn kt-btn-outline" href="create-new-polls.php">
                        Create New Poll
                        </a>
                        <a class="kt-btn kt-btn-sm kt-btn-primary" href="#">
                        Create  Ad
                        </a>
                     </div>
                  </div>
               </div>
               <div class="grid lg:grid-cols-3 gap-5 lg:gap-7.5 items-stretch">
                  <div class="lg:col-span-1">
                     <div class="kt-card h-full">
                        <div class="kt-card-header">
                           <h3 class="kt-card-title">
                              Claims
                           </h3>
                           <div class="kt-menu" data-kt-menu="true">
                              <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                 <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                 <i class="ki-filled ki-dots-vertical text-lg">
                                 </i>
                                 </button>
                                 <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true">
                                    <div class="kt-menu-item">
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="profile-claim.php">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-search-list">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          View
                                          </span>
                                          </a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="kt-card-content flex flex-col gap-4 p-5  lg:pt-4">
                           <div class="kt-card min-w-full">
                              <div class="kt-card-table kt-scrollable-x-auto">
                                 <div class="kt-scrollable-auto">
                                    <table class="kt-table align-middle text-sm text-secondary-foreground">
                                       <tr class="bg-accent/50">
                                          <th class="text-start font-normal min-w-48 py-2.5">
                                             Name
                                          </th>
                                          <th class="text-end font-normal min-w-20 py-2.5">
                                             Joint Links
                                          </th>
                                          <th class="text-end font-normal min-w-20 py-2.5">
                                             Status
                                          </th>
                                          <th class="min-w-16">
                                          </th>
                                       </tr>
                                       <tr>
                                          <td>
                                             <div class="flex items-center grow gap-2.5">
                                                <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-3.png">
                                                <div class="flex flex-col gap-1">
                                                   <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                                   Tyler Hero
                                                   </a>
                                                   <span class="text-xs font-normal text-secondary-foreground leading-3">
                                                   26 connections
                                                   </span>
                                                </div>
                                                </img>
                                             </div>
                                          </td>
                                          <td class="py-2 text-end">
                                             6
                                          </td>
                                          <td class="py-2 text-end">
                                             <button class="kt-btn kt-btn-sm kt-btn-icon kt-btn-primary kt-btn-outline rounded-full active">
                                             <i class="ki-filled ki-check">
                                             </i>
                                             </button>
                                          </td>
                                          <td class="text-end">
                                             <div class="kt-menu inline-flex" data-kt-menu="true">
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
                                                      <div class="kt-menu-item">
                                                         <a class="kt-menu-link" href="#">
                                                         <span class="kt-menu-icon">
                                                         <i class="ki-filled ki-file-up">
                                                         </i>
                                                         </span>
                                                         <span class="kt-menu-title">
                                                         Export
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
                                          <td>
                                             <div class="flex items-center grow gap-2.5">
                                                <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-1.png">
                                                <div class="flex flex-col gap-1">
                                                   <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                                   Esther Howard
                                                   </a>
                                                   <span class="text-xs font-normal text-secondary-foreground leading-3">
                                                   639 connections
                                                   </span>
                                                </div>
                                                </img>
                                             </div>
                                          </td>
                                          <td class="py-2 text-end">
                                             none
                                          </td>
                                          <td class="py-2 text-end">
                                             <button class="kt-btn kt-btn-sm kt-btn-icon kt-btn-primary kt-btn-outline rounded-full">
                                             <i class="ki-filled ki-plus">
                                             </i>
                                             </button>
                                          </td>
                                          <td class="text-end">
                                             <div class="kt-menu inline-flex" data-kt-menu="true">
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
                                                      <div class="kt-menu-item">
                                                         <a class="kt-menu-link" href="#">
                                                         <span class="kt-menu-icon">
                                                         <i class="ki-filled ki-file-up">
                                                         </i>
                                                         </span>
                                                         <span class="kt-menu-title">
                                                         Export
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
                                          <td>
                                             <div class="flex items-center grow gap-2.5">
                                                <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-11.png">
                                                <div class="flex flex-col gap-1">
                                                   <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                                   Jacob Jones
                                                   </a>
                                                   <span class="text-xs font-normal text-secondary-foreground leading-3">
                                                   125 connections
                                                   </span>
                                                </div>
                                                </img>
                                             </div>
                                          </td>
                                          <td class="py-2 text-end">
                                             19
                                          </td>
                                          <td class="py-2 text-end">
                                             <button class="kt-btn kt-btn-sm kt-btn-icon kt-btn-primary kt-btn-outline rounded-full">
                                             <i class="ki-filled ki-plus">
                                             </i>
                                             </button>
                                          </td>
                                          <td class="text-end">
                                             <div class="kt-menu inline-flex" data-kt-menu="true">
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
                                                      <div class="kt-menu-item">
                                                         <a class="kt-menu-link" href="#">
                                                         <span class="kt-menu-icon">
                                                         <i class="ki-filled ki-file-up">
                                                         </i>
                                                         </span>
                                                         <span class="kt-menu-title">
                                                         Export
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
                                          <td>
                                             <div class="flex items-center grow gap-2.5">
                                                <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png">
                                                <div class="flex flex-col gap-1">
                                                   <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                                   Cody Fisher
                                                   </a>
                                                   <span class="text-xs font-normal text-secondary-foreground leading-3">
                                                   81 connections
                                                   </span>
                                                </div>
                                                </img>
                                             </div>
                                          </td>
                                          <td class="py-2 text-end">
                                             none
                                          </td>
                                          <td class="py-2 text-end">
                                             <button class="kt-btn kt-btn-sm kt-btn-icon kt-btn-primary kt-btn-outline rounded-full active">
                                             <i class="ki-filled ki-check">
                                             </i>
                                             </button>
                                          </td>
                                          <td class="text-end">
                                             <div class="kt-menu inline-flex" data-kt-menu="true">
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
                                                      <div class="kt-menu-item">
                                                         <a class="kt-menu-link" href="#">
                                                         <span class="kt-menu-icon">
                                                         <i class="ki-filled ki-file-up">
                                                         </i>
                                                         </span>
                                                         <span class="kt-menu-title">
                                                         Export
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
                                    </table>
                                 </div>
                              </div>
                              <!-- <div class="kt-card-footer justify-center">
                                 <a class="kt-link kt-link-underlined kt-link-dashed" href="#">
                                 View 4 more
                                 </a>
                                 </div> -->
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="lg:col-span-1">
                     <div class="kt-card h-full">
                        <div class="kt-card-header">
                           <h3 class="kt-card-title">
                              Polls Started
                           </h3>
                           <div class="kt-menu" data-kt-menu="true">
                              <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                 <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                 <i class="ki-filled ki-dots-vertical text-lg">
                                 </i>
                                 </button>
                                 <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true">
                                    <div class="kt-menu-item">
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="my-polls.php">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-search-list">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          View
                                          </span>
                                          </a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="kt-card-content flex flex-col gap-4 p-5  lg:pt-4">
                           <div class="kt-card">
                              <div class="kt-card-table kt-scrollable-x-auto">
                                 <table class="kt-table">
                                    <thead>
                                       <tr>
                                          <th class="min-w-40">
                                             Date
                                          </th>
                                          <th class="min-w-40 lg:text-right">
                                             Type
                                          </th>
                                          <th class="min-w-40 lg:text-right">
                                             Amount
                                          </th>
                                          <th class="w-8">
                                          </th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <tr>
                                          <td class="text-sm font-normal text-foreground">
                                             24 Aug, 2024
                                          </td>
                                          <td class="text-sm font-normal text-foreground lg:text-right">
                                             Subscription Fee
                                          </td>
                                          <td class="text-sm font-normal text-foreground lg:text-right">
                                             $24.00
                                          </td>
                                          <td>
                                             <div class="kt-menu" data-kt-menu="true">
                                                <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                                   <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                                   <i class="ki-filled ki-dots-vertical text-lg">
                                                   </i>
                                                   </button>
                                                   <div class="kt-menu-dropdown kt-menu-default w-full max-w-[175px]" data-kt-menu-dismiss="true" style="">
                                                      <div class="kt-menu-item">
                                                         <a class="kt-menu-link" href="poll-detail.php">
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
                                                         <a class="kt-menu-link" href="create-new-polls.php">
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
                                                         <i class="ki-filled ki-check">
                                                         </i>
                                                         </span>
                                                         <span class="kt-menu-title">
                                                         Active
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
                                                         Deactive
                                                         </span>
                                                         </a>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                          </td>
                                       </tr>
                                       <tr>
                                          <td class="text-sm font-normal text-foreground">
                                             15 Sep, 2024
                                          </td>
                                          <td class="text-sm font-normal text-foreground lg:text-right">
                                             Product Purchase
                                          </td>
                                          <td class="text-sm font-normal text-foreground lg:text-right">
                                             $50.99
                                          </td>
                                          <td>
                                             <div class="kt-menu" data-kt-menu="true">
                                                <div class="kt-menu-item kt-menu-item-dropdown" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                                   <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                                   <i class="ki-filled ki-dots-vertical text-lg">
                                                   </i>
                                                   </button>
                                                   <div class="kt-menu-dropdown kt-menu-default w-full max-w-[175px]" data-kt-menu-dismiss="true" style="">
                                                      <div class="kt-menu-item">
                                                         <a class="kt-menu-link" href="poll-detail.php">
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
                                                         <a class="kt-menu-link" href="create-new-polls.php">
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
                                                         <i class="ki-filled ki-check">
                                                         </i>
                                                         </span>
                                                         <span class="kt-menu-title">
                                                         Active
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
                                                         Deactive
                                                         </span>
                                                         </a>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                          </td>
                                       </tr>
                                       <tr>
                                          <td class="text-sm font-normal text-foreground">
                                             05 Dec, 2024
                                          </td>
                                          <td class="text-sm font-normal text-foreground lg:text-right">
                                             Transaction Fee
                                          </td>
                                          <td class="text-sm font-normal text-foreground lg:text-right">
                                             $2.50
                                          </td>
                                          <td>
                                             <div class="kt-menu" data-kt-menu="true">
                                                <div class="kt-menu-item kt-menu-item-dropdown" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                                   <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                                   <i class="ki-filled ki-dots-vertical text-lg">
                                                   </i>
                                                   </button>
                                                   <div class="kt-menu-dropdown kt-menu-default w-full max-w-[175px]" data-kt-menu-dismiss="true" style="">
                                                      <div class="kt-menu-item">
                                                         <a class="kt-menu-link" href="poll-detail.php">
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
                                                         <a class="kt-menu-link" href="create-new-polls.php">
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
                                                         <i class="ki-filled ki-check">
                                                         </i>
                                                         </span>
                                                         <span class="kt-menu-title">
                                                         Active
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
                                                         Deactive
                                                         </span>
                                                         </a>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                          </td>
                                       </tr>
                                       <tr>
                                          <td class="text-sm font-normal text-foreground">
                                             30 May, 2025
                                          </td>
                                          <td class="text-sm font-normal text-foreground lg:text-right">
                                             Annual Maintenance
                                          </td>
                                          <td class="text-sm font-normal text-foreground lg:text-right">
                                             $40.20
                                          </td>
                                          <td>
                                             <div class="kt-menu" data-kt-menu="true">
                                                <div class="kt-menu-item kt-menu-item-dropdown" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-placement-rtl="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                                   <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                                   <i class="ki-filled ki-dots-vertical text-lg">
                                                   </i>
                                                   </button>
                                                   <div class="kt-menu-dropdown kt-menu-default w-full max-w-[175px]" data-kt-menu-dismiss="true" style="">
                                                      <div class="kt-menu-item">
                                                         <a class="kt-menu-link" href="poll-detail.php">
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
                                                         <a class="kt-menu-link" href="create-new-polls.php">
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
                                                         <i class="ki-filled ki-check">
                                                         </i>
                                                         </span>
                                                         <span class="kt-menu-title">
                                                         Active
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
                                                         Deactive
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
                              <!-- <div class="kt-card-footer justify-center">
                                 <a class="kt-link kt-link-underlined kt-link-dashed" href="#">
                                 View all Payments
                                 </a>
                                 </div> -->
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="lg:col-span-1">
                     <div class="kt-card h-full">
                        <div class="kt-card-header">
                           <h3 class="kt-card-title">
                              Big PSI Changes
                           </h3>
                           <div class="kt-menu" data-kt-menu="true">
                              <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-start" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                 <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                 <i class="ki-filled ki-dots-vertical text-lg">
                                 </i>
                                 </button>
                                 <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true">
                                    <div class="kt-menu-item">
                                       <div class="kt-menu-item">
                                          <a class="kt-menu-link" href="psi-insite.php">
                                          <span class="kt-menu-icon">
                                          <i class="ki-filled ki-search-list">
                                          </i>
                                          </span>
                                          <span class="kt-menu-title">
                                          View
                                          </span>
                                          </a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="kt-card-content flex flex-col gap-4 p-5  lg:pt-4">
                           <div class="">
                              <div class="">
                                 <div class="grid gap-5">
                                    <div class="flex items-center justify-between border border-border rounded-xl gap-2 px-4 py-4 bg-secondary-transparent">
                                       <div class="flex items-center gap-3.5">
                                          <img alt="" class="w-10 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/visa.svg">
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Jason Tatum
                                             </a>
                                             <span class="text-sm text-secondary-foreground">
                                             Ending 3604  Expires on 12/2026
                                             </span>
                                          </div>
                                       </div>
                                       <div class="flex items-center gap-5">
                                          <span class="kt-badge kt-badge-sm kt-badge-success kt-badge-outline">
                                          Primary
                                          </span>
                                          <div class="flex gap-0.5">
                                             <div class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                                <i class="ki-filled ki-notepad-edit">
                                                </i>
                                             </div>
                                             <div class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                                <i class="ki-filled ki-trash">
                                                </i>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="flex items-center justify-between border border-border rounded-xl gap-2 px-4 py-4 bg-secondary-transparent">
                                       <div class="flex items-center gap-3.5">
                                          <img alt="" class="w-10 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/ideal.svg">
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Jason Tatum
                                             </a>
                                             <span class="text-sm text-secondary-foreground">
                                             iDeal with ABN Ambro
                                             </span>
                                          </div>
                                       </div>
                                       <div class="flex items-center gap-5">
                                          <div class="flex gap-0.5">
                                             <div class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                                <i class="ki-filled ki-notepad-edit">
                                                </i>
                                             </div>
                                             <div class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                                <i class="ki-filled ki-trash">
                                                </i>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="flex items-center justify-between border border-border rounded-xl gap-2 px-4 py-4 bg-secondary-transparent">
                                       <div class="flex items-center gap-3.5">
                                          <img alt="" class="w-10 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/paypal.svg">
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Jason Tatum
                                             </a>
                                             <span class="text-sm text-secondary-foreground">
                                             jasontt@studio.co
                                             </span>
                                          </div>
                                       </div>
                                       <div class="flex items-center gap-5">
                                          <div class="flex gap-0.5">
                                             <div class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                                <i class="ki-filled ki-notepad-edit">
                                                </i>
                                             </div>
                                             <div class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                                <i class="ki-filled ki-trash">
                                                </i>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- End of Container -->
               <!-- begin: grid -->
               <div class="grid lg:grid-cols-4 gap-5 lg:gap-7.5 items-stretch">
                  <div class="lg:col-span-2">
                     <div class="grid">
                        <div class="kt-card kt-card-grid h-full min-w-full">
                           <div class="kt-card-header">
                              <h3 class="kt-card-title">
                                 Notification
                              </h3>
                              <div class="kt-input max-w-48">
                                 <i class="ki-filled ki-magnifier">
                                 </i>
                                 <input data-kt-datatable-search="#kt_datatable_1" placeholder="Search Notification" type="text">
                                 </input>
                              </div>
                           </div>
                           <div class="kt-card-table">
                              <div class="grid" data-kt-datatable="true" data-kt-datatable-page-size="5" id="teams_datatable">
                                 <div class="kt-scrollable-x-auto">
                                    <table class="kt-table kt-table-border table-fixed" data-kt-datatable-table="true" id="kt_datatable_1">
                                       <thead>
                                          <tr>
                                             <th class="w-[50px]">
                                                <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-check="true" type="checkbox"/>
                                             </th>
                                             <th class="w-[280px]">
                                                <span class="kt-table-col">
                                                <span class="kt-table-col-label">
                                                Team
                                                </span>
                                                <span class="kt-table-col-sort">
                                                </span>
                                                </span>
                                             </th>
                                             <th class="w-[125px]">
                                                <span class="kt-table-col">
                                                <span class="kt-table-col-label">
                                                Rating
                                                </span>
                                                <span class="kt-table-col-sort">
                                                </span>
                                                </span>
                                             </th>
                                             <th class="w-[135px]">
                                                <span class="kt-table-col">
                                                <span class="kt-table-col-label">
                                                Last Modified
                                                </span>
                                                <span class="kt-table-col-sort">
                                                </span>
                                                </span>
                                             </th>
                                             <th class="w-[125px]">
                                                <span class="kt-table-col">
                                                <span class="kt-table-col-label">
                                                Members
                                                </span>
                                                <span class="kt-table-col-sort">
                                                </span>
                                                </span>
                                             </th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <tr>
                                             <td>
                                                <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="1"/>
                                             </td>
                                             <td>
                                                <div class="flex flex-col gap-2">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Product Management
                                                   </a>
                                                   <span class="text-2sm text-secondary-foreground font-normal leading-3">
                                                   Product development &amp; lifecycle
                                                   </span>
                                                </div>
                                             </td>
                                             <td>
                                                <div class="kt-rating">
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                </div>
                                             </td>
                                             <td>
                                                21 Oct, 2024
                                             </td>
                                             <td>
                                                <div class="flex -space-x-2">
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-4.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-1.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <span class="relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-white ring-background bg-green-500">
                                                      +10
                                                      </span>
                                                   </div>
                                                </div>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="2"/>
                                             </td>
                                             <td>
                                                <div class="flex flex-col gap-2">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Marketing Team
                                                   </a>
                                                   <span class="text-2sm text-secondary-foreground font-normal leading-3">
                                                   Campaigns &amp; market analysis
                                                   </span>
                                                </div>
                                             </td>
                                             <td>
                                                <div class="kt-rating">
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label indeterminate">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none" style="width: 50.0%">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                </div>
                                             </td>
                                             <td>
                                                15 Oct, 2024
                                             </td>
                                             <td>
                                                <div class="flex -space-x-2">
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-4.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <span class="hover:z-5 relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] uppercase text-white ring-background bg-yellow-500">
                                                      g
                                                      </span>
                                                   </div>
                                                </div>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="3"/>
                                             </td>
                                             <td>
                                                <div class="flex flex-col gap-2">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   HR Department
                                                   </a>
                                                   <span class="text-2sm text-secondary-foreground font-normal leading-3">
                                                   Talent acquisition, employee welfare
                                                   </span>
                                                </div>
                                             </td>
                                             <td>
                                                <div class="kt-rating">
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                </div>
                                             </td>
                                             <td>
                                                10 Oct, 2024
                                             </td>
                                             <td>
                                                <div class="flex -space-x-2">
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-4.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-1.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <span class="relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-white ring-background bg-violet-500">
                                                      +A
                                                      </span>
                                                   </div>
                                                </div>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="4"/>
                                             </td>
                                             <td>
                                                <div class="flex flex-col gap-2">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Sales Division
                                                   </a>
                                                   <span class="text-2sm text-secondary-foreground font-normal leading-3">
                                                   Customer relations, sales strategy
                                                   </span>
                                                </div>
                                             </td>
                                             <td>
                                                <div class="kt-rating">
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                </div>
                                             </td>
                                             <td>
                                                05 Oct, 2024
                                             </td>
                                             <td>
                                                <div class="flex -space-x-2">
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-24.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-7.png"/>
                                                   </div>
                                                </div>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="5"/>
                                             </td>
                                             <td>
                                                <div class="flex flex-col gap-2">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Development Team
                                                   </a>
                                                   <span class="text-2sm text-secondary-foreground font-normal leading-3">
                                                   Software development
                                                   </span>
                                                </div>
                                             </td>
                                             <td>
                                                <div class="kt-rating">
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label indeterminate">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none" style="width: 50.0%">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                </div>
                                             </td>
                                             <td>
                                                01 Oct, 2024
                                             </td>
                                             <td>
                                                <div class="flex -space-x-2">
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-3.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-8.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-9.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <span class="relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-white ring-background bg-destructive">
                                                      +5
                                                      </span>
                                                   </div>
                                                </div>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="6"/>
                                             </td>
                                             <td>
                                                <div class="flex flex-col gap-2">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Quality Assurance
                                                   </a>
                                                   <span class="text-2sm text-secondary-foreground font-normal leading-3">
                                                   Product testing
                                                   </span>
                                                </div>
                                             </td>
                                             <td>
                                                <div class="kt-rating">
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                </div>
                                             </td>
                                             <td>
                                                25 Sep, 2024
                                             </td>
                                             <td>
                                                <div class="flex -space-x-2">
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-6.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-5.png"/>
                                                   </div>
                                                </div>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="7"/>
                                             </td>
                                             <td>
                                                <div class="flex flex-col gap-2">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Finance Team
                                                   </a>
                                                   <span class="text-2sm text-secondary-foreground font-normal leading-3">
                                                   Financial planning
                                                   </span>
                                                </div>
                                             </td>
                                             <td>
                                                <div class="kt-rating">
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                </div>
                                             </td>
                                             <td>
                                                20 Sep, 2024
                                             </td>
                                             <td>
                                                <div class="flex -space-x-2">
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-10.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-11.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-12.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <span class="relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-primary-foreground ring-background bg-primary">
                                                      +8
                                                      </span>
                                                   </div>
                                                </div>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="8"/>
                                             </td>
                                             <td>
                                                <div class="flex flex-col gap-2">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Customer Support
                                                   </a>
                                                   <span class="text-2sm text-secondary-foreground font-normal leading-3">
                                                   Customer service
                                                   </span>
                                                </div>
                                             </td>
                                             <td>
                                                <div class="kt-rating">
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label indeterminate">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none" style="width: 50.0%">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                </div>
                                             </td>
                                             <td>
                                                15 Sep, 2024
                                             </td>
                                             <td>
                                                <div class="flex -space-x-2">
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-13.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-14.png"/>
                                                   </div>
                                                </div>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="9"/>
                                             </td>
                                             <td>
                                                <div class="flex flex-col gap-2">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   R&amp;D Team
                                                   </a>
                                                   <span class="text-2sm text-secondary-foreground font-normal leading-3">
                                                   Research &amp; development
                                                   </span>
                                                </div>
                                             </td>
                                             <td>
                                                <div class="kt-rating">
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                </div>
                                             </td>
                                             <td>
                                                10 Sep, 2024
                                             </td>
                                             <td>
                                                <div class="flex -space-x-2">
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-15.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-16.png"/>
                                                   </div>
                                                </div>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="10"/>
                                             </td>
                                             <td>
                                                <div class="flex flex-col gap-2">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Operations Team
                                                   </a>
                                                   <span class="text-2sm text-secondary-foreground font-normal leading-3">
                                                   Operations management
                                                   </span>
                                                </div>
                                             </td>
                                             <td>
                                                <div class="kt-rating">
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                </div>
                                             </td>
                                             <td>
                                                05 Sep, 2024
                                             </td>
                                             <td>
                                                <div class="flex -space-x-2">
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-17.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-18.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-19.png"/>
                                                   </div>
                                                </div>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="11"/>
                                             </td>
                                             <td>
                                                <div class="flex flex-col gap-2">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   IT Support
                                                   </a>
                                                   <span class="text-2sm text-secondary-foreground font-normal leading-3">
                                                   Technical support
                                                   </span>
                                                </div>
                                             </td>
                                             <td>
                                                <div class="kt-rating">
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                </div>
                                             </td>
                                             <td>
                                                01 Sep, 2024
                                             </td>
                                             <td>
                                                <div class="flex -space-x-2">
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-20.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-21.png"/>
                                                   </div>
                                                </div>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="12"/>
                                             </td>
                                             <td>
                                                <div class="flex flex-col gap-2">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Legal Team
                                                   </a>
                                                   <span class="text-2sm text-secondary-foreground font-normal leading-3">
                                                   Legal support
                                                   </span>
                                                </div>
                                             </td>
                                             <td>
                                                <div class="kt-rating">
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                </div>
                                             </td>
                                             <td>
                                                25 Aug, 2024
                                             </td>
                                             <td>
                                                <div class="flex -space-x-2">
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-22.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-23.png"/>
                                                   </div>
                                                </div>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="13"/>
                                             </td>
                                             <td>
                                                <div class="flex flex-col gap-2">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Logistics Team
                                                   </a>
                                                   <span class="text-2sm text-secondary-foreground font-normal leading-3">
                                                   Supply chain
                                                   </span>
                                                </div>
                                             </td>
                                             <td>
                                                <div class="kt-rating">
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label indeterminate">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none" style="width: 50.0%">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                </div>
                                             </td>
                                             <td>
                                                20 Aug, 2024
                                             </td>
                                             <td>
                                                <div class="flex -space-x-2">
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-24.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-25.png"/>
                                                   </div>
                                                </div>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="14"/>
                                             </td>
                                             <td>
                                                <div class="flex flex-col gap-2">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Procurement Team
                                                   </a>
                                                   <span class="text-2sm text-secondary-foreground font-normal leading-3">
                                                   Supplier management
                                                   </span>
                                                </div>
                                             </td>
                                             <td>
                                                <div class="kt-rating">
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                </div>
                                             </td>
                                             <td>
                                                15 Aug, 2024
                                             </td>
                                             <td>
                                                <div class="flex -space-x-2">
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-26.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-27.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-28.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <span class="relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-white ring-background bg-violet-500">
                                                      +3
                                                      </span>
                                                   </div>
                                                </div>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="15"/>
                                             </td>
                                             <td>
                                                <div class="flex flex-col gap-2">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Training Team
                                                   </a>
                                                   <span class="text-2sm text-secondary-foreground font-normal leading-3">
                                                   Employee training
                                                   </span>
                                                </div>
                                             </td>
                                             <td>
                                                <div class="kt-rating">
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label checked">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                   <div class="kt-rating-label">
                                                      <i class="kt-rating-on ki-solid ki-star text-base leading-none">
                                                      </i>
                                                      <i class="kt-rating-off ki-outline ki-star text-base leading-none">
                                                      </i>
                                                   </div>
                                                </div>
                                             </td>
                                             <td>
                                                10 Aug, 2024
                                             </td>
                                             <td>
                                                <div class="flex -space-x-2">
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-29.png"/>
                                                   </div>
                                                   <div class="flex">
                                                      <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-30.png"/>
                                                   </div>
                                                </div>
                                             </td>
                                          </tr>
                                       </tbody>
                                    </table>
                                 </div>
                                 <div class="kt-card-footer justify-center md:justify-between flex-col md:flex-row gap-5 text-secondary-foreground text-sm font-medium">
                                    <div class="flex items-center gap-2 order-2 md:order-1">
                                       Show
                                       <select class="kt-select w-16" data-kt-datatable-size="true" data-kt-select="" name="perpage">
                                       </select>
                                       per page
                                    </div>
                                    <div class="flex items-center gap-4 order-1 md:order-2">
                                       <span data-kt-datatable-info="true">
                                       </span>
                                       <div class="kt-datatable-pagination" data-kt-datatable-pagination="true">
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- end: grid -->
               <div class="">
                  <div class="grid gap-5 lg:gap-7.5">
                     <div class="kt-card kt-card-grid min-w-full">
                        <div class="kt-card-header py-5 flex-wrap">
                           <h3 class="kt-card-title">
                              Security  Complains
                           </h3>
                           <label class="kt-label">
                           Push Alerts
                           <input class="kt-switch kt-switch-sm" name="check" type="checkbox" value="1">
                           </label>
                        </div>
                        <div class="kt-card-content">
                           <div class="grid datatable-initialized" data-kt-datatable="true" data-kt-datatable-page-size="10" data-kt-datatable-initialized="true">
                              <div class="kt-scrollable-x-auto">
                                 <table class="kt-table table-auto kt-table-border" data-kt-datatable-table="true" id="security_log_table">
                                    <thead>
                                       <tr>
                                          <th class="w-[60px]">
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-check="true" type="checkbox">
                                          </th>
                                          <th class="min-w-[200px]">
                                             <span class="kt-table-col asc">
                                             <span class="kt-table-col-label">
                                             Timestamp
                                             </span>
                                             <span class="kt-table-col-sort">
                                             </span>
                                             </span>
                                          </th>
                                          <th class="min-w-[200px]">
                                             <span class="kt-table-col">
                                             <span class="kt-table-col-label">
                                             Event Type
                                             </span>
                                             <span class="kt-table-col-sort">
                                             </span>
                                             </span>
                                          </th>
                                          <th class="min-w-[200px]">
                                             <span class="kt-table-col">
                                             <span class="kt-table-col-label">
                                             Action Taken
                                             </span>
                                             <span class="kt-table-col-sort">
                                             </span>
                                             </span>
                                          </th>
                                          <th class="min-w-[130px]">
                                             <span class="kt-table-col">
                                             <span class="kt-table-col-label">
                                             Source IP
                                             </span>
                                             <span class="kt-table-col-sort">
                                             </span>
                                             </span>
                                          </th>
                                          <th class="min-w-[130px]">
                                             <span class="kt-table-col">
                                             <span class="kt-table-col-label">
                                             Destination IP
                                             </span>
                                             <span class="kt-table-col-sort">
                                             </span>
                                             </span>
                                          </th>
                                          <th class="min-w-[110px]">
                                             <span class="kt-table-col asc">
                                             <span class="kt-table-col-label">
                                             Severity
                                             </span>
                                             <span class="kt-table-col-sort">
                                             </span>
                                             </span>
                                          </th>
                                          <th class="w-[60px]">
                                          </th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <tr>
                                          <td><input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="27"></td>
                                          <td>2024-01-03T13:20:00Z</td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <i class="ki-filled ki-shield-cross text-lg text-destructive">
                                                </i>
                                                <span class="leading-none font-semibold text-secondary-foreground">
                                                Access Revoked
                                                </span>
                                             </div>
                                          </td>
                                          <td>Login Attempt Blocked</td>
                                          <td>192.168.3.32</td>
                                          <td>172.16.1.3</td>
                                          <td><span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-warning">
                                             High
                                             </span>
                                          </td>
                                          <td><a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                             <i class="ki-filled ki-notepad">
                                             </i>
                                             </a>
                                          </td>
                                       </tr>
                                       <tr>
                                          <td><input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="26"></td>
                                          <td>2024-01-03T14:45:30Z</td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <i class="ki-filled ki-wifi-square text-lg text-violet-500">
                                                </i>
                                                <span class="leading-none font-semibold text-secondary-foreground">
                                                Network Scanning
                                                </span>
                                             </div>
                                          </td>
                                          <td>Scanning Completed</td>
                                          <td>172.16.0.7</td>
                                          <td>10.3.3.5</td>
                                          <td><span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-primary">
                                             Medium
                                             </span>
                                          </td>
                                          <td><a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                             <i class="ki-filled ki-notepad">
                                             </i>
                                             </a>
                                          </td>
                                       </tr>
                                       <tr>
                                          <td><input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="25"></td>
                                          <td>2024-01-03T16:00:15Z</td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <i class="ki-filled ki-file-down text-lg text-secondary-foreground">
                                                </i>
                                                <span class="leading-none font-semibold text-secondary-foreground">
                                                Data Backup Completed
                                                </span>
                                             </div>
                                          </td>
                                          <td>Backup Verified</td>
                                          <td>10.1.1.22</td>
                                          <td>192.168.4.3</td>
                                          <td><span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-success">
                                             Low
                                             </span>
                                          </td>
                                          <td><a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                             <i class="ki-filled ki-notepad">
                                             </i>
                                             </a>
                                          </td>
                                       </tr>
                                       <tr>
                                          <td><input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="24"></td>
                                          <td>2024-01-03T17:30:00Z</td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <i class="ki-filled ki-lock-3 text-lg text-green-500">
                                                </i>
                                                <span class="leading-none font-semibold text-secondary-foreground">
                                                Transfer Completed
                                                </span>
                                             </div>
                                          </td>
                                          <td>Login Attempt Blocked</td>
                                          <td>192.168.2.152</td>
                                          <td>192.168.2.3</td>
                                          <td><span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-primary">
                                             Medium
                                             </span>
                                          </td>
                                          <td><a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                             <i class="ki-filled ki-notepad">
                                             </i>
                                             </a>
                                          </td>
                                       </tr>
                                       <tr>
                                          <td><input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="23"></td>
                                          <td>2024-01-03T18:45:05Z</td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <i class="ki-filled ki-icon text-lg text-primary">
                                                </i>
                                                <span class="leading-none font-semibold text-secondary-foreground">
                                                Traffic Anomaly
                                                </span>
                                             </div>
                                          </td>
                                          <td>Traffic Analysis Initiated</td>
                                          <td>10.0.1.202</td>
                                          <td>10.1.2.52</td>
                                          <td><span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-destructive">
                                             Critical
                                             </span>
                                          </td>
                                          <td><a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                             <i class="ki-filled ki-notepad">
                                             </i>
                                             </a>
                                          </td>
                                       </tr>
                                       <tr>
                                          <td><input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="22"></td>
                                          <td>2024-01-03T20:05:10Z</td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <i class="ki-filled ki-shield-slash text-lg text-yellow-500">
                                                </i>
                                                <span class="leading-none font-semibold text-secondary-foreground">
                                                Firewall Update
                                                </span>
                                             </div>
                                          </td>
                                          <td>New Rule Implemented</td>
                                          <td>192.168.1.102</td>
                                          <td>172.16.0.3</td>
                                          <td><span class="kt-badge kt-badge-outline kt-badge-success">
                                             Low
                                             </span>
                                          </td>
                                          <td><a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                             <i class="ki-filled ki-notepad">
                                             </i>
                                             </a>
                                          </td>
                                       </tr>
                                       <tr>
                                          <td><input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="21"></td>
                                          <td>2024-01-03T21:15:25Z</td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <i class="ki-filled ki-magnifier text-lg text-primary">
                                                </i>
                                                <span class="leading-none font-semibold text-secondary-foreground">
                                                Suspicious Login
                                                </span>
                                             </div>
                                          </td>
                                          <td>User Account Locked</td>
                                          <td>172.16.254.5</td>
                                          <td>10.2.2.4</td>
                                          <td><span class="kt-badge kt-badge-outline kt-badge-warning">
                                             High
                                             </span>
                                          </td>
                                          <td><a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                             <i class="ki-filled ki-notepad">
                                             </i>
                                             </a>
                                          </td>
                                       </tr>
                                       <tr>
                                          <td><input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="20"></td>
                                          <td>2024-01-03T22:30:00Z</td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <i class="ki-filled ki-key text-lg text-yellow-500">
                                                </i>
                                                <span class="leading-none font-semibold text-secondary-foreground">
                                                Key Rotation
                                                </span>
                                             </div>
                                          </td>
                                          <td>Key Successfully Rotated</td>
                                          <td>10.0.0.3</td>
                                          <td>192.168.1.3</td>
                                          <td><span class="kt-badge kt-badge-outline kt-badge-primary">
                                             Medium
                                             </span>
                                          </td>
                                          <td><a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                             <i class="ki-filled ki-notepad">
                                             </i>
                                             </a>
                                          </td>
                                       </tr>
                                       <tr>
                                          <td><input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="19"></td>
                                          <td>2024-01-04T00:05:05Z</td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <i class="ki-filled ki-setting-2 text-lg text-primary">
                                                </i>
                                                <span class="leading-none font-semibold text-secondary-foreground">
                                                System Maintenance
                                                </span>
                                             </div>
                                          </td>
                                          <td>Maintenance Completed</td>
                                          <td>10.2.2.41</td>
                                          <td>192.168.5.2</td>
                                          <td><span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-success">
                                             Low
                                             </span>
                                          </td>
                                          <td><a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                             <i class="ki-filled ki-notepad">
                                             </i>
                                             </a>
                                          </td>
                                       </tr>
                                       <tr>
                                          <td><input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="18"></td>
                                          <td>2024-01-04T02:20:00Z</td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <i class="ki-filled ki-shield-cross text-lg text-destructive">
                                                </i>
                                                <span class="leading-none font-semibold text-secondary-foreground">
                                                Access Revoked
                                                </span>
                                             </div>
                                          </td>
                                          <td>Login Attempt Blocked</td>
                                          <td>192.168.3.31</td>
                                          <td>172.16.1.2</td>
                                          <td><span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-warning">
                                             High
                                             </span>
                                          </td>
                                          <td><a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                             <i class="ki-filled ki-notepad">
                                             </i>
                                             </a>
                                          </td>
                                       </tr>
                                    </tbody>
                                 </table>
                              </div>
                              <div class="kt-card-footer justify-center md:justify-between flex-col md:flex-row gap-5 text-secondary-foreground text-sm font-medium">
                                 <div class="flex items-center gap-2 order-2 md:order-1">
                                    Show
                                    <select class="hidden" data-kt-datatable-size="true" data-kt-select="" name="perpage" data-kt-select-initialized="true">
                                       <option value="5" data-kt-select-option-initialized="true">5</option>
                                       <option value="10" data-kt-select-option-initialized="true">10</option>
                                       <option value="20" data-kt-select-option-initialized="true">20</option>
                                       <option value="30" data-kt-select-option-initialized="true">30</option>
                                       <option value="50" data-kt-select-option-initialized="true">50</option>
                                    </select>
                                    <div data-kt-select-wrapper="" class="kt-select-wrapper w-16">
                                       <div data-kt-select-display="" class="kt-select-display kt-select" tabindex="0" role="button" data-selected="0" aria-haspopup="listbox" aria-expanded="false" aria-label="Select an option">10</div>
                                       <div data-kt-select-dropdown="" class="kt-select-dropdown hidden " style="z-index: 105;">
                                          <ul role="listbox" aria-label="Select an option" class="kt-select-options " data-kt-select-options="true">
                                             <li data-kt-select-option="" data-value="5" data-text="5" class="kt-select-option" role="option" aria-selected="false">
                                                <div class="kt-select-option-text" data-kt-text-container="true">5</div>
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3.5 ms-auto hidden text-primary kt-select-option-selected:block">
                                                   <path d="M20 6 9 17l-5-5"></path>
                                                </svg>
                                             </li>
                                             <li data-kt-select-option="" data-value="10" data-text="10" class="kt-select-option selected" role="option" aria-selected="true">
                                                <div class="kt-select-option-text" data-kt-text-container="true">10</div>
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3.5 ms-auto hidden text-primary kt-select-option-selected:block">
                                                   <path d="M20 6 9 17l-5-5"></path>
                                                </svg>
                                             </li>
                                             <li data-kt-select-option="" data-value="20" data-text="20" class="kt-select-option" role="option" aria-selected="false">
                                                <div class="kt-select-option-text" data-kt-text-container="true">20</div>
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3.5 ms-auto hidden text-primary kt-select-option-selected:block">
                                                   <path d="M20 6 9 17l-5-5"></path>
                                                </svg>
                                             </li>
                                             <li data-kt-select-option="" data-value="30" data-text="30" class="kt-select-option" role="option" aria-selected="false">
                                                <div class="kt-select-option-text" data-kt-text-container="true">30</div>
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3.5 ms-auto hidden text-primary kt-select-option-selected:block">
                                                   <path d="M20 6 9 17l-5-5"></path>
                                                </svg>
                                             </li>
                                             <li data-kt-select-option="" data-value="50" data-text="50" class="kt-select-option" role="option" aria-selected="false">
                                                <div class="kt-select-option-text" data-kt-text-container="true">50</div>
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3.5 ms-auto hidden text-primary kt-select-option-selected:block">
                                                   <path d="M20 6 9 17l-5-5"></path>
                                                </svg>
                                             </li>
                                          </ul>
                                       </div>
                                    </div>
                                    per page
                                 </div>
                                 <div class="flex items-center gap-4 order-1 md:order-2">
                                    <span data-kt-datatable-info="true">1-10 of 27</span>
                                    <div class="kt-datatable-pagination" data-kt-datatable-pagination="true">
                                       <button class="kt-datatable-pagination-button kt-datatable-pagination-prev disabled" disabled="">
                                          <svg class="rtl:transform rtl:rotate-180 size-3.5 shrink-0" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                             <path d="M8.86501 16.7882V12.8481H21.1459C21.3724 12.8481 21.5897 12.7581 21.7498 12.5979C21.91 12.4378 22 12.2205 22 11.994C22 11.7675 21.91 11.5503 21.7498 11.3901C21.5897 11.2299 21.3724 11.1399 21.1459 11.1399H8.86501V7.2112C8.86628 7.10375 8.83517 6.9984 8.77573 6.90887C8.7163 6.81934 8.63129 6.74978 8.53177 6.70923C8.43225 6.66869 8.32283 6.65904 8.21775 6.68155C8.11267 6.70405 8.0168 6.75766 7.94262 6.83541L2.15981 11.6182C2.1092 11.668 2.06901 11.7274 2.04157 11.7929C2.01413 11.8584 2 11.9287 2 11.9997C2 12.0707 2.01413 12.141 2.04157 12.2065C2.06901 12.272 2.1092 12.3314 2.15981 12.3812L7.94262 17.164C8.0168 17.2417 8.11267 17.2953 8.21775 17.3178C8.32283 17.3403 8.43225 17.3307 8.53177 17.2902C8.63129 17.2496 8.7163 17.18 8.77573 17.0905C8.83517 17.001 8.86628 16.8956 8.86501 16.7882Z" fill="currentColor"></path>
                                          </svg>
                                       </button>
                                       <button class="kt-datatable-pagination-button active disabled" disabled="">1</button><button class="kt-datatable-pagination-button">2</button><button class="kt-datatable-pagination-button">3</button>
                                       <button class="kt-datatable-pagination-button kt-datatable-pagination-next">
                                          <svg class="rtl:transform rtl:rotate-180 size-3.5 shrink-0" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                             <path d="M15.135 7.21144V11.1516H2.85407C2.62756 11.1516 2.41032 11.2415 2.25015 11.4017C2.08998 11.5619 2 11.7791 2 12.0056C2 12.2321 2.08998 12.4494 2.25015 12.6096C2.41032 12.7697 2.62756 12.8597 2.85407 12.8597H15.135V16.7884C15.1337 16.8959 15.1648 17.0012 15.2243 17.0908C15.2837 17.1803 15.3687 17.2499 15.4682 17.2904C15.5677 17.3309 15.6772 17.3406 15.7822 17.3181C15.8873 17.2956 15.9832 17.242 16.0574 17.1642L21.8402 12.3814C21.8908 12.3316 21.931 12.2722 21.9584 12.2067C21.9859 12.1412 22 12.0709 22 11.9999C22 11.9289 21.9859 11.8586 21.9584 11.7931C21.931 11.7276 21.8908 11.6683 21.8402 11.6185L16.0574 6.83565C15.9832 6.75791 15.8873 6.70429 15.7822 6.68179C15.6772 6.65929 15.5677 6.66893 15.4682 6.70948C15.3687 6.75002 15.2837 6.81959 15.2243 6.90911C15.1648 6.99864 15.1337 7.10399 15.135 7.21144Z" fill="currentColor"></path>
                                          </svg>
                                       </button>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="grid lg:grid-cols-2 gap-5 lg:gap-7.5">
                        <div class="kt-card">
                           <div class="kt-card-content px-10 py-7.5 lg:pr-12.5">
                              <div class="flex flex-wrap md:flex-nowrap items-center gap-6 md:gap-10">
                                 <div class="flex flex-col items-start gap-3">
                                    <h2 class="text-xl font-medium text-mono">
                                       Questions ?
                                    </h2>
                                    <p class="text-sm text-foreground leading-5.5 mb-2.5">
                                       Visit our Help Center for detailed assistance on billing, payments, and subscriptions.
                                    </p>
                                 </div>
                                 <img alt="image" class="dark:hidden max-h-[150px]" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/illustrations/2.svg">
                                 <img alt="image" class="light:hidden max-h-[150px]" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/illustrations/2-dark.svg">
                              </div>
                           </div>
                           <div class="kt-card-footer justify-center">
                              <a class="kt-link kt-link-underlined kt-link-dashed" href="#">
                              Go to Help Center
                              </a>
                           </div>
                        </div>
                        <div class="kt-card">
                           <div class="kt-card-content px-10 py-7.5 lg:pr-12.5">
                              <div class="flex flex-wrap md:flex-nowrap items-center gap-6 md:gap-10">
                                 <div class="flex flex-col items-start gap-3">
                                    <h2 class="text-xl font-medium text-mono">
                                       Contact Support
                                    </h2>
                                    <p class="text-sm text-foreground leading-5.5 mb-2.5">
                                       Need assistance? Contact our support team for prompt, personalized help your queries &amp; concerns.
                                    </p>
                                 </div>
                                 <img alt="image" class="dark:hidden max-h-[150px]" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/illustrations/4.svg">
                                 <img alt="image" class="light:hidden max-h-[150px]" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/illustrations/4-dark.svg">
                              </div>
                           </div>
                           <div class="kt-card-footer justify-center">
                              <a class="kt-link kt-link-underlined kt-link-dashed" href="https://devs.keenthemes.com/unresolved">
                              Contact Support
                              </a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- End of Container -->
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