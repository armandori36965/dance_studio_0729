<!-- SweetAlert2 初始化 -->
<script>
    // SweetAlert2 混入和輔助函數
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    // 成功提示
    function showSuccess(message) {
        Toast.fire({
            icon: 'success',
            title: message
        });
    }

    // 錯誤提示
    function showError(message) {
        Toast.fire({
            icon: 'error',
            title: message
        });
    }

    // 警告提示
    function showWarning(message) {
        Toast.fire({
            icon: 'warning',
            title: message
        });
    }

    // 資訊提示
    function showInfo(message) {
        Toast.fire({
            icon: 'info',
            title: message
        });
    }

    // 確認刪除
    function confirmDelete(message = '確定要刪除嗎？') {
        return Swal.fire({
            title: '確認刪除',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '確定刪除',
            cancelButtonText: '取消'
        });
    }
</script>
