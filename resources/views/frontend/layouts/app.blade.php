<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ProsharPOS - Expanding Horizons') }}</title>

    <!-- Fonts -->
    <link rel="icon" type="image/png" href="{{ asset('uploads/images/logor.png') }}">
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <!-- Custom Styles -->

    <!-- Scripts -->

    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <!-- AOS CSS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" />
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    {{-- HEADER CSS --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/global_page/header_part/header_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/global_page/header_part/header_topbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/global_page/header_part/header_brand.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/global_page/header_part/header_navigation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/global_page/header_part/header_resp.css') }}">

    {{--  FOOTER CSS --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/global_page/footer_part/footer_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/global_page/footer_part/footer_brand.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/global_page/footer_part/footer_content.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/global_page/footer_part/footer_resp.css') }}">

    {{-- About Section in Welcome Page Start --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_part/about_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_part/about_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_part/about_visual.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_part/about_content.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_part/about_animation.css') }}">
    {{-- About Section in Welcome Page End --}}

    {{-- Hero Section in Welcome Page Start --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/hero_part/hero_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/hero_part/hero_content.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/hero_part/hero_visual_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/hero_part/hero_visual_dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/hero_part/hero_visual_inventory.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/hero_part/hero_visual_insights.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/hero_part/hero_visual_floating.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/hero_part/hero_navigation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/hero_part/hero_resp.css') }}">
    {{-- Hero Section in Welcome Page End --}}

    {{-- About Section in Welcome Page Start --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_part/about_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_part/about_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_part/about_visual.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/about_part/about_content.css') }}">
    {{-- About Section in Welcome Page End --}}

    {{-- Feature Section in Welcome Page Start --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/feature_part/custom_feature_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/feature_part/custom_feature_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/feature_part/custom_feature_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/feature_part/custom_feature_icon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/feature_part/custom_feature_content.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/feature_part/custom_feature_animation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/feature_part/custom_feature_responsive.css') }}">
    {{-- Feature Section in Welcome Page End --}}
    {{-- Blog Section in Welcome Page Start --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/blog_part/custom_blog_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/blog_part/custom_blog_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/blog_part/custom_blog_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/blog_part/custom_blog_image.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/blog_part/custom_blog_content.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/blog_part/custom_blog_footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/blog_part/custom_blog_responsive.css') }}">
    {{-- Blog Section in Welcome Page End --}}
    {{-- Service Part in Welcome Page Start --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/service_part/custom_service_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/service_part/custom_service_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/service_part/custom_service_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/service_part/custom_service_icon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/service_part/custom_service_content.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/service_part/custom_service_cta.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/frontend/welcome_page/service_part/custom_service_responsive.css') }}">
    {{-- Service Part in Welcome Page End --}}
    {{-- Experience Section Part In Welcome Page Start --}}
    <link rel="stylesheet"href="{{ asset('css/frontend/welcome_page/experience_part/custom_experience_base.css') }}">
    <link
        rel="stylesheet"href="{{ asset('css/frontend/welcome_page/experience_part/custom_experience_header.css') }}">
    <link rel="stylesheet"href="{{ asset('css/frontend/welcome_page/experience_part/custom_experience_card.css') }}">
    <link rel="stylesheet"href="{{ asset('css/frontend/welcome_page/experience_part/custom_experience_path.css') }}">
    <link
        rel="stylesheet"href="{{ asset('css/frontend/welcome_page/experience_part/custom_experience_animation.css') }}">
    <link
        rel="stylesheet"href="{{ asset('css/frontend/welcome_page/experience_part/custom_experience_responsive.css') }}">
    {{-- Experience Section Part In Welcome Page End --}}
    {{-- FAQ Part in Welcome Page Start --}}
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/faq_part/custom_faq_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/faq_part/custom_faq_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/faq_part/custom_faq_item.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/faq_part/custom_faq_icon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/faq_part/custom_faq_animation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/welcome_page/faq_part/custom_faq_resp.css') }}">
    {{-- FAQ Part in Welcome Page End --}}
</head>

<body>
    <div id="app">
        <main class="">
            @yield('content')
        </main>
    </div>
    <!-- Bootstrap JS + dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    
    {{--  CURRENT DATE & TIME --}}
    @if (!request()->is('login'))
        <script src="{{ asset('js/frontend/custom_datetime.js') }}" defer></script>
    @endif

    {{-- End of second --}}
    <script src="{{ asset('js/frontend/welcome_page/custom_qa.js') }}" defer></script>
    {{-- Hero Section JS Start --}}
    <script src="{{ asset('js/frontend/welcome_page/hero_part/hero_slider.js') }}"></script>
    <script src="{{ asset('js/frontend/welcome_page/hero_part/hero_autoplay.js') }}"></script>
    {{-- Hero Section JS End --}}

    {{-- About Section JS Start --}}
    <script src="{{ asset('js/frontend/welcome_page/about_part/about_scroll_animation.js') }}" defer></script>
    <script src="{{ asset('js/frontend/welcome_page/about_part/about_image_interaction.js') }}" defer></script>
    <script src="{{ asset('js/frontend/welcome_page/about_part/about_animation_controller.js') }}" defer></script>
    {{-- About Section JS End --}}

    {{-- Feature Section JS Start --}}
    <script src="{{ asset('js/frontend/welcome_page/feature_part/feature_scroll_animation.js') }}" defer></script>
    <script src="{{ asset('js/frontend/welcome_page/feature_part/feature_card_interaction.js') }}" defer></script>
    <script src="{{ asset('js/frontend/welcome_page/feature_part/feature_animation_controller.js') }}" defer></script>
    {{-- Feature Section JS End --}}

    {{-- Experience Section JS Start --}}
    <script src="{{ asset('js/frontend/welcome_page/experience_part/experience_scroll_animation.js') }}" defer></script>
    <script src="{{ asset('js/frontend/welcome_page/experience_part/experience_path_animation.js') }}" defer></script>
    <script src="{{ asset('js/frontend/welcome_page/experience_part/experience_animation_controller.js') }}" defer>
    </script>
    {{-- Experience Section JS End --}}
</body>

</html>
