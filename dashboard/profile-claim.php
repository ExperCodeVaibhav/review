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
         <div class="main-container container pt-0">
            <!-- SCREEN 1: Relationship Selection -->
            <div class="claimRel-main" style="display:block;">
               <div class="claimRel-header">
                  <span class="claimRel-title">Verify Your Relationship</span>
               </div>
               <div class="claimRel-body">
                  <div class="claimRel-prompt">Choose your relationship to the profile</div>
                  <form id="claimRel-form">
                     <div class="claimRel-option" data-value="person">
                        <span class="claimRel-radio"></span>
                        <div>
                           <div class="claimRel-label">I am this person</div>
                           <div class="claimRel-desc">Claiming ownership for your personal public profile.</div>
                        </div>
                     </div>
                     <div class="claimRel-option" data-value="rep">
                        <span class="claimRel-radio"></span>
                        <div>
                           <div class="claimRel-label">I am the official representative</div>
                           <div class="claimRel-desc">Acting on behalf of the individual or entity.</div>
                        </div>
                     </div>
                     <div class="claimRel-option" data-value="owner">
                        <span class="claimRel-radio"></span>
                        <div>
                           <div class="claimRel-label">I am the business owner / authorized staff</div>
                           <div class="claimRel-desc">Managing a business or organizational profile.</div>
                        </div>
                     </div>
                     <div class="claimRel-option" data-value="media">
                        <span class="claimRel-radio"></span>
                        <div>
                           <div class="claimRel-label">I manage this brand or media channel</div>
                           <div class="claimRel-desc">Controlling content for a public brand or media platform.</div>
                        </div>
                     </div>
                  </form>
               </div>
               <div class="claimRel-footer">
                  <button class="claimRel-nextBtn" id="claimRel-nextBtn" disabled onclick="showScreen('claimVerMethod-main')">Next</button>
               </div>
            </div>
            <!-- SCREEN 2: Choose Verification Method -->
            <div class="claimVerMethod-main" style="display: none;">
               <div class="claimVerMethod-header">
                  <span class="claimVerMethod-title">Choose Verification Method</span>
               </div>
               <div class="claimVerMethod-body">
                  <div class="claimVerMethod-prompt">Choose Verification Method</div>
                  <div class="claimVerMethod-methodList">
                     <!-- Email Verification -->
                     <div class="claimVerMethod-box" data-method="email">
                        <div class="claimVerMethod-mainRow">
                           <span class="claimVerMethod-radio"></span>
                           <div>
                              <div class="claimVerMethod-label">Email Verification</div>
                              <div class="claimVerMethod-desc">Send OTP to official email</div>
                           </div>
                        </div>
                        <div class="claimVerMethod-extra email-area" style="display:none;">
                           <label>
                           Official Email<br>
                           <input type="email" class="claimVerMethod-input" placeholder="Enter your email">
                           </label><br>
                           <button class="claimVerMethod-sendOTPBtn">Send OTP</button><br><br>
                           <label>
                           Enter OTP<br>
                           <input type="text" class="claimVerMethod-input" placeholder="Enter OTP">
                           </label>
                        </div>
                     </div>
                     <!-- Document Verification -->
                     <div class="claimVerMethod-box" data-method="document">
                        <div class="claimVerMethod-mainRow">
                           <span class="claimVerMethod-radio"></span>
                           <div>
                              <div class="claimVerMethod-label">Document Verification</div>
                              <div class="claimVerMethod-desc">Manual check by platform team (slower)</div>
                           </div>
                        </div>
                        <div class="claimVerMethod-extra document-area" style="display:none;">
                           <label>
                           Upload Documents<br>
                           <input type="file" multiple class="claimVerMethod-input">
                           </label>
                        </div>
                     </div>
                     <!-- Social Accounts Verification -->
                     <div class="claimVerMethod-box" data-method="social">
                        <div class="claimVerMethod-mainRow">
                           <span class="claimVerMethod-radio"></span>
                           <div>
                              <div class="claimVerMethod-label">Social Accounts Verification</div>
                              <div class="claimVerMethod-desc">
                                 Verify yourself by connecting any of <br> the accounts from the listed platforms
                              </div>
                           </div>
                        </div>
                        <div class="claimVerMethod-extra social-area" style="display:none;">
                           <label>Connect any platform:</label>
                           <div class="social-list-unik">
                              <div class="social-item-unik">
                                 <div class="social-left-unik">
                                    <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" class="social-icon-unik">
                                    <div>
                                       <p class="social-name-unik">Instagram</p>
                                       <p class="social-status-unik connected-unik">Connected</p>
                                    </div>
                                 </div>
                                 <span class="arrow-unik">›</span>
                              </div>
                              <div class="social-item-unik">
                                 <div class="social-left-unik">
                                    <img src="https://cdn-icons-png.flaticon.com/512/1384/1384060.png" class="social-icon-unik">
                                    <div>
                                       <p class="social-name-unik">YouTube</p>
                                       <p class="social-status-unik notconnected-unik">Not Connected</p>
                                    </div>
                                 </div>
                                 <span class="arrow-unik">›</span>
                              </div>
                              <div class="social-item-unik">
                                 <div class="social-left-unik">
                                    <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" class="social-icon-unik">
                                    <div>
                                       <p class="social-name-unik">Facebook</p>
                                       <p class="social-status-unik connected-unik">Connected</p>
                                    </div>
                                 </div>
                                 <span class="arrow-unik">›</span>
                              </div>
                              <div class="social-item-unik">
                                 <div class="social-left-unik">
                                    <img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" class="social-icon-unik">
                                    <div>
                                       <p class="social-name-unik">Twitter (X)</p>
                                       <p class="social-status-unik connected-unik">Connected</p>
                                    </div>
                                 </div>
                                 <span class="arrow-unik">›</span>
                              </div>
                              <div class="social-item-unik">
                                 <div class="social-left-unik">
                                    <img src="https://cdn-icons-png.flaticon.com/512/3536/3536505.png" class="social-icon-unik">
                                    <div>
                                       <p class="social-name-unik">LinkedIn</p>
                                       <p class="social-status-unik notconnected-unik">Not Connected</p>
                                    </div>
                                 </div>
                                 <span class="arrow-unik">›</span>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!-- End Social -->
                  </div>
               </div>
               <div class="claimVerMethod-footer">
                  <button class="claimVerMethod-backBtn" onclick="showScreen('claimRel-main')">Back</button>
                  <button class="claimVerMethod-nextBtn" id="claimVerMethod-nextBtn" disabled onclick="showScreen('claimReview-main')">Next</button>
               </div>
            </div>
            <!-- SCREEN 3: Review Your Claim -->
            <div class="claimReview-main" style="display:none;">
               <div class="claimReview-header">
                  <span class="claimReview-title">Review Your Claim</span>
               </div>
               <div class="claimReview-body">
                  <div class="claimReview-panel">
                     <div class="claimReview-panelTitle">Claim Details</div>
                     <table class="claimReview-table">
                        <tr>
                           <td>Claim Type</td>
                           <td>I am the official representative</td>
                        </tr>
                        <tr>
                           <td>Official Email</td>
                           <td>contact@proservices.com</td>
                        </tr>
                        <tr>
                           <td>Uploaded Files</td>
                           <td>3 files</td>
                        </tr>
                        <tr>
                           <td>Verification Method</td>
                           <td>Email Verification<br>(Recommended)</td>
                        </tr>
                     </table>
                  </div>
                  <div class="claimReview-confirm">
                     <label>
                     <input type="checkbox" id="claimReview-checkbox"> I confirm all details are correct and authorize the processing of my claim.
                     </label>
                  </div>
               </div>
               <div class="claimReview-footer">
                  <button class="claimReview-backBtn" onclick="showScreen('claimVerMethod-main')">Back</button>
                  <button class="claimReview-submitBtn" id="claimReview-submitBtn" disabled onclick="showScreen('claimSubmit-main')">Next</button>
               </div>
            </div>
            <!-- SCREEN 4: Claim Request Submitted -->
            <div class="claimSubmit-main" style="display:none;">
               <div class="claimReview-header">
                  <span class="claimReview-title">Claim Request Submitted</span>
               </div>
               <div class="claimSubmit-body">
                  <div class="claimSubmit-statusIcon">&#x2714;</div>
                  <div class="claimSubmit-statusMsg">Your claim is now under review.</div>
                  <div class="claimSubmit-statusInfo">Verification usually takes 12–48 hours.</div>
                  <div class="claimSubmit-panel">
                     <div class="claimSubmit-panelTitle">Claim Details</div>
                     <div class="claimSubmit-panelRow">Claim ID <span>#CB12345678</span></div>
                     <div class="claimSubmit-panelRow">Status <span>Under Review</span></div>
                  </div>
                  <div class="claimSubmit-timeline">
                     <div class="claimSubmit-panelTitle">Verification Timeline</div>
                     <div class="claimSubmit-progressBar">
                        <div></div>
                     </div>
                     <div class="claimSubmit-timelineInfo">Estimated completion: In 12–48 hours.</div>
                  </div>
               </div>
               <div class="claimSubmit-footer">
                  <button class="claimSubmit-backBtn" onclick="showScreen('claimReview-main')">Back</button>
                  <button class="claimSubmit-trackBtn" onclick="showScreen('claimTrack-main')">Next</button>
               </div>
            </div>
            <!-- SCREEN 5: Track Status -->
            <div class="claimTrack-main" style="display:none;">
               <div class="claimTrack-header">
                  <span class="claimTrack-title">Track Status</span>
               </div>
               <div class="claimTrack-body">
                  <div class="claimTrack-panel">
                     <div><b>Claim Progress</b> <span class="claimTrack-date">Expected by April 15, 2024</span></div>
                     <ul class="claimTrack-list">
                        <li class="active">Claim Submitted</li>
                        <li class="active">Verification in Progress</li>
                        <li>Decision Pending</li>
                     </ul>
                  </div>
                  <div class="claimTrack-info">
                     <span class="claimTrack-infoIcon">&#9432;</span>
                     Our team may contact you if additional proof is required. Please check your registered email or Notification area for updates.
                  </div>
               </div>
               <div class="claimTrack-footer">
                  <button class="claimTrack-backBtn" onclick="showScreen('claimSubmit-main')">Back</button>
                  <button class="claimTrack-nextBtn" onclick="showScreen('claimApproved-main')">Next</button>
               </div>
            </div>
            <!-- SCREEN 6: Claim Approved -->
            <div class="claimApproved-main" style="display:none;">
               <div class="claimApproved-header">
                  <span class="claimApproved-title">Claim Approved 🎉</span>
               </div>
               <div class="claimApproved-body">
                  <div class="claimApproved-panel">
                     <div class="claimApproved-icon">&#x1F389;</div>
                     <div class="claimApproved-panelTitle">Claim Approved 🎉</div>
                     <div class="claimApproved-panelMsg">You now have full access to manage this profile.</div>
                     <div class="claimApproved-badges">
                        <span class="claimApproved-badge claimApproved-byOwner">Claimed by Owner</span>
                        <span class="claimApproved-badge claimApproved-verified">Verified</span>
                     </div>
                  </div>
               </div>
               <div class="claimApproved-footer">
                  <button class="claimApproved-backBtn" onclick="showScreen('claimTrack-main')">Back</button>
                  <button class="claimApproved-dashboardBtn" onclick="showScreen('claimReject-main')">Next</button>
               </div>
            </div>
            <!-- SCREEN 7: Claim Rejected -->
            <div class="claimReject-main" style="display:none;">
               <div class="claimReview-header">
                  <span class="claimReview-title">Claim Rejected</span>
               </div>
               <div class="claimReject-body">
                  <div class="claimReject-panel">
                     <div class="claimReject-panelTitle">Claim Details</div>
                     <div class="claimReject-reason">Reason for rejection: Incomplete documentation.</div>
                     <div class="claimReject-desc">
                        Your submission lacked the required official government identification.<br>
                        Please ensure all mandatory documents are clearly scanned and uploaded in your next attempt.
                     </div>
                     <div class="claimReject-warning">
                        <span class="claimReject-warningIcon">&#9888;</span>
                        Carefully review our verification guidelines before resubmitting your claim.
                     </div>
                  </div>
               </div>
               <div class="claimReject-footer">
                  <button class="claimReject-resubmitBtn">Resubmit Claim</button>
                  <button class="claimReject-backBtn">Contact Support</button>
               </div>
            </div>
         </div>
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