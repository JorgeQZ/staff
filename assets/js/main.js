// JS principal del tema CGRYA
document.addEventListener('DOMContentLoaded', function () {
    // Código JS aquí7
console.log('something');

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

});
