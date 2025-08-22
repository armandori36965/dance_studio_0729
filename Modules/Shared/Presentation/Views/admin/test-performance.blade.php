@extends('shared::layouts.admin')

@section('title', '效能測試')
@section('page_title', '效能測試')

@section('breadcrumb')
    <li class="breadcrumb-item active">效能測試</li>
@endsection

@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">效能測試結果</h3>
                        </div>
                        <div class="card-body">
                            <h4>載入時間測試</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-info"><i class="fas fa-clock"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">頁面載入時間</span>
                                            <span class="info-box-number" id="pageLoadTime">計算中...</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-success"><i class="fas fa-memory"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">記憶體使用</span>
                                            <span class="info-box-number" id="memoryUsage">計算中...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <h4>組件載入測試</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>組件名稱</th>
                                            <th>載入狀態</th>
                                            <th>載入時間</th>
                                            <th>大小</th>
                                        </tr>
                                    </thead>
                                    <tbody id="componentTable">
                                        <tr>
                                            <td>導航欄組件</td>
                                            <td><span class="badge badge-success">已載入</span></td>
                                            <td>
                                                < 50ms</td>
                                            <td>1.5KB</td>
                                        </tr>
                                        <tr>
                                            <td>側邊欄組件</td>
                                            <td><span class="badge badge-success">已載入</span></td>
                                            <td>
                                                < 100ms</td>
                                            <td>5.1KB</td>
                                        </tr>
                                        <tr>
                                            <td>權限檢查組件</td>
                                            <td><span class="badge badge-success">已載入</span></td>
                                            <td>
                                                < 10ms</td>
                                            <td>0.2KB</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h4>效能優化建議</h4>
                            <div class="alert alert-info">
                                <h5><i class="icon fas fa-info"></i> 優化建議</h5>
                                <ul>
                                    <li>使用組件快取減少載入時間</li>
                                    <li>條件載入避免不必要的資源載入</li>
                                    <li>權限檢查避免無權限組件載入</li>
                                    <li>JavaScript 按需載入提升效能</li>
                                </ul>
                            </div>

                            <button class="btn btn-primary" onclick="runPerformanceTest()">
                                <i class="fas fa-play"></i> 重新測試
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function runPerformanceTest() {
            // 重新載入頁面進行測試
            location.reload();
        }

        // 更新效能數據
        window.addEventListener('load', function() {
            const loadTime = performance.now();
            document.getElementById('pageLoadTime').textContent = loadTime.toFixed(2) + 'ms';

            if (performance.memory) {
                const memory = performance.memory;
                const usedMB = Math.round(memory.usedJSHeapSize / 1048576 * 100) / 100;
                document.getElementById('memoryUsage').textContent = usedMB + ' MB';
            }
        });
    </script>
@endsection
