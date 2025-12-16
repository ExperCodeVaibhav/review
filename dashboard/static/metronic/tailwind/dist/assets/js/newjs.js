 function togglePlatform(element) {
        element.classList.toggle('platform-active');
    }

    function openConfigPopup(platformName) {
        const popup = document.getElementById('configPopup');
        const title = document.getElementById('popupTitle');
        title.textContent = `Configure ${platformName}`;
        document.getElementById('platformName').value = platformName;
        popup.classList.add('platform-show');
    }

    function closeConfigPopup() {
        const popup = document.getElementById('configPopup');
        popup.classList.remove('platform-show');
    }

    function saveConfiguration() {
        const platformName = document.getElementById('platformName').value;
        alert(`Configuration saved for ${platformName}!`);
        closeConfigPopup();
    }

    document.getElementById('configPopup').addEventListener('click', (e) => {
        if (e.target.id === 'configPopup') {
            closeConfigPopup();
        }
    });
            document.getElementById("smps-tab-income").onclick = function() {
              document.getElementById("smps-income-graph").style.display = "block";
              document.getElementById("smps-expense-graph").style.display = "none";
              this.classList.add("smps-active");
              document.getElementById("smps-tab-expense").classList.remove("smps-active");
            };
            document.getElementById("smps-tab-expense").onclick = function() {
              document.getElementById("smps-income-graph").style.display = "none";
              document.getElementById("smps-expense-graph").style.display = "block";
              this.classList.add("smps-active");
              document.getElementById("smps-tab-income").classList.remove("smps-active");
            };
            const filtersBtn = document.getElementById('filtersBtn');
            const bulkActionsBtn = document.getElementById('bulkActionsBtn');
            const filtersPopup = document.getElementById('filtersPopup');
            const bulkActionsPopup = document.getElementById('bulkActionsPopup');
            
            filtersBtn.addEventListener('click', () => {
            filtersPopup.classList.add('profiles-active');
            });
            
            bulkActionsBtn.addEventListener('click', () => {
            bulkActionsPopup.classList.add('profiles-active');
            });
            
            function closeFiltersPopup() {
            filtersPopup.classList.remove('profiles-active');
            }
            
            function closeBulkActionsPopup() {
            bulkActionsPopup.classList.remove('profiles-active');
            }
            
            function applyFilters() {
            alert('Filters applied successfully!');
            closeFiltersPopup();
            }
            
            function executeBulkAction() {
            alert('Bulk action executed successfully!');
            closeBulkActionsPopup();
            }
            
            filtersPopup.addEventListener('click', (e) => {
            if (e.target === filtersPopup) {
            closeFiltersPopup();
            }
            });
            
            bulkActionsPopup.addEventListener('click', (e) => {
            if (e.target === bulkActionsPopup) {
            closeBulkActionsPopup();
            }
            });
            
            const selectAllCheckbox = document.getElementById('selectAll');
            const rowCheckboxes = document.querySelectorAll('.profiles-table-row .profiles-checkbox');
            
            selectAllCheckbox.addEventListener('change', function() {
            rowCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
            });
            });

            function openPopup(type) {
  document.getElementById('cf-popup').classList.add('active');
  document.getElementById('cf-popup-title').textContent =
    type === 'filter' ? 'Filter Anomalies' :
    type === 'bulk' ? 'Bulk Action' : '';
}
function closePopup() {
  document.getElementById('cf-popup').classList.remove('active');
}

function openPopup(type) {
  document.getElementById('mw-popup').classList.add('active');
  document.getElementById('mw-popup-title').textContent =
    type === 'filter' ? 'Filter Weights' :
    type === 'bulk' ? 'Bulk Action' : '';
}
function closePopup() {
  document.getElementById('mw-popup').classList.remove('active');
}


function openPopup(type) {
  document.getElementById('re-popup').classList.add('active');
  document.getElementById('re-popup-title').textContent =
    type === 'filter' ? 'Filter Reports' :
    type === 'bulk' ? 'Bulk Action' : '';
}
function closePopup() {
  document.getElementById('re-popup').classList.remove('active');
}
function openPopup(type) {
  document.getElementById('ik-popup').classList.add('active');
  document.getElementById('ik-popup-title').textContent =
    type === 'filter' ? 'Filter Integrations' :
    type === 'bulk' ? 'Bulk Action' : '';
  // Clear popup form
  document.getElementById('ik-popup-form').innerHTML = "";
}
function closePopup() {
  document.getElementById('ik-popup').classList.remove('active');
}
function editIntegrationPopup(platform) {
  openPopup('edit');
  document.getElementById('ik-popup-title').textContent = platform + " Credentials";
  document.getElementById('ik-popup-form').innerHTML = `
    <div class="ik-form-row">
      <div class="ik-form-label">API Key</div>
      <input class="ik-form-inp" type="text" placeholder="${platform} API Key">
    </div>
    <div class="ik-form-row">
      <div class="ik-form-label">API Secret</div>
      <input class="ik-form-inp" type="text" placeholder="${platform} API Secret">
    </div>
    <div class="ik-form-row">
      <div class="ik-form-label">Callback URL</div>
      <input class="ik-form-inp" type="text" placeholder="Callback URL">
    </div>
    <button class="ik-form-btn">Save Credentials</button>
  `;
}



    document.addEventListener("DOMContentLoaded", () => {
    const menuItems = document.querySelectorAll(".kt-menu-item");
    const panels = document.querySelectorAll("[id^='smps']");

    // Initially hide all except first
    panels.forEach((panel, index) => {
        panel.classList.toggle("hidden", index !== 0);
    });

    menuItems.forEach(item => {
        item.addEventListener("click", () => {
            const targetId = item.getAttribute("data-target");
            const targetPanel = document.getElementById(targetId);

            if (!targetPanel) return;

            const isVisible = !targetPanel.classList.contains("hidden");

            // Hide all panels first
            panels.forEach(panel => panel.classList.add("hidden"));

            // Toggle clicked panel
            if (!isVisible) {
                targetPanel.classList.remove("hidden");
            }

            // Handle active class
            menuItems.forEach(mi => mi.classList.remove("active"));
            if (!isVisible) item.classList.add("active");
        });
    });
});
