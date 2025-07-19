<style>
    @import url('https://fonts.googleapis.com/css2?family=Courgette&display=swap');

    @media print {
        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    }

    .footer-document {
        display: block;
        position: relative;
    }

    .footer-title {
        position: absolute;
        top: 1cm;
        color: {{ $settings->primaryColor }} !important;
        left: 0;
        font-size: 0.5cm;
        font-family: 'Courgette', cursive;
        right: 0;
        text-align: right;
        width: 100%;
    }

    .footer-document>.background {
        width: 100%;
        overflow: hidden;
        display: inline-flex;
        align-items: flex-end;
    }

    .footer-document>.background>.masjid1>svg {
        height: 3cm;
        fill: {{ $settings->primaryColor }} !important;
    }

    .footer-document>.background>.masjid2>svg {
        height: 1.2cm;
        fill: {{ $settings->primaryColor }} !important;
    }
</style>
<footer class="footer-document">
    <div class="background">
        <div class="masjid1">
            {!! \File::get(public_path('assets/pesantren/imgs/masjid.svg')) !!}
        </div>

        @foreach (range(1, 5) as $num)
            <div class="masjid2">
                {!! \File::get(public_path('assets/pesantren/imgs/masjid2.svg')) !!}
            </div>
        @endforeach

    </div>
    <span class="footer-title">
        {{ $title }}
    </span>
</footer>
