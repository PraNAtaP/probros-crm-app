<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SalesOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'invoice_number' => $this->invoice_number,
            'invoice_printed' => (bool) $this->invoice_printed,
            'status' => $this->status,
            'status_color' => \App\Models\SalesOrder::STATUS_COLORS[$this->status] ?? '#64748b',
            'confirmed_status' => $this->confirmed_status,
            'packing_status' => $this->packing_status,
            'total_amount' => (float) $this->total_amount,
            'is_favorite' => (bool) $this->is_favorite,
            'is_vip' => (bool) $this->is_vip,
            'assigned_to' => $this->assigned_to,
            'is_second_run' => (bool) $this->is_second_run,
            'needs_price_sync' => (bool) $this->needs_price_sync,
            'additional_notes' => $this->additional_notes,
            'order_notes' => $this->order_notes,
            'item_comments' => $this->item_comments,
            'admin_comments' => $this->admin_comments,
            'delivery_route' => $this->delivery_route,
            'source_channel' => $this->source_channel,
            'delivery_date' => $this->delivery_date?->toDateString(),
            'delivered_at' => $this->delivered_at?->toIso8601String(),
            'cancelled_at' => $this->cancelled_at?->toIso8601String(),
            'company' => $this->whenLoaded('company', fn() => [
                'id' => $this->company?->id,
                'name' => $this->company?->name,
                'trading_name' => $this->company?->trading_name,
                'display_name' => $this->company?->display_name,
            ]),
            'contact' => $this->whenLoaded('contact', fn() => [
                'id' => $this->contact?->id,
                'name' => $this->contact?->name,
                'email' => $this->contact?->email,
            ]),
            'user' => $this->whenLoaded('user', fn() => [
                'id' => $this->user?->id,
                'name' => $this->user?->name,
            ]),
            'user_id' => $this->user_id,
            'company_id' => $this->company_id,
            'contact_id' => $this->contact_id,
            'items' => $this->whenLoaded('items', fn() =>
                $this->items->map(fn($item) => [
                    'id' => $item->id,
                    'product_name' => $item->product_name,
                    'sku' => $item->sku,
                    'unit_price' => (float) $item->unit_price,
                    'quantity' => (float) $item->quantity,
                    'unit' => $item->unit,
                    'total_price' => (float) $item->total_price,
                    'notes' => $item->notes,
                ])
            ),
            'items_count' => $this->whenCounted('items'),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
