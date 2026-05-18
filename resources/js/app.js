import './bootstrap';

// Section height
document.addEventListener("DOMContentLoaded", () => {
    const body = document.querySelector("body");
    const header = document.querySelector("header");
    const dashboardSection = document.querySelector(".dashboard-section");


    let headerHeight = header.offsetHeight;
    body.style.paddingTop = `${headerHeight}px`;
    dashboardSection.style.height = `calc(100vh - ${headerHeight}px)`;
});


// Open add image form

document.addEventListener("DOMContentLoaded", () => {
    let form_wrapper = document.querySelector(".hidden-file-input-wrapper");
    let open_btn = document.querySelector(".show-form")


    if (!form_wrapper || !open_btn) {
        return;
    }

    let validator = true

    open_btn.addEventListener("click", (e) => {
        e.preventDefault();

        if (validator == true) {

            form_wrapper.style.height = "123px";
            validator = false
            console.log(validator)
            open_btn.innerText = "Zatvori"
        } else {
            form_wrapper.style.height = "0px";
            validator = true
            console.log(validator)
            open_btn.innerText = "Dodaj sliku"
        }
    })
})