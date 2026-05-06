<?php
declare(strict_types=1);
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PointsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private readonly PointsService $points) {}

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'string'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
            'declined_reason' => ['required_if:status,declined', 'nullable', 'string', 'max:1000'],
        ]);

        $newStatus = $request->input('status');

        if (! $order->canTransitionTo($newStatus)) {
            return back()->withErrors(['status' => __('admin.orders.invalid_transition')]);
        }

        $updates = ['status' => $newStatus];
        if ($request->filled('admin_note')) $updates['admin_note'] = $request->input('admin_note');
        if ($newStatus === 'declined') {
            $updates['declined_reason'] = $request->input('declined_reason');
            $updates['declined_at'] = now();
            $this->points->refund($order);
        }
        if ($newStatus === 'accepted') $updates['accepted_at'] = now();
        if ($newStatus === 'delivered') $updates['delivered_at'] = now();

        $order->update($updates);

        activity()->causedBy(auth()->user())->performedOn($order)
            ->withProperties(['old_status' => $order->getOriginal('status'), 'new_status' => $newStatus])
            ->log('order_status_changed');

        return back()->with('success', __('admin.orders.status_changed'));
    }
}
