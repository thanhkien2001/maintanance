<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RepairTicket;
use App\Services\NotificationService;

class TrackingController extends Controller
{
    public function index(Request $request)
    {
        if ($request->filled('ticket_code')) {
            return $this->search($request);
        }
        return view('tracking.index');
    }

    public function search(Request $request)
    {
        $code = $request->ticket_code ?? $request->query('ticket_code');
        
        if (!$code) {
            return redirect()->route('track')->with('error', 'Vui lòng nhập mã phiếu!');
        }

        $ticket = RepairTicket::where('ticket_code', $code)
            ->with(['customer', 'device.category', 'details.part', 'images', 'technician'])
            ->first();

        if (!$ticket) {
            return redirect()->route('track')->with('error', 'Không tìm thấy mã phiếu này!');
        }

        // Normalize phone numbers for comparison (Strip everything except digits and remove leading 0)
        $normalize = fn($p) => ltrim(preg_replace('/[^0-9]/', '', $p), '0');
        
        if ($request->filled('phone')) {
            if ($normalize($ticket->customer->phone) !== $normalize($request->phone)) {
                return redirect()->route('track')->with('error', 'Số điện thoại không khớp với thông tin trên hệ thống!');
            }
            // Lưu vào session để không bắt nhập lại
            session(['last_tracked_ticket' => $ticket->ticket_code]);
        } elseif (session('last_tracked_ticket') != $ticket->ticket_code) {
             return redirect()->route('track')->with('error', 'Vui lòng xác minh thông tin để xem kết quả!');
        }

        // Lấy lịch sử sửa chữa của thiết bị này
        $history = RepairTicket::where('device_id', $ticket->device_id)
            ->where('id', '!=', $ticket->id)
            ->orderBy('received_date', 'desc')
            ->get();

        return view('tracking.result', compact('ticket', 'history'));
    }

    public function confirmQuote(Request $request, $id)
    {
        $ticket = RepairTicket::findOrFail($id);
        
        $managers = \App\Models\User::whereHas('role', fn($q) => $q->where('role_name', 'Quản lý'))->get();

        if ($request->action == 'confirm') {
            $ticket->update([
                'is_confirmed' => true,
                'status' => 'Đang sửa',
                'confirmation_note' => 'Khách hàng đã duyệt báo giá online.'
            ]);

            foreach ($managers as $manager) {
                NotificationService::send($manager->id, 'success', 'Khách đã duyệt báo giá', "Phiếu {$ticket->ticket_code} đã được khách hàng duyệt báo giá trực tuyến.", route('tech.tickets.show', $ticket->id));
            }

            return redirect()->back()->with('success', 'Bạn đã duyệt báo giá. Chúng tôi sẽ tiến hành sửa chữa ngay!');
        } else {
            $ticket->update([
                'is_confirmed' => false,
                'status' => 'Đã hủy',
                'confirmation_note' => 'Khách hàng từ chối báo giá: ' . $request->reason
            ]);

            foreach ($managers as $manager) {
                NotificationService::send($manager->id, 'error', 'Khách từ chối báo giá', "Phiếu {$ticket->ticket_code} bị khách hàng từ chối báo giá: {$request->reason}", route('tech.tickets.show', $ticket->id));
            }

            return redirect()->back()->with('info', 'Bạn đã từ chối báo giá. Chúng tôi sẽ liên hệ lại sớm nhất.');
        }
    }

    public function rateTicket(Request $request, $id)
    {
        $ticket = RepairTicket::findOrFail($id);
        $ticket->update([
            'rating' => (int)$request->rating,
            'feedback_note' => $request->feedback
        ]);

        $managers = \App\Models\User::whereHas('role', fn($q) => $q->where('role_name', 'Quản lý'))->get();
        foreach ($managers as $manager) {
            NotificationService::send($manager->id, 'info', 'Đánh giá mới từ khách', "Khách hàng vừa đánh giá {$request->rating} sao cho phiếu {$ticket->ticket_code}", route('tech.tickets.show', $ticket->id));
        }

        return redirect()->back()->with('success', 'Cảm ơn bạn đã đánh giá dịch vụ!');
    }

    public function addNote(Request $request, $id)
    {
        $ticket = RepairTicket::findOrFail($id);
        $ticket->customer_note = $request->note;
        $ticket->save();

        if ($ticket->technician_id) {
            NotificationService::send($ticket->technician_id, 'info', 'Lời nhắn mới từ khách', "Khách hàng vừa gửi ghi chú mới cho phiếu {$ticket->ticket_code}", route('tech.tickets.show', $ticket->id));
        }
        
        $managers = \App\Models\User::whereHas('role', fn($q) => $q->where('role_name', 'Quản lý'))->get();
        foreach ($managers as $manager) {
            NotificationService::send($manager->id, 'info', 'Lời nhắn mới từ khách', "Khách hàng vừa gửi lời nhắn mới cho phiếu {$ticket->ticket_code}", route('tech.tickets.show', $ticket->id));
        }

        return redirect()->back()->with('success', 'Ghi chú của bạn đã được gửi đến kỹ thuật viên!');
    }
}
