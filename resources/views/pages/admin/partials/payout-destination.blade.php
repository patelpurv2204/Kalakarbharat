{{-- Full payout destination for the platform team: every field unmasked. --}}
@if(empty($fields))
    <span class="pay-to-empty">{{ $empty ?? 'No payout details saved' }}</span>
@else
    <dl class="pay-to">
        @foreach($fields as $label => $value)
            <div class="pay-to-row">
                <dt>{{ $label }}</dt>
                <dd>{{ $value }}</dd>
            </div>
        @endforeach
        @if(filled($kycStatus ?? null))
            <div class="pay-to-row">
                <dt>KYC</dt>
                <dd>{{ $kycStatus }}</dd>
            </div>
        @endif
    </dl>
@endif
