<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UrbanWear</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{asset('css/app.css')}}">

    @stack('styles') 

    <style>

    </style>
</head>
<body class="d-flex flex-column min-vh-100">


<!-- top nav -->
<div class="top-nav">
    <div class="container d-flex justify-content-between align-items-center">

        
        <div class="top-center d-none d-md-block">
            <span id="top-message">🚚 Free shipping over 500 EGP</span>
        </div>   
        
    </div>
</div>

<!-- Navbar  -->
<nav class="navbar navbar-expand-lg sticky-top main-navbar py-3">
    <div class="container">

        
        <a class="navbar-brand logo" href="{{route('home.index')}}">
            Urban<span>Wear</span>
        </a>
        
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        
        <div class="collapse navbar-collapse" id="mainNavbar">

            
            <ul class="navbar-nav mx-auto gap-lg-4 text-center">
                <li class="nav-item">
                    <a class="nav-link nav-animated" href="{{route('home.index')}}">Home</a>
                </li>
            
                @foreach ($categories as $category)
                    <li class="nav-item">
                        <a class="nav-link nav-animated" href="{{ route('category.show', $category->slug) }}">
                            {{$category->name}}
                        </a>
                    </li>
                @endforeach
            </ul>

            
            <div class="d-flex flex-column flex-lg-row align-items-center gap-3">

               
                <form action="{{ route('search') }}" method="GET" class="d-flex w-100 w-lg-auto" >
                    <input 
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search products...">
                    
                    <button type="submit" class="btn btn-dark ms-2">
                        <i class="bi bi-search"></i>
                    </button>
                </form>

                
@auth
@php
    $userNotifications = auth()->user()
        ->notifications()
        ->latest()
        ->take(5)
        ->get();

    $unreadCount = auth()->user()
        ->unreadNotifications()
        ->count();
@endphp

<div class="dropdown notification-wrapper">
    <button
        type="button"
        id="notificationBell"
        class="notification-bell"
        data-bs-toggle="dropdown"
        data-bs-auto-close="outside"
        aria-expanded="false"
        aria-label="Notifications"
    >
        <i class="bi bi-bell"></i>

        @if($unreadCount > 0)
            <span class="notification-count">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </button>

    <div class="dropdown-menu dropdown-menu-end notification-menu">
        <div class="notification-header">
            <div>
                <h6>Notifications</h6>
                <p>You have {{ $unreadCount }} unread notifications</p>
            </div>

            <span class="notification-header-icon">
                <i class="bi bi-bell"></i>
            </span>
        </div>

        <div class="notification-list">
            @forelse($userNotifications as $notification)
                @php
                    $isUnread = is_null($notification->read_at);
                    $message = $notification->data['message']
                        ?? 'You have a new notification.';
                @endphp

                <div class="notification-item {{ $isUnread ? 'is-unread' : '' }}">
                    <div class="notification-item-icon">
                        <i class="bi {{ $isUnread ? 'bi-bell-fill' : 'bi-check2-circle' }}"></i>
                    </div>

                    <div class="notification-item-content">
                        <p>{{ $message }}</p>

                        <span class="notification-time">
                            <i class="bi bi-clock"></i>
                            {{ $notification->created_at->diffForHumans() }}
                        </span>
                    </div>

                    @if($isUnread)
                        <span class="notification-unread-dot"></span>
                    @endif
                </div>
            @empty
                <div class="notification-empty">
                    <div class="notification-empty-icon">
                        <i class="bi bi-bell-slash"></i>
                    </div>

                    <h6>All caught up!</h6>
                    <p>When something happens, you'll see it here.</p>
                </div>
            @endforelse
        </div>

        <div class="notification-footer">
            <a href="{{ route('orders.index') }}">
                View My Orders
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>
@endauth

               
                <div class="d-flex align-items-center gap-3">

                    @auth
                    <div class="dropdown">
                        <a href="#" class="text-white" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5"></i>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="dropdown-item-text fw-bold">
                                {{ auth()->user()->name }}
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item" href="">Profile</a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ route('orders.index') }}">
                                    My Orders
                                </a>
                            </li>

                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                    @endauth

                    @guest
                    <a href="{{ route('ShowLogin') }}">
                        <i class="bi bi-person-circle fs-5 text-white"></i>
                    </a>
                    @endguest

                    @php
                        $wishlist = session('wishlist', []);
                        $wishlistCount = count($wishlist);
                    @endphp
                
                    <a href="{{ route('wishlist.index') }}" class="position-relative text-white">
                        <i class="bi bi-heart fs-5"></i>
                
                        <span
                            class="wishlist-count position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="{{ $wishlistCount > 0 ? '' : 'display:none;' }}">
                            {{ $wishlistCount }}
                        </span>
                    </a>

                 
                    <a href="{{ route('cart.index') }}" class="position-relative text-white">

                        <i class="bi bi-bag fs-5"></i>

                        @php
                            $cart = session('cart', []);
                            $count = array_sum(array_column($cart, 'quantity'));
                        @endphp

                        <span id="cart-count"
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="{{ $count > 0 ? '' : 'display:none;' }}">
                            {{ $count }}
                        </span>

                    </a>

                </div>
            </div>

        </div>
    </div>
