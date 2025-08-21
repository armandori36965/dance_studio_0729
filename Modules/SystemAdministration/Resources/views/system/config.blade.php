@extends('systemadministration::layouts.master')

@section('title', '系統配置')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>系統配置</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">首頁</a></li>
                            <li class="breadcrumb-item active">系統配置</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">配置類型</h3>
                            </div>
                            <div class="card-body p-0">
                                <ul class="nav nav-pills flex-column">
                                    @foreach ($configTypes as $key => $name)
                                        <li class="nav-item">
                                            <a class="nav-link config-type-link" href="#"
                                                data-type="{{ $key }}">
                                                {{ $name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-9">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">配置項目</h3>
                                <div class="card-tools">
                                    <button class="btn btn-primary btn-sm" id="save-all-btn">
                                        <i class="fas fa-save"></i> 儲存所有變更
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="config-content">
                                    <p class="text-muted">請選擇配置類型以查看詳細設定。</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                let currentType = '';
                let configData = {};

                // 配置類型點擊事件
                $('.config-type-link').click(function(e) {
                    e.preventDefault();
                    const type = $(this).data('type');
                    loadConfigs(type);

                    // 更新活動狀態
                    $('.config-type-link').removeClass('active');
                    $(this).addClass('active');
                });

                // 載入配置
                function loadConfigs(type) {
                    currentType = type;

                    $.ajax({
                        url: '{{ route('systemadministration.configs.getAll') }}',
                        method: 'GET',
                        data: {
                            type: type
                        },
                        success: function(response) {
                            if (response.success) {
                                configData = response.data;
                                renderConfigs();
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: '載入失敗',
                                    text: response.message
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: '載入失敗',
                                text: '無法載入配置資料'
                            });
                        }
                    });
                }

                // 渲染配置表單
                function renderConfigs() {
                    const content = $('#config-content');

                    if (configData.length === 0) {
                        content.html('<p class="text-muted">該類型暫無配置項目。</p>');
                        return;
                    }

                    let html = '<form id="config-form">';

                    configData.forEach(function(config) {
                        html += `
                <div class="form-group">
                    <label for="config_${config.key}">${config.description || config.key}</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="config_${config.key}"
                               name="${config.key}" value="${config.value}"
                               data-original="${config.value}">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="fas fa-${config.is_encrypted ? 'lock' : 'unlock'}"></i>
                            </span>
                        </div>
                    </div>
                    <small class="form-text text-muted">類型: ${config.type}</small>
                </div>
            `;
                    });

                    html += '</form>';
                    content.html(html);
                }

                // 儲存所有變更
                $('#save-all-btn').click(function() {
                    const form = $('#config-form');
                    const changedConfigs = [];

                    form.find('input[type="text"]').each(function() {
                        const input = $(this);
                        const key = input.attr('name');
                        const value = input.val();
                        const original = input.data('original');

                        if (value !== original) {
                            changedConfigs.push({
                                key,
                                value
                            });
                        }
                    });

                    if (changedConfigs.length === 0) {
                        Swal.fire({
                            icon: 'info',
                            title: '無變更',
                            text: '沒有需要儲存的變更'
                        });
                        return;
                    }

                    // 確認儲存
                    Swal.fire({
                        title: '確認儲存',
                        text: `確定要儲存 ${changedConfigs.length} 個配置變更嗎？`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: '確定',
                        cancelButtonText: '取消'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            saveConfigs(changedConfigs);
                        }
                    });
                });

                // 儲存配置
                function saveConfigs(configs) {
                    let savedCount = 0;
                    let totalCount = configs.length;

                    configs.forEach(function(config) {
                        $.ajax({
                            url: `/api/systemadministration/configs/${config.key}`,
                            method: 'PUT',
                            data: {
                                value: config.value
                            },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                savedCount++;
                                if (savedCount === totalCount) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: '儲存成功',
                                        text: `已成功儲存 ${savedCount} 個配置`
                                    }).then(() => {
                                        // 重新載入配置
                                        loadConfigs(currentType);
                                    });
                                }
                            },
                            error: function(xhr) {
                                savedCount++;
                                if (savedCount === totalCount) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: '儲存失敗',
                                        text: '部分配置儲存失敗，請檢查錯誤訊息'
                                    });
                                }
                            }
                        });
                    });
                }

                // 自動儲存（可選功能）
                let autoSaveTimer;
                $(document).on('input', '#config-form input[type="text"]', function() {
                    clearTimeout(autoSaveTimer);
                    autoSaveTimer = setTimeout(function() {
                        // 這裡可以實現自動儲存功能
                    }, 2000);
                });
            });
        </script>
    @endpush
@endsection


