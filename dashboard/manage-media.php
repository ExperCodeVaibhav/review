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
      <meta content="Metronic - Tailwind CSS Light Side bar" name="twitter:title"/>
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
         <!-- Trigger Button -->
         <!-- Popup Backdrop & Modal -->
         <div id="popupBackdrop" class="popup-backdrop">
            <div class="popup-modal">
               <div class="popup-header">
                  <div>
                     <div class="popup-title">Add Photo And Video</div>
                     <div class="popup-desc">Dynamic, Focused Adjustment Interface</div>
                  </div>
                  <button id="closePopupBtn" class="popup-close" title="Close">&times;</button>
               </div>
               <div class="popup-body">
                  <div class="popup-sidebar">
                     <div class="sidebar-link active">Basic Settings</div>
                     <div class="sidebar-link">Submit Form</div>
                  </div>
                  <div class="popup-content">
                     <div class="toggle-row">
                        <span>Public Profile</span>
                        <label class="switch">
                        <input type="checkbox" checked>
                        <span class="slider round"></span>
                        </label>
                     </div>
                     <form>
                        <div class="input-row">
                           <label for="photo">Photo</label>
                           <span>150x150px JPEG, PNG Image</span>
                           <div class="photo-preview">
                              <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Preview" />
                              <span class="photo-remove">&times;</span>
                              <span class="photo-play">&#9654;</span>
                           </div>
                        </div>
                        <div class="input-row">
                           <label for="youtube">Youtube Link</label>
                           <input type="text" id="youtube" placeholder="Youtube Link" />
                        </div>
                        <div class="input-row">
                           <label for="file">Upload File</label>
                           <input type="file" id="file" />
                        </div>
                        <div class="input-row">
                           <label for="years">Years</label>
                           <select id="years">
                              <option>2025</option>
                              <option>2024</option>
                              <option>2023</option>
                              <option>2022</option>
                              <option>2021</option>
                           </select>
                        </div>
                        <button type="submit" class="save-btn">Save Changes</button>
                     </form>
                  </div>
               </div>
            </div>
         </div>
         <style>
            .hero-bg {
            background-image: url('static/metronic/tailwind/dist/assets/media/images/2600x1200/bg-1.png');
            }
            .dark .hero-bg {
            background-image: url('static/metronic/tailwind/dist/assets/media/images/2600x1200/bg-1-dark.png');
            }
         </style>
         <div class="kt-container-fixed">
            <div class="flex flex-wrap items-center lg:items-end justify-between gap-5 pb-7.5">
               <div class="flex flex-col justify-center gap-2">
                  <h1 class="text-xl font-medium leading-none text-mono ogss">
                     NFT
                  </h1>
                  <div class="flex items-center gap-2 text-sm font-normal text-secondary-foreground ogss">
                     Central Hub for Personal Customization
                  </div>
                  <a class="kt-btn kt-btn-primary newbuttsdajshdjasdasd" href="profile.php">
                  <i class="fa-solid fa-angle-left"></i>
                  </a>
               </div>
            </div>
         </div>
         <!-- Container -->
         <div class="kt-container-fixed">
            <!-- begin: grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-y-5 lg:gap-7.5">
               <div class="col-span-2 lg:col-span-3">
                  <div class="kt-card">
                     <div class="kt-card-content">
                        <div class="flex flex-wrap px-5 lg:px-10 py-1 gap-2">
                           <div class="grid md:flex-1 newwifhtths">
                              <div class="flex justify-self-center items-center gap-3">
                                 <img alt="" class="h-10 max-w-full" src="https://media.istockphoto.com/id/1413806834/vector/3d-gallery-icon-isolated.jpg?s=612x612&w=0&k=20&c=tGwtJ8AtT1qwApU5XYS3nYj4F8fJmVV1V_ymvizSquo="/>
                                 <div class="grid grid-cols-1 place-content-center flex-1">
                                    <span class="text-mono text-2xl lg:text-2xl font-semibold">
                                    164
                                    </span>
                                    <span class="text-secondary-foreground text-sm">
                                    Total Photos
                                    </span>
                                 </div>
                              </div>
                           </div>
                           <span class="not-last:border-e border-e-input my-1">
                           </span>
                           <div class="grid md:flex-1 newwifhtths">
                              <div class="flex justify-self-center items-center gap-3">
                                 <img alt="" class="h-10 max-w-full" src="https://cdn3.iconfinder.com/data/icons/3d-applications/512/app_icons_media___youtube_logo_video_multimedia_stream_download_play_clip.png"/>
                                 <div class="grid grid-cols-1 place-content-center flex-1">
                                    <span class="text-mono text-2xl lg:text-2xl font-semibold">
                                    257
                                    </span>
                                    <span class="text-secondary-foreground text-sm">
                                    Total Youtube Videos
                                    </span>
                                 </div>
                              </div>
                           </div>
                           <span class="not-last:border-e border-e-input my-1">
                           </span>
                           <div class="grid md:flex-1 newwifhtths">
                              <div class="flex justify-self-center items-center gap-3">
                                 <img alt="" class="h-10 max-w-full" src="https://cdn3d.iconscout.com/3d/free/thumb/free-instagram-logo-3d-icon-png-download-12257263.png"/>
                                 <div class="grid grid-cols-1 place-content-center flex-1">
                                    <span class="text-mono text-2xl lg:text-2xl font-semibold">
                                    19
                                    </span>
                                    <span class="text-secondary-foreground text-sm">
                                    Instagram Photos
                                    </span>
                                 </div>
                              </div>
                           </div>
                           <span class="not-last:border-e border-e-input my-1">
                           </span>
                           <div class="grid md:flex-1 newwifhtths">
                              <div class="flex justify-self-center items-center gap-3">
                                 <div class="flex items-center gap-2.5">
                                    <a class="kt-btn kt-btn-primary" id="openPopupBtn" >
                                    Add Photo And Video
                                    </a>
                                 </div>
                              </div>
                           </div>
                           <span class="not-last:border-e border-e-input my-1">
                           </span>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-span-2">
                  <div class="flex flex-col gap-5 lg:gap-7.5">
                     <div class="kt-card">
                        <div class="kt-card-header">
                           <h3 class="kt-card-title">
                              Photos
                           </h3>
                           <!-- <div class="justify-center">
                              <a class="kt-link kt-link-underlined kt-link-dashed" href="#">
                               View All
                              </a>
                              </div> -->
                        </div>
                        <div class="kt-card-content p-5 lg:p-7.5 lg:pb-7">
                           <div class="flex flex-no-wrap kt-scrollable-x gap-5">
                              <div class="kt-card shadow-none w-[285px] border-0">
                                 <div class="bg-cover bg-center bg-no-repeat rounded-t-xl h-56 w-[285px]" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/600x600/9.jpg')">
                                 </div>
                                 <div class="kt-card-border kt-card-rounded-b grid gap-6 px-5 pt-3.5 pb-3 mb-4">
                                    <div class="flex items-center gap-2.5">
                                       <img alt="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/clusterhq.svg"/>
                                       <div class="grid grid-cols-1 gap-0.5">
                                          <a class="text-mono hover:text-primary text-base font-medium mb-px" href="#">
                                          CyberStorm Cup
                                          </a>
                                          <time class="flex items-center gap-1.5 text-xs text-secondary-foreground">
                                             <div class="rounded-full w-1.5 h-1.5 bg-destructive gap-1.5">
                                             </div>
                                             WED, FEB 16, 12:30 CET
                                          </time>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="kt-card shadow-none w-[285px] border-0">
                                 <div class="bg-cover bg-center bg-no-repeat rounded-t-xl h-56 w-[285px]" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/600x600/33.jpg')">
                                 </div>
                                 <div class="kt-card-border kt-card-rounded-b grid gap-6 px-5 pt-3.5 pb-3 mb-4">
                                    <div class="flex items-center gap-2.5">
                                       <img alt="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/jira.svg"/>
                                       <div class="grid grid-cols-1 gap-0.5">
                                          <a class="text-mono hover:text-primary text-base font-medium mb-px" href="#">
                                          PixelPulse Showdown
                                          </a>
                                          <time class="flex items-center gap-1.5 text-xs text-secondary-foreground">
                                             <div class="rounded-full w-1.5 h-1.5 bg-destructive gap-1.5">
                                             </div>
                                             MON, MAR 2, 16:00 CET
                                          </time>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="kt-card shadow-none w-[285px] border-0">
                                 <div class="bg-cover bg-center bg-no-repeat rounded-t-xl h-56 w-[285px]" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/600x600/34.jpg')">
                                 </div>
                                 <div class="kt-card-border kt-card-rounded-b grid gap-6 px-5 pt-3.5 pb-3 mb-4">
                                    <div class="flex items-center gap-2.5">
                                       <img alt="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/xostme-ltd.svg"/>
                                       <div class="grid grid-cols-1 gap-0.5">
                                          <a class="text-mono hover:text-primary text-base font-medium mb-px" href="#">
                                          NexusRift Masters
                                          </a>
                                          <time class="flex items-center gap-1.5 text-xs text-secondary-foreground">
                                             <div class="rounded-full w-1.5 h-1.5 bg-destructive gap-1.5">
                                             </div>
                                             SUN, APR 29, 11:00 CET
                                          </time>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="kt-card shadow-none w-[285px] border-0">
                                 <div class="bg-cover bg-center bg-no-repeat rounded-t-xl h-56 w-[285px]" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/600x600/11.jpg')">
                                 </div>
                                 <div class="kt-card-border kt-card-rounded-b grid gap-6 px-5 pt-3.5 pb-3 mb-4">
                                    <div class="flex items-center gap-2.5">
                                       <img alt="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/tezos.svg"/>
                                       <div class="grid grid-cols-1 gap-0.5">
                                          <a class="text-mono hover:text-primary text-base font-medium mb-px" href="#">
                                          CyberStorm Cup
                                          </a>
                                          <time class="flex items-center gap-1.5 text-xs text-secondary-foreground">
                                             <div class="rounded-full w-1.5 h-1.5 bg-destructive gap-1.5">
                                             </div>
                                             WED, FEB 16, 12:30 CET
                                          </time>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="kt-card shadow-none w-[285px] border-0">
                                 <div class="bg-cover bg-center bg-no-repeat rounded-t-xl h-56 w-[285px]" style="background-image: url('static/metronic/tailwind/dist/assets/media/images/600x600/12.jpg')">
                                 </div>
                                 <div class="kt-card-border kt-card-rounded-b grid gap-6 px-5 pt-3.5 pb-3 mb-4">
                                    <div class="flex items-center gap-2.5">
                                       <img alt="" src="https://keenthemes.com/static/metronic/tailwind/dist/assets/media/brand-logos/paccion.svg"/>
                                       <div class="grid grid-cols-1 gap-0.5">
                                          <a class="text-mono hover:text-primary text-base font-medium mb-px" href="#">
                                          PixelPulse Showdown
                                          </a>
                                          <time class="flex items-center gap-1.5 text-xs text-secondary-foreground">
                                             <div class="rounded-full w-1.5 h-1.5 bg-destructive gap-1.5">
                                             </div>
                                             MON, MAR 2, 16:00 CET
                                          </time>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="kt-card">
                        <div class="kt-card-header">
                           <h3 class="kt-card-title">
                              Now Playing
                           </h3>
                           <!-- <div class="justify-center">
                              <a class="kt-link kt-link-underlined kt-link-dashed" href="#">
                               View All
                              </a>
                              </div> -->
                        </div>
                        <div class="kt-card-content p-5 lg:p-7.5 lg:pb-7">
                           <div class="flex flex-no-wrap kt-scrollable-x gap-5">
                              <div class="kt-card shadow-none w-[280px] border-0">
                                 <img alt="" class="rounded-t-xl max-w-[280px] shrink-0" src="static/metronic/tailwind/dist/assets/media/images/600x600/10.jpg"/>
                                 <div class="kt-card-border kt-card-rounded-b grid gap-6 px-5 py-3.5 mb-4.5">
                                    <div class="flex items-center gap-2.5">
                                       <img alt="" class="rounded-full size-10" src="static/metronic/tailwind/dist/assets/media/images/600x600/13.jpg"/>
                                       <div class="grid grid-cols-1 gap-0.5">
                                          <a class="text-mono hover:text-primary text-base font-medium mb-px" href="#">
                                          Call of Duty
                                          </a>
                                          <span class="flex items-center gap-1.5 text-xs text-secondary-foreground">
                                          Playing since 6 Aug, 2018
                                          </span>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="kt-card shadow-none w-[280px] border-0">
                                 <img alt="" class="rounded-t-xl max-w-[280px] shrink-0" src="static/metronic/tailwind/dist/assets/media/images/600x600/11.jpg"/>
                                 <div class="kt-card-border kt-card-rounded-b grid gap-6 px-5 py-3.5 mb-4.5">
                                    <div class="flex items-center gap-2.5">
                                       <img alt="" class="rounded-full size-10" src="static/metronic/tailwind/dist/assets/media/images/600x600/14.jpg"/>
                                       <div class="grid grid-cols-1 gap-0.5">
                                          <a class="text-mono hover:text-primary text-base font-medium mb-px" href="#">
                                          Rocket League
                                          </a>
                                          <span class="flex items-center gap-1.5 text-xs text-secondary-foreground">
                                          Playing since 18 May, 2015
                                          </span>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="kt-card shadow-none w-[280px] border-0">
                                 <img alt="" class="rounded-t-xl max-w-[280px] shrink-0" src="static/metronic/tailwind/dist/assets/media/images/600x600/12.jpg"/>
                                 <div class="kt-card-border kt-card-rounded-b grid gap-6 px-5 py-3.5 mb-4.5">
                                    <div class="flex items-center gap-2.5">
                                       <img alt="" class="rounded-full size-10" src="static/metronic/tailwind/dist/assets/media/images/600x600/15.jpg"/>
                                       <div class="grid grid-cols-1 gap-0.5">
                                          <a class="text-mono hover:text-primary text-base font-medium mb-px" href="#">
                                          GTA 5
                                          </a>
                                          <span class="flex items-center gap-1.5 text-xs text-secondary-foreground">
                                          Playing since 24 Dec, 2018
                                          </span>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="kt-card shadow-none w-[280px] border-0">
                                 <img alt="" class="rounded-t-xl max-w-[280px] shrink-0" src="static/metronic/tailwind/dist/assets/media/images/600x600/14.jpg"/>
                                 <div class="kt-card-border kt-card-rounded-b grid gap-6 px-5 py-3.5 mb-4.5">
                                    <div class="flex items-center gap-2.5">
                                       <img alt="" class="rounded-full size-10" src="static/metronic/tailwind/dist/assets/media/images/600x600/16.jpg"/>
                                       <div class="grid grid-cols-1 gap-0.5">
                                          <a class="text-mono hover:text-primary text-base font-medium mb-px" href="#">
                                          CyberStorm Cup
                                          </a>
                                          <span class="flex items-center gap-1.5 text-xs text-secondary-foreground">
                                          Playing since 12 Sep, 2019
                                          </span>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="kt-card shadow-none w-[280px] border-0">
                                 <img alt="" class="rounded-t-xl max-w-[280px] shrink-0" src="static/metronic/tailwind/dist/assets/media/images/600x600/15.jpg"/>
                                 <div class="kt-card-border kt-card-rounded-b grid gap-6 px-5 py-3.5 mb-4.5">
                                    <div class="flex items-center gap-2.5">
                                       <img alt="" class="rounded-full size-10" src="static/metronic/tailwind/dist/assets/media/images/600x600/17.jpg"/>
                                       <div class="grid grid-cols-1 gap-0.5">
                                          <a class="text-mono hover:text-primary text-base font-medium mb-px" href="#">
                                          Call of Duty
                                          </a>
                                          <span class="flex items-center gap-1.5 text-xs text-secondary-foreground">
                                          Playing since 23 Nov, 2021
                                          </span>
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
            <!-- end: grid -->
         </div>
         <!-- End of Container -->
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script>
         const popupBtn = document.getElementById('openPopupBtn');
         const popupBackdrop = document.getElementById('popupBackdrop');
         const closeBtn = document.getElementById('closePopupBtn');
         
         popupBtn.addEventListener('click', () => {
         popupBackdrop.classList.add('active');
         document.body.style.overflow = 'hidden';
         });
         closeBtn.addEventListener('click', closePopup);
         popupBackdrop.addEventListener('click', (e) => {
         if (e.target === popupBackdrop) closePopup();
         });
         function closePopup() {
         popupBackdrop.classList.remove('active');
         document.body.style.overflow = '';
         }
         // Fake remove image
         document.querySelector('.photo-remove').onclick = function() {
         this.parentElement.querySelector('img').style.display = 'none';
         }
         
      </script>
      <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
      <!-- End of Scripts -->
   </body>
</html>