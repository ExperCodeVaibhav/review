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
         <h1 class="hgshdfdsh1">My Invitee Groups</h1>
         <button class="create-group-btn" onclick="openGroupForm()">+ Create Group</button>
         <div class="groups-container" id="groupsList">
            <!-- Group Cards Rendered Here by JS -->
         </div>
         <!-- Poll integration info box -->
         <div class="poll-info">
            <span class="poll-icon">💡</span>
            <div>
               <b>Poll Integration Preview</b><br>
               When creating an <b>Invite-Only Poll</b>, you will see an option:
               <a href="#">"Choose from My Groups"</a>.
            </div>
         </div>
         <!-- GROUP MODAL/POPUP -->
         <div class="modal-bg" id="groupModalBg" onclick="modalBgClick(event)">
            <div class="modal">
               <div class="modal-header" id="modalHeader">Create New Group</div>
               <form id="groupForm" onsubmit="saveGroup(event)">
                  <div class="modal-form">
                     <div class="form-row">
                        <div class="form-group">
                           <label>Group Title</label>
                           <input type="text" name="title" id="groupTitle" required placeholder="e.g. Marketing Team"/>
                        </div>
                        <div class="form-group">
                           <label>Tag / Category</label>
                           <select name="tag" id="groupTag" required>
                              <option value="">Select Tag...</option>
                              <option value="office">Office</option>
                              <option value="college">College</option>
                              <option value="society">Society</option>
                           </select>
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="form-group" style="flex:2;">
                           <label>Description (Optional)</label>
                           <textarea name="desc" id="groupDesc"
                              placeholder="Short description..."></textarea>
                        </div>
                     </div>
                  </div>
                  <!-- Participants List Section -->
                  <div class="participants-section">
                     <div class="participants-header">
                        <span><b>Add Participants</b> <small>(Manually add members or bulk upload)</small></span>
                        <span class="upload-link" onclick="alert('Bulk CSV Upload coming soon!')"><i class="fa-solid fa-file"></i> Bulk Upload CSV</span>
                     </div>
                     <div class="add-participant-row">
                        <input type="text" id="participantName" placeholder="Name"/>
                        <input type="text" id="participantPhone" placeholder="Mobile Number"/>
                        <button type="button" class="add-btn" onclick="addParticipant()">Add</button>
                     </div>
                     <div>
                        <div>
                           <input type="checkbox" id="selectAllBox" class="participant-checkbox" onclick="toggleSelectAll(this)">
                           <label for="selectAllBox" style="margin-right:10px; font-weight:500;">SELECT ALL</label>
                        </div>
                        <div id="participantsList"></div>
                        <div class="participant-total" id="participantTotal"></div>
                     </div>
                  </div>
                  <div class="modal-footer">
                     <button type="button" class="cancel-btn" onclick="closeGroupForm()">Cancel</button>
                     <button type="submit" class="save-btn">Save Group</button>
                  </div>
               </form>
               <!-- <div class="poll-info" style="position:static; margin-top: 20px; margin-bottom: -11px;box-shadow:none;">
                  <span class="poll-icon">💡</span>
                  <div>
                    <b>Poll Integration Preview</b><br>
                    When creating an <b>Invite-Only Poll</b>, you will see an option:
                    <a href="#">"Choose from My Groups"</a>.
                  </div>
                  </div> -->
            </div>
         </div>
         <script>
            // ---- GROUPS DATA ----
            let groups = [
              {
                id: 1,
                title: "Sales Team (North)",
                desc: "Core sales team members and leads.",
                tag: "office",
                members: [
                  { name: "Amit Sharma", phone: "+91 98765 43210" },
                  { name: "Priya Verma", phone: "+91 99887 76655" },
                ]
              },
              {
                id: 2,
                title: "Batch of 2023",
                desc: "Alumni network for polling events.",
                tag: "college",
                members: []
              },
              {
                id: 3,
                title: "Gokuldham Society",
                desc: "Residents welfare association members.",
                tag: "society",
                members: []
              }
            ];
            const TAG_INFO = {
              office: {icon:"🧳",tag:"OFFICE"},
              college: {icon:"🎓",tag:"COLLEGE"},
              society: {icon:"🏠",tag:"SOCIETY"}
            };
            
            let editingGroupId = null;
            
            // RENDER GROUP CARDS -----------------
            function renderGroups() {
              const container = document.getElementById('groupsList');
              container.innerHTML = '';
              groups.forEach(group => {
                const count = group.members.length || (
                  group.title === "Sales Team (North)" ? 24 :
                  group.title === "Batch of 2023" ? 156 :
                  group.title === "Gokuldham Society" ? 82 : 0
                );
                let info = TAG_INFO[group.tag] || {icon:"🔗",tag:"GROUP"};
                container.innerHTML += `
                  <div class="group-card">
                    <div class="card-header">
                      <span class="card-icon">${info.icon}</span>
                      <span class="card-tag ${group.tag}">${info.tag}</span>
                    </div>
                    <div class="card-title">${group.title}</div>
                    <div class="card-desc">${group.desc || ""}</div>
                    <div class="card-footer">
                      <div class="members">${count} Members</div>
                      <div class="card-actions">
                        <button class="edit-btn" title="Edit" onclick="openGroupForm(${group.id})">&#9998;</button>
                        <button class="delete-btn" title="Delete" onclick="deleteGroup(${group.id})">&#128465;</button>
                      </div>
                    </div>
                  </div>
                `;
              });
            }
            renderGroups();
            
            // GROUP FORM MODAL ------------------
            function openGroupForm(id=null) {
              const bg = document.getElementById("groupModalBg");
              bg.classList.add("show");
              document.body.style.overflow = "hidden";
              if (id && groups.find(g=>g.id===id)) {
                const g = groups.find(g=>g.id===id);
                document.getElementById("modalHeader").textContent = "Edit Group";
                document.getElementById("groupTitle").value = g.title;
                document.getElementById("groupTag").value = g.tag;
                document.getElementById("groupDesc").value = g.desc;
                editingGroupId = id;
                loadParticipants(g.members);
              } else {
                document.getElementById("modalHeader").textContent = "Create New Group";
                document.getElementById("groupTitle").value = "";
                document.getElementById("groupTag").value = "";
                document.getElementById("groupDesc").value = "";
                editingGroupId = null;
                loadParticipants([]);
              }
            }
            function closeGroupForm() {
              document.getElementById("groupModalBg").classList.remove("show");
              document.body.style.overflow = "";
            }
            function modalBgClick(e) {
              if(e.target.classList.contains('modal-bg')) closeGroupForm();
            }
            
            // PARTICIPANTS -----------------
            let participants = [];
            function loadParticipants(list=[]) {
              participants = JSON.parse(JSON.stringify(list));
              renderParticipants();
            }
            function addParticipant() {
              const name = document.getElementById("participantName").value.trim();
              const phone = document.getElementById("participantPhone").value.trim();
              if (!name || !phone) return;
              participants.push({name, phone});
              document.getElementById("participantName").value = "";
              document.getElementById("participantPhone").value = "";
              renderParticipants();
            }
            function removeParticipant(idx) {
              participants.splice(idx, 1);
              renderParticipants();
            }
            function toggleSelectAll(box) {
              const boxes = document.querySelectorAll('.participant-checkbox');
              boxes.forEach((cb,i)=>{
                if(i!==0) cb.checked=box.checked;
              });
            }
            function renderParticipants() {
              const container = document.getElementById("participantsList");
              container.innerHTML = "";
              participants.forEach((p, idx) => {
                container.innerHTML += `
                  <div class="participant-row">
                    <input type="checkbox" class="participant-checkbox"/>
                    <span class="participant-name">${p.name}</span>
                    <span class="participant-phone">${p.phone}</span>
                    <button class="participant-delete" onclick="removeParticipant(${idx})" title="Remove">&#128465;</button>
                  </div>
                `;
              });
              document.getElementById("participantTotal").textContent =
                "Total: " + participants.length + " Participant" + (participants.length !== 1 ? "s" : "");
            }
            
            // SAVE OR UPDATE GROUP
            function saveGroup(e) {
              e.preventDefault();
              const title = document.getElementById("groupTitle").value.trim();
              const tag = document.getElementById("groupTag").value;
              const desc = document.getElementById("groupDesc").value;
              if (!title || !tag) return;
              if (editingGroupId) {
                const idx = groups.findIndex(g=>g.id===editingGroupId);
                groups[idx] = {id:editingGroupId,title,desc,tag,members:[...participants]};
              } else {
                const newId = groups.length ? Math.max(...groups.map(g=>g.id))+1 : 1;
                groups.push({id:newId,title,desc,tag,members:[...participants]});
              }
              closeGroupForm();
              renderGroups();
            }
            
            // DELETE GROUP
            function deleteGroup(id) {
              if (confirm("Are you sure you want to delete this group?")) {
                groups = groups.filter(g=>g.id!==id);
                renderGroups();
              }
            }
         </script>
      </main>
      <!-- End of Content -->
      <?php include('footer.php'); ?>
      <!-- Scripts -->
      <script></script>
      <script src="static/metronic/tailwind/dist/assets/js/core.bundle.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/ktui/ktui.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/vendors/apexcharts/apexcharts.min.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/widgets/general.js"></script>
      <script src="static/metronic/tailwind/dist/assets/js/layouts/demo1.js"></script>
      <!-- End of Scripts -->
   </body>
</html>