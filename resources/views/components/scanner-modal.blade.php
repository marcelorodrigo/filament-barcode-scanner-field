<div
    x-load-js="['https://unpkg.com/html5-qrcode@2.3.9/html5-qrcode.min.js']"
    data-dispatch="barcode-scanner"
    x-on:barcode-scanner-js.window="startCamera()"
    x-on:modal-closed.window="stopScanning()"
    x-data="{
        html5QrcodeScanner: null,
        inputId: '{{ $id }}',
        statePath: '{{ $statePath }}',
        isFieldLocked() {
            const input = document.getElementById(this.inputId);
            return !input || input.disabled || input.readOnly;
        },
        stopScanning() {
            if (!this.html5QrcodeScanner) {
                return;
            }
            this.html5QrcodeScanner.pause();
            this.html5QrcodeScanner.clear();
            this.html5QrcodeScanner = null;
        },
        onScanSuccess(decodedText) {
            if (this.isFieldLocked()) {
                this.stopScanning();
                return;
            }
            $wire.set(this.statePath, decodedText);
            this.stopScanning();
            const modal = this.$root.closest('.fi-modal');
            if (modal) {
                $dispatch('close-modal', { id: modal.id });
            }
        },
        startCamera() {
            if (this.html5QrcodeScanner || this.isFieldLocked() || typeof Html5QrcodeScanner === 'undefined') {
                return;
            }
            this.html5QrcodeScanner = new Html5QrcodeScanner('reader-{{ $id }}', { fps: 10, qrbox: {width: 250, height: 250} }, false);
            this.html5QrcodeScanner.render(this.onScanSuccess.bind(this));
        }
    }"
>
    <div id="reader-{{ $id }}" width="600px" height="600px"></div>
</div>