</nav>
<main class="flex-grow-1">
    @yield('content')
</main>


<footer class="footer">

    <div class="container">

        <!-- Main Footer -->
        <div class="footer-main">

            <!-- Brand -->
            <div class="footer-brand">

                <a href="{{ url('/') }}" class="footer-logo">
                    Urban<span>Wear</span>
                </a>

                <p class="footer-description">
                    Modern streetwear designed for your everyday style,
                    comfort and confidence.
                </p>

                <div class="footer-socials">

                    <a href="#" aria-label="WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>

                    <a href="#" aria-label="TikTok">
                        <i class="bi bi-tiktok"></i>
                    </a>

                    <a href="#" aria-label="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>

                    <a href="#" aria-label="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>

                </div>

            </div>


            <!-- Shop -->
            <div class="footer-column">

                <h5 class="footer-title">SHOP</h5>

                <ul class="footer-links">
                    <li>
                        <a href="#">Tees</a>
                    </li>

                    <li>
                        <a href="#">Hoodies</a>
                    </li>

                    <li>
                        <a href="#">Bottoms</a>
                    </li>

                    <li>
                        <a href="#">New Collection</a>
                    </li>
                </ul>

            </div>


            <!-- Support -->
            <div class="footer-column">

                <h5 class="footer-title">SUPPORT</h5>

                <ul class="footer-links">
                    <li>
                        <a href="#">Contact Us</a>
                    </li>

                    <li>
                        <a href="#">Shipping</a>
                    </li>

                    <li>
                        <a href="#">Returns</a>
                    </li>

                    <li>
                        <a href="#">FAQ</a>
                    </li>
                </ul>

            </div>


            <!-- Newsletter -->
            <div class="footer-newsletter">

                <h5 class="footer-title">JOIN THE COMMUNITY</h5>

                <p>
                    Get updates about new collections,
                    exclusive offers and special discounts.
                </p>

                <form class="footer-form">

                    <input
                        type="email"
                        placeholder="Your email address"
                        required
                    >

                    <button type="submit">
                        Sign Up
                    </button>

                </form>

            </div>

        </div>


        <!-- Bottom -->
        <div class="footer-bottom">

            <p class="mb-0">
                © {{ date('Y') }} UrbanWear. All rights reserved.
            </p>

            <div>

                <a href="#">
                    Privacy Policy
                </a>

                <a href="#">
                    Terms & Conditions
                </a>

            </div>

        </div>

    </div>

</footer>


<script>
document.querySelectorAll('.add-to-cart-form').forEach(form => {

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        fetch(this.action, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            },
            body: new FormData(this)
        })
        .then(res => res.json())
        .then(data => {

    let badge = document.getElementById('cart-count');

    if (badge) {
        badge.style.display = 'inline-block';
        badge.innerText = data.cartCount;
    }

    let btn = this.querySelector('button');
    btn.innerHTML = "✔ Added";
    btn.classList.remove('btn-dark');
    btn.classList.add('btn-success');

    setTimeout(() => {
        btn.innerHTML = '<i class="bi bi-cart-plus"></i> Add To Cart';
        btn.classList.remove('btn-success');
        btn.classList.add('btn-dark');
    }, 1500);

});

    });

});
</script>

<script>
document.querySelectorAll('.wishlist-form').forEach(form => {

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        fetch(this.action, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            },
            body: new FormData(this)
        })
        .then(res => res.json())
        .then(data => {

            let badge = document.querySelector('.wishlist-count');

            if (badge) {
                if (data.count > 0) {
                    badge.style.display = 'inline-block';
                    badge.innerText = data.count;
                } else {
                    badge.style.display = 'none';
                }
            }

           
            let icon = this.querySelector('i');
            if (icon) {
                icon.classList.remove('bi-heart');
                icon.classList.add('bi-heart-fill');
            }

            
            let card = this.closest('.col-md-3, .col-6');
            if (data.status === 'removed' && card) {
                card.remove();
            }

        });

    });

});
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

    let bell = document.getElementById('notificationBell');

    bell?.addEventListener('click', function () {

        fetch("{{ route('notifications.read') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            }
        }).then(() => {

            let badge = bell.querySelector('.badge');
            if (badge) badge.remove();

        });

    });

});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script>
const messages = [
    "🚚 Free shipping over 500 EGP",
    "🔥 20% OFF - Use Code: URBAN20",
    "🆕 New Collection Available Now"
];

let index = 0;
const element = document.getElementById("top-message");

setInterval(() => {
    index = (index + 1) % messages.length;
    
    element.style.opacity = 0;

    setTimeout(() => {
        element.textContent = messages[index];
        element.style.opacity = 1;
    }, 300);

}, 3000);
</script>
@stack('scripts')
</body>
</html>