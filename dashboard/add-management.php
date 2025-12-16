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
         <div class="management-popup-unique" id="management-popup-unique">
            <form class="management-form-unique">
               <span class="management-close-unique" onclick="closeManagementPopup()">&times;</span>
               <h2 class="management-title-unique">Add Management</h2>
               <input type="text" class="management-input-unique" placeholder="Full Name" />
               <input type="text" class="management-input-unique" placeholder="Designation" />
               <input type="email" class="management-input-unique" placeholder="Email" />
               <input type="tel" class="management-input-unique" placeholder="Phone Number" />
               <input type="text" class="management-input-unique" placeholder="Department" />
               <input type="date" class="management-input-unique" placeholder="Joining Date" />
               <input type="text" class="management-input-unique" placeholder="Employee ID" />
               <input type="text" class="management-input-unique" placeholder="Reporting Manager" />
               <input type="text" class="management-input-unique" placeholder="Location" />
               <input type="text" class="management-input-unique" placeholder="Work Shift" />
               <select class="management-select-unique">
                  <option value="">Status</option>
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
               </select>
               <input type="url" class="management-input-unique" placeholder="LinkedIn Profile" />
               <input type="url" class="management-input-unique" placeholder="Twitter Profile" />
               <input type="url" class="management-input-unique" placeholder="Facebook Profile" />
               <input type="text" class="management-input-unique" placeholder="Specialization" />
               <input type="text" class="management-input-unique" placeholder="Expertise" />
               <input type="text" class="management-input-unique" placeholder="Highest Qualification" />
               <input type="text" class="management-input-unique" placeholder="Hobbies" />
               <input type="file" class="management-file-unique" />
               <textarea class="management-textarea-unique" rows="3" placeholder="Additional Notes"></textarea>
               <button type="submit" class="management-submit-unique">Add Management</button>
            </form>
         </div>
         <!-- Container -->
         <div class="kt-container-fixed" id="contentContainer">
         </div>
         <!-- End of Container -->
         <!-- Container -->
         <div class="kt-container-fixed">
            <div class="flex flex-wrap items-center lg:items-end justify-between gap-5 pb-7.5">
               <div class="flex flex-col justify-center gap-2">
                  <h1 class="text-xl font-medium leading-none text-mono">
                     Add Management
                  </h1>
                  <div class="flex items-center gap-2 text-sm font-normal text-secondary-foreground">
                     Central Hub for Personal Customization
                  </div>
               </div>
               <div class="flex items-center gap-2.5">
                  <a class="kt-btn kt-btn-primary"  onclick="openManagementPopup()">
                  Add Management
                  </a>
               </div>
            </div>
         </div>
         <!-- End of Container -->
         <!-- Container -->
         <div class="kt-container-fixed">
            <div class="grid gap-5 lg:gap-7.5">
               <div class="kt-card kt-card-grid min-w-full">
                  <div class="kt-card-header flex-wrap gap-2">
                     <h3 class="kt-card-title text-sm">
                        Showing 20 of 34 users
                     </h3>
                     <div class="flex flex-wrap gap-2 lg:gap-5">
                        <div class="flex">
                           <label class="kt-input">
                           <i class="ki-filled ki-magnifier">
                           </i>
                           <input data-kt-datatable-search="#team_crew_table" placeholder="Search users" type="text" value=""/>
                           </label>
                        </div>
                        <div class="flex flex-wrap gap-2.5">
                           <select class="kt-select w-36" data-kt-select="true" data-kt-select-placeholder="Select a status">
                              <option value="1">
                                 Active
                              </option>
                              <option value="2">
                                 Disabled
                              </option>
                              <option value="2">
                                 Pending
                              </option>
                           </select>
                           <select class="kt-select w-36" data-kt-select="true" data-kt-select-placeholder="Select a sort">
                              <option value="1">
                                 Latest
                              </option>
                              <option value="2">
                                 Older
                              </option>
                              <option value="3">
                                 Oldest
                              </option>
                           </select>
                           <button class="kt-btn kt-btn-outline kt-btn-primary">
                           <i class="ki-filled ki-setting-4">
                           </i>
                           Filters
                           </button>
                        </div>
                     </div>
                  </div>
                  <div class="kt-card-content">
                     <div data-kt-datatable="true" data-kt-datatable-state-save="false" id="team_crew_table">
                        <div class="kt-scrollable-x-auto">
                           <table class="kt-table table-auto kt-table-border" data-kt-datatable-table="true">
                              <thead>
                                 <tr>
                                    <th class="w-[60px] text-center">
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-check="true" type="checkbox"/>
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
                                    <th class="min-w-[180px]">
                                       <span class="kt-table-col">
                                       <span class="kt-table-col-label">
                                       Role
                                       </span>
                                       <span class="kt-table-col-sort">
                                       </span>
                                       </span>
                                    </th>
                                    <th class="min-w-[180px]">
                                       <span class="kt-table-col">
                                       <span class="kt-table-col-label">
                                       Status
                                       </span>
                                       <span class="kt-table-col-sort">
                                       </span>
                                       </span>
                                    </th>
                                    <th class="min-w-[180px]">
                                       <span class="kt-table-col">
                                       <span class="kt-table-col-label">
                                       Location
                                       </span>
                                       <span class="kt-table-col-sort">
                                       </span>
                                       </span>
                                    </th>
                                    <th class="min-w-[180px]">
                                       <span class="kt-table-col">
                                       <span class="kt-table-col-label">
                                       Activity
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-1.png">
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Esther Howard
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             esther.howard@gmail.com
                                             </a>
                                          </div>
                                          </img>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Editor
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-destructive kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       On Leave
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/malaysia.svg">
                                          Malaysia
                                          </img>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Week ago
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png">
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Cody Fisher
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             cody.fisher@gmail.com
                                             </a>
                                          </div>
                                          </img>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Manager
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-primary kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       Remote
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/canada.svg">
                                          Canada
                                          </img>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Current session
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-3.png">
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Tyler Hero
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             tyler.hero@gmail.com
                                             </a>
                                          </div>
                                          </img>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Super Admin
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-success kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       In Office
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/estonia.svg"/>
                                          Estonia
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Current session
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-4.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Robert Fox
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             robert.fox@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Developer
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-success kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       In Office
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/united-states.svg"/>
                                          USA
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Today, 15:02
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-5.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Leslie Alexander
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             leslie.alexander@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Super Admin
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-success kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       In Office
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/india.svg"/>
                                          India
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Month ago
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-6.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             John Smith
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             john.smith@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Designer
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-destructive kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       On Leave
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/australia.svg"/>
                                          Australia
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Yesterday, 14:23
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-7.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Emily Johnson
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             emily.johnson@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Developer
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-primary kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       Remote
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/france.svg"/>
                                          France
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Today, 10:12
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-8.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Michael Brown
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             michael.brown@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       QA Engineer
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-success kt-badge-outline rounded-[30px]">
                                       <span class="size-1.5 rounded-full bg-green-500">
                                       </span>
                                       In Office
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/germany.svg"/>
                                          Germany
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Today, 09:45
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-9.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             William Davis
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             william.davis@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Support
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-destructive kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       On Leave
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/spain.svg"/>
                                          Spain
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Last week
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-10.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Olivia Martinez
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             olivia.martinez@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Product Manager
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-primary kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       Remote
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/italy.svg"/>
                                          Italy
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Current session
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-11.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Jacob Jones
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             jacob.jones@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Analyst
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-primary kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       Remote
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/ukraine.svg"/>
                                          Ukraine
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Today, 9:53 am
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-12.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Daniel Wilson
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             daniel.wilson@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       CTO
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-success kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       In Office
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/japan.svg"/>
                                          Japan
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Yesterday, 17:45
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-13.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Sophia Lee
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             sophia.lee@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       HR
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-destructive kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       On Leave
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/south-korea.svg"/>
                                          South Korea
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Week ago
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-14.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             James Miller
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             james.miller@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       DevOps
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-success kt-badge-outline rounded-[30px]">
                                       <span class="size-1.5 rounded-full bg-green-500">
                                       </span>
                                       In Office
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/russia.svg"/>
                                          Russia
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Today, 11:30
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-15.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Linda Scott
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             linda.scott@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Designer
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-primary kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       Remote
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/netherlands.svg"/>
                                          Netherlands
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Today, 13:22
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-16.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Anthony Thomas
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             anthony.thomas@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Engineer
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-success kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       In Office
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/sweden.svg"/>
                                          Sweden
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Month ago
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-17.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Christopher Martinez
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             christopher.martinez@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Analyst
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-destructive kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       On Leave
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/mexico.svg"/>
                                          Mexico
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Yesterday, 10:50
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-18.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Ronald Richards
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             ronald.richards@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Manager
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-primary kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       Remote
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/uruguay.svg"/>
                                          Uruguay
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Current session
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-19.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Jennifer Thomas
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             jennifer.thomas@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       HR
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-success kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       In Office
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/brazil.svg"/>
                                          Brazil
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Today, 14:20
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-20.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Guy Hawkins
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             guy.hawkins@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       HR
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-primary kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       Remote
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/turkey.svg"/>
                                          Turkey
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Current session
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-21.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Natalie Watson
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             natalie.watson@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Editor
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-destructive kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       On Leave
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/finland.svg"/>
                                          Finland
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Week ago
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-22.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Marvin McKinney
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             marvin.mckenney@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Viewer
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-success kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       In Office
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/latvia.svg"/>
                                          Latvia
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Week ago
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-23.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Theresa Webb
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             theresa.webb@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Admin
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-destructive kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       On Leave
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/brazil.svg"/>
                                          Brazil
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Current session
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-24.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Brian Ross
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             brian.ross@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Designer
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-primary kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       Remote
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/norway.svg"/>
                                          Norway
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Today, 08:30
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-25.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Donald Coleman
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             donald.coleman@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Manager
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-success kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       In Office
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/ireland.svg"/>
                                          Ireland
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Yesterday, 12:00
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-26.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Jason Reed
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             jason.reed@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Engineer
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-success kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       In Office
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/belgium.svg"/>
                                          Belgium
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Month ago
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-27.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Paul Walker
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             paul.walker@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Developer
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-destructive kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       On Leave
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/denmark.svg"/>
                                          Denmark
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Yesterday, 16:00
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-28.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Andrew Mitchell
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             andrew.mitchell@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Product Manager
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-primary kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       Remote
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/portugal.svg"/>
                                          Portugal
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Today, 12:45
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-29.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Kevin Evans
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             kevin.evans@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Support
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-success kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       In Office
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/austria.svg"/>
                                          Austria
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Today, 14:00
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-30.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Steven Harris
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             steven.harris@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Admin
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-primary kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       Remote
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/greece.svg"/>
                                          Greece
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Current session
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-31.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Thomas Clark
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             thomas.clark@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Analyst
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-success kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       In Office
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/switzerland.svg"/>
                                          Switzerland
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Today, 11:00
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-32.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Justin Adams
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             justin.adams@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Viewer
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-destructive kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       On Leave
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/czech-republic.svg"/>
                                          Czech Republic
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Yesterday, 15:30
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-33.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Charles Carter
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             charles.carter@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Engineer
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-success kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       In Office
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/hungary.svg"/>
                                          Hungary
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Today, 10:30
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="34"/>
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-2.5">
                                          <img alt="" class="rounded-full size-9 shrink-0" src="static/metronic/tailwind/dist/assets/media/avatars/300-34.png"/>
                                          <div class="flex flex-col">
                                             <a class="text-sm font-medium text-mono hover:text-primary mb-px" href="#">
                                             Jessica Evans
                                             </a>
                                             <a class="text-sm text-secondary-foreground font-normal hover:text-primary" href="#">
                                             jessica.evans@gmail.com
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Designer
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-primary kt-badge-outline rounded-[30px]">
                                       <span class="kt-badge-dot size-1.5">
                                       </span>
                                       Remote
                                       </span>
                                    </td>
                                    <td>
                                       <div class="flex items-center text-foreground font-normal gap-1.5">
                                          <img alt="" class="rounded-full size-4 shrink-0" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/flags/poland.svg"/>
                                          Poland
                                       </div>
                                    </td>
                                    <td class="text-foreground font-normal">
                                       Today, 13:45
                                    </td>
                                    <td class="text-center">
                                       <div class="kt-menu flex-inline" data-kt-menu="true">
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
               <div class="kt-card">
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
                           <img alt="image" class="dark:hidden max-h-[150px]" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/illustrations/29.svg"/>
                           <img alt="image" class="light:hidden max-h-[150px]" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/illustrations/29-dark.svg"/>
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
                           <img alt="image" class="dark:hidden max-h-[150px]" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/illustrations/31.svg"/>
                           <img alt="image" class="light:hidden max-h-[150px]" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/illustrations/31-dark.svg"/>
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
         <!-- End of Container -->
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script>
         function openManagementPopup() {
         document.getElementById('management-popup-unique').classList.add('active');
         }
         function closeManagementPopup() {
         document.getElementById('management-popup-unique').classList.remove('active');
         }
         document.querySelector('.management-form-unique').onsubmit = function(e) {
         e.preventDefault();
         // Your submit logic here
         closeManagementPopup();
         };
         
      </script>
      <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
      <!-- End of Scripts -->
   </body>
</html>