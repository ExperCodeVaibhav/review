document.addEventListener("DOMContentLoaded", () => {
    const menus = {
        1: document.getElementById("sidemenu1"),
        2: document.getElementById("sidemenu2"),
        3: document.getElementById("sidemenu3"),
        4: document.getElementById("sidemenu4"),
        5: document.getElementById("sidemenu5"),
        6: document.getElementById("sidemenu6"),
        7: document.getElementById("sidemenu7"),
    };

    const buttons = document.querySelectorAll(".kt-btn1");

    // By default, show the first div and hide others
    Object.keys(menus).forEach((key, index) => {
        if (index === 0) {
            menus[key].classList.add("active"); // first div visible
        } else {
            menus[key].classList.remove("active"); // hide others
        }
    });

    buttons.forEach((btn, index) => {
        btn.addEventListener("click", () => {
            const selected = index + 1;

            Object.keys(menus).forEach(key => {
                if (parseInt(key) === selected) {
                    menus[key].classList.add("active"); // show selected
                } else {
                    menus[key].classList.remove("active"); // hide others
                }
            });
        });
    });
});
