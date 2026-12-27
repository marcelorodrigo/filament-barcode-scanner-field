<div
    x-load-js="['https://unpkg.com/html5-qrcode@2.3.9/html5-qrcode.min.js']"
    data-dispatch="barcode-scanner"
    x-on:barcode-scanner-js.window="startCamera()"
    x-on:modal-closed.window="if ($event.detail.id === modalId) stopScanning()"
    x-data="{
        html5QrcodeScanner: null,
        cleanupPromise: null,
        modalId: null,
        starting: false,
        startToken: 0,
        destroyed: false,
        inputId: '{{ $id }}',
        statePath: '{{ $statePath }}',
        init() {
            this.modalId = this.$root.closest('.fi-modal')?.id ?? null;
        },
        destroy() {
            this.destroyed = true;
            this.stopScanning();
        },
        isFieldLocked() {
            const input = document.getElementById(this.inputId);
            return !input || input.disabled || input.readOnly;
        },
        async stopScanning() {
            this.startToken++;
            const scanner = this.html5QrcodeScanner;
            if (!scanner) {
                return this.cleanupPromise;
            }
            this.html5QrcodeScanner = null;
            this.cleanupPromise = (async () => {
                try {
                    scanner.pause();
                } catch {
                    // pause() throws when the scanner is not actively scanning
                }
                try {
                    await scanner.clear();
                } catch {
                    // clear() throws when the camera never started
                }
            })();
            await this.cleanupPromise;
        },
        onScanSuccess(decodedText) {
            if (this.isFieldLocked()) {
                this.stopScanning();
                return;
            }
            $wire.set(this.statePath, decodedText);
            if (this.modalId) {
                $dispatch('close-modal', { id: this.modalId });
            } else {
                this.stopScanning();
            }
        },
        async startCamera() {
            if (this.starting || this.destroyed || this.html5QrcodeScanner || this.isFieldLocked() || typeof Html5QrcodeScanner === 'undefined') {
                return;
            }
            this.starting = true;
            const token = ++this.startToken;
            try {
                await this.cleanupPromise;
                if (token !== this.startToken || this.html5QrcodeScanner || this.isFieldLocked() || !this.$root.isConnected) {
                    return;
                }
                this.html5QrcodeScanner = new Html5QrcodeScanner('reader-{{ $id }}', { fps: {{ $fps }}, qrbox: { width: {{ $qrbox['width'] }}, height: {{ $qrbox['height'] }} } }, false);
                this.html5QrcodeScanner.render(this.onScanSuccess.bind(this));
            } finally {
                this.starting = false;
            }
        }
    }"
>
    <div id="reader-{{ $id }}" width="600px" height="600px"></div>
</div>
