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
         <div class="custom-achieve-popup">
            <form class="custom-achieve-form" onsubmit="event.preventDefault(); customHideAchievePopup();">
               <span class="custom-achieve-close" onclick="customHideAchievePopup()"><i class="fa-solid fa-x"></i></span>
               <h2 class="custom-achieve-title">Add Achievement</h2>
               <input type="text" class="custom-achieve-input" placeholder="Achievement Title" />
               <textarea class="custom-achieve-textarea" rows="3" placeholder="Achievement Description"></textarea>
               <select class="custom-achieve-select">
                  <option value="">Category</option>
                  <option value="award">Award</option>
                  <option value="education">Education</option>
                  <option value="work">Work</option>
                  <option value="other">Other</option>
               </select>
               <input type="text" class="custom-achieve-input" placeholder="Institution/Organization" />
               <input type="date" class="custom-achieve-input" placeholder="Date Earned" />
               <input type="url" class="custom-achieve-input" placeholder="Reference/Proof Link" />
               <button type="submit" class="custom-achieve-btn">Add Achievement</button>
            </form>
         </div>
         <div class="kt-container-fixed">
            <div class="flex flex-wrap items-center lg:items-end justify-between gap-5 pb-7.5">
               <div class="flex flex-col justify-center gap-2">
                  <h1 class="text-xl font-medium leading-none text-mono ogss">
                     Achievement
                  </h1>
                  <div class="flex items-center gap-2 text-sm font-normal text-secondary-foreground ogss">
                     Central Hub for Personal Customization
                  </div>
                  <a class="kt-btn kt-btn-primary newbuttsdajshdjasdasd" href="profile.php">
                  <i class="fa-solid fa-angle-left"></i>
                  </a>
               </div>
               <div class="flex items-center gap-2.5">
                  <a class="kt-btn kt-btn-primary" onclick="customShowAchievePopup()">
                  Add Achievement
                  </a>
               </div>
            </div>
         </div>
         <div class="award-container-unique">
            <div class="award-card-unique">
               <div class="award-icon-unique">🏅</div>
               <div class="award-content-unique">
                  <h3 class="award-title-unique">National Literary Award</h3>
                  <span class="award-year-unique">2023</span>
                  <p class="award-desc-unique">
                     Recognized for outstanding contribution to contemporary literature with the novel 'Echoes of Tomorrow'.
                  </p>
               </div>
            </div>
            <div class="award-card-unique">
               <div class="award-icon-unique">📘</div>
               <div class="award-content-unique">
                  <h3 class="award-title-unique">Pinnacle Research Grant</h3>
                  <span class="award-year-unique">2022</span>
                  <p class="award-desc-unique">
                     Awarded a prestigious grant for groundbreaking research in quantum computing, advancing theoretical frameworks.
                  </p>
               </div>
            </div>
            <div class="award-card-unique">
               <div class="award-icon-unique">🌐</div>
               <div class="award-content-unique">
                  <h3 class="award-title-unique">Global Innovation Challenge Winner</h3>
                  <span class="award-year-unique">2021</span>
                  <p class="award-desc-unique">
                     Led a team to victory in the annual Global Innovation Challenge, presenting a sustainable energy solution.
                  </p>
               </div>
            </div>
            <div class="award-card-unique">
               <div class="award-icon-unique">⭐</div>
               <div class="award-content-unique">
                  <h3 class="award-title-unique">Distinguished Service Medal</h3>
                  <span class="award-year-unique">2020</span>
                  <p class="award-desc-unique">
                     Honored for prolonged and exceptional service in community development and advocacy programs.
                  </p>
               </div>
            </div>
            <div class="award-card-unique">
               <div class="award-icon-unique">🚀</div>
               <div class="award-content-unique">
                  <h3 class="award-title-unique">Emerging Leader Award</h3>
                  <span class="award-year-unique">2019</span>
                  <p class="award-desc-unique">
                     Acknowledged as a rising star in the tech industry for pioneering advancements in AI ethics.
                  </p>
               </div>
            </div>
         </div>
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script>
         function customShowAchievePopup() {
         document.querySelector('.custom-achieve-popup').style.display = 'flex';
         document.body.style.overflow = 'hidden';
         }
         
         function customHideAchievePopup() {
         document.querySelector('.custom-achieve-popup').style.display = 'none';
         document.body.style.overflow = '';
         }
         
         // Click outside closes popup
         document.addEventListener('mousedown', function(e) {
         const popup = document.querySelector('.custom-achieve-form');
         const background = document.querySelector('.custom-achieve-popup');
         if (
         background.style.display === 'flex' &&
         !popup.contains(e.target) &&
         background.contains(e.target)
         ) {
         customHideAchievePopup();
         }
         });
         
         
      </script>
      <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
      <!-- End of Scripts -->
   </body>
</html>