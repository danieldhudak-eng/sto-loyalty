<?php

declare(strict_types=1);

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderDownloadController extends Controller
{
    public function download(Order $order): StreamedResponse
    {
        $customer = auth()->user()->customer;

        abort_if($order->customer_id !== $customer?->id, 403);
        abort_if(! in_array($order->status, ['accepted', 'downloaded']), 403);
        abort_if(! $order->bonus?->isDigital(), 403);

        $path = $order->bonus->digital_asset_path;

        abort_if(! $path || ! Storage::exists($path), 404);

        $order->increment('download_count');
        $order->update([
            'last_downloaded_at' => now(),
            'status'             => 'downloaded',
        ]);

        return Storage::download($path, basename($path));
    }

    public function stream(Order $order): Response
    {
        $customer = auth()->user()->customer;

        abort_if($order->customer_id !== $customer?->id, 403);
        abort_if(! in_array($order->status, ['accepted', 'downloaded']), 403);
        abort_if(! $order->bonus?->isDigital(), 403);

        $path = $order->bonus->digital_asset_path;

        abort_if(! $path || ! Storage::exists($path), 404);

        $content  = Storage::get($path);
        $mime     = Storage::mimeType($path) ?: 'application/octet-stream';
        $filename = basename($path);

        return response($content, 200, [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
            'Content-Length'      => strlen($content),
        ]);
    }
}
