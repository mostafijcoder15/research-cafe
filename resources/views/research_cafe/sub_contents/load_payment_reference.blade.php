@if($remaining_hours > 0)
    <div class="col-md-12 mt-3">
        <p>Please use the below payment reference while you transfer the payment</p>
        <p class="mt-2">Payment Reference</p>
        <p><strong>{{ $payment_reference }}</strong></p>
        <p>Expiry: Countdown: {{ $remaining_hours }} hours</p>
    </div>
@endif

