function createPosQrisCamera(onPhotoChange) {
    const find = id => document.getElementById(id);
    const video = find('qrisCameraVideo');
    const preview = find('qrisCameraPhoto');
    const status = find('qrisCameraStatus');
    const activate = find('qrisCameraStart');
    const capture = find('qrisCameraCapture');
    const retake = find('qrisCameraRetake');
    const instruction = 'Ambil foto bukti dari kamera untuk menyimpan transaksi QRIS.';
    let stream = null;
    let photo = '';
    let attempt = 0;
    let opening = false;

    function canCapture() {
        return stream?.getVideoTracks().some(track => track.readyState === 'live')
            && video.readyState >= 2 && video.videoWidth > 0 && video.videoHeight > 0;
    }

    function render() {
        video.hidden = !stream;
        preview.hidden = !photo;
        activate.hidden = !!stream || !!photo;
        activate.disabled = opening;
        capture.hidden = !stream;
        capture.disabled = !canCapture();
        retake.hidden = !photo;
    }

    function stop() {
        attempt++;
        opening = false;
        const previous = stream;
        stream = null;
        video.srcObject = null;
        previous?.getTracks().forEach(track => track.stop());
    }

    function reset() {
        stop();
        photo = '';
        preview.removeAttribute('src');
        status.textContent = instruction;
        render();
        onPhotoChange();
    }

    async function start() {
        reset();
        if (!window.isSecureContext || !navigator.mediaDevices?.getUserMedia) {
            status.textContent = 'Kamera tidak tersedia. Gunakan HTTPS di HP atau pilih Tunai.';
            return;
        }
        const current = ++attempt;
        opening = true;
        status.textContent = 'Meminta akses kamera…';
        render();
        try {
            const media = await navigator.mediaDevices.getUserMedia({
                audio: false,
                video: {facingMode: {ideal: 'environment'}, width: {ideal: 1600}},
            });
            if (current !== attempt) {
                media.getTracks().forEach(track => track.stop());
                return;
            }
            stream = media;
            for (const track of media.getVideoTracks()) {
                track.addEventListener('ended', () => {
                    if (stream !== media) return;
                    reset();
                    status.textContent = 'Kamera terputus. Aktifkan kembali atau pilih Tunai.';
                });
            }
            video.srcObject = media;
            status.textContent = 'Arahkan kamera ke bukti pembayaran, lalu ambil foto.';
            render();
            await video.play();
        } catch (error) {
            if (current !== attempt) return;
            stop();
            status.textContent = error.name === 'NotAllowedError' || error.name === 'SecurityError'
                ? 'Izin kamera ditolak. Izinkan kamera di pengaturan browser, lalu coba lagi atau pilih Tunai.'
                : 'Kamera tidak dapat digunakan. Periksa kamera, lalu coba lagi atau pilih Tunai.';
        } finally {
            if (current === attempt) opening = false;
            render();
        }
    }

    for (const event of ['loadeddata', 'playing', 'emptied']) {
        video.addEventListener(event, render);
    }
    activate.addEventListener('click', start);
    retake.addEventListener('click', start);
    capture.addEventListener('click', () => {
        if (!canCapture()) return;
        const scale = Math.min(1, 1600 / Math.max(video.videoWidth, video.videoHeight));
        const canvas = document.createElement('canvas');
        canvas.width = Math.max(1, Math.round(video.videoWidth * scale));
        canvas.height = Math.max(1, Math.round(video.videoHeight * scale));
        try {
            canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
            let image = canvas.toDataURL('image/jpeg', 0.86);
            // Keep the captured draft small enough to retry from the same tab after a reload.
            const draftLimit = 2 * 1024 * 1024;
            if (image.length > draftLimit) image = canvas.toDataURL('image/jpeg', 0.62);
            if (!image.startsWith('data:image/jpeg;base64,') || image.length > draftLimit) {
                throw new Error('Foto tidak dapat disiapkan.');
            }
            photo = image;
            preview.src = photo;
            stop();
            status.textContent = 'Foto sudah diambil. Periksa hasilnya atau pilih Foto Ulang.';
            render();
            onPhotoChange();
        } catch {
            status.textContent = 'Foto tidak dapat disiapkan. Coba ambil foto lagi.';
        }
    });
    window.addEventListener('pagehide', reset);

    return {reset, get photo() { return photo; }};
}
