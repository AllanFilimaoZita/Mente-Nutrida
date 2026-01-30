// ===========================
// Menu Hamburger
// ===========================

document.addEventListener('DOMContentLoaded', function() {
    // Criar botão hamburger
    const menuToggle = document.createElement('button');
    menuToggle.classList.add('menu-toggle');
    menuToggle.setAttribute('aria-label', 'Toggle menu');
    menuToggle.innerHTML = `
        <span></span>
        <span></span>
        <span></span>
    `;

    // Inserir o botão no container_2, logo após a logo
    const container2 = document.querySelector('header#header .container_2');
    const logo = container2.querySelector('img');
    logo.parentNode.insertBefore(menuToggle, logo.nextSibling);

    // Selecionar o menu de navegação
    const navMenu = container2.querySelector('ul:first-of-type');

    // Toggle do menu
    menuToggle.addEventListener('click', function() {
        this.classList.toggle('active');
        navMenu.classList.toggle('active');
        document.body.classList.toggle('menu-open');
    });

    // Fechar menu ao clicar em um link
    const menuLinks = navMenu.querySelectorAll('a');
    menuLinks.forEach(link => {
        link.addEventListener('click', function() {
            menuToggle.classList.remove('active');
            navMenu.classList.remove('active');
            document.body.classList.remove('menu-open');
        });
    });

    // Fechar menu ao clicar fora (no overlay)
    document.addEventListener('click', function(event) {
        if (document.body.classList.contains('menu-open')) {
            if (!navMenu.contains(event.target) && !menuToggle.contains(event.target)) {
                menuToggle.classList.remove('active');
                navMenu.classList.remove('active');
                document.body.classList.remove('menu-open');
            }
        }
    });

    // Fechar menu ao redimensionar para desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            menuToggle.classList.remove('active');
            navMenu.classList.remove('active');
            document.body.classList.remove('menu-open');
        }
    });
});