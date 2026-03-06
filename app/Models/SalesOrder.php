<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesOrder extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_DELIVERED = 'delivered';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_PROCESSING,
        self::STATUS_DELIVERED,
        self::STATUS_CANCELLED,
    ];

    public const STATUS_COLORS = [
        self::STATUS_PENDING => '#f59e0b',
        self::STATUS_PROCESSING => '#3b82f6',
        self::STATUS_DELIVERED => '#10b981',
        self::STATUS_CANCELLED => '#ef4444',
    ];

    public const CONFIRMED_STATUS_CONFIRMED = 'confirmed';
    public const CONFIRMED_STATUS_UNCONFIRMED = 'unconfirmed';

    public const CONFIRMED_STATUSES = [
        self::CONFIRMED_STATUS_CONFIRMED,
        self::CONFIRMED_STATUS_UNCONFIRMED,
    ];

    public const PACKING_STATUS_PACKED = 'packed';
    public const PACKING_STATUS_PARTIALLY_PACKED = 'partially_packed';
    public const PACKING_STATUS_UNPACKED = 'unpacked';

    public const PACKING_STATUSES = [
        self::PACKING_STATUS_PACKED,
        self::PACKING_STATUS_PARTIALLY_PACKED,
        self::PACKING_STATUS_UNPACKED,
    ];

    protected $fillable = [
        'company_id',
        'contact_id',
        'user_id',
        'order_number',
        'invoice_number',
        'invoice_printed',
        'status',
        'confirmed_status',
        'packing_status',
        'total_amount',
        'is_favorite',
        'is_vip',
        'assigned_to',
        'is_second_run',
        'needs_price_sync',
        'additional_notes',
        'order_notes',
        'item_comments',
        'admin_comments',
        'delivery_route',
        'source_channel',
        'delivery_date',
        'delivered_at',
        'cancelled_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'is_favorite' => 'boolean',
        'is_vip' => 'boolean',
        'is_second_run' => 'boolean',
        'needs_price_sync' => 'boolean',
        'invoice_printed' => 'boolean',
        'delivery_date' => 'date',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SalesOrderItem::class);
    }

    /**
     * Generate next order number: SO-747181
     */
    public static function generateOrderNumber(): string
    {
        $lastOrder = static::withTrashed()
            ->where('order_number', 'like', 'SO-%')
            ->orderBy('order_number', 'desc')
            ->first();

        if ($lastOrder) {
            $lastNum = (int) str_replace('SO-', '', $lastOrder->order_number);
            $nextNum = $lastNum + 1;
        } else {
            $nextNum = 747100;
        }

        return sprintf('SO-%d', $nextNum);
    }

    /**
     * Generate next invoice number: INV1046600+
     */
    public static function generateInvoiceNumber(): string
    {
        $lastOrder = static::withTrashed()
            ->whereNotNull('invoice_number')
            ->orderBy('invoice_number', 'desc')
            ->first();

        if ($lastOrder) {
            $lastNum = (int) str_replace('INV', '', $lastOrder->invoice_number);
            $nextNum = $lastNum + 1;
        } else {
            $nextNum = 1046600;
        }

        return sprintf('INV%d', $nextNum);
    }
}
