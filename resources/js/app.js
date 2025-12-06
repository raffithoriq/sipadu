require('./bootstrap');
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
import './admin-listener';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: window.PUSHER_APP_KEY,
    cluster: window.PUSHER_APP_CLUSTER,
    forceTLS: true
});

Echo.channel('barang-channel')
    .listen('BarangDiambil', (e) => {
        console.log('Barang diambil:', e);
        
        // Notifikasi menggunakan toastr
        toastr.success(`Barang ${e.product.name} diambil sejumlah ${e.quantity}`);
    });
