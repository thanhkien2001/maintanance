<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function getUnread()
    {
        $unreadCount = Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->count();

        $recentNotifications = Notification::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($n) {
                return [
                    'id' => $n->id,
                    'title' => $n->title,
                    'message' => $n->message,
                    'link' => $n->link,
                    'is_read' => $n->is_read,
                    'time_human' => $n->created_at->diffForHumans()
                ];
            });

        return response()->json([
            'count' => $unreadCount,
            'notifications' => $recentNotifications
        ]);
    }

    public function streamNotifications()
    {
        return response()->stream(function () {
            while (true) {
                if (connection_aborted()) break;

                $unreadCount = Notification::where('user_id', Auth::id())
                    ->where('is_read', false)
                    ->count();

                $recentNotifications = Notification::where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get()
                    ->map(function($n) {
                        return [
                            'id' => $n->id,
                            'title' => $n->title,
                            'message' => $n->message,
                            'link' => $n->link,
                            'is_read' => $n->is_read,
                            'time_human' => $n->created_at->diffForHumans()
                        ];
                    });

                echo "data: " . json_encode([
                    'count' => $unreadCount,
                    'notifications' => $recentNotifications
                ]) . "\n\n";

                ob_flush();
                flush();
                sleep(5); // Kiểm tra mỗi 5s qua kết nối liên tục
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no' // Cần thiết cho Nginx/FastCGI
        ]);
    }

    public function markAsRead($id)
    {
        $notif = Notification::where('user_id', Auth::id())->findOrFail($id);
        $notif->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }
}
