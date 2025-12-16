window.addEventListener('load', function() {
  setTimeout(function() {
    document.getElementById('popupContributorsOverlay').classList.add('active');
  }, 350);
});

// Hide popup function
function hidePopupContributors() {
  document.getElementById('popupContributorsOverlay').classList.remove('active');
}



const modal = document.getElementById('modal_settings');
const links = document.querySelectorAll('.kt-menu-link');

if (modal && links.length) {
  // Modal ko pehle hide kar dein
  modal.style.display = 'none';

  // Har link par click event lagayen
  links.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      modal.style.display = 'block';  // Modal show karna (display block)
    });
  });
}


