<!-- Navbar -->
<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur"
    data-scroll="false">
    <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                @if ($title_group && $title_group != '-')
                    <li class="breadcrumb-item text-sm"><a class="text-white" href="javascript:;">{{ $title_group }}</a>
                    </li>
                @endif
                <li class="breadcrumb-item text-sm text-white active" aria-current="page">{{ $title_menu }}</li>
            </ol>
            <h6 class="font-weight-bolder text-white mb-0">{{ $title }} {{ $title_menu }}</h6>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                <a href="javascript:;" class="nav-link text-white p-0" id="iconNavbarSidenav">
                    <div class="sidenav-toggler-inner">
                        <i class="sidenav-toggler-line bg-white"></i>
                        <i class="sidenav-toggler-line bg-white"></i>
                        <i class="sidenav-toggler-line bg-white"></i>
                    </div>
                </a>
            </li>
            <div class="ms-md-auto pe-md-3 d-flex align-items-center"> </div>
            <ul class="navbar-nav justify-content-end">
                {{-- Notification Dropdown --}}
                @auth
                <li class="nav-item dropdown d-flex align-items-center me-2">
                    <div class="dropdown">
                        <a href="#" class="btn bg-gradient-primary dropdown-toggle" 
                           data-bs-toggle="dropdown" id="notificationDropdown">
                            <i class="fas fa-bell"></i>
                            <span id="notification-status-badge" 
                                  class="badge bg-secondary position-absolute top-0 start-100 translate-middle" 
                                  style="font-size: 0.65rem; padding: 0.25rem 0.4rem;">
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end p-3" aria-labelledby="notificationDropdown" style="min-width: 320px;">
                            <li class="mb-2">
                                <h6 class="dropdown-header px-0">
                                    <i class="fas fa-bell me-2 text-primary"></i>
                                    Notifikasi Material
                                </h6>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li class="mb-3">
                                <div class="d-flex align-items-center justify-content-between px-2">
                                    <small class="text-muted">Status:</small>
                                    <span id="notification-status-badge-text" class="badge bg-secondary">
                                        <i class="fas fa-circle-notch fa-spin me-1"></i> Loading...
                                    </span>
                                </div>
                            </li>
                            <li class="mb-2">
                                <div class="d-grid gap-2 px-2">
                                    <button 
                                        id="subscribe-notification-btn" 
                                        class="btn btn-primary btn-sm" 
                                        onclick="subscribeToNotifications()"
                                        style="display: none;">
                                        <i class="fas fa-bell me-1"></i> Aktifkan Notifikasi
                                    </button>

                                    <button 
                                        id="unsubscribe-notification-btn" 
                                        class="btn btn-outline-secondary btn-sm" 
                                        onclick="unsubscribeFromNotifications()"
                                        style="display: none;">
                                        <i class="fas fa-bell-slash me-1"></i> Nonaktifkan Notifikasi
                                    </button>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li class="px-2">
                                <small class="text-muted d-flex align-items-start">
                                    <i class="fas fa-info-circle me-2 mt-1 text-info"></i>
                                    <span>
                                        @if(session('user')->idroles === 'msjits')
                                            Anda akan menerima notifikasi saat ada material baru yang perlu di-upload ke SAP.
                                        @else
                                            Anda akan menerima notifikasi saat material Anda sudah di-upload dan tersedia di SAP.
                                        @endif
                                    </span>
                                </small>
                            </li>
                        </ul>
                    </div>
                </li>
                @endauth

                {{-- Profile Dropdown --}}
                <li class="nav-item dropdown d-flex align-items-center">
                    <div class="dropdown">
                        <a href="#" class="btn bg-gradient-primary dropdown-toggle " data-bs-toggle="dropdown"
                            id="myprofile">
                            <img src="{{ asset('/storage' . '/' . $user_login->image) }}"
                                class="avatar avatar-sm me-1 ">
                            {{ $user_login->firstname }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="myprofile">
                            <li class="mb-2">
                                <a class="dropdown-item border-radius-md text-primary" href="{{ URL::to('profile') }}"
                                    class="nav-link text-white font-weight-bold px-0">
                                    <i class="fa fa-user pe-2"></i>
                                    <span class="font-weight-bold">Akun Saya</span>
                                </a>
                            </li>
                            <li class="mb-2">
                                <a class="dropdown-item border-radius-md text-primary"
                                    href="{{ URL::to('changepass') }}"
                                    class="nav-link text-white font-weight-bold px-0">
                                    <i class="fa fa-key pe-2"></i>
                                    <span class="font-weight-bold">Ganti Password</span>
                                </a>
                            </li>
                            <li class="mb-2">
                                <form role="form" method="post" action="{{ route('logout') }}" id="logout-form">
                                    @csrf
                                    <a class="dropdown-item border-radius-md text-primary" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                        class="nav-link text-white font-weight-bold px-0">
                                        <i class="fa fa-right-from-bracket pe-2"></i>
                                        <span class="font-weight-bold">Log out</span>
                                    </a>
                                </form>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>

@auth
<script>
document.addEventListener('DOMContentLoaded', function() {

    function updateDropdownUI() {
        const isSubscribed = window.oneSignalSubscriptionState;
        
        const subscribeBtn = document.getElementById('subscribe-notification-btn');
        const unsubscribeBtn = document.getElementById('unsubscribe-notification-btn');
        const textBadge = document.getElementById('notification-status-badge-text');

        
        if (subscribeBtn && unsubscribeBtn && textBadge) {
            if (isSubscribed) {
                subscribeBtn.style.display = 'none';
                unsubscribeBtn.style.display = 'block';
                textBadge.innerHTML = '<i class="fas fa-check-circle"></i> Aktif';
                textBadge.className = 'badge bg-success';
            } else {
                subscribeBtn.style.display = 'block';
                unsubscribeBtn.style.display = 'none';
                textBadge.innerHTML = '<i class="fas fa-times-circle"></i> Tidak Aktif';
                textBadge.className = 'badge bg-secondary';
            }
        } else {

        }
    }

    const dropdown = document.getElementById('notificationDropdown');
    if (dropdown) {
        dropdown.parentElement.addEventListener('shown.bs.dropdown', function() {
            updateDropdownUI();
        });
    }
});
</script>
@endauth
