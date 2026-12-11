@php
  $role = auth()->user()->role ?? 'customer';
  $staff = in_array($role, ['admin', 'menu_manager', 'booking_manager', 'content_manager'], true);
  $can = fn (string ...$r) => $role === 'admin' || in_array($role, $r, true);
  $svg = fn (string $p) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
  $ic = [
    'home' => '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/>',
    'list' => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
    'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    'users' => '<path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M21 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
    'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
    'cal' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
    'dish' => '<path d="M3 11h18a9 9 0 0 1-18 0Z"/><path d="M12 4v3M8 21h8"/>',
    'tag' => '<path d="M20 12 12 20a2 2 0 0 1-2.8 0L3 13.8V4h9.8L20 11.2a1 1 0 0 1 0 .8Z"/><circle cx="8" cy="8" r="1.2"/>',
    'rupee' => '<path d="M6 4h12M6 9h12M6 4c6 0 6 9 0 9h-.5L15 20"/>',
    'gift' => '<rect x="3" y="8" width="18" height="4"/><path d="M12 8v13M5 12v9h14v-9M7.5 8a2.5 2.5 0 1 1 0-5C11 3 12 8 12 8s1-5 4.5-5a2.5 2.5 0 1 1 0 5"/>',
    'brief' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 13h18"/>',
    'cart' => '<circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M2 3h3l2.7 12.4a1 1 0 0 0 1 .8h8.8a1 1 0 0 0 1-.8L20 8H6"/>',
    'image' => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="1.6"/><path d="m21 15-5-5L5 21"/>',
    'star' => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1Z"/>',
    'help' => '<circle cx="12" cy="12" r="9"/><path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3M12 17h.01"/>',
    'gear' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3h0a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5h0a1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8v0a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z"/>',
    'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
    'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
    'out' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
  ];
  $pending = $can('booking_manager') ? \App\Models\Booking::where('status', 'new_request')->count() : 0;
  $unread = $can('booking_manager') ? \App\Models\ContactInquiry::where('handled', false)->count() : 0;
  $groups = [];
  if ($staff) {
    $groups['Overview'] = array_values(array_filter([
      ['Dashboard', route('admin.dashboard'), 'admin.dashboard', 'home', true, 0],
      ['Bookings', $can('booking_manager') ? route('admin.bookings.index') : '', 'admin.bookings.*', 'list', $can('booking_manager'), 0],
    ], fn ($l) => $l[4]));
    $groups['Management'] = array_values(array_filter([
      ['Pending requests', $can('booking_manager') ? route('admin.bookings.index', ['status' => 'new_request']) : '', 'never.matches', 'clock', $can('booking_manager'), $pending],
      ['Customers', $can('booking_manager') ? route('admin.customers') : '', 'admin.customers*', 'users', $can('booking_manager'), 0],
      ['Contact messages', $can('booking_manager') ? route('admin.inquiries') : '', 'admin.inquiries*', 'mail', $can('booking_manager'), $unread],
      ['Calendar', $can('booking_manager') ? route('admin.calendar') : '', 'admin.calendar*', 'cal', $can('booking_manager'), 0],
    ], fn ($l) => $l[4]));
    $groups['Menu Management'] = array_values(array_filter([
      ['Dishes', $can('menu_manager') ? route('admin.menu.dishes') : '', 'admin.menu.dishes*', 'dish', $can('menu_manager'), 0],
      ['Categories', $can('menu_manager') ? route('admin.menu.sections') : '', 'admin.menu.sections*', 'tag', $can('menu_manager'), 0],
      ['Menu pricing', $can('menu_manager') ? route('admin.menu.pricing') : '', 'admin.menu.pricing*', 'rupee', $can('menu_manager'), 0],
      ['Wedding packages', $can('menu_manager') ? route('admin.menu.packages') : '', 'admin.menu.packages*', 'gift', $can('menu_manager'), 0],
      ['Services', $can('menu_manager') ? route('admin.offerings', 'service') : '', 'admin.offerings*', 'brief', $can('menu_manager'), 0],
      ['Priced dishes', $can('menu_manager') ? route('admin.food.index') : '', 'admin.food.*', 'cart', $can('menu_manager'), 0],
      ['Priced categories', $can('menu_manager') ? route('admin.categories') : '', 'admin.categories*', 'tag', $can('menu_manager'), 0],
    ], fn ($l) => $l[4]));
    $groups['Website Management'] = array_values(array_filter([
      ['Gallery', $can('content_manager') ? route('admin.gallery') : '', 'admin.gallery*', 'image', $can('content_manager'), 0],
      ['Reviews', $can('content_manager') ? route('admin.reviews') : '', 'admin.reviews*', 'star', $can('content_manager'), 0],
      ['FAQs', $can('content_manager') ? route('admin.faqs') : '', 'admin.faqs*', 'help', $can('content_manager'), 0],
      ['Settings', $can() ? route('admin.settings') : '', 'admin.settings*', 'gear', $can(), 0],
    ], fn ($l) => $l[4]));
  } else {
    $groups['My account'] = [['My bookings', route('dashboard'), 'dashboard', 'list', true, 0]];
  }
@endphp
<a href="{{ route('home') }}" class="adm-brand"><img src="{{ asset('images/logo-mark.png') }}" alt="" width="40" height="40"><span><b>ALI BROTHER</b><small>ADMIN PANEL</small></span></a>
<nav class="adm-menu" aria-label="Admin navigation">
  @foreach($groups as $title => $links)
    @if($links)<div class="adm-group"><span>{{ $title }}</span>
      @foreach($links as [$label, $url, $pattern, $icon, $show, $badge])
        <a href="{{ $url }}" class="{{ request()->routeIs($pattern) ? 'on' : '' }}">{!! $svg($ic[$icon]) !!}<span style="flex:1">{{ $label }}</span>@if($badge)<span class="badge warn" style="background:var(--gold);color:var(--navy)">{{ $badge }}</span>@endif</a>
      @endforeach
    </div>@endif
  @endforeach
  <div class="adm-group"><span>Account</span>
    <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'on' : '' }}">{!! $svg($ic['user']) !!}<span>Profile</span></a>
    <a href="{{ route('home') }}" target="_blank" rel="noopener">{!! $svg($ic['globe']) !!}<span>View website</span></a>
    <form method="POST" action="{{ route('logout') }}" data-nolock>@csrf<button type="submit" class="lnk">{!! $svg($ic['out']) !!}<span>Log out</span></button></form>
  </div>
</nav>
<div class="adm-who"><b>{{ auth()->user()->name }}</b>{{ ucfirst(str_replace('_', ' ', $role)) }}</div>
