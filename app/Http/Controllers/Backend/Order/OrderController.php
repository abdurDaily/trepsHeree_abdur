<?php

namespace App\Http\Controllers\Backend\Order;

use App\Models\Order\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{

    public function index(Request $request)
    {
        $status = $request->get('status');

        $orders = Order::when($status !== null && $status !== '', function ($q) use ($status) {
            $q->where('status', $status);
        })->latest()->paginate(20);

        if ($request->ajax()) {
            $table_rows = view('backend.order.index', compact('orders'))->render();
            return response()->json(['table_rows' => $table_rows]);
        }

        return view('backend.order.index', compact('orders'));
    }


    public function show($unique_id)
    {
        $order = Order::where('unique_id', $unique_id)->firstOrFail();
        return view('backend.order.show', compact('order'));
    }

    public function ajaxSearch(Request $request)
    {
        $query = $request->get('query');

        $orders = Order::where('unique_id', 'like', "%{$query}%")
            ->orWhere('phone', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->orWhere('name', 'like', "%{$query}%")
            ->limit(5)
            ->get(['unique_id', 'name', 'phone', 'email']);

        return response()->json($orders);
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'unique_id' => 'required|exists:orders,unique_id',
            'status' => 'required|boolean',
        ]);

        $order = Order::where('unique_id', $request->unique_id)->first();
        $order->status = $request->status;
        $order->save();

        return response()->json(['success' => true]);
    }

    public function updateRemark(Request $request)
    {
        $request->validate([
            'unique_id' => 'required|exists:orders,unique_id',
            'remark' => 'nullable|string',
        ]);

        $order = Order::where('unique_id', $request->unique_id)->first();
        $order->remark = $request->remark;
        $order->save();

        return response()->json(['success' => true]);
    }
}
