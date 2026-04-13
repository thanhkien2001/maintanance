<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Mail\TicketStatusMail;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Gửi thông báo đến người dùng (DB + Mail nếu có email)
     */
    public static function send($userId, $type, $title, $message, $link = null, $ticket = null)
    {
        // 1. Lưu DB
        $notification = Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link
        ]);

        // 2. Broadcast via Sockets
        \App\Events\NotificationSent::dispatch($notification);

        // 2. Gửi Mail nếu là ticket update (tùy chọn)
        if ($ticket && $userId) {
            $user = User::find($userId);
            if ($user && $user->email) {
                Mail::to($user->email)->send(new TicketStatusMail($ticket, $message));
            }
        }
    }

    /**
     * Gửi thông báo cho khách hàng (Mail only vì KH chưa có User login hệ thống này)
     */
    public static function notifyCustomer($ticket, $messageText)
    {
        if ($ticket->customer && $ticket->customer->email) {
            Mail::to($ticket->customer->email)->send(new TicketStatusMail($ticket, $messageText));
        }
    }
}
