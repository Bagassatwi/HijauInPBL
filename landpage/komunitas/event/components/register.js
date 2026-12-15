document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('click', async function (event) {
        const button = event.target.closest('.event-register-btn');
        if (!button) {
            return;
        }

        const originalText = button.innerText;
        button.disabled = true;
        button.innerText = 'Memproses...';

        try {
            const response = await fetch('/dashboard/komunitas/services/join_event.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    event_id: button.dataset.eventId
                })
            });
            const result = await response.json();
            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Pendaftaran kegiatan gagal.');
            }
            alert(result.message || 'Anda berhasil mendaftar kegiatan.');
            window.location.reload();
        } catch (error) {
            alert(error.message || 'Pendaftaran kegiatan gagal. Silakan coba lagi.');
            button.disabled = false;
            button.innerText = originalText;
        }
    });
});
