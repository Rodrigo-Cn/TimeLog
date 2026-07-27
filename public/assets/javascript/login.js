function togglePassword() {

    const input = document.getElementById("password");

    input.type = input.type === "password"
        ? "text"
        : "password";
}

document.addEventListener('DOMContentLoaded', () => {

    const notifications = document.querySelectorAll('.notification');

    notifications.forEach((notification) => {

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