document.addEventListener("DOMContentLoaded", function() {
  // Global showScreen function for step navigation
  window.showScreen = function(className) {
    document.querySelectorAll(
      '.claimRel-main, .claimVerMethod-main, .claimReview-main, .claimSubmit-main, .claimTrack-main, .claimApproved-main, .claimReject-main'
    ).forEach(div => div.style.display = "none");
    var toShow = document.querySelector('.' + className);
    if (toShow) toShow.style.display = "block";
  };

  // Relationship Option Logic (step 1)
  document.querySelectorAll('.claimRel-option').forEach(function(box) {
    box.addEventListener('click', function(){
      document.querySelectorAll('.claimRel-option').forEach(opt => opt.classList.remove('selected'));
      box.classList.add('selected');
      document.getElementById('claimRel-nextBtn').disabled = false;
    });
  });

  // Verification Method Logic (step 2) - shows/hides each input area
  document.querySelectorAll('.claimVerMethod-box').forEach(function(box) {
    box.addEventListener('click', function(){
      document.querySelectorAll('.claimVerMethod-box').forEach(opt => {
        opt.classList.remove('selected');
        var extra = opt.querySelector('.claimVerMethod-extra');
        if(extra) extra.style.display = "none";
      });
      box.classList.add('selected');
      var extra = box.querySelector('.claimVerMethod-extra');
      if(extra) extra.style.display = "block";
      document.getElementById('claimVerMethod-nextBtn').disabled = false;
    });
  });

  // Review Checkbox Logic (step 3)
  var claimReviewCheckbox = document.getElementById('claimReview-checkbox');
  if (claimReviewCheckbox) {
    claimReviewCheckbox.addEventListener('change', function(){
      document.getElementById('claimReview-submitBtn').disabled = !this.checked;
    });
  }

  // Optional goBack global navigation if needed
  window.goBack = function() { history.back(); };
});
