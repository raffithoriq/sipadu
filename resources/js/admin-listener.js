window.Echo.channel('admin-channel')
    .listen('Illuminate\\Notifications\\Events\\BroadcastNotificationCreated', (e) => {
        const notifBox = document.getElementById('notif-box');

        if (notifBox) {
            const div = document.createElement('div');
            div.classList.add('alert', 'alert-info', 'mb-2');
            div.innerText = e.notification.message;
            notifBox.prepend(div);
        }

        // Opsional: tampilkan toast / alert
        alert(e.notification.message);
    });
