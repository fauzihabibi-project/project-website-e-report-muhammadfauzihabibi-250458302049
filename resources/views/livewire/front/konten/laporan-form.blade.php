<div>
    @auth
    @if (auth()->user()->role == 'user')
    <livewire:user.create-laporan/>
    @push('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @endpush
    @else
    <h4 class="text-center mb-5">Anda admin, tidak perlu membuat laporan</h4>
    @endif
    @else
    <div class="text-center mb-5">
        <a href="{{ route('login') }}" class="btn btn-primary">Login untuk membuat laporan</a>
    </div>
    @endauth
</div>