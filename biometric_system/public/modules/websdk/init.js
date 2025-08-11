// public/modules/websdk/init.js
import { FingerprintReader, SampleFormat } from './index.js';

const reader = new FingerprintReader();

const status = document.getElementById("status");
const clientError = document.getElementById("clientError");

reader.on("DeviceConnected", () => {
    status.textContent = "Scanner connected.";
});

reader.on("DeviceDisconnected", () => {
    status.textContent = "Scanner disconnected.";
});

reader.on("SamplesAcquired", () => {
    status.textContent = "Fingerprint sample acquired!";
});

reader.on("ErrorOccurred", (event) => {
    status.textContent = "Error: " + event.message;
    if (event.message.includes("WebSocket")) {
        clientError.style.display = "block";
    }
});

try {
    await reader.startAcquisition(SampleFormat.Intermediate);
} catch (err) {
    status.textContent = "Acquisition failed: " + err.message;
}
