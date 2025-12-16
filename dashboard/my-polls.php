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
         <!-- End of Container -->
         <!-- Container -->
         <!-- End of Container -->
         <!-- HTML -->
         <div class="custom-pollbar-container">
            <input type="text" placeholder="Search polls by title, ID, or creator..." class="custom-pollbar-search" />
            <select class="custom-pollbar-status">
               <option>Status: All</option>
               <option>Status: Active</option>
               <option>Status: Closed</option>
            </select>
            <select class="custom-pollbar-category">
               <option>Category: All</option>
               <option>Category 1</option>
               <option>Category 2</option>
            </select>
         </div>
         <div class="kt-container-fixed">
            <!-- begin: projects -->
            <div class="flex flex-col items-stretch gap-5 lg:gap-7.5">
               <!-- begin: toolbar -->
               <div class="flex flex-wrap items-center gap-5 justify-between">
                  <h3 class="text-lg text-mono font-semibold">
                     12 Polls
                  </h3>
                  <div class="kt-toggle-group" data-kt-tabs="true">
                     <a class="kt-btn kt-btn-icon active" data-kt-tab-toggle="#projects_cards" href="#">
                     <i class="ki-filled ki-category">
                     </i>
                     </a>
                     <a class="kt-btn kt-btn-icon" data-kt-tab-toggle="#projects_list" href="#">
                     <i class="ki-filled ki-row-horizontal">
                     </i>
                     </a>
                     <button class="kt-btn kt-btn-primary" onclick="window.location='create-new-polls.php'" style="    background-color: var(--primary);
                        color: #fff;
                        margin-left: 10px;
                        border-radius: 10px;">
                     <i class="ki-filled ki-plus-squared" style="    
                        color: #fff;
                        ">
                     </i>
                     New Campaign
                     </button>
                  </div>
               </div>
               <!-- end: toolbar -->
               <!-- begin: cards -->
               <div id="projects_cards">
                  <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-5 lg:gap-7.5">
                     <div class="kt-card p-7.5">
                        <div class="flex items-center justify-between mb-3 lg:mb-6">
                           <div class="flex items-center justify-center size-[50px] rounded-lg bg-accent/60">
                              <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/plurk.svg"/>
                           </div>
                           <span class="kt-badge kt-badge-primary kt-badge-outline">
                           In Progress
                           </span>
                           <div class="kt-menu" data-kt-menu="true">
                              <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                 <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                 <i class="ki-filled ki-dots-vertical text-lg">
                                 </i>
                                 </button>
                                 <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                        </div>
                        <div class="flex flex-col mb-3 lg:mb-6">
                           <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                           Phoenix SaaS
                           </a>
                           <span class="text-sm text-secondary-foreground">
                           Real-time photo sharing app
                           </span>
                        </div>
                        <div class="flex items-center gap-5 mb-3.5 lg:mb-7">
                           <span class="text-sm text-secondary-foreground">
                           Start:
                           <span class="text-sm font-medium text-foreground">
                           Mar 06
                           </span>
                           </span>
                           <span class="text-sm text-secondary-foreground">
                           End:
                           <span class="text-sm font-medium text-foreground">
                           Dec 21
                           </span>
                           </span>
                        </div>
                        <div class="kt-progress h-1.5 kt-progress-primary mb-4 lg:mb-8">
                           <div class="kt-progress-indicator" style="width: 55%">
                           </div>
                        </div>
                        <div class="flex -space-x-2">
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-4.png"/>
                           </div>
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png"/>
                           </div>
                           <div class="flex">
                              <span class="hover:z-5 relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-primary-foreground ring-background bg-primary">
                              S
                              </span>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7.5">
                        <div class="flex items-center justify-between mb-3 lg:mb-6">
                           <div class="flex items-center justify-center size-[50px] rounded-lg bg-accent/60">
                              <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/telegram.svg"/>
                           </div>
                           <span class="kt-badge kt-badge-success kt-badge-outline">
                           Completed
                           </span>
                           <div class="kt-menu" data-kt-menu="true">
                              <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                 <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                 <i class="ki-filled ki-dots-vertical text-lg">
                                 </i>
                                 </button>
                                 <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                        </div>
                        <div class="flex flex-col mb-3 lg:mb-6">
                           <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                           Radiant Wave
                           </a>
                           <span class="text-sm text-secondary-foreground">
                           Short-term accommodation marketplace
                           </span>
                        </div>
                        <div class="flex items-center gap-5 mb-3.5 lg:mb-7">
                           <span class="text-sm text-secondary-foreground">
                           Start:
                           <span class="text-sm font-medium text-foreground">
                           Mar 09
                           </span>
                           </span>
                           <span class="text-sm text-secondary-foreground">
                           End:
                           <span class="text-sm font-medium text-foreground">
                           Dec 23
                           </span>
                           </span>
                        </div>
                        <div class="kt-progress h-1.5 kt-progress-success mb-4 lg:mb-8">
                           <div class="kt-progress-indicator" style="width: 100%">
                           </div>
                        </div>
                        <div class="flex -space-x-2">
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-24.png"/>
                           </div>
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-7.png"/>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7.5">
                        <div class="flex items-center justify-between mb-3 lg:mb-6">
                           <div class="flex items-center justify-center size-[50px] rounded-lg bg-accent/60">
                              <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/quickbooks.svg"/>
                           </div>
                           <span class="kt-badge kt-badge-primary kt-badge-outline">
                           In Progress
                           </span>
                           <div class="kt-menu" data-kt-menu="true">
                              <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                 <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                 <i class="ki-filled ki-dots-vertical text-lg">
                                 </i>
                                 </button>
                                 <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                        </div>
                        <div class="flex flex-col mb-3 lg:mb-6">
                           <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                           Horizon Quest
                           </a>
                           <span class="text-sm text-secondary-foreground">
                           Team communication and collaboration
                           </span>
                        </div>
                        <div class="flex items-center gap-5 mb-3.5 lg:mb-7">
                           <span class="text-sm text-secondary-foreground">
                           Start:
                           <span class="text-sm font-medium text-foreground">
                           Mar 03
                           </span>
                           </span>
                           <span class="text-sm text-secondary-foreground">
                           End:
                           <span class="text-sm font-medium text-foreground">
                           Dec 11
                           </span>
                           </span>
                        </div>
                        <div class="kt-progress h-1.5 kt-progress-primary mb-4 lg:mb-8">
                           <div class="kt-progress-indicator" style="width: 19%">
                           </div>
                        </div>
                        <div class="flex -space-x-2">
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-1.png"/>
                           </div>
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png"/>
                           </div>
                           <div class="flex">
                              <span class="hover:z-5 relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-destructive-inverse ring-background bg-destructive">
                              M
                              </span>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7.5">
                        <div class="flex items-center justify-between mb-3 lg:mb-6">
                           <div class="flex items-center justify-center size-[50px] rounded-lg bg-accent/60">
                              <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/google-analytics.svg"/>
                           </div>
                           <span class="kt-badge kt-badge-outline">
                           Upcoming
                           </span>
                           <div class="kt-menu" data-kt-menu="true">
                              <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                 <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                 <i class="ki-filled ki-dots-vertical text-lg">
                                 </i>
                                 </button>
                                 <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                        </div>
                        <div class="flex flex-col mb-3 lg:mb-6">
                           <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                           Golden Gate Analytics
                           </a>
                           <span class="text-sm text-secondary-foreground">
                           Note-taking and organization app
                           </span>
                        </div>
                        <div class="flex items-center gap-5 mb-3.5 lg:mb-7">
                           <span class="text-sm text-secondary-foreground">
                           Start:
                           <span class="text-sm font-medium text-foreground">
                           Mar 22
                           </span>
                           </span>
                           <span class="text-sm text-secondary-foreground">
                           End:
                           <span class="text-sm font-medium text-foreground">
                           Dec 14
                           </span>
                           </span>
                        </div>
                        <div class="kt-progress h-1.5 kt-progress-input mb-4 lg:mb-8">
                           <div class="kt-progress-indicator" style="width: 100%">
                           </div>
                        </div>
                        <div class="flex -space-x-2">
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-5.png"/>
                           </div>
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-17.png"/>
                           </div>
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-16.png"/>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7.5">
                        <div class="flex items-center justify-between mb-3 lg:mb-6">
                           <div class="flex items-center justify-center size-[50px] rounded-lg bg-accent/60">
                              <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/google-webdev.svg"/>
                           </div>
                           <span class="kt-badge kt-badge-success kt-badge-outline">
                           Completed
                           </span>
                           <div class="kt-menu" data-kt-menu="true">
                              <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                 <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                 <i class="ki-filled ki-dots-vertical text-lg">
                                 </i>
                                 </button>
                                 <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                        </div>
                        <div class="flex flex-col mb-3 lg:mb-6">
                           <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                           Celestial SaaS
                           </a>
                           <span class="text-sm text-secondary-foreground">
                           CRM App application to HR efficienty
                           </span>
                        </div>
                        <div class="flex items-center gap-5 mb-3.5 lg:mb-7">
                           <span class="text-sm text-secondary-foreground">
                           Start:
                           <span class="text-sm font-medium text-foreground">
                           Mar 14
                           </span>
                           </span>
                           <span class="text-sm text-secondary-foreground">
                           End:
                           <span class="text-sm font-medium text-foreground">
                           Dec 25
                           </span>
                           </span>
                        </div>
                        <div class="kt-progress h-1.5 kt-progress-success mb-4 lg:mb-8">
                           <div class="kt-progress-indicator" style="width: 100%">
                           </div>
                        </div>
                        <div class="flex -space-x-2">
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-6.png"/>
                           </div>
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-23.png"/>
                           </div>
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-12.png"/>
                           </div>
                           <div class="flex">
                              <span class="relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-primary-foreground ring-background bg-primary">
                              +10
                              </span>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7.5">
                        <div class="flex items-center justify-between mb-3 lg:mb-6">
                           <div class="flex items-center justify-center size-[50px] rounded-lg bg-accent/60">
                              <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/figma.svg"/>
                           </div>
                           <span class="kt-badge kt-badge-outline">
                           Upcoming
                           </span>
                           <div class="kt-menu" data-kt-menu="true">
                              <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                 <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                 <i class="ki-filled ki-dots-vertical text-lg">
                                 </i>
                                 </button>
                                 <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                        </div>
                        <div class="flex flex-col mb-3 lg:mb-6">
                           <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                           Nexus Design System
                           </a>
                           <span class="text-sm text-secondary-foreground">
                           Online discussion and forum platform
                           </span>
                        </div>
                        <div class="flex items-center gap-5 mb-3.5 lg:mb-7">
                           <span class="text-sm text-secondary-foreground">
                           Start:
                           <span class="text-sm font-medium text-foreground">
                           Mar 17
                           </span>
                           </span>
                           <span class="text-sm text-secondary-foreground">
                           End:
                           <span class="text-sm font-medium text-foreground">
                           Dec 08
                           </span>
                           </span>
                        </div>
                        <div class="kt-progress h-1.5 kt-progress-input mb-4 lg:mb-8">
                           <div class="kt-progress-indicator" style="width: 100%">
                           </div>
                        </div>
                        <div class="flex -space-x-2">
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-14.png"/>
                           </div>
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-3.png"/>
                           </div>
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-19.png"/>
                           </div>
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-9.png"/>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7.5">
                        <div class="flex items-center justify-between mb-3 lg:mb-6">
                           <div class="flex items-center justify-center size-[50px] rounded-lg bg-accent/60">
                              <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/btcchina.svg"/>
                           </div>
                           <span class="kt-badge kt-badge-primary kt-badge-outline">
                           In Progress
                           </span>
                           <div class="kt-menu" data-kt-menu="true">
                              <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                 <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                 <i class="ki-filled ki-dots-vertical text-lg">
                                 </i>
                                 </button>
                                 <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                        </div>
                        <div class="flex flex-col mb-3 lg:mb-6">
                           <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                           Neptune App
                           </a>
                           <span class="text-sm text-secondary-foreground">
                           Team messaging and collaboration
                           </span>
                        </div>
                        <div class="flex items-center gap-5 mb-3.5 lg:mb-7">
                           <span class="text-sm text-secondary-foreground">
                           Start:
                           <span class="text-sm font-medium text-foreground">
                           Mar 09
                           </span>
                           </span>
                           <span class="text-sm text-secondary-foreground">
                           End:
                           <span class="text-sm font-medium text-foreground">
                           Dec 23
                           </span>
                           </span>
                        </div>
                        <div class="kt-progress h-1.5 kt-progress-primary mb-4 lg:mb-8">
                           <div class="kt-progress-indicator" style="width: 35%">
                           </div>
                        </div>
                        <div class="flex -space-x-2">
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-21.png"/>
                           </div>
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-32.png"/>
                           </div>
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png"/>
                           </div>
                           <div class="flex">
                              <span class="relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-white ring-background bg-green-500">
                              +1
                              </span>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7.5">
                        <div class="flex items-center justify-between mb-3 lg:mb-6">
                           <div class="flex items-center justify-center size-[50px] rounded-lg bg-accent/60">
                              <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/patientory.svg"/>
                           </div>
                           <span class="kt-badge kt-badge-outline">
                           Upcoming
                           </span>
                           <div class="kt-menu" data-kt-menu="true">
                              <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                 <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                 <i class="ki-filled ki-dots-vertical text-lg">
                                 </i>
                                 </button>
                                 <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                        </div>
                        <div class="flex flex-col mb-3 lg:mb-6">
                           <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                           SparkleTech
                           </a>
                           <span class="text-sm text-secondary-foreground">
                           Meditation and relaxation app
                           </span>
                        </div>
                        <div class="flex items-center gap-5 mb-3.5 lg:mb-7">
                           <span class="text-sm text-secondary-foreground">
                           Start:
                           <span class="text-sm font-medium text-foreground">
                           Mar 14
                           </span>
                           </span>
                           <span class="text-sm text-secondary-foreground">
                           End:
                           <span class="text-sm font-medium text-foreground">
                           Dec 21
                           </span>
                           </span>
                        </div>
                        <div class="kt-progress h-1.5 kt-progress-input mb-4 lg:mb-8">
                           <div class="kt-progress-indicator" style="width: 100%">
                           </div>
                        </div>
                        <div class="flex -space-x-2">
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-4.png"/>
                           </div>
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png"/>
                           </div>
                           <div class="flex">
                              <span class="hover:z-5 relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-white ring-background bg-green-500">
                              K
                              </span>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7.5">
                        <div class="flex items-center justify-between mb-3 lg:mb-6">
                           <div class="flex items-center justify-center size-[50px] rounded-lg bg-accent/60">
                              <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/jira.svg"/>
                           </div>
                           <span class="kt-badge kt-badge-success kt-badge-outline">
                           Completed
                           </span>
                           <div class="kt-menu" data-kt-menu="true">
                              <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                 <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                 <i class="ki-filled ki-dots-vertical text-lg">
                                 </i>
                                 </button>
                                 <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                        </div>
                        <div class="flex flex-col mb-3 lg:mb-6">
                           <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                           EmberX CRM
                           </a>
                           <span class="text-sm text-secondary-foreground">
                           Commission-free stock trading
                           </span>
                        </div>
                        <div class="flex items-center gap-5 mb-3.5 lg:mb-7">
                           <span class="text-sm text-secondary-foreground">
                           Start:
                           <span class="text-sm font-medium text-foreground">
                           Mar 01
                           </span>
                           </span>
                           <span class="text-sm text-secondary-foreground">
                           End:
                           <span class="text-sm font-medium text-foreground">
                           Dec 13
                           </span>
                           </span>
                        </div>
                        <div class="kt-progress h-1.5 kt-progress-success mb-4 lg:mb-8">
                           <div class="kt-progress-indicator" style="width: 100%">
                           </div>
                        </div>
                        <div class="flex -space-x-2">
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-12.png"/>
                           </div>
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-20.png"/>
                           </div>
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-3.png"/>
                           </div>
                           <div class="flex">
                              <span class="relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-white ring-background bg-green-500">
                              +5
                              </span>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7.5">
                        <div class="flex items-center justify-between mb-3 lg:mb-6">
                           <div class="flex items-center justify-center size-[50px] rounded-lg bg-accent/60">
                              <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/plastic-scm.svg"/>
                           </div>
                           <span class="kt-badge kt-badge-outline">
                           Upcoming
                           </span>
                           <div class="kt-menu" data-kt-menu="true">
                              <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                 <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                 <i class="ki-filled ki-dots-vertical text-lg">
                                 </i>
                                 </button>
                                 <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                        </div>
                        <div class="flex flex-col mb-3 lg:mb-6">
                           <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                           LunaLink
                           </a>
                           <span class="text-sm text-secondary-foreground">
                           Meditation and relaxation app
                           </span>
                        </div>
                        <div class="flex items-center gap-5 mb-3.5 lg:mb-7">
                           <span class="text-sm text-secondary-foreground">
                           Start:
                           <span class="text-sm font-medium text-foreground">
                           Mar 14
                           </span>
                           </span>
                           <span class="text-sm text-secondary-foreground">
                           End:
                           <span class="text-sm font-medium text-foreground">
                           Dec 21
                           </span>
                           </span>
                        </div>
                        <div class="kt-progress h-1.5 kt-progress-input mb-4 lg:mb-8">
                           <div class="kt-progress-indicator" style="width: 100%">
                           </div>
                        </div>
                        <div class="flex -space-x-2">
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-16.png"/>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7.5">
                        <div class="flex items-center justify-between mb-3 lg:mb-6">
                           <div class="flex items-center justify-center size-[50px] rounded-lg bg-accent/60">
                              <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/perrier.svg"/>
                           </div>
                           <span class="kt-badge kt-badge-primary kt-badge-outline">
                           In Progress
                           </span>
                           <div class="kt-menu" data-kt-menu="true">
                              <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                 <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                 <i class="ki-filled ki-dots-vertical text-lg">
                                 </i>
                                 </button>
                                 <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                        </div>
                        <div class="flex flex-col mb-3 lg:mb-6">
                           <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                           TerraCrest App
                           </a>
                           <span class="text-sm text-secondary-foreground">
                           Video conferencing software
                           </span>
                        </div>
                        <div class="flex items-center gap-5 mb-3.5 lg:mb-7">
                           <span class="text-sm text-secondary-foreground">
                           Start:
                           <span class="text-sm font-medium text-foreground">
                           Mar 22
                           </span>
                           </span>
                           <span class="text-sm text-secondary-foreground">
                           End:
                           <span class="text-sm font-medium text-foreground">
                           Dec 28
                           </span>
                           </span>
                        </div>
                        <div class="kt-progress h-1.5 kt-progress-primary mb-4 lg:mb-8">
                           <div class="kt-progress-indicator" style="width: 55%">
                           </div>
                        </div>
                        <div class="flex -space-x-2">
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-4.png"/>
                           </div>
                           <div class="flex">
                              <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-9.png"/>
                           </div>
                           <div class="flex">
                              <span class="hover:z-5 relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-primary-foreground ring-background bg-primary">
                              F
                              </span>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- end: cards -->
               <!-- begin: list -->
               <div class="hidden" id="projects_list">
                  <div class="flex flex-col gap-5 lg:gap-7.5">
                     <div class="kt-card p-7">
                        <div class="flex items-center flex-wrap justify-between gap-5">
                           <div class="flex items-center gap-3.5">
                              <div class="flex items-center justify-center size-14 shrink-0 rounded-lg bg-accent/60">
                                 <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/plurk.svg">
                                 </img>
                              </div>
                              <div class="flex flex-col">
                                 <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                                 Phoenix SaaS
                                 </a>
                                 <span class="text-sm text-secondary-foreground">
                                 Real-time photo sharing app
                                 </span>
                              </div>
                           </div>
                           <div class="flex items-center flex-wrap gap-5 lg:gap-20">
                              <div class="flex items-center flex-wrap gap-5 lg:gap-14">
                                 <span class="kt-badge kt-badge-primary kt-badge-outline">
                                 In Progress
                                 </span>
                                 <div class="kt-progress h-1.5 w-36 kt-progress-primary">
                                    <div class="kt-progress-indicator" style="width: 55%">
                                    </div>
                                 </div>
                              </div>
                              <div class="flex items-center gap-5 lg:gap-14">
                                 <div class="flex justify-end w-24">
                                    <div class="flex -space-x-2">
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-4.png"/>
                                       </div>
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png"/>
                                       </div>
                                       <div class="flex">
                                          <span class="hover:z-5 relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-primary-foreground ring-background bg-primary">
                                          S
                                          </span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="kt-menu" data-kt-menu="true">
                                    <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                       <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                       <i class="ki-filled ki-dots-vertical text-lg">
                                       </i>
                                       </button>
                                       <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7">
                        <div class="flex items-center flex-wrap justify-between gap-5">
                           <div class="flex items-center gap-3.5">
                              <div class="flex items-center justify-center size-14 shrink-0 rounded-lg bg-accent/60">
                                 <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/telegram.svg">
                                 </img>
                              </div>
                              <div class="flex flex-col">
                                 <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                                 Radiant Wave
                                 </a>
                                 <span class="text-sm text-secondary-foreground">
                                 Short-term accommodation marketplace
                                 </span>
                              </div>
                           </div>
                           <div class="flex items-center flex-wrap gap-5 lg:gap-20">
                              <div class="flex items-center flex-wrap gap-5 lg:gap-14">
                                 <span class="kt-badge kt-badge-success kt-badge-outline">
                                 Completed
                                 </span>
                                 <div class="kt-progress h-1.5 w-36 kt-progress-success">
                                    <div class="kt-progress-indicator" style="width: 100%">
                                    </div>
                                 </div>
                              </div>
                              <div class="flex items-center gap-5 lg:gap-14">
                                 <div class="flex justify-end w-24">
                                    <div class="flex -space-x-2">
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-24.png"/>
                                       </div>
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-7.png"/>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="kt-menu" data-kt-menu="true">
                                    <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                       <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                       <i class="ki-filled ki-dots-vertical text-lg">
                                       </i>
                                       </button>
                                       <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7">
                        <div class="flex items-center flex-wrap justify-between gap-5">
                           <div class="flex items-center gap-3.5">
                              <div class="flex items-center justify-center size-14 shrink-0 rounded-lg bg-accent/60">
                                 <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/google-analytics.svg">
                                 </img>
                              </div>
                              <div class="flex flex-col">
                                 <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                                 Golden Gate Analytics
                                 </a>
                                 <span class="text-sm text-secondary-foreground">
                                 Note-taking and organization app
                                 </span>
                              </div>
                           </div>
                           <div class="flex items-center flex-wrap gap-5 lg:gap-20">
                              <div class="flex items-center flex-wrap gap-5 lg:gap-14">
                                 <span class="kt-badge kt-badge-outline">
                                 Upcoming
                                 </span>
                                 <div class="kt-progress h-1.5 w-36 kt-progress-input">
                                    <div class="kt-progress-indicator" style="width: 100%">
                                    </div>
                                 </div>
                              </div>
                              <div class="flex items-center gap-5 lg:gap-14">
                                 <div class="flex justify-end w-24">
                                    <div class="flex -space-x-2">
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-5.png"/>
                                       </div>
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-17.png"/>
                                       </div>
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-16.png"/>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="kt-menu" data-kt-menu="true">
                                    <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                       <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                       <i class="ki-filled ki-dots-vertical text-lg">
                                       </i>
                                       </button>
                                       <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7">
                        <div class="flex items-center flex-wrap justify-between gap-5">
                           <div class="flex items-center gap-3.5">
                              <div class="flex items-center justify-center size-14 shrink-0 rounded-lg bg-accent/60">
                                 <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/figma.svg">
                                 </img>
                              </div>
                              <div class="flex flex-col">
                                 <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                                 Nexus Design System
                                 </a>
                                 <span class="text-sm text-secondary-foreground">
                                 Online discussion and forum platform
                                 </span>
                              </div>
                           </div>
                           <div class="flex items-center flex-wrap gap-5 lg:gap-20">
                              <div class="flex items-center flex-wrap gap-5 lg:gap-14">
                                 <span class="kt-badge kt-badge-outline">
                                 Upcoming
                                 </span>
                                 <div class="kt-progress h-1.5 w-36 kt-progress-input">
                                    <div class="kt-progress-indicator" style="width: 100%">
                                    </div>
                                 </div>
                              </div>
                              <div class="flex items-center gap-5 lg:gap-14">
                                 <div class="flex justify-end w-24">
                                    <div class="flex -space-x-2">
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-14.png"/>
                                       </div>
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-3.png"/>
                                       </div>
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-19.png"/>
                                       </div>
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-9.png"/>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="kt-menu" data-kt-menu="true">
                                    <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                       <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                       <i class="ki-filled ki-dots-vertical text-lg">
                                       </i>
                                       </button>
                                       <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7">
                        <div class="flex items-center flex-wrap justify-between gap-5">
                           <div class="flex items-center gap-3.5">
                              <div class="flex items-center justify-center size-14 shrink-0 rounded-lg bg-accent/60">
                                 <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/btcchina.svg">
                                 </img>
                              </div>
                              <div class="flex flex-col">
                                 <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                                 Neptune App
                                 </a>
                                 <span class="text-sm text-secondary-foreground">
                                 Team messaging and collaboration
                                 </span>
                              </div>
                           </div>
                           <div class="flex items-center flex-wrap gap-5 lg:gap-20">
                              <div class="flex items-center flex-wrap gap-5 lg:gap-14">
                                 <span class="kt-badge kt-badge-primary kt-badge-outline">
                                 In Progress
                                 </span>
                                 <div class="kt-progress h-1.5 w-36 kt-progress-primary">
                                    <div class="kt-progress-indicator" style="width: 35%">
                                    </div>
                                 </div>
                              </div>
                              <div class="flex items-center gap-5 lg:gap-14">
                                 <div class="flex justify-end w-24">
                                    <div class="flex -space-x-2">
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-21.png"/>
                                       </div>
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-32.png"/>
                                       </div>
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png"/>
                                       </div>
                                       <div class="flex">
                                          <span class="relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-white ring-background bg-green-500">
                                          +1
                                          </span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="kt-menu" data-kt-menu="true">
                                    <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                       <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                       <i class="ki-filled ki-dots-vertical text-lg">
                                       </i>
                                       </button>
                                       <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7">
                        <div class="flex items-center flex-wrap justify-between gap-5">
                           <div class="flex items-center gap-3.5">
                              <div class="flex items-center justify-center size-14 shrink-0 rounded-lg bg-accent/60">
                                 <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/patientory.svg">
                                 </img>
                              </div>
                              <div class="flex flex-col">
                                 <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                                 SparkleTech
                                 </a>
                                 <span class="text-sm text-secondary-foreground">
                                 Meditation and relaxation app
                                 </span>
                              </div>
                           </div>
                           <div class="flex items-center flex-wrap gap-5 lg:gap-20">
                              <div class="flex items-center flex-wrap gap-5 lg:gap-14">
                                 <span class="kt-badge kt-badge-outline">
                                 Upcoming
                                 </span>
                                 <div class="kt-progress h-1.5 w-36 kt-progress-input">
                                    <div class="kt-progress-indicator" style="width: 100%">
                                    </div>
                                 </div>
                              </div>
                              <div class="flex items-center gap-5 lg:gap-14">
                                 <div class="flex justify-end w-24">
                                    <div class="flex -space-x-2">
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-4.png"/>
                                       </div>
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-2.png"/>
                                       </div>
                                       <div class="flex">
                                          <span class="hover:z-5 relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-white ring-background bg-green-500">
                                          K
                                          </span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="kt-menu" data-kt-menu="true">
                                    <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                       <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                       <i class="ki-filled ki-dots-vertical text-lg">
                                       </i>
                                       </button>
                                       <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7">
                        <div class="flex items-center flex-wrap justify-between gap-5">
                           <div class="flex items-center gap-3.5">
                              <div class="flex items-center justify-center size-14 shrink-0 rounded-lg bg-accent/60">
                                 <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/jira.svg">
                                 </img>
                              </div>
                              <div class="flex flex-col">
                                 <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                                 EmberX CRM
                                 </a>
                                 <span class="text-sm text-secondary-foreground">
                                 Commission-free stock trading
                                 </span>
                              </div>
                           </div>
                           <div class="flex items-center flex-wrap gap-5 lg:gap-20">
                              <div class="flex items-center flex-wrap gap-5 lg:gap-14">
                                 <span class="kt-badge kt-badge-success kt-badge-outline">
                                 Completed
                                 </span>
                                 <div class="kt-progress h-1.5 w-36 kt-progress-success">
                                    <div class="kt-progress-indicator" style="width: 100%">
                                    </div>
                                 </div>
                              </div>
                              <div class="flex items-center gap-5 lg:gap-14">
                                 <div class="flex justify-end w-24">
                                    <div class="flex -space-x-2">
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-12.png"/>
                                       </div>
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-20.png"/>
                                       </div>
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-3.png"/>
                                       </div>
                                       <div class="flex">
                                          <span class="relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-white ring-background bg-green-500">
                                          +5
                                          </span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="kt-menu" data-kt-menu="true">
                                    <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                       <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                       <i class="ki-filled ki-dots-vertical text-lg">
                                       </i>
                                       </button>
                                       <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7">
                        <div class="flex items-center flex-wrap justify-between gap-5">
                           <div class="flex items-center gap-3.5">
                              <div class="flex items-center justify-center size-14 shrink-0 rounded-lg bg-accent/60">
                                 <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/plastic-scm.svg">
                                 </img>
                              </div>
                              <div class="flex flex-col">
                                 <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                                 LunaLink
                                 </a>
                                 <span class="text-sm text-secondary-foreground">
                                 Meditation and relaxation app
                                 </span>
                              </div>
                           </div>
                           <div class="flex items-center flex-wrap gap-5 lg:gap-20">
                              <div class="flex items-center flex-wrap gap-5 lg:gap-14">
                                 <span class="kt-badge kt-badge-outline">
                                 Upcoming
                                 </span>
                                 <div class="kt-progress h-1.5 w-36 kt-progress-input">
                                    <div class="kt-progress-indicator" style="width: 100%">
                                    </div>
                                 </div>
                              </div>
                              <div class="flex items-center gap-5 lg:gap-14">
                                 <div class="flex justify-end w-24">
                                    <div class="flex -space-x-2">
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-16.png"/>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="kt-menu" data-kt-menu="true">
                                    <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                       <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                       <i class="ki-filled ki-dots-vertical text-lg">
                                       </i>
                                       </button>
                                       <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card p-7">
                        <div class="flex items-center flex-wrap justify-between gap-5">
                           <div class="flex items-center gap-3.5">
                              <div class="flex items-center justify-center size-14 shrink-0 rounded-lg bg-accent/60">
                                 <img alt="" class="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/perrier.svg">
                                 </img>
                              </div>
                              <div class="flex flex-col">
                                 <a class="text-lg font-media/brand text-mono hover:text-primary mb-px" href="#">
                                 TerraCrest App
                                 </a>
                                 <span class="text-sm text-secondary-foreground">
                                 Video conferencing software
                                 </span>
                              </div>
                           </div>
                           <div class="flex items-center flex-wrap gap-5 lg:gap-20">
                              <div class="flex items-center flex-wrap gap-5 lg:gap-14">
                                 <span class="kt-badge kt-badge-primary kt-badge-outline">
                                 In Progress
                                 </span>
                                 <div class="kt-progress h-1.5 w-36 kt-progress-primary">
                                    <div class="kt-progress-indicator" style="width: 55%">
                                    </div>
                                 </div>
                              </div>
                              <div class="flex items-center gap-5 lg:gap-14">
                                 <div class="flex justify-end w-24">
                                    <div class="flex -space-x-2">
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-4.png"/>
                                       </div>
                                       <div class="flex">
                                          <img class="hover:z-5 relative shrink-0 rounded-full ring-1 ring-background size-[30px]" src="static/metronic/tailwind/dist/assets/media/avatars/300-9.png"/>
                                       </div>
                                       <div class="flex">
                                          <span class="hover:z-5 relative inline-flex items-center justify-center shrink-0 rounded-full ring-1 font-semibold leading-none text-2xs size-[30px] text-primary-foreground ring-background bg-primary">
                                          F
                                          </span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="kt-menu" data-kt-menu="true">
                                    <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                                       <button class="kt-menu-toggle kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost">
                                       <i class="ki-filled ki-dots-vertical text-lg">
                                       </i>
                                       </button>
                                       <div class="kt-menu-dropdown kt-menu-default w-full max-w-[200px]" data-kt-menu-dismiss="true" style="">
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
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="flex grow justify-center pt-5 lg:pt-7.5">
                     <a class="kt-link kt-link-underlined kt-link-dashed" href="#">
                     Show more projects
                     </a>
                  </div>
               </div>
               <!-- end: list -->
            </div>
            <!-- end: projects -->
         </div>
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