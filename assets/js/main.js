// JS principal del tema CGRYA
document.addEventListener('DOMContentLoaded', function () {


    const header = document.getElementById('siteHeader');
    if (!header) return;

    let threshold = header.offsetHeight;

    function toggleHeaderClass() {
        if (window.scrollY > threshold) {
            console.log('hel');

            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    }

    window.addEventListener('scroll', toggleHeaderClass, { passive: true });

    const burger = document.querySelector(".burger");
    const nav = document.querySelector(".main-navigation");
            console.log(burger);
            console.log(nav);


    if (burger && nav) {
        burger.addEventListener("click", function () {
            console.log('jj');

            nav.classList.toggle("active");
            burger.classList.toggle("active"); // opcional, por si quieres animar el ícono
        });
    }
});
