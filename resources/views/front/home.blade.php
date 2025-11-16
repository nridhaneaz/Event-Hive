@extends('front.layout.master')

@section('main_content')
    <!-- Banner Slider Section -->
    @if (isset($home_banners) && $home_banners->count() > 0)
        <div class="home-banner-slider" style="display: block; visibility: visible;">
            <div class="owl-carousel owl-theme banner-carousel">
                @foreach ($home_banners as $banner)
                    <div class="item">
                        <div class="container-fluid home-banner"
                            style="background-image:url({{ asset('uploads/' . $banner->background) }}); background-size: cover; background-position: center; background-repeat: no-repeat; min-height: 600px; display: flex; align-items: center;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="static-banner-detail">
                                            <h4>{{ $banner->subheading }}</h4>
                                            <h2>{{ $banner->heading }}</h2>
                                            @if ($banner->text != '')
                                                <p>{!! $banner->text !!}</p>
                                            @endif

                                            @php
                                                try {
                                                    date_default_timezone_set('Asia/Dhaka');

                                                    // Convert date format: 11/5/2025 to proper format
                                                    $eventDateParts = explode('/', $banner->event_date);
                                                    $month = str_pad($eventDateParts[0], 2, '0', STR_PAD_LEFT);
                                                    $day = str_pad($eventDateParts[1], 2, '0', STR_PAD_LEFT);
                                                    $year = $eventDateParts[2];
                                                    $formattedDate = "$month/$day/$year";

                                                    $now = new DateTime('now', new DateTimeZone('Asia/Dhaka'));
                                                    $eventDateTime = new DateTime(
                                                        "$formattedDate {$banner->event_time}",
                                                        new DateTimeZone('Asia/Dhaka'),
                                                    );

                                                    $interval = $now->diff($eventDateTime);

                                                    $days = $interval->days;
                                                    $hours = $interval->h;
                                                    $minutes = $interval->i;
                                                    $seconds = $interval->s;

                                                    // If event has passed
                                                    if ($now > $eventDateTime) {
                                                        $days = $hours = $minutes = $seconds = 0;
                                                    }

                                                    $days = str_pad($days, 2, '0', STR_PAD_LEFT);
                                                    $hours = str_pad($hours, 2, '0', STR_PAD_LEFT);
                                                    $minutes = str_pad($minutes, 2, '0', STR_PAD_LEFT);
                                                    $seconds = str_pad($seconds, 2, '0', STR_PAD_LEFT);
                                                } catch (Exception $e) {
                                                    $days = $hours = $minutes = $seconds = '00';
                                                }
                                            @endphp

                                            <div class="counter-area">
                                                <div class="countDown clearfix" data-event-date="{{ $banner->event_date }}"
                                                    data-event-time="{{ $banner->event_time }}">
                                                    <div class="row count-down-bg">
                                                        <div class="col-lg-3 col-sm-6 col-xs-12">
                                                            <div class="single-count day">
                                                                <h1 class="days">{{ $days }}</h1>
                                                                <p class="days_ref">days</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-sm-6 col-xs-12">
                                                            <div class="single-count hour">
                                                                <h1 class="hours">{{ $hours }}</h1>
                                                                <p class="hours_ref">hours</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-sm-6 col-xs-12">
                                                            <div class="single-count min">
                                                                <h1 class="minutes">{{ $minutes }}</h1>
                                                                <p class="minutes_ref">minutes</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-sm-6 col-xs-12">
                                                            <div class="single-count second">
                                                                <h1 class="seconds">{{ $seconds }}</h1>
                                                                <p class="seconds_ref">seconds</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="{{ route('pricing') }}" class="banner_btn video_btn">BUY TICKETS</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if (isset($home_welcome) && $home_welcome->status == 'Show')
        <section id="about-section" class="pt_70 pb_70 white">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 col-sm-12 col-xs-12">
                        <div class="row">
                            <div class="col-lg-12">
                                <h2><span class="color_green">{{ $home_welcome->heading }}</span></h2>
                            </div>
                        </div>
                        <div class="about-details">
                            <p>{!! nl2br($home_welcome->description) !!}</p>
                            @if ($home_welcome->button_text != '')
                                <div class="global_btn mt_20">
                                    <a class="btn_one"
                                        href="{{ $home_welcome->button_link }}">{{ $home_welcome->button_text }}</a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-5 col-sm-12 col-xs-12">
                        <div class="about-details-img">
                            <img src="{{ asset('uploads/' . $home_welcome->photo) }}" alt="image">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if (isset($home_speaker) && $home_speaker->status == 'Show')
        <div id="speakers" class="pt_70 pb_70 gray team">
            <div class="container">
                <div class="row">
                    <div class="col-sm-1 col-lg-2"></div>
                    <div class="col-xs-12 col-sm-10 col-lg-8 text-center">
                        <h2 class="title-1 mb_10">
                            <span class="color_green">{{ $home_speaker->heading }}</span>
                        </h2>
                        <p class="heading-space">
                            {!! nl2br($home_speaker->description) !!}
                        </p>
                    </div>
                    <div class="col-sm-1 col-lg-2"></div>
                </div>
                <div class="row pt_40">
                    @foreach ($speakers as $speaker)
                        <div class="col-lg-3 col-sm-6 col-xs-12">
                            <div class="team-img mb_20">
                                <a href="{{ route('speaker', $speaker->slug) }}"><img
                                        src="{{ asset('uploads/' . $speaker->photo) }}"></a>
                            </div>
                            <div class="team-info text-center">
                                <h6><a href="{{ route('speaker', $speaker->slug) }}">{{ $speaker->name }}</a></h6>
                                <p>{{ $speaker->designation }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if (isset($home_counter) && $home_counter->status == 'Show')
        <div id="counter-section" class="pt_70 pb_70"
            style="background-image: url({{ asset('uploads/' . $home_counter->background) }});">
            <div class="container">
                <div class="row number-counters text-center">
                    <div class="col-lg-3 col-sm-6 col-xs-12">
                        <div class="counters-item">
                            <i class="{{ $home_counter->item1_icon }}"></i>
                            <strong data-to="{{ $home_counter->item1_number }}">0</strong>
                            <p>{{ $home_counter->item1_title }}</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-xs-12">
                        <div class="counters-item">
                            <i class="{{ $home_counter->item2_icon }}"></i>
                            <strong data-to="{{ $home_counter->item2_number }}">0</strong>
                            <p>{{ $home_counter->item2_title }}</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-xs-12">
                        <div class="counters-item">
                            <i class="{{ $home_counter->item3_icon }}"></i>
                            <strong data-to="{{ $home_counter->item3_number }}">0</strong>
                            <p>{{ $home_counter->item3_title }}</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 col-xs-12">
                        <div class="counters-item">
                            <i class="{{ $home_counter->item4_icon }}"></i>
                            <strong data-to="{{ $home_counter->item4_number }}">0</strong>
                            <p>{{ $home_counter->item4_title }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (isset($home_pricing) && $home_pricing->status == 'Show')
        <div id="price-section" class="pt_70 pb_70 gray prices">
            <div class="container">
                <div class="row">
                    <div class="col-sm-1 col-lg-2"></div>
                    <div class="col-xs-12 col-sm-10 col-lg-8 text-center">
                        <h2 class="title-1 mb_10"><span class="color_green">{{ $home_pricing->heading }}</span></h2>
                        <p class="heading-space">
                            {!! nl2br($home_pricing->description) !!}
                        </p>
                    </div>
                    <div class="col-sm-1 col-lg-2"></div>
                </div>
                <div class="row pt_40">
                    @foreach ($packages as $package)
                        <div class="col-md-4 col-sm-12">
                            <div class="info">
                                <h5 class="event-ti-style">{{ $package->name }}</h5>
                                <h3 class="event-ti-style">${{ $package->price }}</h3>
                                <ul>
                                    @foreach ($package->facilities as $facility)
                                        @php
                                            if ($facility->status == 'Yes') {
                                                $icon = 'fa-check';
                                            } else {
                                                $icon = 'fa-times';
                                            }
                                        @endphp
                                        <li><i class="fa {{ $icon }}"></i> {{ $facility->name }}</li>
                                    @endforeach
                                </ul>
                                <div class="global_btn mt_20">
                                    <a class="btn_two" href="{{ route('buy_ticket', $package->id) }}">Buy Ticket</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if (isset($home_blog) && $home_blog->status == 'Show')
        <div id="blog-section" class="pt_70 pb_70 white blog-section">
            <div class="container">
                <div class="row">
                    <div class="col-sm-1 col-lg-2"></div>
                    <div class="col-xs-12 col-sm-10 col-lg-8 text-center">
                        <h2 class="title-1 mb_15">
                            <span class="color_green">Latest News</span>
                        </h2>
                        <p class="heading-space">
                            All the latest news and updates about our event and conference are available here. Stay
                            informed and don't miss any important information!
                        </p>
                    </div>
                    <div class="col-sm-1 col-lg-2"></div>
                </div>
                <div class="row pt_40">
                    @foreach ($posts as $post)
                        <div class="col-lg-4 col-sm-6 col-xs-12">
                            <div class="blog-box text-center">
                                <div class="blog-post-images">
                                    <a href="{{ route('post', $post->slug) }}">
                                        <img src="{{ asset('uploads/' . $post->photo) }}" alt="image">
                                    </a>
                                </div>
                                <div class="blogs-post">
                                    <h4><a href="{{ route('post', $post->slug) }}">{{ $post->title }}</a></h4>
                                    <p>
                                        {!! nl2br($post->short_description) !!}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if (isset($home_sponsor) && $home_sponsor->status == 'Show')
        <div id="sponsor-section" class="pt_70 pb_70 gray">
            <div class="container">
                <div class="row">
                    <div class="col-sm-1 col-lg-2"></div>
                    <div class="col-xs-12 col-sm-10 col-lg-8 text-center">
                        <h2 class="title-1 mb_15">
                            <span class="color_green">{{ $home_sponsor->heading }}</span>
                        </h2>
                        <p class="heading-space">
                            {!! nl2br($home_sponsor->description) !!}
                        </p>
                    </div>
                    <div class="col-sm-1 col-lg-2"></div>
                </div>
                <div class="row pt_40">
                    <div class="col-md-12">
                        <div class="owl-carousel">
                            @foreach ($sponsors as $sponsor)
                                <div class="sponsors-logo">
                                    <a href="{{ route('sponsor', $sponsor->slug) }}"><img
                                            src="{{ asset('uploads/' . $sponsor->logo) }}" class="img-responsive"
                                            alt=""></a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('styles')
    <style>
        /* Force banner visibility */
        .home-banner-slider {
            display: block !important;
            visibility: visible !important;
            overflow: hidden;
        }

        .home-banner {
            min-height: 600px !important;
            display: flex !important;
            align-items: center !important;
        }

        .home-banner-slider .owl-dots {
            text-align: center;
            padding-top: 15px;
            position: absolute;
            bottom: 30px;
            width: 100%;
            z-index: 10;
        }

        .home-banner-slider .owl-dots .owl-dot {
            display: inline-block;
            margin: 0 8px;
        }

        .home-banner-slider .owl-dots .owl-dot span {
            width: 14px;
            height: 14px;
            background: rgba(255, 255, 255, 0.5);
            display: block;
            border-radius: 50%;
            transition: all 0.3s;
            border: 2px solid rgba(255, 255, 255, 0.8);
        }

        .home-banner-slider .owl-dots .owl-dot.active span {
            background: #fff;
            transform: scale(1.4);
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.8);
        }

        .home-banner-slider .owl-dots .owl-dot:hover span {
            background: rgba(255, 255, 255, 0.8);
            transform: scale(1.2);
        }

        /* Ensure owl carousel is visible */
        .owl-carousel {
            display: block !important;
            position: relative;
        }

        .owl-carousel .owl-stage-outer {
            position: relative;
            overflow: hidden;
            width: 100%;
        }

        .owl-carousel .owl-stage {
            position: relative;
            display: flex;
            width: 100%;
        }

        .owl-carousel .owl-item {
            position: relative;
            min-height: 1px;
            float: left;
            backface-visibility: hidden;
            tap-highlight-color: transparent;
            touch-action: manipulation;
        }

        .owl-carousel.owl-loaded {
            display: block;
        }

        .owl-carousel.owl-loading {
            opacity: 0;
            display: block;
        }

        .owl-carousel.owl-hidden {
            opacity: 0;
        }

        .owl-carousel.owl-refresh .owl-item {
            visibility: hidden;
        }

        .owl-carousel.owl-drag .owl-item {
            touch-action: pan-y;
            user-select: none;
        }

        .owl-carousel .animated {
            animation-duration: 1000ms;
            animation-fill-mode: both;
        }

        .owl-carousel .owl-animated-in {
            z-index: 0;
        }

        .owl-carousel .owl-animated-out {
            z-index: 1;
        }

        .owl-carousel .fadeOut {
            animation-name: fadeOut;
        }

        @keyframes fadeOut {
            0% {
                opacity: 1;
            }

            100% {
                opacity: 0;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            console.log('🎯 Initializing banner carousel...');

            // Check if owl carousel exists
            if (typeof $.fn.owlCarousel === 'undefined') {
                console.error('❌ Owl Carousel not loaded!');
                alert('Owl Carousel library not loaded! Check master layout.');
                return;
            }

            // Force show banner before initializing
            $('.home-banner-slider').css({
                'display': 'block',
                'visibility': 'visible'
            });

            // Initialize banner carousel with error handling
            try {
                var $carousel = $('.banner-carousel');

                if ($carousel.length === 0) {
                    console.error('❌ Banner carousel element not found!');
                    return;
                }

                // Destroy if already initialized
                if ($carousel.hasClass('owl-loaded')) {
                    $carousel.trigger('destroy.owl.carousel');
                    $carousel.removeClass('owl-loaded owl-drag');
                }

                // Initialize with proper settings
                $carousel.owlCarousel({
                    items: 1,
                    loop: true,
                    margin: 0,
                    autoplay: true,
                    autoplayTimeout: 8000, // 8 seconds - aro beshi time
                    autoplayHoverPause: true,
                    autoplaySpeed: 1500,
                    nav: false, // Navigation buttons OFF
                    dots: true,
                    smartSpeed: 1000,
                    animateOut: 'slideOutLeft',
                    animateIn: 'slideInRight',
                    responsive: {
                        0: {
                            items: 1
                        },
                        600: {
                            items: 1
                        },
                        1000: {
                            items: 1
                        }
                    },
                    onInitialized: function(event) {
                        console.log('✅ Banner carousel initialized!');
                        console.log('Total items:', event.item.count);
                    },
                    onChanged: function(event) {
                        console.log('Slide changed to:', event.item.index);
                    }
                });

                console.log('✅ Carousel setup complete with ' + $carousel.find('.item').length + ' banners');
            } catch (error) {
                console.error('❌ Error initializing carousel:', error);
                alert('Error: ' + error.message);
            }

            // Countdown timer for each banner
            function updateCountdowns() {
                $('.countDown').each(function() {
                    var eventDate = $(this).data('event-date');
                    var eventTime = $(this).data('event-time');

                    if (!eventDate || !eventTime) {
                        return;
                    }

                    try {
                        // Parse date: 11/5/2025 to proper format
                        var dateParts = eventDate.split('/');
                        var month = dateParts[0].padStart(2, '0');
                        var day = dateParts[1].padStart(2, '0');
                        var year = dateParts[2];
                        var formattedDate = month + '/' + day + '/' + year + ' ' + eventTime;

                        var countDownDate = new Date(formattedDate).getTime();
                        var now = new Date().getTime();
                        var distance = countDownDate - now;

                        if (distance > 0) {
                            var days = Math.floor(distance / (1000 * 60 * 60 * 24));
                            var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                            var seconds = Math.floor((distance % (1000 * 60)) / 1000);

                            $(this).find('.days').text(String(days).padStart(2, '0'));
                            $(this).find('.hours').text(String(hours).padStart(2, '0'));
                            $(this).find('.minutes').text(String(minutes).padStart(2, '0'));
                            $(this).find('.seconds').text(String(seconds).padStart(2, '0'));
                        } else {
                            $(this).find('.days, .hours, .minutes, .seconds').text('00');
                        }
                    } catch (error) {
                        console.error('❌ Error updating countdown:', error);
                        $(this).find('.days, .hours, .minutes, .seconds').text('00');
                    }
                });
            }

            // Update countdown every second
            setInterval(updateCountdowns, 1000);
            updateCountdowns();
        });
    </script>
@endpush
