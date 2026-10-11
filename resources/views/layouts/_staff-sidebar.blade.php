<a class="brand brand-chip" href="{{ route('staff.pesanan') }}" aria-label="BowlMate"><img src="{{ asset('images/logo/logo-bowlmate.png') }}" alt="BowlMate" class="brand-logo"></a>
@if($outletName)<div class="small mb-3 opacity-75"><i class="bi bi-geo-alt"></i> {{ $outletName }}</div>@endif
<nav class="nav flex-column gap-1">
  @foreach($links as [$href, $pattern, $icon, $label])
    <a class="nav-link {{ request()->is($pattern) ? 'active' : '' }}" href="{{ url($href) }}"><i class="bi {{ $icon }}"></i> {{ $label }}</a>
  @endforeach
</nav>
<div class="mt-auto pt-4">
  <a class="nav-link {{ request()->is('profil') ? 'active' : '' }}" href="{{ url('/profil') }}"><x-avatar :user="auth()->user()" :size="24" /> Profil saya</a>
  <form method="POST" action="{{ route('logout') }}">@csrf
    <button class="nav-link w-100 border-0 bg-transparent text-start"><i class="bi bi-box-arrow-right"></i> Keluar</button>
  </form>
</div>
