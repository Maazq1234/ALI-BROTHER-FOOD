<x-app-layout><div class="adm-page" style="max-width:56rem">
<h1 class="adm-title">Menu pricing</h1>
@include('admin.menu._tabs')
<p class="muted">Set the default per-head rate for each menu type separately. No rate is ever filled in for you. A rate is shown on the public menu only when it is set <b>and</b> switched on; otherwise customers see "Price will be provided after admin review." Every booking can still get its own rate in its quotation.</p>
<form method="POST" action="{{ route('admin.menu.pricing.update') }}">@csrf
@foreach($rows as $key => $row)
<div class="adm-card"><h2>{{ $row['label'] }}</h2>
<div class="adm-grid c2">
  <div><label class="f">Per-head rate (PKR)</label><input type="number" step="0.01" min="0" name="{{ $key }}_rate" value="{{ old($key . '_rate', $row['rate']) }}" placeholder="Not set"></div>
  <div><label class="f">Show this rate to customers</label><label class="chk" style="padding:.5rem 0"><input type="checkbox" name="{{ $key }}_active" value="1" @checked(old($key . '_active', $row['active']))> Active (visible on the public menu)</label></div>
</div>
<p class="muted" style="margin:.4rem 0 0">Currently: {{ $row['rate'] ? 'Rs. ' . number_format((float) $row['rate'], 2) . ($row['active'] ? ' (shown to customers)' : ' (not shown to customers)') : 'no rate set' }}</p>
</div>
@endforeach
<button class="btn">Save rates</button>
</form></div></x-app-layout>
