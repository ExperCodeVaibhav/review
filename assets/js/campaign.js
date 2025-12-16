// ======================
// ⭐ Initial poll type
// ======================
let pollType = 'open';

function setPollType(type) {
  pollType = type;
  document.getElementById('pt-open').classList.remove('wizard-pt-active-uniq');
  document.getElementById('pt-invite').classList.remove('wizard-pt-active-uniq');

  const openCampaign = document.getElementById('opencampaign');
  const inviteOnlyCampaign = document.getElementById('inviteeonlycampaign');
  const nextBtn = document.getElementById('inviteeonlycampaignbutton');

  if(type === 'open') {
    document.getElementById('pt-open').classList.add('wizard-pt-active-uniq');
  } else {
    document.getElementById('pt-invite').classList.add('wizard-pt-active-uniq');
  }

  document.getElementById('experience').style.display = 'block';
  openCampaign.style.display = 'none';
  inviteOnlyCampaign.style.display = 'none';
  nextBtn.style.display = 'none';
}



// ======================
// ⭐ Campaign Options Logic
// ======================
function removeOption(btn){
  let wrap = document.getElementById('wizard-options-wrap');
  if(wrap.children.length > 1) btn.closest('.wizard-option-row-uniq').remove();
}
function addOption(){
  let wrap = document.getElementById('wizard-options-wrap');
  let row = document.createElement('div');
  row.className = 'wizard-option-row-uniq';
  row.innerHTML = `<input class="wizard-input-uniq" value=""/> <button class="wizard-remove-opt-uniq" onclick="removeOption(this)"><i class="fa-solid fa-xmark"></i></button>`;
  wrap.appendChild(row);
}



// ======================
// ⭐ Verification Fields Logic
// ======================
function removeVerif(btn){
  let wrap = document.getElementById('wizard-verif-wrap');
  if(wrap.children.length > 1) btn.closest('.wizard-verif-row-uniq').remove();
}
function addVerif(){
  let wrap = document.getElementById('wizard-verif-wrap');
  let field = document.createElement('div');
  field.className = 'wizard-verif-row-uniq';
  field.innerHTML = `New Field <button class="wizard-xbtn-uniq" onclick="removeVerif(this)"><i class="fa-solid fa-xmark"></i></button>`;
  wrap.appendChild(field);
}



// ======================
// ⭐ Wizard Navigation Logic
// ======================
let currentStep = 1;

function nextStep(n){
  document.querySelectorAll('.wizard-step-uniq').forEach(s => s.style.display='none');
  let nxt = document.getElementById('step-'+n);
  if(nxt) nxt.style.display = 'block';

  currentStep = n;
  updateBackBtn();
  updateProgressUI();
}

function prevStep(){
  if(currentStep > 1){
    nextStep(currentStep - 1);
    updateProgressUI();
  }
}

function updateBackBtn(){
  document.querySelectorAll('.wizard-back-btn-uniq').forEach(btn => {
    btn.style.display = currentStep <= 1 ? 'none' : 'inline-block';
  });
}



// ======================
// ⭐ New Progress UI Logic
// ======================
function updateProgressUI() {
  const steps = document.querySelectorAll(".wps-step");
  const lines = document.querySelectorAll(".wps-line");

  steps.forEach(step => {
    let stepNum = parseInt(step.getAttribute("data-step"));

    step.classList.remove("active", "completed");

    if(stepNum < currentStep) {
      step.classList.add("completed");
    } 
    else if(stepNum === currentStep) {
      step.classList.add("active");
    }
  });

  lines.forEach((line, index) => {
    if(index < currentStep - 1) {
      line.classList.add("active");
    } else {
      line.classList.remove("active");
    }
  });
}



// ======================
// ⭐ Experience → Next Logic
// ======================
document.addEventListener("DOMContentLoaded", function () {

  const continueBtn = document.getElementById("experiencebutton");

  continueBtn.addEventListener("click", function () {

    document.getElementById('experience').style.display = 'none';

    if(pollType === 'open'){
      document.getElementById('opencampaign').style.display = 'block';
    } else {
      document.getElementById('inviteeonlycampaign').style.display = 'block';
      document.getElementById('inviteeonlycampaignbutton').style.display = 'inline-block';
    }
  });

  setPollType('open');
  updateProgressUI();
});



// ======================
// ⭐ Back Button to Experience
// ======================
document.getElementById("back-to-experience").addEventListener("click", function () {

  document.getElementById('opencampaign').style.display = 'none';
  document.getElementById('inviteeonlycampaign').style.display = 'none';

  setPollType(pollType);

  document.getElementById('experience').style.display = 'block';
  currentStep = 1;
  updateProgressUI();
});



// ======================
// ⭐ Poll Card Selection
// ======================
document.addEventListener("DOMContentLoaded", function(){

  const cards = document.querySelectorAll(".poll-card");

  if(cards.length > 0){
    cards[0].classList.add("selected");
  }

  cards.forEach(card => {
    card.addEventListener("click", () => {
      cards.forEach(c => c.classList.remove("selected"));
      card.classList.add("selected");
    });
  });

});



// ======================
// ⭐ Final Setup
// ======================
document.addEventListener("DOMContentLoaded", function() {
  setPollType('open');
  updateProgressUI();
});
