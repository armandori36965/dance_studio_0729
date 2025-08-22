<!-- 登出功能 -->
<script>
    // 登出確認函數
    function confirmLogout() {
        Swal.fire({
            title: '確認登出',
            text: '您確定要登出系統嗎？',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: '確定登出',
            cancelButtonText: '取消'
        }).then((result) => {
            if (result.isConfirmed) {
                logout();
            }
        });
    }

    // 執行登出
    function logout() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        if (!csrfToken) {
            Swal.fire({
                title: '錯誤',
                text: '無法獲取安全令牌，請重新整理頁面後再試',
                icon: 'error'
            });
            return;
        }

        Swal.fire({
            title: '登出中...',
            text: '請稍候',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch('{{ route('logout') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (response.ok) {
                    // 登出成功，直接跳轉到登入頁面
                    window.location.href = '{{ route('login') }}';
                } else {
                    // 登出失敗
                    Swal.fire({
                        title: '登出失敗',
                        text: '請稍後再試',
                        icon: 'error'
                    });
                }
            })
            .catch(error => {
                console.error('登出錯誤:', error);
                Swal.fire({
                    title: '登出失敗',
                    text: '網路錯誤，請稍後再試',
                    icon: 'error'
                });
            });
    }
</script>
