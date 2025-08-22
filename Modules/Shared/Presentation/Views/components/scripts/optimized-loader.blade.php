{{-- JavaScript 載入優化組件 --}}
<script>
    // 效能監控
    const startTime = performance.now();

    // 動態載入 JavaScript
    function loadScript(src, callback) {
        const script = document.createElement('script');
        script.src = src;
        script.onload = callback;
        script.onerror = function() {
            console.error('Failed to load script:', src);
        };
        document.head.appendChild(script);
    }

    // 條件載入腳本
    @if (isset($loadChartJS) && $loadChartJS)
        loadScript('{{ asset('plugins/chart.js/Chart.min.js') }}', function() {
            console.log('Chart.js loaded');
        });
    @endif

    @if (isset($loadFullCalendar) && $loadFullCalendar)
        loadScript('{{ asset('plugins/fullcalendar/main.js') }}', function() {
            console.log('FullCalendar loaded');
        });
    @endif

    // 效能監控結束
    window.addEventListener('load', function() {
        const endTime = performance.now();
        console.log('Page load time:', endTime - startTime, 'ms');
    });
</script>
