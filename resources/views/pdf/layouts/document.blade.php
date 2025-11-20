<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Document')</title>
    @php
        $templateCssPath = resource_path('views/pdf/templid-free-html-invoice-design-template/style.css');
        $templateCss = file_exists($templateCssPath) ? file_get_contents($templateCssPath) : '';
    @endphp
    <style>
        {!! $templateCss !!}

        .uppercase { text-transform: uppercase; }

        .card {
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 1rem;
        }

        .card-sm {
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 0.75rem;
        }

        .inline-table {
            width: 100%;
            border-spacing: 1rem 0;
        }

        .signature-wrapper { 
            text-align: right; /* align block to the right */ 
        }

        /* inner box: keep content centered */
        .signature-container { 
            display: inline-block; /* behave like a box */
            text-align: center;    /* center image + name inside */
        }
        .signature-container img { max-height: 120px; }

        /** Set the margins of the page to 0, so the footer can be of the full height and width **/
        @page {
            margin: 0cm 0cm;
        }

        /** Define now the real margins of every page in the PDF **/
        body {
            margin-top: 1cm;
            margin-left: 1cm;
            margin-right: 1cm;
            margin-bottom: 1.5cm;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /** Define the footer rules **/
        footer {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: #00254d;
        color: #fff;
        padding: 0.5cm 1cm;
        font-size: 0.6rem;
    }

    .footer-table {
        width: 100%;
        border-collapse: collapse;
    }

    .footer-left {
        width: 10%;
        vertical-align: middle;
    }

    .footer-left img {
        height: auto;
        width: 100%;
    }

    .footer-right {
        width: 90%;
        vertical-align: middle;
        text-align: right;
    }

    /* Tabel kecil di kanan untuk 3 item */
    .footer-right-table {
        width: 100%;
        border-collapse: collapse;
    }

    .footer-item-cell {
        text-align: right;
        white-space: nowrap;
        padding-left: 20px;
    }

    /* reset kemungkinan style lama */
    .footer-item-cell,
    .footer-item-cell span {
        background: none !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }

    /* Icon + text inline */
    .footer-icon {
        width: 11px;
        height: 11px;
        vertical-align: middle;
        margin-right: 2px;
        margin-top: 5px;
        filter: brightness(0) invert(1);
    }

    /* override kalau di template ada img { display:block; } */
    .footer-right img {
        display: inline !important; /* keep icon & text in one line */
    }
    </style>
    @stack('styles')
</head>

<body>
    @php
        $appName = config('app.name', env('APP_NAME'));
        $appEmail = env('APP_EMAIL');
        $appPhone = env('APP_PHONE');
        $appAddress = env('APP_ADDRESS');
        $appWebsite = env('APP_URL');
        
        // Convert images to base64
        $toBase64Image = function($filename) {
            $path = public_path('assets/img/pdf/' . $filename);
            if (file_exists($path)) {
                return base64_encode(file_get_contents($path));
            }
            return null;
        };
        
        $logoBase64 = $toBase64Image('logo.png');
        $mapIconBase64 = $toBase64Image('map-marker-2-128.png');
        $globeIconBase64 = $toBase64Image('globe-128.png');
        $phoneIconBase64 = $toBase64Image('phone-128.png');
    @endphp
    
    <!-- Define footer block before content -->
    <footer>
    <table class="footer-table">
        <tr>
            <td class="footer-left">
                @if($logoBase64)
                    <img src="data:image/png;base64,{{ $logoBase64 }}" alt="{{ $appName }}">
                @endif
            </td>

            <td class="footer-right">
                <table class="footer-right-table">
                    <tr>
                        @if($appAddress)
                            <td class="footer-item-cell">
                                <img
                                    src="data:image/png;base64,{{ $mapIconBase64 }}"
                                    class="footer-icon"
                                    alt="address"
                                >
                                <span>{{ $appAddress }}</span>
                            </td>
                        @endif

                        @if($appWebsite)
                            <td class="footer-item-cell">
                                <img
                                    src="data:image/png;base64,{{ $globeIconBase64 }}"
                                    class="footer-icon"
                                    alt="website"
                                >
                                <span>{{ str_replace(['http://', 'https://'], '', $appWebsite) }}</span>
                            </td>
                        @endif

                        @if($appPhone)
                            <td class="footer-item-cell">
                                <img
                                    src="data:image/png;base64,{{ $phoneIconBase64 }}"
                                    class="footer-icon"
                                    alt="phone"
                                >
                                <span>{{ $appPhone }}</span>
                            </td>
                        @endif
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</footer>



    <!-- Wrap the content inside a main tag -->
    <main>
        @yield('content')
    </main>
    
    @stack('scripts')
</body>

</html>
