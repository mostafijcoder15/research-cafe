<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CafeWallet;
use App\Models\CafeWalletTransaction;
use App\Models\ResearchCafe;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Mail;
use App\Services\CafeWalletService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class CafeWalletController extends Controller
{
    public function __construct(private CafeWalletService $wallets)
    {
        $this->middleware('admin.auth');
    }

    public function show(int $memberId)
    {
        $wallet = CafeWallet::with(['transactions' => function ($query) {
            $query->latest()->limit(100);
        }])->where('member_id', $memberId)->first();

        if (!$wallet) {
            return response()->json(['msg' => 'Wallet not found.'], 404);
        }

        $totals = $wallet->transactions()->where('status', 'completed')->selectRaw(
            "COALESCE(SUM(CASE WHEN type IN ('activation_credit', 'credit') THEN amount ELSE 0 END), 0) as total_credited,
             COALESCE(SUM(CASE WHEN type IN ('debit', 'hold_capture') THEN amount ELSE 0 END), 0) as total_spent,
             COALESCE(SUM(CASE WHEN type = 'refund' THEN amount ELSE 0 END), 0) as total_refunded,
             COUNT(*) as transaction_count,
             COALESCE(SUM(CASE WHEN type IN ('activation_credit', 'credit') THEN 1 ELSE 0 END), 0) as credit_count,
             COALESCE(SUM(CASE WHEN type = 'debit' THEN 1 ELSE 0 END), 0) as debit_count,
             COALESCE(SUM(CASE WHEN type = 'refund' THEN 1 ELSE 0 END), 0) as refund_count,
             COALESCE(SUM(CASE WHEN type IN ('hold', 'hold_release', 'hold_capture') THEN 1 ELSE 0 END), 0) as hold_count"
        )->first();

        return response()->json([
            'wallet' => $wallet,
            'transactions' => $wallet->transactions,
            'summary' => [
                'total_credited' => number_format((float) $totals->total_credited, 2, '.', ''),
                'total_spent' => number_format((float) $totals->total_spent, 2, '.', ''),
                'total_refunded' => number_format((float) $totals->total_refunded, 2, '.', ''),
                'transaction_count' => (int) $totals->transaction_count,
                'credit_count' => (int) $totals->credit_count,
                'debit_count' => (int) $totals->debit_count,
                'refund_count' => (int) $totals->refund_count,
                'hold_count' => (int) $totals->hold_count,
            ],
        ]);
    }

    public function activate(Request $request, int $memberId)
    {
        $data = $request->validate([
            'opening_credit' => ['nullable', 'numeric', 'min:0', 'regex:/^\d{1,12}(?:\.\d{1,2})?$/'],
            'opening_credit_reason' => ['nullable', 'string', 'max:255'],
            'opening_credit_note' => ['nullable', 'string', 'max:5000'],
            'low_balance_threshold' => ['nullable', 'numeric', 'min:0', 'regex:/^\d{1,12}(?:\.\d{1,2})?$/'],
            'transaction_limit' => ['nullable', 'numeric', 'min:0.01', 'regex:/^\d{1,12}(?:\.\d{1,2})?$/'],
            'allow_card_topups' => ['sometimes', 'boolean'],
            'email_on_activation' => ['sometimes', 'boolean'],
        ]);

        try {
            $wallet = $this->wallets->activate(
                ResearchCafe::findOrFail($memberId),
                (int) $request->user('admin')->id,
                $data
            );
        } catch (Throwable $exception) {
            return $this->errorResponse($exception);
        }

        // "Email member on activation" was checked -> send the activation email.
        if ($wallet->email_on_activation && $wallet->member && $wallet->member->email) {
            $member = $wallet->member;
            $from = 'notification@researchadmission.com';
            $openingCredit = (float) $wallet->balance;

            $mailData = [
                'first_name' => $member->first_name ?: 'Member',
                'starting_balance' => '£' . number_format($openingCredit, 2),
                'starting_balance_amount' => $openingCredit,
                'activated_date' => optional($wallet->activated_at)->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A'),
                'opening_credit' => '£' . number_format($openingCredit, 2),
                'opening_credit_amount' => $openingCredit,
                'credit_reason' => $openingCredit > 0
                    ? ($data['opening_credit_reason'] ?? 'Welcome credit')
                    : 'No opening credit',
                'support_email' => 'notification@researchadmission.com',
                'year' => date('Y'),
                'wallet_url' => 'https://researchadmission.com/cafe/my-wallet',
            ];

            try {
                Mail::send('email.cafe_wallet_member_activation_email', $mailData, function ($message) use ($member, $from) {
                    $message->from($from)
                        ->to($member->email, trim($member->first_name . ' ' . $member->last_name))
                        ->subject('Wallet activated · Ready to use');
                });
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return response()->json(['msg' => 'Café Wallet activated.', 'wallet' => $wallet], 201);
    }

    public function credit(Request $request, int $walletId)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'regex:/^\d{1,12}(?:\.\d{1,2})?$/'],
            'description' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:5000'],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
            'source_type' => ['nullable', 'string', 'max:50'],
            'source_id' => ['nullable', 'integer', 'min:1'],
            'external_reference' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $transaction = $this->wallets->credit($walletId, $data['amount'], $data['description'], (int) $request->user('admin')->id, $data);
        } catch (Throwable $exception) {
            return $this->errorResponse($exception);
        }

        return response()->json(['msg' => 'Wallet credited.', 'transaction' => $transaction, 'wallet' => $transaction->wallet()->first()]);
    }

    public function debit(Request $request, int $walletId)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'regex:/^\d{1,12}(?:\.\d{1,2})?$/'],
            'description' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:5000'],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
            'source_type' => ['nullable', 'string', 'max:50'],
            'source_id' => ['nullable', 'integer', 'min:1'],
            'external_reference' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $transaction = $this->wallets->debit($walletId, $data['amount'], $data['description'], (int) $request->user('admin')->id, $data);
        } catch (Throwable $exception) {
            return $this->errorResponse($exception);
        }

        return response()->json(['msg' => 'Wallet debited.', 'transaction' => $transaction, 'wallet' => $transaction->wallet()->first()]);
    }

    public function refund(Request $request, int $walletId)
    {
        $data = $request->validate([
            'debit_transaction_id' => ['required', 'integer', 'min:1'],
            'amount' => ['required', 'numeric', 'gt:0', 'regex:/^\d{1,12}(?:\.\d{1,2})?$/'],
            'description' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:5000'],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $transaction = $this->wallets->refund($walletId, (int) $data['debit_transaction_id'], $data['amount'], $data['description'], (int) $request->user('admin')->id, $data);
        } catch (Throwable $exception) {
            return $this->errorResponse($exception);
        }

        return response()->json(['msg' => 'Wallet refund completed.', 'transaction' => $transaction, 'wallet' => $transaction->wallet()->first()]);
    }

    public function hold(Request $request, int $walletId)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'regex:/^\d{1,12}(?:\.\d{1,2})?$/'],
            'description' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:5000'],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
            'source_type' => ['nullable', 'string', 'max:50'],
            'source_id' => ['nullable', 'integer', 'min:1'],
        ]);

        try {
            $transaction = $this->wallets->placeHold($walletId, $data['amount'], $data['description'], (int) $request->user('admin')->id, $data);
        } catch (Throwable $exception) {
            return $this->errorResponse($exception);
        }

        return response()->json(['msg' => 'Wallet funds placed on hold.', 'transaction' => $transaction, 'wallet' => $transaction->wallet()->first()]);
    }

    public function settleHold(Request $request, int $walletId, int $holdId)
    {
        $data = $request->validate([
            'action' => ['required', 'in:release,capture'],
            'description' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:5000'],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $adminId = (int) $request->user('admin')->id;
            $transaction = $data['action'] === 'release'
                ? $this->wallets->releaseHold($walletId, $holdId, $data['description'], $adminId, $data)
                : $this->wallets->captureHold($walletId, $holdId, $data['description'], $adminId, $data);
        } catch (Throwable $exception) {
            return $this->errorResponse($exception);
        }

        return response()->json(['msg' => 'Wallet hold settled.', 'transaction' => $transaction, 'wallet' => $transaction->wallet()->first()]);
    }

    public function status(Request $request, int $walletId)
    {
        $data = $request->validate([
            'status' => ['required', 'in:active,on_hold,frozen,closed'],
            'reason' => ['nullable', 'string', 'max:5000'],
        ]);

        try {
            $wallet = $this->wallets->changeStatus($walletId, $data['status'], (int) $request->user('admin')->id, $data['reason'] ?? null);
        } catch (Throwable $exception) {
            return $this->errorResponse($exception);
        }

        return response()->json(['msg' => 'Wallet status updated.', 'wallet' => $wallet]);
    }

    public function settings(Request $request, int $walletId)
    {
        $data = $request->validate([
            'low_balance_threshold' => ['sometimes', 'nullable', 'numeric', 'min:0', 'regex:/^\d{1,12}(?:\.\d{1,2})?$/'],
            'transaction_limit' => ['sometimes', 'nullable', 'numeric', 'min:0.01', 'regex:/^\d{1,12}(?:\.\d{1,2})?$/'],
            'allow_card_topups' => ['sometimes', 'boolean'],
            'email_on_activation' => ['sometimes', 'boolean'],
        ]);

        try {
            $wallet = $this->wallets->updateSettings($walletId, $data, (int) $request->user('admin')->id);
        } catch (Throwable $exception) {
            return $this->errorResponse($exception);
        }

        return response()->json(['msg' => 'Wallet settings updated.', 'wallet' => $wallet]);
    }

    private function errorResponse(Throwable $exception)
    {
        if ($exception instanceof ValidationException) {
            throw $exception;
        }
        if ($exception instanceof ModelNotFoundException) {
            return response()->json(['msg' => 'Wallet or member not found.'], 404);
        }
        if ($exception instanceof InvalidArgumentException || $exception instanceof RuntimeException) {
            return response()->json(['msg' => $exception->getMessage()], 422);
        }

        report($exception);
        return response()->json(['msg' => 'Wallet request could not be completed.'], 500);
    }
}
