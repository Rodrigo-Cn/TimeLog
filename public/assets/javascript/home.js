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

    activeClock();
});

function addsOneSecond(hour, minute, second)
{
    const date = new Date();
    date.setHours(parseInt(hour));
    date.setMinutes(parseInt(minute));
    date.setSeconds(parseInt(second) + 1);

    hour = `${date.getHours()}`.padStart(2,0);
    minute = `${date.getMinutes()}`.padStart(2,0);
    second = `${date.getSeconds()}`.padStart(2,0);

    return `${hour}:${minute}:${second}`;
}

function activeClock()
{
    const clock = document.querySelector('.active-clock');
    if(!clock) return;

    setInterval(function() {
        parts = clock.innerHTML.trim().split(':');;
        clock.innerHTML = addsOneSecond(...parts); 
    }, 1000)
}