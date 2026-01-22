{{-- Basic static files that always should be loaded --}}
<link rel="preload" href="/css/notyf.min.css?{{ time() }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="/css/notyf.min.css?{{ time() }}"></noscript>

{{--
    Toastr has been replaced by Notyf, but keeping it here for backwards compatibility.
    <link rel="preload" href="/css/toastr.css?{{ time() }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="/css/toastr.css?{{ time() }}"></noscript>
--}}

<link rel="preload" href="https://cdn.vacso.cloud/site-icons/css/veloxi.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://cdn.vacso.cloud/site-icons/css/veloxi.min.css"></noscript>



@if (env('APP_ENV') == 'local' || env('APP_ENV') == 'development')
    {{-- Load unminified version of files on development so its easier to do edits --}}
    <link rel="preload" href="/css/account.css?{{ time() }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="/css/account.css?{{ time() }}"></noscript>

    <link rel="preload" href="/css/blocks.css?{{ time() }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="/css/blocks.css?{{ time() }}"></noscript>

    <link rel="preload" href="/css/fonts.css?{{ time() }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="/css/fonts.css?{{ time() }}"></noscript>

    <link rel="stylesheet" href="/css/core.css?{{ time() }}">
@else
    {{-- Load minified version of files so its faster and a less size --}}
    <link rel="preload" href="/css/account.min.css?{{ time() }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="/css/account.min.css?{{ time() }}"></noscript>

    <link rel="preload" href="/css/blocks.min.css?{{ time() }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="/css/blocks.min.css?{{ time() }}"></noscript>

    <link rel="preload" href="/css/fonts.min.css?{{ time() }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="/css/fonts.min.css?{{ time() }}"></noscript>

    <link rel="stylesheet" href="/css/core.min.css?{{ time() }}">
@endif

<link rel="icon" type="image/x-icon" href="/images/logos/logo.svg">
