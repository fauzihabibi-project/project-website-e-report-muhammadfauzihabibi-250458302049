<div>
    <nav class="main-navbar">
        <div class="container d-flex justify-content-center">
            <ul>
                <li class="menu-item {{ Route::currentRouteName() == 'front.grafik' ? 'active' : '' }}">
                    <a href="{{ route('front.form.laporan.baru') }}" class="menu-link">
                        <span><i class="bi bi-grid-fill"></i> Form Laporan</span>
                    </a>
                </li>
                <li class="menu-item {{ Route::currentRouteName() == 'front.list.laporan' ? 'active' : '' }}">
                    <a href="{{ route('front.list.laporan') }}" class="menu-link">
                        <span><i class="bi bi-grid-fill"></i> Data Laporan</span>
                    </a>
                </li>
                <li class="menu-item {{ Route::currentRouteName() == 'front.grafik' ? 'active' : '' }}">
                    <a href="{{ route('front.grafik') }}" class="menu-link">
                        <span><i class="bi bi-grid-fill"></i> Grafik Laporan</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</div>