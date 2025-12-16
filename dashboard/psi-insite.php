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
      <?php include('sidebar.php'); ?>
      <!-- End of Sidebar -->
      <?php include('header.php'); ?>
      <!-- Content -->
      <main class="grow pt-5" id="content" role="content">
         <div class="niq-main-wrap" id="section0">
            <div class="niq-header">PSI Insite Performance <span class="niq-score">Score: <span style="color:#4e99e7;">74%</span></span></div>
            <div class="niq-grid-row">
               <div class="niq-left-col">
                  <div class="niq-section-box">
                     <div class="niq-section-title">Page (HTML) Load Speed</div>
                     <div class="niq-donut-chart-wrap">
                        <div class="niq-donut-chart">
                           <div class="niq-donut-center">
                              1,000<br>
                              <span class="niq-donut-center-label">pages</span>
                           </div>
                        </div>
                        <div class="niq-donut-legend">
                           <div class="niq-donut-legend-item">
                              <span class="niq-dot green"></span>
                              <span class="niq-legend-label">0 – 0.5s</span> 647
                           </div>
                           <div class="niq-donut-legend-item">
                              <span class="niq-dot yellow"></span>
                              <span class="niq-legend-label">0.5 – 1s</span> 212
                           </div>
                           <div class="niq-donut-legend-item">
                              <span class="niq-dot orange"></span>
                              <span class="niq-legend-label">1 – 3s</span> 121
                           </div>
                           <div class="niq-donut-legend-item">
                              <span class="niq-dot red"></span>
                              <span class="niq-legend-label">&gt;3s</span> 20
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="niq-section-box-second">
                     <div class="niq-avg-speed-label">Avg. Page (HTML) Load Speed</div>
                     <div class="niq-avg-speed-pages">of 1,000 pages</div>
                     <div class="niq-avg-speed-value-row">
                        <span class="niq-avg-speed-big">0.36 sec</span>
                        <span class="niq-avg-speed-dot"></span>
                     </div>
                  </div>
                  <div class="niq-section-box-chart">
                     <div class="niq-js-css-title">JavaScript and CSS Files</div>
                     <div class="niq-bar-chart-wrap">
                        <div class="niq-bar-chart-legend-row">
                           <span class="niq-bar-label">Pages</span>
                        </div>
                        <div class="niq-bar-chart">
                           <div class="niq-bar">
                              <span class="niq-bar-rect b0"></span>
                              <span class="niq-bar-label-txt start">Start</span>
                           </div>
                           <div class="niq-bar">
                              <span class="niq-bar-rect b1"></span>
                              <span class="niq-bar-label-txt">11–20</span>
                           </div>
                           <div class="niq-bar">
                              <span class="niq-bar-rect b2"></span>
                              <span class="niq-bar-label-txt">21–50</span>
                           </div>
                           <div class="niq-bar">
                              <span class="niq-bar-rect b3"></span>
                              <span class="niq-bar-label-txt">&gt;100</span>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="niq-right-col">
                  <div class="niq-performance-box">
                     <div class="niq-performance-title">Performance Issues</div>
                     <div class="niq-perf-issue-section">
                        <div class="niq-performance-errors-title">Errors</div>
                        <div class="niq-perf-error-bar"></div>
                        <ul class="niq-performance-list">
                           <li>
                              Large HTML page size
                              <a href="#" class="niq-perf-link">Why and how to fix it</a>
                              <span class="niq-perf-issues-count">14 issues</span>
                           </li>
                           <li>
                              Redirect chains and loops
                              <a href="#" class="niq-perf-link">Learn more</a>
                              <span class="niq-perf-status noissues">No issues</span>
                           </li>
                           <li>
                              Slow page (HTML) load speed
                              <a href="#" class="niq-perf-link">Why and how to fix it</a>
                              <span class="niq-perf-issues-count">4 issues</span>
                           </li>
                        </ul>
                     </div>
                     <div class="niq-perf-issue-section">
                        <div class="niq-performance-warnings-title">Warnings</div>
                        <div class="niq-perf-warning-bar"></div>
                        <ul class="niq-performance-list">
                           <li>
                              Uncompressed pages
                              <a href="#" class="niq-perf-link">Learn more</a>
                              <span class="niq-perf-status noissues">No issues</span>
                           </li>
                           <li>
                              Uncompressed JavaScript and CSS files
                              <a href="#" class="niq-perf-link">Learn more</a>
                              <span class="niq-perf-status noissues">No issues</span>
                           </li>
                           <li>
                              Uncached JavaScript and CSS files
                              <a href="#" class="niq-perf-link">Learn more</a>
                              <span class="niq-perf-status noissues">No issues</span>
                           </li>
                           <li>
                              Too large JavaScript and CSS total size
                              <a href="#" class="niq-perf-link">Why and how to fix it</a>
                              <span class="niq-perf-issues-count">242 issues</span>
                           </li>
                           <li>
                              Too many JavaScript and CSS files
                              <a href="#" class="niq-perf-link">Why and how to fix it</a>
                              <span class="niq-perf-issues-count">3 issues</span>
                           </li>
                           <li>
                              Unminified JavaScript and CSS files
                              <a href="#" class="niq-perf-link">Why and how to fix it</a>
                              <span class="niq-perf-issues-count">1,332 issues</span>
                           </li>
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- Profile List Monitoring -->
         <div class="plm-container" id="section1">
            <h2 class="plm-title">Profiles List (Monitoring)</h2>
            <p class="plm-desc">List and status of all profiles active for PSI rating across different categories.</p>
            <div class="plm-filters">
               <input type="text" class="plm-search" placeholder="Search by Profile Name...">
               <select class="plm-dropdown">
                  <option>Filter by Category</option>
               </select>
               <select class="plm-dropdown">
                  <option>Filter by Region</option>
               </select>
               <select class="plm-dropdown">
                  <option>Filter by Status</option>
               </select>
            </div>
            <div class="plm-table-wrap">
               <table class="plm-table">
                  <thead>
                     <tr>
                        <th>Profile Name</th>
                        <th>Category</th>
                        <th>Position/Title</th>
                        <th>Region</th>
                        <th>Overall PSI</th>
                        <th>Total Ratings</th>
                        <th>Status</th>
                        <th>Actions</th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <td>Arvind Kumar</td>
                        <td>Politician</td>
                        <td>MP, North Block</td>
                        <td>Maharashtra</td>
                        <td><b>8.2</b></td>
                        <td>1,245</td>
                        <td></td>
                        <td><a href="#" class="plm-details-link">View PSI Details</a></td>
                     </tr>
                     <tr>
                        <td>Virat Singh</td>
                        <td>Sportsman</td>
                        <td>Cricketer</td>
                        <td>Global</td>
                        <td><b>9.5</b></td>
                        <td>5,890</td>
                        <td></td>
                        <td><a href="#" class="plm-details-link">View PSI Details</a></td>
                     </tr>
                     <tr>
                        <td>Riya Sharma</td>
                        <td class="plm-purple">Influencer</td>
                        <td>Tech Reviewer</td>
                        <td>Delhi</td>
                        <td><b>6.1</b></td>
                        <td>480</td>
                        <td><span class="plm-pill">Inactive</span></td>
                        <td><a href="#" class="plm-details-link">View PSI Details</a></td>
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         <!-- PSI Parameters (Definition) -->
         <div class="psi-params-container" id="section2">
            <h2 class="psi-params-title">PSI Parameters (Definition)</h2>
            <p class="psi-params-desc">Define and control the global parameters used for rating.</p>
            <div class="psi-table-wrap">
               <table class="psi-table">
                  <thead>
                     <tr>
                        <th>Parameter Name</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Profiles Count</th>
                        <th>Actions</th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <td>Ground Work</td>
                        <td>Field work presence and on-site issue resolution.</td>
                        <td><label class="psi-switch"><input type="checkbox"><span></span></label></td>
                        <td>15</td>
                        <td>
                           <span class="psi-action-link">Edit</span>
                           <span class="psi-action-link">Delete</span>
                        </td>
                     </tr>
                     <tr>
                        <td>Public Trust</td>
                        <td>Voters' belief in profile's transparency and honesty.</td>
                        <td><label class="psi-switch"><input type="checkbox"><span></span></label></td>
                        <td>15</td>
                        <td>
                           <span class="psi-action-link">Edit</span>
                           <span class="psi-action-link">Delete</span>
                        </td>
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         <!-- Integrity & Abuse Monitoring -->
         <div class="iam-review-container" id="section3">
            <h2 class="iam-review-title">Integrity &amp; Abuse Monitoring (Review)</h2>
            <p class="iam-review-desc">Monitor suspicious rating clusters.</p>
            <div class="iam-warning-box">
               <b>Warning:</b><br>
               Only flag/unflag suspicious patterns. Individual ratings cannot be edited or deleted.
            </div>
            <div class="iam-table-wrap">
               <table class="iam-table">
                  <thead>
                     <tr>
                        <th>Cluster ID</th>
                        <th>Profile</th>
                        <th>Category</th>
                        <th>Reason (System)</th>
                        <th>Suspicious Ratings</th>
                        <th>Region Skew</th>
                        <th>Admin Flag</th>
                        <th>Actions</th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <td>#C101</td>
                        <td>Arvind Kumar</td>
                        <td>Politician</td>
                        <td><b>Sudden Score Spike (+3 in 2h)</b></td>
                        <td>67 votes</td>
                        <td>Mumbai West (95%)</td>
                        <td></td>
                        <td><button class="iam-action-link">Unflag</button></td>
                     </tr>
                     <tr>
                        <td>#C102</td>
                        <td>Riya Sharma</td>
                        <td class="iam-purple">Influencer</td>
                        <td><b>High Low Rating Ratio</b></td>
                        <td>45 votes</td>
                        <td>Delhi East (80%)</td>
                        <td><span class="iam-pill">Unflagged</span></td>
                        <td><button class="iam-action-link">Flag as Abuse</button></td>
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         <!-- PSI Display & System Settings -->
         <body class="pps-body">
            <div class="pps-main-container" id="section4">
               <div class="pps-title">Display &amp; System Settings</div>
               <div class="pps-subtitle">Control how and when the PSI score will be visible to the public.</div>
               <div class="pps-card">
                  <div class="pps-section-heading">Public Visibility</div>
                  <div class="pps-setting-row">
                     <input type="checkbox" class="pps-checkbox" checked>
                     <span class="pps-setting-desc">Only the final PSI score will be visible to the Public</span>
                  </div>
                  <div class="pps-setting-row">
                     <input type="checkbox" class="pps-checkbox">
                     <span class="pps-setting-desc">Bifurcation parameters (breakdown) will be visible to the Public</span>
                  </div>
                  <div class="pps-divider"></div>
                  <div class="pps-flex-row">
                     <div>
                        <b style="font-size: 13px;">Minimum Ratings Threshold (for display)</b><br>
                        <span class="pps-small-label">e.g., 50 ratings required to show PSI.</span>
                     </div>
                     <input type="number" class="pps-input-small" value="50">
                     <div>
                        <b style="font-size: 13px;">Recalculation Frequency</b><br>
                        <select class="pps-dropdown">
                           <option>Daily</option>
                           <option>Weekly</option>
                           <option>Monthly</option>
                        </select>
                     </div>
                  </div>
                  <div class="pps-divider"></div>
                  <div class="pps-rounding-section">
                     <b style="font-size: 13px;">Rounding Rules (PSI Score)</b>
                     <div class="pps-radio-row">
                        <input type="radio" class="pps-radio" name="pps-rounding" checked>
                        <span class="pps-setting-desc">1 Decimal Place (e.g., 8.2)</span>
                     </div>
                     <div class="pps-radio-row">
                        <input type="radio" class="pps-radio" name="pps-rounding">
                        <span class="pps-setting-desc">Integer (e.g., 8)</span>
                     </div>
                  </div>
               </div>
            </div>
            <!-- PSI Audit Log -->
            <div class="psi-audit-container" id="section5">
               <h2 class="psi-audit-title">PSI Audit Log</h2>
               <p class="psi-audit-desc">Immutable record of actions taken by which admin.</p>
               <div class="psi-audit-filters">
                  <input type="text" class="psi-audit-filter" placeholder="Filter by Admin ID/Name...">
                  <select class="psi-audit-filter">
                     <option>Filter by Action Type</option>
                  </select>
                  <button class="psi-audit-export">Export CSV</button>
               </div>
               <div class="psi-audit-table-wrap">
                  <table class="psi-audit-table">
                     <thead>
                        <tr>
                           <th>Timestamp</th>
                           <th>Admin ID/Name</th>
                           <th>Action Type</th>
                           <th>Detail</th>
                        </tr>
                     </thead>
                     <tbody>
                        <tr>
                           <td>2023-11-23 10:45 AM</td>
                           <td>Admin_901</td>
                           <td>Settings Change</td>
                           <td>Changed Min Threshold from 50 to 100.</td>
                        </tr>
                        <tr>
                           <td>2023-11-23 09:12 AM</td>
                           <td>Admin_901</td>
                           <td>Rating Flag</td>
                           <td>Flagged suspicious cluster #C101 (Profile: Arvind Kumar).</td>
                        </tr>
                        <tr>
                           <td>2023-11-22 03:00 PM</td>
                           <td>Super_God</td>
                           <td>Parameter Add</td>
                           <td>Added new parameter: 'Accessibility'.</td>
                        </tr>
                     </tbody>
                  </table>
               </div>
            </div>
            <!-- End of Container -->
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script>
         document.addEventListener("DOMContentLoaded", () => {
         
         const menuItems = document.querySelectorAll(".kt-menu-item");
         const sections = document.querySelectorAll("[id^='section']");
         
         // By default only section0 visible
         sections.forEach(sec => sec.style.display = "none");
         document.getElementById("section0").style.display = "block";
         
         menuItems.forEach(item => {
         item.addEventListener("click", () => {
         
             // pehle sab hide
             sections.forEach(sec => sec.style.display = "none");
         
             // jis item pe click hua usme data-target hoga
             const target = item.getAttribute("data-target");
         
             // wo show karo
             document.getElementById(target).style.display = "block";
         
             // active class update
             menuItems.forEach(i => i.classList.remove("active"));
             item.classList.add("active");
         });
         });
         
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