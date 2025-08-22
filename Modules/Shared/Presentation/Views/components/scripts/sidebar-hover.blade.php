<!-- 側邊欄 hover 功能初始化 -->
<script>
    $(function() {
        // 初始化 AdminLTE 的 PushMenu，啟用滑鼠 hover 展開功能
        $('[data-widget="pushmenu"]').PushMenu({
            autoCollapseSize: 992,
            expandOnHover: true
        });

        // 調試側邊欄功能
        console.log('側邊欄 hover 功能已初始化');
    });
</script>
