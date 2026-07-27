document.addEventListener('DOMContentLoaded', () => {

    const sidebar = document.getElementById('sidebar');
    const menuButton = document.querySelector('header button');

    if (sidebar && menuButton) {
        menuButton.addEventListener('click', () => {
            sidebar.classList.toggle('-ml-72');
        });
    }

    const userButton = document.getElementById('userButton');
    const userMenu = document.getElementById('userMenu');

    if (userButton && userMenu) {
        userButton.addEventListener('click', () => {
            userMenu.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!userButton.contains(e.target) && !userMenu.contains(e.target)) {
                userMenu.classList.add('hidden');
            }
        });
    }

    document.querySelectorAll('.notification').forEach((notification) => {

        setTimeout(() => {

            notification.style.transition = 'all .5s';
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(40px)';

            setTimeout(() => {
                notification.remove();
            }, 500);

        }, 3000);

    });

});