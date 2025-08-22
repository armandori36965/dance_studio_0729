{{-- CSS 載入優化組件 --}}
@if (isset($loadTempusdominus) && $loadTempusdominus)
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="{{ asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
@endif

@if (isset($loadJQVMap) && $loadJQVMap)
    <!-- JQVMap -->
    <link rel="stylesheet" href="{{ asset('plugins/jqvmap/jqvmap.min.css') }}">
@endif

@if (isset($loadDateRange) && $loadDateRange)
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{ asset('plugins/daterangepicker/daterangepicker.css') }}">
@endif

@if (isset($loadSummernote) && $loadSummernote)
    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('plugins/summernote/summernote-bs4.min.css') }}">
@endif

@if (isset($loadOverlayScrollbars) && $loadOverlayScrollbars)
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
@endif

@if (isset($loadIcheck) && $loadIcheck)
    <!-- iCheck -->
    <link rel="stylesheet" href="{{ asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
@endif
