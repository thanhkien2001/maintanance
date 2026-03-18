<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RepairTicket;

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
            ->with(['customer', 'device', 'details.part', 'images'])
            ->first();

        if (!$ticket) {
            return redirect()->route('track')->with('error', 'Không tìm thấy mã phiếu này!');
        }

        // Lấy lịch sử sửa chữa của thiết bị này
        $history = RepairTicket::where('device_id', $ticket->device_id)
            ->where('id', '!=', $ticket->id)
            ->orderBy('received_date', 'desc')
            ->get();

        return view('tracking.result', compact('ticket', 'history'));
    }
}
