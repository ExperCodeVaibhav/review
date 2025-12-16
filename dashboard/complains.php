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
         <div class="kt-container-fixed">
            <div class="flex flex-wrap items-center lg:items-end justify-between gap-5 pb-7.5">
               <div class="flex flex-col justify-center gap-2">
                  <h1 class="text-xl font-medium leading-none text-mono">
                     Security  Complains
                  </h1>
                  <div class="flex items-center gap-2 font-medium">
                     <span class="text-sm text-secondary-foreground">
                     Authorized Devices for Report Access
                     </span>
                     <span class="size-0.75 bg-mono/50 rounded-full">
                     </span>
                     <a class="font-semibold kt-link kt-link-underlined kt-link-dashed" href="#">
                     Unlink All Devices
                     </a>
                  </div>
               </div>
            </div>
         </div>
         <!-- End of Container -->
         <!-- Container -->
         <div class="kt-container-fixed">
            <div class="grid gap-5 lg:gap-7.5">
               <div class="kt-card kt-card-grid min-w-full">
                  <div class="kt-card-header py-5 flex-wrap">
                     <h3 class="kt-card-title">
                        Security  Complains
                     </h3>
                     <label class="kt-label">
                     Push Alerts
                     <input class="kt-switch kt-switch-sm" name="check" type="checkbox" value="1"/>
                     </label>
                  </div>
                  <div class="kt-card-content">
                     <div class="grid" data-kt-datatable="true" data-kt-datatable-page-size="10">
                        <div class="kt-scrollable-x-auto">
                           <table class="kt-table table-auto kt-table-border" data-kt-datatable-table="true" id="security_log_table">
                              <thead>
                                 <tr>
                                    <th class="w-[60px]">
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-check="true" type="checkbox">
                                       </input>
                                    </th>
                                    <th class="min-w-[200px]">
                                       <span class="kt-table-col">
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
                                       <span class="kt-table-col">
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
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="1"/>
                                    </td>
                                    <td>
                                       2024-01-04T23:59:59Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-information-4 text-lg text-destructive">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Unauthorized Access
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Login Attempt Blocked
                                    </td>
                                    <td>
                                       192.168.10.15
                                    </td>
                                    <td>
                                       10.1.1.50
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge-warning">
                                       High
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="2"/>
                                    </td>
                                    <td>
                                       2024-01-04T22:30:00Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-key text-lg text-yellow-500">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Key Rotation
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Key Successfully Rotated
                                    </td>
                                    <td>
                                       10.0.0.1
                                    </td>
                                    <td>
                                       192.168.1.1
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge-primary">
                                       Medium
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="3"/>
                                    </td>
                                    <td>
                                       2024-01-04T21:15:25Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-magnifier text-lg text-primary">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Suspicious Login
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       User Account Locked
                                    </td>
                                    <td>
                                       172.16.254.3
                                    </td>
                                    <td>
                                       10.2.2.2
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge-warning">
                                       High
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="4"/>
                                    </td>
                                    <td>
                                       2024-01-04T20:05:10Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-shield-slash text-lg text-yellow-500">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Firewall Update
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       New Rule Implemented
                                    </td>
                                    <td>
                                       192.168.1.100
                                    </td>
                                    <td>
                                       172.16.0.1
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge-success">
                                       Low
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="5"/>
                                    </td>
                                    <td>
                                       2024-01-04T18:45:05Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-icon text-lg text-primary">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Traffic Anomaly
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Traffic Analysis Initiated
                                    </td>
                                    <td>
                                       10.0.1.200
                                    </td>
                                    <td>
                                       10.1.2.50
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-destructive">
                                       Critical
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="6"/>
                                    </td>
                                    <td>
                                       2024-01-04T17:30:00Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-lock-3 text-lg text-green-500">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Transfer Completed
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Login Attempt Blocked
                                    </td>
                                    <td>
                                       192.168.2.150
                                    </td>
                                    <td>
                                       192.168.2.1
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-primary">
                                       Medium
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="7"/>
                                    </td>
                                    <td>
                                       2024-01-04T16:00:15Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-file-down text-lg text-secondary-foreground">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Data Backup Completed
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Backup Verified
                                    </td>
                                    <td>
                                       10.1.1.20
                                    </td>
                                    <td>
                                       192.168.4.1
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-success">
                                       Low
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="8"/>
                                    </td>
                                    <td>
                                       2024-01-04T14:45:30Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-wifi-square text-lg text-violet-500">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Network Scanning
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Scanning Completed
                                    </td>
                                    <td>
                                       172.16.0.5
                                    </td>
                                    <td>
                                       10.3.3.3
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-primary">
                                       Medium
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="9"/>
                                    </td>
                                    <td>
                                       2024-01-04T13:20:00Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-shield-cross text-lg text-destructive">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Access Revoked
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Login Attempt Blocked
                                    </td>
                                    <td>
                                       192.168.3.30
                                    </td>
                                    <td>
                                       172.16.1.1
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-warning">
                                       High
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="10"/>
                                    </td>
                                    <td>
                                       2024-01-04T12:05:05Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-setting-2 text-lg text-primary">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          System Maintenance
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Maintenance Completed
                                    </td>
                                    <td>
                                       10.2.2.40
                                    </td>
                                    <td>
                                       192.168.5.1
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-success">
                                       Low
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="11"/>
                                    </td>
                                    <td>
                                       2024-01-04T10:30:00Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-key text-lg text-yellow-500">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Key Rotation
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Key Successfully Rotated
                                    </td>
                                    <td>
                                       10.0.0.2
                                    </td>
                                    <td>
                                       192.168.1.2
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge-primary">
                                       Medium
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="12"/>
                                    </td>
                                    <td>
                                       2024-01-04T09:15:25Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-magnifier text-lg text-primary">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Suspicious Login
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       User Account Locked
                                    </td>
                                    <td>
                                       172.16.254.4
                                    </td>
                                    <td>
                                       10.2.2.3
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge-warning">
                                       High
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="13"/>
                                    </td>
                                    <td>
                                       2024-01-04T08:05:10Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-shield-slash text-lg text-yellow-500">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Firewall Update
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       New Rule Implemented
                                    </td>
                                    <td>
                                       192.168.1.101
                                    </td>
                                    <td>
                                       172.16.0.2
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge-success">
                                       Low
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="14"/>
                                    </td>
                                    <td>
                                       2024-01-04T07:45:05Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-icon text-lg text-primary">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Traffic Anomaly
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Traffic Analysis Initiated
                                    </td>
                                    <td>
                                       10.0.1.201
                                    </td>
                                    <td>
                                       10.1.2.51
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-destructive">
                                       Critical
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="15"/>
                                    </td>
                                    <td>
                                       2024-01-04T06:30:00Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-lock-3 text-lg text-green-500">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Transfer Completed
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Login Attempt Blocked
                                    </td>
                                    <td>
                                       192.168.2.151
                                    </td>
                                    <td>
                                       192.168.2.2
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-primary">
                                       Medium
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="16"/>
                                    </td>
                                    <td>
                                       2024-01-04T05:00:15Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-file-down text-lg text-secondary-foreground">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Data Backup Completed
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Backup Verified
                                    </td>
                                    <td>
                                       10.1.1.21
                                    </td>
                                    <td>
                                       192.168.4.2
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-success">
                                       Low
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="17"/>
                                    </td>
                                    <td>
                                       2024-01-04T03:45:30Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-wifi-square text-lg text-violet-500">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Network Scanning
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Scanning Completed
                                    </td>
                                    <td>
                                       172.16.0.6
                                    </td>
                                    <td>
                                       10.3.3.4
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-primary">
                                       Medium
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="18"/>
                                    </td>
                                    <td>
                                       2024-01-04T02:20:00Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-shield-cross text-lg text-destructive">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Access Revoked
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Login Attempt Blocked
                                    </td>
                                    <td>
                                       192.168.3.31
                                    </td>
                                    <td>
                                       172.16.1.2
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-warning">
                                       High
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="19"/>
                                    </td>
                                    <td>
                                       2024-01-04T00:05:05Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-setting-2 text-lg text-primary">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          System Maintenance
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Maintenance Completed
                                    </td>
                                    <td>
                                       10.2.2.41
                                    </td>
                                    <td>
                                       192.168.5.2
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-success">
                                       Low
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="20"/>
                                    </td>
                                    <td>
                                       2024-01-03T22:30:00Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-key text-lg text-yellow-500">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Key Rotation
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Key Successfully Rotated
                                    </td>
                                    <td>
                                       10.0.0.3
                                    </td>
                                    <td>
                                       192.168.1.3
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge-primary">
                                       Medium
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="21"/>
                                    </td>
                                    <td>
                                       2024-01-03T21:15:25Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-magnifier text-lg text-primary">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Suspicious Login
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       User Account Locked
                                    </td>
                                    <td>
                                       172.16.254.5
                                    </td>
                                    <td>
                                       10.2.2.4
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge-warning">
                                       High
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="22"/>
                                    </td>
                                    <td>
                                       2024-01-03T20:05:10Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-shield-slash text-lg text-yellow-500">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Firewall Update
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       New Rule Implemented
                                    </td>
                                    <td>
                                       192.168.1.102
                                    </td>
                                    <td>
                                       172.16.0.3
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge-success">
                                       Low
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="23"/>
                                    </td>
                                    <td>
                                       2024-01-03T18:45:05Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-icon text-lg text-primary">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Traffic Anomaly
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Traffic Analysis Initiated
                                    </td>
                                    <td>
                                       10.0.1.202
                                    </td>
                                    <td>
                                       10.1.2.52
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-destructive">
                                       Critical
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="24"/>
                                    </td>
                                    <td>
                                       2024-01-03T17:30:00Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-lock-3 text-lg text-green-500">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Transfer Completed
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Login Attempt Blocked
                                    </td>
                                    <td>
                                       192.168.2.152
                                    </td>
                                    <td>
                                       192.168.2.3
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-primary">
                                       Medium
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="25"/>
                                    </td>
                                    <td>
                                       2024-01-03T16:00:15Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-file-down text-lg text-secondary-foreground">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Data Backup Completed
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Backup Verified
                                    </td>
                                    <td>
                                       10.1.1.22
                                    </td>
                                    <td>
                                       192.168.4.3
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-success">
                                       Low
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="26"/>
                                    </td>
                                    <td>
                                       2024-01-03T14:45:30Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-wifi-square text-lg text-violet-500">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Network Scanning
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Scanning Completed
                                    </td>
                                    <td>
                                       172.16.0.7
                                    </td>
                                    <td>
                                       10.3.3.5
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-primary">
                                       Medium
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
                                       <i class="ki-filled ki-notepad">
                                       </i>
                                       </a>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input class="kt-checkbox kt-checkbox-sm" data-kt-datatable-row-check="true" type="checkbox" value="27"/>
                                    </td>
                                    <td>
                                       2024-01-03T13:20:00Z
                                    </td>
                                    <td>
                                       <div class="flex items-center gap-1.5">
                                          <i class="ki-filled ki-shield-cross text-lg text-destructive">
                                          </i>
                                          <span class="leading-none font-semibold text-secondary-foreground">
                                          Access Revoked
                                          </span>
                                       </div>
                                    </td>
                                    <td>
                                       Login Attempt Blocked
                                    </td>
                                    <td>
                                       192.168.3.32
                                    </td>
                                    <td>
                                       172.16.1.3
                                    </td>
                                    <td>
                                       <span class="kt-badge kt-badge-outline kt-badge kt-badge-outline kt-badge-warning">
                                       High
                                       </span>
                                    </td>
                                    <td>
                                       <a class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm" href="#">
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
                           <img alt="image" class="dark:hidden max-h-[150px]" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/illustrations/2.svg"/>
                           <img alt="image" class="light:hidden max-h-[150px]" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/illustrations/2-dark.svg"/>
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
                           <img alt="image" class="dark:hidden max-h-[150px]" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/illustrations/4.svg"/>
                           <img alt="image" class="light:hidden max-h-[150px]" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/illustrations/4-dark.svg"/>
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
      <script src="static/metronic/tailwind/dist/assets/js/claimjs.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
      <!-- End of Scripts -->
   </body>
</html>