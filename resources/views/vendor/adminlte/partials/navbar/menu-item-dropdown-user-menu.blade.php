@php
    $user = Auth::user();
    $logout_url = View::getSection('logout_url') ?? config('adminlte.logout_url', 'logout');
    $profile_url = route('user_profile_show');
@endphp

@if (config('adminlte.usermenu_profile_url', false))
    @php($profile_url = $user->adminlte_profile_url())
@endif

@if (config('adminlte.use_route_url', false))
    @php($profile_url = $profile_url ? route($profile_url) : '')
    @php($logout_url = $logout_url ? route($logout_url) : '')
@else
    @php($profile_url = $profile_url ? url($profile_url) : '')
    @php($logout_url = $logout_url ? url($logout_url) : '')
@endif


<li class="nav-item dropdown user-menu profile-dropdown">

    {{-- User Menu Toggler --}}
    <a href="#" class="nav-link dropdown-toggle profile-dropdown-toggle" data-toggle="dropdown" aria-haspopup="true"
        aria-expanded="false">

        @if (config('adminlte.usermenu_image'))
            <img src="{{ $user->photo ? asset($user->photo) : asset('images/default.jpg') }}"
                class="profile-dropdown-avatar" alt="{{ $user->name }}">
        @endif

        <span @if (config('adminlte.usermenu_image')) class="d-none d-md-inline" @endif>
            {{ $user->name }}
        </span>
    </a>

    {{-- User Dropdown --}}
    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right profile-dropdown-menu">

        {{-- Profile Header --}}
        <li class="user-header profile-dropdown-header">

            <div class="profile-dropdown-cover"></div>

            <img src="{{ $user->photo ? asset($user->photo) : asset('images/default.jpg') }}"
                class="profile-dropdown-header-avatar" alt="{{ $user->name }}">

            <div class="profile-dropdown-user-info">
                <p class="profile-dropdown-name">
                    {{ $user->name }}
                </p>

                <span class="profile-dropdown-created">
                    <i class="far fa-calendar-alt"></i>
                    Account created:
                    {{ \Carbon\Carbon::parse($user->created_at)->format('d F Y') }}
                </span>
            </div>

        </li>

        {{-- Dropdown Menu Items --}}
        <li class="user-body profile-dropdown-body">

            {{-- Profile --}}
            <a href="{{ $profile_url }}" class="dropdown-item profile-dropdown-item">
                <span class="profile-dropdown-icon profile-icon-primary">
                    <i class="fas fa-user"></i>
                </span>

                <span class="profile-dropdown-item-content">
                    <strong>My Profile</strong>
                    <small>View your account information</small>
                </span>

                <i class="fas fa-chevron-right profile-dropdown-arrow"></i>
            </a>

            {{-- Settings --}}
            <a href="{{ route('settings.index') }}" class="dropdown-item profile-dropdown-item">
                <span class="profile-dropdown-icon profile-icon-warning">
                    <i class="fas fa-cog"></i>
                </span>

                <span class="profile-dropdown-item-content">
                    <strong>Settings</strong>
                    <small>Manage your preferences</small>
                </span>

                <i class="fas fa-chevron-right profile-dropdown-arrow"></i>
            </a>

            {{-- Logout --}}
            <div class="profile-dropdown-logout-wrapper">
                <a href="#" class="dropdown-item profile-dropdown-item profile-dropdown-logout"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                    <span class="profile-dropdown-icon profile-icon-danger">
                        <i class="fas fa-power-off"></i>
                    </span>

                    <span class="profile-dropdown-item-content">
                        <strong>Log Out</strong>
                        <small>Sign out of your account</small>
                    </span>

                    <i class="fas fa-chevron-right profile-dropdown-arrow"></i>
                </a>
            </div>

            {{-- Logout Form --}}
            <form id="logout-form" action="{{ $logout_url }}" method="POST" class="d-none">
                @csrf

                @if (config('adminlte.logout_method'))
                    {{ method_field(config('adminlte.logout_method')) }}
                @endif
            </form>

        </li>

    </ul>

</li>
