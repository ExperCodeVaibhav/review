 // Animation On Load
         window.onload = () => {
         document.querySelectorAll('.fade-in').forEach((el, i) => {
         setTimeout(() => {
         el.classList.add('show');
         }, i * 200);
         });
         };
         
         document.addEventListener("DOMContentLoaded", function () {
         
         const ctx = document.getElementById("ovwChart");
         
         if (!ctx) {
         console.error("Canvas not found!");
         return;
         }
         
         new Chart(ctx, {
         type: "line",
         data: {
            labels: ["Mon", "Wed", "Fri", "Sun"],
            datasets: [{
                label: "PSI",
                data: [6.5, 7.8, 7.2, 8.7],
                borderWidth: 3,
                borderColor: "#0085ff",
                tension: 0.4,
                fill: false,
                pointRadius: 0,
            }]
         },
         options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false }},
            scales: {
                y: { display: false },
                x: {
                    ticks: { font: { size: 12 }},
                    grid: { display: false }
                }
            }
         }
         });
         
         });
         
         
         
         
         
         
         
         
         const ctx = document.getElementById("cryptoChart");
         
         let chart = new Chart(ctx, {
         type: "line",
         data: {
         labels: ["1", "2", "3", "4", "5", "6"],
         datasets: [
         {
         data: [10, 14, 12, 18, 15, 20],
         borderWidth: 2,
         tension: 0.4,
         fill: true,
         },
         ],
         },
         options: {
         responsive: true,
         plugins: { legend: { display: false } },
         scales: { x: { display: false }, y: { display: false } },
         },
         });
         
         // Data sets for each coin
         const coinData = {
         bitcoin: [10, 14, 12, 18, 15, 20],
         ethereum: [5, 8, 6, 10, 9, 14],
         solana: [3, 4, 3, 5, 6, 8],
         tether: [1, 1, 1, 1, 1, 1],
         };
         
         // Change Coin on Radio Select
         document.querySelectorAll("input[name='crypto']").forEach((radio) => {
         radio.addEventListener("change", () => {
         let selected = radio.id;
         
         chart.data.datasets[0].data = coinData[selected];
         chart.update();
         
         // Move slider
         const slider = document.querySelector(".slider");
         const index = Array.from(document.querySelectorAll("input[name='crypto']")).indexOf(radio);
         slider.style.transform = `translateX(${index * 105}%)`;
         });
         });

      