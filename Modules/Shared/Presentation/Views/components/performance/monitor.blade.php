{{-- 效能監控組件 --}}
<script>
    // 效能監控
    class PerformanceMonitor {
        constructor() {
            this.startTime = performance.now();
            this.metrics = {};
            this.init();
        }

        init() {
            // 監控頁面載入時間
            window.addEventListener('load', () => {
                this.metrics.pageLoadTime = performance.now() - this.startTime;
                this.logMetrics();
            });

            // 監控 DOM 載入時間
            document.addEventListener('DOMContentLoaded', () => {
                this.metrics.domLoadTime = performance.now() - this.startTime;
            });

            // 監控組件載入時間
            this.monitorComponentLoad();
        }

        monitorComponentLoad() {
            // 監控組件載入時間
            const observer = new PerformanceObserver((list) => {
                for (const entry of list.getEntries()) {
                    if (entry.entryType === 'navigation') {
                        this.metrics.navigationTime = entry.loadEventEnd - entry.loadEventStart;
                    }
                }
            });
            observer.observe({
                entryTypes: ['navigation']
            });
        }

        logMetrics() {
            console.group('🚀 效能監控報告');
            console.log('頁面載入時間:', this.metrics.pageLoadTime?.toFixed(2), 'ms');
            console.log('DOM 載入時間:', this.metrics.domLoadTime?.toFixed(2), 'ms');
            console.log('導航時間:', this.metrics.navigationTime?.toFixed(2), 'ms');
            console.log('記憶體使用:', this.getMemoryUsage());
            console.groupEnd();
        }

        getMemoryUsage() {
            if (performance.memory) {
                return {
                    used: Math.round(performance.memory.usedJSHeapSize / 1048576 * 100) / 100 + ' MB',
                    total: Math.round(performance.memory.totalJSHeapSize / 1048576 * 100) / 100 + ' MB'
                };
            }
            return '不支援記憶體監控';
        }
    }

    // 初始化效能監控
    const performanceMonitor = new PerformanceMonitor();
</script>
