@props([
    'id' => 'dataTable',
    'columns' => [],
    'data' => [],
    'responsive' => true,
    'hover' => true,
    'striped' => true,
    'buttons' => false,
    'searchable' => true,
    'sortable' => true,
    'paging' => true,
    'info' => true,
    'pageLength' => 10,
    'order' => [[0, 'asc']],
    'containerClass' => 'table-responsive',
    'tableClass' => '',
])

@php
    $classes = ['table'];
    if ($hover) {
        $classes[] = 'table-hover';
    }
    if ($striped) {
        $classes[] = 'table-striped';
    }
    $tableClasses = implode(' ', $classes) . ' ' . $tableClass;
@endphp

@push('styles')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    @if ($responsive)
        <link rel="stylesheet" href="{{ asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    @endif
    @if ($buttons)
        <link rel="stylesheet" href="{{ asset('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    @endif
@endpush

<div class="{{ $containerClass }}">
    <table id="{{ $id }}" class="{{ $tableClasses }}">
        @if ($columns)
            <thead>
                <tr>
                    @foreach ($columns as $column)
                        <th @if (isset($column['width'])) style="width: {{ $column['width'] }}" @endif>
                            {{ $column['title'] ?? $column }}
                        </th>
                    @endforeach
                </tr>
            </thead>
        @endif

        <tbody>
            @if ($data)
                @foreach ($data as $row)
                    <tr>
                        @foreach ($columns as $key => $column)
                            <td>
                                @if (isset($column['render']))
                                    {!! $column['render']($row) !!}
                                @else
                                    {{ is_array($column) ? $row[$column['data']] ?? '' : $row[$column] ?? '' }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            @else
                {{ $slot }}
            @endif
        </tbody>

        @if ($columns && isset($columns[0]['footer']))
            <tfoot>
                <tr>
                    @foreach ($columns as $column)
                        <th>{{ $column['footer'] ?? ($column['title'] ?? $column) }}</th>
                    @endforeach
                </tr>
            </tfoot>
        @endif
    </table>
</div>

@push('scripts')
    <!-- DataTables & Plugins -->
    <script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @if ($responsive)
        <script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
        <script src="{{ asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    @endif
    @if ($buttons)
        <script src="{{ asset('plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
        <script src="{{ asset('plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('plugins/jszip/jszip.min.js') }}"></script>
        <script src="{{ asset('plugins/pdfmake/pdfmake.min.js') }}"></script>
        <script src="{{ asset('plugins/pdfmake/vfs_fonts.js') }}"></script>
        <script src="{{ asset('plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
        <script src="{{ asset('plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
        <script src="{{ asset('plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
    @endif

    <script>
        $(document).ready(function() {
            $("#{{ $id }}").DataTable({
                "responsive": {{ $responsive ? 'true' : 'false' }},
                "lengthChange": {{ $paging ? 'true' : 'false' }},
                "autoWidth": false,
                "searching": {{ $searchable ? 'true' : 'false' }},
                "ordering": {{ $sortable ? 'true' : 'false' }},
                "info": {{ $info ? 'true' : 'false' }},
                "paging": {{ $paging ? 'true' : 'false' }},
                "pageLength": {{ $pageLength }},
                "order": {!! json_encode($order) !!},
                "language": {
                    "search": "搜尋:",
                    "lengthMenu": "顯示 _MENU_ 筆記錄",
                    "info": "顯示第 _START_ 至 _END_ 筆記錄，共 _TOTAL_ 筆",
                    "infoEmpty": "顯示第 0 至 0 筆記錄，共 0 筆",
                    "infoFiltered": "(從 _MAX_ 筆記錄中過濾)",
                    "paginate": {
                        "first": "首頁",
                        "last": "末頁",
                        "next": "下一頁",
                        "previous": "上一頁"
                    },
                    "emptyTable": "表格中沒有可用的資料"
                }
                @if ($buttons)
                    , "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
                @endif
            }) @if ($buttons)
                .buttons().container().appendTo(
                    '#{{ $id }}_wrapper .col-md-6:eq(0)')
            @endif ;
        });
    </script>
@endpush
