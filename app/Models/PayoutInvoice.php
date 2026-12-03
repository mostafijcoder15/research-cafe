<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayoutInvoice extends Model
{
    protected $table = 'payout_invoices';

    /** Prefix used while auto generating invoice numbers (INV-2026-0001) */
    const INVOICE_NO_PREFIX = 'INV';

    const APPROVAL_PENDING  = 'pending';
    const APPROVAL_PAID = 'paid';
    const APPROVAL_HOLD     = 'hold';
    const APPROVAL_APPROVED = 'approved';

    public static function approvalStatuses(): array
    {
        return [self::APPROVAL_PENDING, self::APPROVAL_PAID];
    }

    protected $fillable = [
        'event_id',
        'host_id',
        'approval_status',
        'invoice_no',
        'invoice_date',
        'payment_date',
        'amount',
        'currency',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'payment_date' => 'date',
        'amount' => 'float',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function host()
    {
        return $this->belongsTo(ResearchCafe::class, 'host_id');
    }

    /**
     * Auto generate the next invoice number, e.g. INV-2026-0001.
     * Sequence restarts every year and always skips numbers already taken.
     */
    public static function generateInvoiceNo(): string
    {
        $prefix = self::INVOICE_NO_PREFIX.'-'.now()->year.'-';

        $lastSequence = self::where('invoice_no', 'like', $prefix.'%')
            ->pluck('invoice_no')
            ->map(function ($invoiceNo) use ($prefix) {
                return (int) substr((string) $invoiceNo, strlen($prefix));
            })
            ->filter(function ($number) {
                return $number > 0;
            })
            ->max();

        $sequence = ((int) $lastSequence) + 1;

        do {
            $candidate = $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            $sequence++;
        } while (self::where('invoice_no', $candidate)->exists());

        return $candidate;
    }
}
