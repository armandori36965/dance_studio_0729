{{-- 核心 JavaScript 庫（必須載入） --}}
<!-- jQuery -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js') }}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
    $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

{{-- 條件載入的 JavaScript 庫 --}}
@if (isset($loadChartJS) && $loadChartJS)
    <!-- ChartJS -->
    <script src="{{ asset('plugins/chart.js/Chart.min.js') }}"></script>
@endif

@if (isset($loadSparklines) && $loadSparklines)
    <!-- Sparkline -->
    <script src="{{ asset('plugins/sparklines/sparkline.js') }}"></script>
@endif

@if (isset($loadJQVMap) && $loadJQVMap)
    <!-- JQVMap -->
    <script src="{{ asset('plugins/jqvmap/jquery.vmap.min.js') }}"></script>
    <script src="{{ asset('plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
@endif

@if (isset($loadKnob) && $loadKnob)
    <!-- jQuery Knob Chart -->
    <script src="{{ asset('plugins/jquery-knob/jquery.knob.min.js') }}"></script>
@endif

@if (isset($loadDateRange) && $loadDateRange)
    <!-- daterangepicker -->
    <script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
    <script src="{{ asset('plugins/daterangepicker/daterangepicker.js') }}"></script>
@endif

@if (isset($loadTempusdominus) && $loadTempusdominus)
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="{{ asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
@endif

@if (isset($loadSummernote) && $loadSummernote)
    <!-- Summernote -->
    <script src="{{ asset('plugins/summernote/summernote-bs4.min.js') }}"></script>
@endif

@if (isset($loadOverlayScrollbars) && $loadOverlayScrollbars)
    <!-- overlayScrollbars -->
    <script src="{{ asset('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
@endif

{{-- 核心 AdminLTE 腳本（必須載入） --}}
<!-- AdminLTE App -->
<script src="{{ asset('dist/js/adminlte.js') }}"></script>

{{-- 條件載入的 AdminLTE 腳本 --}}
@if (isset($loadDemo) && $loadDemo)
    <!-- AdminLTE for demo purposes -->
    <script src="{{ asset('dist/js/demo.js') }}"></script>
@endif

@if (isset($loadDashboard) && $loadDashboard)
    <!-- AdminLTE dashboard demo (僅在需要時載入) -->
    @if (request()->routeIs('admin.dashboard'))
        <script src="{{ asset('dist/js/pages/dashboard.js') }}"></script>
    @endif
@endif

{{-- SweetAlert2（必須載入） --}}
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.4/dist/sweetalert2.all.min.js"></script>

{{-- 效能優化組件 --}}
@include('shared::components.scripts.optimized-loader')

{{-- 核心功能組件 --}}
@include('shared::components.scripts.sweetalert-init')
@include('shared::components.scripts.logout-handler')
@include('shared::components.scripts.sidebar-hover')
