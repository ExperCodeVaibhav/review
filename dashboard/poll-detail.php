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
         <!-- Container -->
         <div class="kt-container-fixed" id="contentContainer">
         </div>
         <!-- Container -->
         <div class="kt-container-fixed" id="hero_container">
            <div class="grid">
               <div class="kt-scrollable-x-auto">
                  <div class="kt-menu gap-3" data-kt-menu="true" style="border-bottom: 1px solid #00000063; margin-bottom: 10px;">
                     <div class="kt-menu-item border-b-2 border-b-transparent kt-menu-item-active:border-b-primary kt-menu-item-here:border-b-primary">
                        <a class="kt-menu-link gap-1.5 pb-2 lg:pb-4 px-2" href="#overview">
                        <span class="kt-menu-title text-nowrap font-medium text-sm text-secondary-foreground kt-menu-item-active:text-primary kt-menu-item-active:font-semibold kt-menu-item-here:text-primary kt-menu-item-here:font-semibold kt-menu-item-show:text-primary kt-menu-link-hover:text-primary">
                        Overview
                        </span>
                        </a>
                     </div>
                     <div class="kt-menu-item border-b-2 border-b-transparent kt-menu-item-active:border-b-primary kt-menu-item-here:border-b-primary">
                        <a class="kt-menu-link gap-1.5 pb-2 lg:pb-4 px-2" href="#voter">
                        <span class="kt-menu-title text-nowrap font-medium text-sm text-secondary-foreground kt-menu-item-active:text-primary kt-menu-item-active:font-semibold kt-menu-item-here:text-primary kt-menu-item-here:font-semibold kt-menu-item-show:text-primary kt-menu-link-hover:text-primary">
                        Poll Voter
                        </span>
                        </a>
                     </div>
                     <div class="kt-menu-item border-b-2 border-b-transparent kt-menu-item-active:border-b-primary kt-menu-item-here:border-b-primary">
                        <a class="kt-menu-link gap-1.5 pb-2 lg:pb-4 px-2" href="#analytics">
                        <span class="kt-menu-title text-nowrap font-medium text-sm text-secondary-foreground kt-menu-item-active:text-primary kt-menu-item-active:font-semibold kt-menu-item-here:text-primary kt-menu-item-here:font-semibold kt-menu-item-show:text-primary kt-menu-link-hover:text-primary">
                        Analytics
                        </span>
                        </a>
                     </div>
                     <div class="kt-menu-item border-b-2 border-b-transparent kt-menu-item-active:border-b-primary kt-menu-item-here:border-b-primary">
                        <a class="kt-menu-link gap-1.5 pb-2 lg:pb-4 px-2" href="#faq">
                        <span class="kt-menu-title text-nowrap font-medium text-sm text-secondary-foreground kt-menu-item-active:text-primary kt-menu-item-active:font-semibold kt-menu-item-here:text-primary kt-menu-item-here:font-semibold kt-menu-item-show:text-primary kt-menu-link-hover:text-primary">
                        FAQ
                        </span>
                        </a>
                     </div>
                     <div class="kt-menu-item border-b-2 border-b-transparent kt-menu-item-active:border-b-primary kt-menu-item-here:border-b-primary">
                        <a class="kt-menu-link gap-1.5 pb-2 lg:pb-4 px-2" href="#fraud">
                        <span class="kt-menu-title text-nowrap font-medium text-sm text-secondary-foreground kt-menu-item-active:text-primary kt-menu-item-active:font-semibold kt-menu-item-here:text-primary kt-menu-item-here:font-semibold kt-menu-item-show:text-primary kt-menu-link-hover:text-primary">
                        Fraud & Integrity Report
                        </span>
                        </a>
                     </div>
                     <div class="kt-menu-item border-b-2 border-b-transparent kt-menu-item-active:border-b-primary kt-menu-item-here:border-b-primary">
                        <a class="kt-btn kt-btn-sm kt-btn-primary bfshdgfhsgfy36523423" href="#">
                        Share link
                        </a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="kt-container-fixed" >
            <div class="flex flex-wrap items-center lg:items-end justify-between gap-5 pb-7.5">
               <div class="flex flex-col justify-center gap-2">
                  <h1 class="text-xl font-medium leading-none text-mono">
                     Poll Info
                  </h1>
                  <div class="flex items-center gap-2 text-sm font-normal text-secondary-foreground">
                     Efficient team organization with real-time updates
                  </div>
               </div>
            </div>
         </div>
         <!-- End of Container -->
         <!-- Container -->
         <div class="kt-container-fixed" >
            <!-- begin: grid -->
            <div class="grid grid-cols-1 xl:grid-cols-1 gap-5 lg:gap-7.5">
               <div class="col-span-2">
                  <div class="flex flex-col gap-5 lg:gap-7.5">
                     <div class="kt-card min-w-full" id="overview">
                        <div class="kt-card-header">
                           <h3 class="kt-card-title">
                              Poll Info
                           </h3>
                           <label class="kt-label">
                           Visible to all
                           <input class="kt-switch kt-switch-sm" name="check" type="checkbox" value="1"/>
                           </label>
                        </div>
                        <div class="kt-card-table kt-scrollable-x-auto pb-3">
                           <table class="kt-table align-middle text-sm">
                              <tr>
                                 <td class="py-2 min-w-32 text-secondary-foreground font-normal">
                                    Thumbnail
                                 </td>
                                 <td class="py-2 text-secondary-foreground font-normal min-w-32 text-sm">
                                    150x150px JPEG, PNG Image
                                 </td>
                                 <td class="py-2 text-center min-w-16">
                                    <div class="kt-image-input size-16" data-kt-image-input="true">
                                       <input accept=".png, .jpg, .jpeg" name="avatar" type="file">
                                       <input name="avatar_remove" type="hidden"/>
                                       <button class="kt-image-input-remove" data-kt-image-input-remove="true" data-kt-tooltip="true" data-kt-tooltip-placement="right" data-kt-tooltip-trigger="hover" type="button">
                                       <i class="ki-filled ki-cross">
                                       </i>
                                       <span class="kt-tooltip" data-kt-tooltip-content="true">
                                       Click to remove or revert
                                       </span>
                                       </button>
                                       <div class="kt-image-input-placeholder border-2 border-green-500 kt-image-input-empty:border-input" data-kt-image-input-placeholder="true" style="background-image:url(static/metronic/tailwind/dist/assets/media/avatars/blank.png)">
                                          <div class="kt-image-input-preview" data-kt-image-input-preview="true" style="background-image:url('static/metronic/tailwind/dist/assets/media/avatars/300-2.png')">
                                          </div>
                                          <div class="flex items-center justify-center cursor-pointer h-5 left-0 right-0 bottom-0 bg-black/25 absolute">
                                             <svg class="fill-border opacity-80" height="12" viewbox="0 0 14 12" width="14" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M11.6665 2.64585H11.2232C11.0873 2.64749 10.9538 2.61053 10.8382 2.53928C10.7225 2.46803 10.6295 2.36541 10.5698 2.24335L10.0448 1.19918C9.91266 0.931853 9.70808 0.707007 9.45438 0.550249C9.20068 0.393491 8.90806 0.311121 8.60984 0.312517H5.38984C5.09162 0.311121 4.799 0.393491 4.5453 0.550249C4.2916 0.707007 4.08701 0.931853 3.95484 1.19918L3.42984 2.24335C3.37021 2.36541 3.27716 2.46803 3.1615 2.53928C3.04584 2.61053 2.91234 2.64749 2.7765 2.64585H2.33317C1.90772 2.64585 1.49969 2.81486 1.19885 3.1157C0.898014 3.41654 0.729004 3.82457 0.729004 4.25002V10.0834C0.729004 10.5088 0.898014 10.9168 1.19885 11.2177C1.49969 11.5185 1.90772 11.6875 2.33317 11.6875H11.6665C12.092 11.6875 12.5 11.5185 12.8008 11.2177C13.1017 10.9168 13.2707 10.5088 13.2707 10.0834V4.25002C13.2707 3.82457 13.1017 3.41654 12.8008 3.1157C12.5 2.81486 12.092 2.64585 11.6665 2.64585ZM6.99984 9.64585C6.39413 9.64585 5.80203 9.46624 5.2984 9.12973C4.79478 8.79321 4.40225 8.31492 4.17046 7.75532C3.93866 7.19572 3.87802 6.57995 3.99618 5.98589C4.11435 5.39182 4.40602 4.84613 4.83432 4.41784C5.26262 3.98954 5.80831 3.69786 6.40237 3.5797C6.99644 3.46153 7.61221 3.52218 8.1718 3.75397C8.7314 3.98576 9.2097 4.37829 9.54621 4.88192C9.88272 5.38554 10.0623 5.97765 10.0623 6.58335C10.0608 7.3951 9.73765 8.17317 9.16365 8.74716C8.58965 9.32116 7.81159 9.64431 7 9.64585Z">
                                                </path>
                                                <path d="M7 8.77087C8.20812 8.77087 9.1875 7.7915 9.1875 6.58337C9.1875 5.37525 8.20812 4.39587 7 4.39587C5.79188 4.39587 4.8125 5.37525 4.8125 6.58337C4.8125 7.7915 5.79188 8.77087 7 8.77087Z">
                                                </path>
                                             </svg>
                                          </div>
                                       </div>
                                       </input>
                                    </div>
                                 </td>
                              </tr>
                              <tr>
                                 <td class="py-2 text-secondary-foreground font-normal">
                                    Team Name
                                 </td>
                                 <td class="py-2 text-secondary-foreground font-normal">
                                    Product Management
                                 </td>
                                 <td class="py-2 text-center">
                                    <a class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost kt-btn-primary" href="#">
                                    <i class="ki-filled ki-notepad-edit">
                                    </i>
                                    </a>
                                 </td>
                              </tr>
                              <tr>
                                 <td class="py-2 text-secondary-foreground font-normal">
                                    Description
                                 </td>
                                 <td class="py-2 text-secondary-foreground font-normal">
                                    We're open to partnerships, guest posts, and more. Join us to share your insights and grow your audience.
                                 </td>
                                 <td class="py-2 text-center">
                                    <a class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost kt-btn-primary" href="#">
                                    <i class="ki-filled ki-notepad-edit">
                                    </i>
                                    </a>
                                 </td>
                              </tr>
                              <tr>
                                 <td class="py-3 text-secondary-foreground font-normal">
                                    View as
                                 </td>
                                 <td class="py-3 text-secondary-foreground">
                                    <span class="kt-badge kt-badge-sm kt-badge-outline kt-badge-success">
                                    Public
                                    </span>
                                 </td>
                                 <td class="py-3 text-center">
                                    <a class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost kt-btn-primary" href="#">
                                    <i class="ki-filled ki-notepad-edit">
                                    </i>
                                    </a>
                                 </td>
                              </tr>
                              <tr>
                                 <td class="py-3 text-secondary-foreground font-normal">
                                    Skills
                                 </td>
                                 <td class="py-3 text-secondary-foreground">
                                    <div class="flex flex-wrap gap-2.5">
                                       <span class="kt-badge kt-badge-outline">
                                       Management
                                       </span>
                                       <span class="kt-badge kt-badge-outline">
                                       Web Design
                                       </span>
                                       <span class="kt-badge kt-badge-outline">
                                       Code Review
                                       </span>
                                       <span class="kt-badge kt-badge-outline">
                                       No-code
                                       </span>
                                       <span class="kt-badge kt-badge-outline">
                                       Webflow
                                       </span>
                                       <span class="kt-badge kt-badge-outline">
                                       AI
                                       </span>
                                    </div>
                                 </td>
                                 <td class="py-3 text-center">
                                    <a class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost kt-btn-primary" href="#">
                                    <i class="ki-filled ki-notepad-edit">
                                    </i>
                                    </a>
                                 </td>
                              </tr>
                           </table>
                        </div>
                     </div>
                     <div class="kt-card kt-card-grid min-w-full" id="voter">
                        <div class="kt-card-header py-5 flex-wrap gap-2">
                           <h3 class="kt-card-title">
                              Poll Voter
                           </h3>
                           <div class="flex items-center gap-6">
                              <label class="kt-input" style="display: flex;">
                              <i class="ki-filled ki-magnifier">
                              </i>
                              <input data-kt-datatable-search="#team_info_table" placeholder="Search users" type="text" value=""/>
                              </label>
                              <label class="kt-label whitespace-nowrap">
                              Active Users
                              <input class="kt-switch kt-switch-sm" name="check" type="checkbox" value="1"/>
                              </label>
                           </div>
                        </div>
                        <div class="kt-card-content">
                           <div class="grid" data-kt-datatable="true" data-kt-datatable-page-size="5" id="team_info_table">
                              <div class="kt-scrollable-x-auto">
                                 <table class="kt-table table-auto kt-table-border" data-kt-datatable-table="true">
                                    <thead>
                                       <tr>
                                          <th class="w-[60px] text-center">
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-check="true" type="checkbox">
                                             </input>
                                          </th>
                                          <th class="min-w-[250px]">
                                             <span class="kt-table-col">
                                             <span class="kt-table-col-label">
                                             Member
                                             </span>
                                             <span class="kt-table-col-sort">
                                             </span>
                                             </span>
                                          </th>
                                          <th class="min-w-[120px]">
                                             <span class="kt-table-col">
                                             <span class="kt-table-col-label">
                                             Location
                                             </span>
                                             <span class="kt-table-col-sort">
                                             </span>
                                             </span>
                                          </th>
                                          <th class="min-w-[120px]">
                                             <span class="kt-table-col">
                                             <span class="kt-table-col-label">
                                             Status
                                             </span>
                                             <span class="kt-table-col-sort">
                                             </span>
                                             </span>
                                          </th>
                                          <th class="min-w-[160px]">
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
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   26 tasks
                                                   </span>
                                                </div>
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
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-success gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             In Office
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Current session
                                          </td>
                                          <td>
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
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   639 tasks
                                                   </span>
                                                </div>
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
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-destructive gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             On Leave
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Week ago
                                          </td>
                                          <td>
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
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   125 tasks
                                                   </span>
                                                </div>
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
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-primary gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             Remote
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Today, 9:53 am
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="4"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Cody Fisher
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   81 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/canada.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Canada
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-destructive gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             On Leave
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Current session
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="5"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-5.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Leslie Alexander
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   203 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/india.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                India
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-primary gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             Remote
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Month ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="6"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-6.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Brooklyn Simmons
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   45 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/spain.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Spain
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-success gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             In Office
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Today, 3:45 pm
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="7"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-7.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Darlene Robertson
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   108 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/germany.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Germany
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-destructive gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             On Leave
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             2 days ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="8"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-8.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Jerome Bell
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   91 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/france.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                France
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-primary gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             Remote
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Week ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="9"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-9.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Devon Lane
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   56 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/japan.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Japan
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-success gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             In Office
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Today, 11:00 am
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="10"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-10.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Jane Cooper
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   47 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/south-korea.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                South Korea
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-destructive gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             On Leave
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             3 days ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="11"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-12.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Ronald Richards
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   64 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/brazil.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Brazil
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-primary gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             Remote
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Month ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="12"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-13.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Kathryn Murphy
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   78 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/united-kingdom.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                United Kingdom
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-success gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             In Office
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Today, 10:30 am
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="13"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-14.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Jacob Smith
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   92 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/australia.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Australia
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-destructive gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             On Leave
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Week ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="14"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-15.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Kristin Watson
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   102 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/italy.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Italy
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-primary gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             Remote
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Today, 8:00 am
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="15"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-16.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Cameron Williamson
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   58 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/russia.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Russia
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-success gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             In Office
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             2 days ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="16"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-17.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Courtney Henry
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   75 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/india.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                India
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-destructive gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             On Leave
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Month ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="17"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-18.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Ralph Edwards
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   109 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/spain.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Spain
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-primary gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             Remote
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Week ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="18"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-19.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Arlene McCoy
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   84 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/canada.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Canada
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-success gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             In Office
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Today, 1:00 pm
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="19"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-20.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Theresa Webb
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   56 tasks
                                                   </span>
                                                </div>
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
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-destructive gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             On Leave
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Week ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="20"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-21.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Guy Hawkins
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   68 tasks
                                                   </span>
                                                </div>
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
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-primary gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             Remote
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Today, 3:00 pm
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="21"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-22.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Floyd Miles
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   43 tasks
                                                   </span>
                                                </div>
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
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-success gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             In Office
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Today, 11:45 am
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="22"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-23.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Devon Lane
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   91 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/india.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                India
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-destructive gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             On Leave
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Month ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="23"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-24.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Ronald Richards
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   78 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/france.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                France
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-primary gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             Remote
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Week ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="24"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-25.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Kathryn Murphy
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   85 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/japan.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Japan
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-success gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             In Office
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Today, 4:00 pm
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="25"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-26.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Jacob Smith
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   92 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/south-korea.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                South Korea
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-destructive gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             On Leave
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Week ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="26"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-27.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Kristin Watson
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   102 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/italy.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Italy
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-primary gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             Remote
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Today, 8:00 am
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="27"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-28.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Cameron Williamson
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   58 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/russia.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Russia
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-success gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             In Office
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             2 days ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="28"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-29.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Courtney Henry
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   75 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/spain.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Spain
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-destructive gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             On Leave
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Month ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="29"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-30.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Ralph Edwards
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   109 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/canada.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                Canada
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-primary gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             Remote
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Week ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="30"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-31.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Arlene McCoy
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   84 tasks
                                                   </span>
                                                </div>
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
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-success gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             In Office
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Today, 1:00 pm
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="31"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-32.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Theresa Webb
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   56 tasks
                                                   </span>
                                                </div>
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
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-destructive gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             On Leave
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Week ago
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="32"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-33.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Guy Hawkins
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   68 tasks
                                                   </span>
                                                </div>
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
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-primary gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             Remote
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Today, 3:00 pm
                                          </td>
                                          <td>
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
                                             <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="33"/>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-2.5">
                                                <div class="">
                                                   <img class="h-9 rounded-full" src="static/metronic/tailwind/dist/assets/media/avatars/300-34.png"/>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                   <a class="leading-none font-medium text-sm text-mono hover:text-primary" href="#">
                                                   Floyd Miles
                                                   </a>
                                                   <span class="text-sm text-secondary-foreground font-normal">
                                                   43 tasks
                                                   </span>
                                                </div>
                                             </div>
                                          </td>
                                          <td>
                                             <div class="flex items-center gap-1.5">
                                                <img alt="flag" class="h-4 rounded-full" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/india.svg">
                                                <span class="leading-none text-foreground font-normal">
                                                India
                                                </span>
                                                </img>
                                             </div>
                                          </td>
                                          <td>
                                             <span class="kt-badge rounded-full kt-badge-outline kt-badge-success gap-1 items-center">
                                             <span class="kt-badge-dot size-1.5">
                                             </span>
                                             In Office
                                             </span>
                                          </td>
                                          <td class="text-foreground font-normal">
                                             Today, 11:45 am
                                          </td>
                                          <td>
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
                     <div class="smps2-dashboard" id="analytics">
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
                     <div class="kt-card" id="faq">
                        <div class="kt-card-header">
                           <h3 class="kt-card-title">
                              FAQ
                           </h3>
                        </div>
                        <div class="kt-card-content py-3">
                           <div data-kt-accordion="true" data-kt-accordion-expand-all="true">
                              <div class="kt-accordion-item not-last:border-b border-b-border" data-kt-accordion-item="true">
                                 <button aria-controls="faq_1_content" class="kt-accordion-toggle py-4" data-kt-accordion-toggle="#faq_1_content">
                                 <span class="text-base text-mono">
                                 How is pricing determined for each plan?
                                 </span>
                                 <span class="kt-accordion-active:hidden inline-flex">
                                 <i class="ki-filled ki-plus text-muted-foreground text-sm">
                                 </i>
                                 </span>
                                 <span class="kt-accordion-active:inline-flex hidden">
                                 <i class="ki-filled ki-minus text-muted-foreground text-sm">
                                 </i>
                                 </span>
                                 </button>
                                 <div class="kt-accordion-content hidden" id="faq_1_content">
                                    <div class="text-secondary-foreground text-base pb-4">
                                       Metronic embraces flexible licensing options that empower you to choose the perfect fit for your project's needs and budget. Understanding the factors influencing each plan's pricing helps you make an informed decision. Metronic embraces flexible licensing options that empower you to choose the perfect fit for your project's needs and budget. Understanding the factors influencing each plan's pricing helps you make an informed decision. Metronic embraces flexible licensing options that empower you to choose the perfect fit for your project's needs and budget. Understanding the factors influencing each plan's pricing helps you make an informed decision
                                    </div>
                                 </div>
                              </div>
                              <div class="kt-accordion-item not-last:border-b border-b-border" data-kt-accordion-item="true">
                                 <button aria-controls="faq_2_content" class="kt-accordion-toggle py-4" data-kt-accordion-toggle="#faq_2_content">
                                 <span class="text-base text-mono">
                                 What payment methods are accepted for subscriptions?
                                 </span>
                                 <span class="kt-accordion-active:hidden inline-flex">
                                 <i class="ki-filled ki-plus text-muted-foreground text-sm">
                                 </i>
                                 </span>
                                 <span class="kt-accordion-active:inline-flex hidden">
                                 <i class="ki-filled ki-minus text-muted-foreground text-sm">
                                 </i>
                                 </span>
                                 </button>
                                 <div class="kt-accordion-content hidden" id="faq_2_content">
                                    <div class="text-secondary-foreground text-base pb-4">
                                       Metronic embraces flexible licensing options that empower you to choose the perfect fit for your project's needs and budget. Understanding the factors influencing each plan's pricing helps you make an informed decision
                                    </div>
                                 </div>
                              </div>
                              <div class="kt-accordion-item not-last:border-b border-b-border" data-kt-accordion-item="true">
                                 <button aria-controls="faq_3_content" class="kt-accordion-toggle py-4" data-kt-accordion-toggle="#faq_3_content">
                                 <span class="text-base text-mono">
                                 Are there any hidden fees in the pricing?
                                 </span>
                                 <span class="kt-accordion-active:hidden inline-flex">
                                 <i class="ki-filled ki-plus text-muted-foreground text-sm">
                                 </i>
                                 </span>
                                 <span class="kt-accordion-active:inline-flex hidden">
                                 <i class="ki-filled ki-minus text-muted-foreground text-sm">
                                 </i>
                                 </span>
                                 </button>
                                 <div class="kt-accordion-content hidden" id="faq_3_content">
                                    <div class="text-secondary-foreground text-base pb-4">
                                       Metronic embraces flexible licensing options that empower you to choose the perfect fit for your project's needs and budget. Understanding the factors influencing each plan's pricing helps you make an informed decision
                                    </div>
                                 </div>
                              </div>
                              <div class="kt-accordion-item not-last:border-b border-b-border" data-kt-accordion-item="true">
                                 <button aria-controls="faq_4_content" class="kt-accordion-toggle py-4" data-kt-accordion-toggle="#faq_4_content">
                                 <span class="text-base text-mono">
                                 Is there a discount for annual subscriptions?
                                 </span>
                                 <span class="kt-accordion-active:hidden inline-flex">
                                 <i class="ki-filled ki-plus text-muted-foreground text-sm">
                                 </i>
                                 </span>
                                 <span class="kt-accordion-active:inline-flex hidden">
                                 <i class="ki-filled ki-minus text-muted-foreground text-sm">
                                 </i>
                                 </span>
                                 </button>
                                 <div class="kt-accordion-content hidden" id="faq_4_content">
                                    <div class="text-secondary-foreground text-base pb-4">
                                       Metronic embraces flexible licensing options that empower you to choose the perfect fit for your project's needs and budget. Understanding the factors influencing each plan's pricing helps you make an informed decision
                                    </div>
                                 </div>
                              </div>
                              <div class="kt-accordion-item not-last:border-b border-b-border" data-kt-accordion-item="true">
                                 <button aria-controls="faq_5_content" class="kt-accordion-toggle py-4" data-kt-accordion-toggle="#faq_5_content">
                                 <span class="text-base text-mono">
                                 Do you offer refunds on subscription cancellations?
                                 </span>
                                 <span class="kt-accordion-active:hidden inline-flex">
                                 <i class="ki-filled ki-plus text-muted-foreground text-sm">
                                 </i>
                                 </span>
                                 <span class="kt-accordion-active:inline-flex hidden">
                                 <i class="ki-filled ki-minus text-muted-foreground text-sm">
                                 </i>
                                 </span>
                                 </button>
                                 <div class="kt-accordion-content hidden" id="faq_5_content">
                                    <div class="text-secondary-foreground text-base pb-4">
                                       Metronic embraces flexible licensing options that empower you to choose the perfect fit for your project's needs and budget. Understanding the factors influencing each plan's pricing helps you make an informed decision
                                    </div>
                                 </div>
                              </div>
                              <div class="kt-accordion-item not-last:border-b border-b-border" data-kt-accordion-item="true">
                                 <button aria-controls="faq_6_content" class="kt-accordion-toggle py-4" data-kt-accordion-toggle="#faq_6_content">
                                 <span class="text-base text-mono">
                                 Can I add extra features to my current plan?
                                 </span>
                                 <span class="kt-accordion-active:hidden inline-flex">
                                 <i class="ki-filled ki-plus text-muted-foreground text-sm">
                                 </i>
                                 </span>
                                 <span class="kt-accordion-active:inline-flex hidden">
                                 <i class="ki-filled ki-minus text-muted-foreground text-sm">
                                 </i>
                                 </span>
                                 </button>
                                 <div class="kt-accordion-content hidden" id="faq_6_content">
                                    <div class="text-secondary-foreground text-base pb-4">
                                       Metronic embraces flexible licensing options that empower you to choose the perfect fit for your project's needs and budget. Understanding the factors influencing each plan's pricing helps you make an informed decision
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="" id="fraud">
                        <div class="grid gap-5 lg:gap-7.5">
                           <div class="kt-card kt-card-grid min-w-full">
                              <div class="kt-card-header py-5 flex-wrap">
                                 <h3 class="kt-card-title">
                                    Fraud & Integrity Report
                                 </h3>
                                 <label class="kt-label">
                                 Fraud Alerts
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
                                          <div data-kt-select-wrapper="" class="kt-select-wrapper hidden">
                                             <div data-kt-select-display="" class="kt-select-display " tabindex="0" role="button" data-selected="0" aria-haspopup="listbox" aria-expanded="false" aria-label="Select an option">
                                                <div data-kt-select-placeholder="" class="kt-select-placeholder ">Select an option</div>
                                             </div>
                                             <div data-kt-select-dropdown="" class="kt-select-dropdown hidden " style="z-index: 105;">
                                                <ul role="listbox" aria-label="Select an option" class="kt-select-options " data-kt-select-options="true">
                                                   <li data-kt-select-option="" data-value="5" data-text="5" class="kt-select-option " role="option" aria-selected="true">
                                                      <div class="kt-select-option-text" data-kt-text-container="true">5</div>
                                                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3.5 ms-auto hidden text-primary kt-select-option-selected:block">
                                                         <path d="M20 6 9 17l-5-5"></path>
                                                      </svg>
                                                   </li>
                                                   <li data-kt-select-option="" data-value="10" data-text="10" class="kt-select-option " role="option" aria-selected="false">
                                                      <div class="kt-select-option-text" data-kt-text-container="true">10</div>
                                                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3.5 ms-auto hidden text-primary kt-select-option-selected:block">
                                                         <path d="M20 6 9 17l-5-5"></path>
                                                      </svg>
                                                   </li>
                                                   <li data-kt-select-option="" data-value="20" data-text="20" class="kt-select-option " role="option" aria-selected="false">
                                                      <div class="kt-select-option-text" data-kt-text-container="true">20</div>
                                                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3.5 ms-auto hidden text-primary kt-select-option-selected:block">
                                                         <path d="M20 6 9 17l-5-5"></path>
                                                      </svg>
                                                   </li>
                                                   <li data-kt-select-option="" data-value="30" data-text="30" class="kt-select-option " role="option" aria-selected="false">
                                                      <div class="kt-select-option-text" data-kt-text-container="true">30</div>
                                                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3.5 ms-auto hidden text-primary kt-select-option-selected:block">
                                                         <path d="M20 6 9 17l-5-5"></path>
                                                      </svg>
                                                   </li>
                                                   <li data-kt-select-option="" data-value="50" data-text="50" class="kt-select-option " role="option" aria-selected="false">
                                                      <div class="kt-select-option-text" data-kt-text-container="true">50</div>
                                                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3.5 ms-auto hidden text-primary kt-select-option-selected:block">
                                                         <path d="M20 6 9 17l-5-5"></path>
                                                      </svg>
                                                   </li>
                                                </ul>
                                             </div>
                                          </div>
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
                              <img alt="image" class="dark:hidden max-h-44" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/illustrations/29.svg"/>
                              <img alt="image" class="light:hidden max-h-44" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/illustrations/29-dark.svg"/>
                           </div>
                        </div>
                        <div class="kt-card-footer justify-center">
                           <a class="kt-link kt-link-underlined kt-link-dashed" href="#">
                           Go to Help Center
                           </a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- end: grid -->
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