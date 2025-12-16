function openCQPopup(type){
  document.getElementById('cq-popup').classList.add('active');
  document.getElementById('cq-popup-title').textContent={
    filter:'Filter Claims',bulk:'Bulk Action',details:'Review Details',approve:'Approve Claim'
  }[type]||'';
  document.getElementById('cq-popup-form').innerHTML=
    type==='filter'?`
      <div><input class="cq-btn" type="text" placeholder="Claim ID"></div>
      <div><input class="cq-btn" type="text" placeholder="Status (Pending)"></div>
      <button class="cq-btn grpc" style="margin-top:10px;">Apply Filter</button>
    `:type==='bulk'?`
      <div><input class="cq-btn" type="text" placeholder="Select Claims"></div>
      <button class="cq-btn grpc" style="margin-top:11px;">Execute Bulk Action</button>
    `:type==='details'?`
      <div><div style="font-size:15px;">Details of the selected claim will show here.</div></div>
      <button class="cq-btn grpc" style="margin-top:12px;">Review Complete</button>
    `:type==='approve'?`
      <div><div style="font-size:15px;">Approve this claim for profile ownership?</div></div>
      <button class="cq-btn grpc" style="margin-top:12px;">Approve Now</button>
    `:'';
}
function closeCQPopup(){document.getElementById('cq-popup').classList.remove('active');}




function openMTPopup(type){
  document.getElementById('mt-popup').classList.add('active');
  document.getElementById('mt-popup-title').textContent={
    filter:'Filter Managers',bulk:'Bulk Action',add:'Add New Manager',view:'View Profiles',edit:'Edit Manager'
  }[type]||'';
  document.getElementById('mt-popup-form').innerHTML=
    type==='filter'?`
      <div><input class="mt-btn" type="text" placeholder="Manager Name"></div>
      <div><input class="mt-btn" type="text" placeholder="Status"></div>
      <button class="mt-btn mt-primary" style="margin-top:10px;">Apply Filter</button>
    `:type==='bulk'?`
      <div><input class="mt-btn" type="text" placeholder="Select Multiple Managers"></div>
      <button class="mt-btn mt-primary" style="margin-top:10px;">Execute Bulk Action</button>
    `:type==='add'?`
      <div><input class="mt-btn" type="text" placeholder="Full Name"></div>
      <div><input class="mt-btn" type="text" placeholder="Email"></div>
      <button class="mt-btn mt-primary" style="margin-top:10px;">Create Manager</button>
    `:type==='view'?`
      <div><div style="font-size:15px;">Showing profiles managed by this manager.</div></div>
      <button class="mt-btn mt-primary" style="margin-top:10px;">Done</button>
    `:type==='edit'?`
      <div><input class="mt-btn" type="text" value="Alok Sharma"></div>
      <div><input class="mt-btn" type="text" value="alok@team.com"></div>
      <button class="mt-btn mt-primary" style="margin-top:10px;">Save Changes</button>
    `:'';
}
function closeMTPopup(){document.getElementById('mt-popup').classList.remove('active');}


function openALPopup(type){
  document.getElementById('al-popup').classList.add('active');
  document.getElementById('al-popup-title').textContent={
    filter:'Filter Audit Logs',bulk:'Bulk Action',export:'Export Logs'
  }[type]||'';
  document.getElementById('al-popup-form').innerHTML=
    type==='filter'?`
      <div><input class="al-btn" type="text" placeholder="User"></div>
      <div><input class="al-btn" type="text" placeholder="Action"></div>
      <button class="al-btn purple" style="margin-top:9px;">Apply Filter</button>
    `:type==='bulk'?`
      <div><input class="al-btn" type="text" placeholder="Select Multiple Logs"></div>
      <button class="al-btn purple" style="margin-top:10px;">Bulk Change</button>
    `:type==='export'?`
      <div><div style="font-size:15px;">Export logs in CSV format?</div></div>
      <button class="al-btn purple" style="margin-top:10px;">Export Now</button>
    `:'';
}
function closeALPopup(){document.getElementById('al-popup').classList.remove('active');}


function openSetPopup(type){
  document.getElementById('set-popup').classList.add('active');
  document.getElementById('set-popup-title').textContent={
    filter:'Filter Settings',bulk:'Bulk Action',role:'Change Default Role',toggle:'Enable 2FA',update:'Update API Key'
  }[type]||'';
  document.getElementById('set-popup-form').innerHTML=
    type==='filter'?`
      <div><input class="set-btn" type="text" placeholder="Setting Name"></div>
      <button class="set-btn purple" style="margin-top:7px;">Apply Filter</button>
    `:type==='bulk'?`
      <div><input class="set-btn" type="text" placeholder="Select Multiple Settings"></div>
      <button class="set-btn purple" style="margin-top:8px;">Bulk Update</button>
    `:type==='role'?`
      <div>
        <label>Role</label>
        <select class="set-select"><option>Agent (Limited)</option><option>Admin</option><option>Editor</option></select>
      </div>
      <button class="set-btn purple" style="margin-top:10px;">Change Role</button>
    `:type==='toggle'?`
      <div><div style="font-size:15px;">Enable or disable two-factor authentication for all admins?</div></div>
      <button class="set-btn purple" style="margin-top:10px;">Toggle 2FA</button>
    `:type==='update'?`
      <div><input class="set-btn" type="text" placeholder="Enter new API Key"></div>
      <button class="set-btn yellow" style="margin-top:10px;">Update Key</button>
    `:'';
}
function closeSetPopup(){document.getElementById('set-popup').classList.remove('active');}
