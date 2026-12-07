<div class="sidebar">
  <div class="logo-details">
    <img src="{{ asset('assets/icon.png') }}" alt="" />
    <span class="logo_name">NusaKirim</span>
  </div>
  <ul class="nav-links">
    <li>
      <a href="{{ route('home') }}">
        <i class="bx bx-home"></i>
        <span class="links_name">Beranda</span>
      </a>
    </li>
    <li class="{{ request()->is('jalur*') ? 'active' : '' }}">
      <a href="{{ route('jalur.index') }}">
        <i class="bx bx-box"></i>
        <span class="links_name">Jalur Pengiriman</span>
      </a>
    </li>
    <li class="{{ request()->is('pengiriman*') ? 'active' : '' }}">
      <a href="{{ route('pengiriman.index') }}">
        <i class="bx bx-list-ul"></i>
        <span class="links_name">Pengiriman</span>
      </a>
    </li>
  </ul>
</div>
