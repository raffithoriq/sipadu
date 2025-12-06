<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Broadcasting\Channel;
use App\Models\Order;

class PermintaanBaruNotification extends Notification
{
    use Queueable;

    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => 'Permintaan baru dari ' . $this->order->user->name,
            'order_id' => $this->order->id,
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'message' => 'Permintaan baru dari ' . $this->order->user->name,
            'order_id' => $this->order->id,
        ]);
    }

    public function broadcastOn()
    {
        // broadcast ke channel 'admin-channel'
        return new Channel('admin-channel');
    }
}
