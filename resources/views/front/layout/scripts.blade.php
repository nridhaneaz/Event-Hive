<script src="{{ asset('dist-front/js/jquery-3.3.1.min.js') }}"></script>
<script src="{{ asset('dist-front/js/popper.min.js') }}"></script>
<script src="{{ asset('dist-front/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('dist-front/js/jquery.easing.min.js') }}"></script>
<script src="{{ asset('dist-front/js/modernizr-2.8.3.min.js') }}"></script>
<script src="{{ asset('dist-front/js/jquery.appear.js') }}"></script>
<script src="{{ asset('dist-front/js/jquery-countTo.js') }}"></script>
<script src="{{ asset('dist-front/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('dist-front/js/jquery.countdown.min.js') }}"></script>
<script src="{{ asset('dist-front/js/jquery.scrollTo.js') }}"></script>
<script src="{{ asset('dist-front/js/typed.js') }}"></script>
<script src="{{ asset('dist/js/iziToast.min.js') }}"></script>
<script src="{{ asset('dist-front/js/custom.js') }}"></script>

@php
    $home_banner = App\Models\HomeBanner::where('id', 1)->first();
@endphp

@if ($home_banner)
    <script>
        console.log('Event Date: {{ $home_banner->event_date }} {{ $home_banner->event_time }}');
        console.log('Current Time: ' + new Date());

        // Live countdown - updates every second
        setInterval(function() {
            var now = new Date().getTime();
            var eventTime = new Date('{{ $home_banner->event_date }} {{ $home_banner->event_time }}').getTime();
            var distance = eventTime - now;

            if (distance < 0) {
                $('.days').text('00');
                $('.hours').text('00');
                $('.minutes').text('00');
                $('.seconds').text('00');
                return;
            }

            var days = Math.floor(distance / (1000 * 60 * 60 * 24));
            var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000);

            $('.days').text(days.toString().padStart(2, '0'));
            $('.hours').text(hours.toString().padStart(2, '0'));
            $('.minutes').text(minutes.toString().padStart(2, '0'));
            $('.seconds').text(seconds.toString().padStart(2, '0'));
        }, 1000); // Update every 1 second
    </script>
@else
    <script>
        console.log('No home banner found with id = 1');
        // Set all countdown values to 00
        $('.days, .hours, .minutes, .seconds').text('00');
    </script>
@endif
