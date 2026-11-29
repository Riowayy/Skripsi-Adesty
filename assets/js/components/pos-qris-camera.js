function createPosQrisCamera(onPhotoChange) {
    const find = id => document.getElementById(id);
    const dialog = find('qrisCameraDialog');
    const stage = find('qrisCameraStage');
    const video = find('qrisCameraVideo');
    const review = find('qrisCameraReview');
    const thumbnail = find('qrisCameraPhoto');
    const status = find('qrisCameraStatus');
    const open = find('qrisCameraStart');
    const cancel = find('qrisCameraCancel');
    const capture = find('qrisCameraCapture');
    const retry = find('qrisCameraRetry');
    const retake = find('qrisCameraRetake');
    const usePhoto = find('qrisCameraUse');
    const touchDevice = window.matchMedia('(hover: none) and (pointer: coarse)');
    const orientation = window.screen.orientation;
    let stream = null;
    let photo = '';
    let candidate = '';
    let attempt = 0;
    let opening = false;
    let dialogRevision = 0;
    let orientationLockRequested = false;

    function canCapture() {
        return stream?.getVideoTracks().some(track => track.readyState === 'live')
            && video.readyState >= 2 && video.videoWidth > 0 && video.videoHeight > 0;
    }

    function render() {
        video.hidden = !stream;
        review.hidden = !candidate;
        capture.hidden = !stream;
        capture.disabled = !canCapture();
        retry.hidden = opening || !!stream || !!candidate;
        retake.hidden = !candidate;
        usePhoto.hidden = !candidate;
    }

    function stop() {
        attempt++;
        opening = false;
        const previous = stream;
        stream = null;
        video.srcObject = null;
        previous?.getTracks().forEach(track => track.stop());
    }

    function exitCameraFullscreen() {
        if (document.fullscreenElement === stage) {
            document.exitFullscreen().catch(() => {});
        }
    }

    async function enterCameraFullscreen(revision) {
        if (!document.fullscreenEnabled || document.fullscreenElement || !stage.requestFullscreen) return;
        try {
            await stage.requestFullscreen({navigationUI: 'hide'});
            if (!dialog.open) {
                exitCameraFullscreen();
                return;
            }
            if (revision === dialogRevision && touchDevice.matches && orientation?.lock) {
                orientationLockRequested = true;
                await orientation.lock('portrait');
            }
        } catch {
            // The viewport dialog and manual rotation remain available.
        }
    }

    async function tryRestoreLandscape() {
        orientationLockRequested = true;
        let timeout;
        try {
            // Leave fullscreen promptly even if the browser leaves the orientation request pending.
            await Promise.race([
                orientation.lock('landscape'),
                new Promise(resolve => { timeout = window.setTimeout(resolve, 500); }),
            ]);
        } catch {
            // If portrait persists, the POS overlay asks for manual rotation.
        } finally {
            window.clearTimeout(timeout);
        }
    }

    async function closeCamera(restoreLandscape = false) {
        if (!dialog.open || dialog.hasAttribute('data-closing')) return;
        dialog.dataset.closing = '';
        dialogRevision++;
        stop();
        candidate = '';
        review.removeAttribute('src');
        status.textContent = 'Kembali ke POS…';
        render();
        if (restoreLandscape && document.fullscreenElement === stage && touchDevice.matches && orientation?.lock) {
            await tryRestoreLandscape();
        }
        if (orientationLockRequested) {
            orientationLockRequested = false;
            try {
                orientation.unlock?.();
            } catch {
                // Exiting native fullscreen also releases its orientation lock.
            }
        }
        exitCameraFullscreen();
        dialog.close();
        dialog.removeAttribute('data-closing');
    }

    function setPhoto(image) {
        photo = image;
        if (image) thumbnail.src = image;
        else thumbnail.removeAttribute('src');
        thumbnail.hidden = !image;
        open.textContent = image ? 'Ganti Foto' : 'Ambil Foto';
        onPhotoChange();
    }

    function reset() {
        closeCamera();
        setPhoto('');
    }

    function cameraError(message) {
        stop();
        status.textContent = message;
        render();
        retry.focus();
    }

    async function start() {
        candidate = '';
        review.removeAttribute('src');
        cancel.focus();
        if (!window.isSecureContext || !navigator.mediaDevices?.getUserMedia) {
            cameraError('Kamera tidak tersedia. Buka POS melalui HTTPS di HP atau pilih Tunai.');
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
                    cameraError('Kamera terputus. Coba lagi atau pilih Tunai.');
                });
            }
            video.srcObject = media;
            status.textContent = 'Arahkan kamera ke bukti pembayaran, lalu jepret.';
            render();
            await video.play();
        } catch (error) {
            if (current !== attempt) return;
            cameraError(error.name === 'NotAllowedError' || error.name === 'SecurityError'
                ? 'Izin kamera ditolak. Izinkan kamera di pengaturan browser, lalu coba lagi atau pilih Tunai.'
                : 'Kamera tidak dapat digunakan. Periksa kamera, lalu coba lagi atau pilih Tunai.');
        } finally {
            if (current === attempt) opening = false;
            render();
        }
    }

    for (const event of ['loadeddata', 'playing', 'emptied']) {
        video.addEventListener(event, render);
    }
    open.addEventListener('click', () => {
        dialog.showModal();
        enterCameraFullscreen(++dialogRevision);
        start();
    });
    cancel.addEventListener('click', () => closeCamera(true));
    dialog.addEventListener('cancel', event => {
        event.preventDefault();
        closeCamera(true);
    });
    retry.addEventListener('click', start);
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
            candidate = image;
            review.src = image;
            stop();
            status.textContent = 'Periksa hasil jepretan sebelum menggunakan foto.';
            render();
            usePhoto.focus();
        } catch {
            status.textContent = 'Foto tidak dapat disiapkan. Coba ambil foto lagi.';
        }
    });
    usePhoto.addEventListener('click', () => {
        if (!candidate) return;
        setPhoto(candidate);
        closeCamera(true);
    });
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) closeCamera();
    });
    window.addEventListener('pagehide', () => closeCamera());

    return {reset, get photo() { return photo; }};
}
