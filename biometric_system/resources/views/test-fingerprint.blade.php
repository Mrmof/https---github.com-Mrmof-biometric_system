<!DOCTYPE html>
<html>
<head>
    <title>DigitalPersona Fingerprint Test</title>
    <meta charset="UTF-8">
    <script src="/modules/websdk/index.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            if (!window.DigitalPersona || !DigitalPersona.Devices) {
                document.getElementById("status").textContent = "DigitalPersona SDK failed to load.";
                return;
            }

            const reader = new DigitalPersona.Devices.FingerprintReader();

            reader.on("DeviceConnected", () => {
                document.getElementById("status").textContent = "Scanner connected.";
            });

            reader.on("DeviceDisconnected", () => {
                document.getElementById("status").textContent = "Scanner disconnected.";
            });

            reader.on("SamplesAcquired", (event) => {
                document.getElementById("status").textContent = "Sample Acquired!";
                console.log("Sample data:", event.samples[0]);
            });

            reader.on("ErrorOccurred", (event) => {
                document.getElementById("status").textContent = "Error: " + event.message;
                console.error("SDK Error:", event);
            });

            reader.startAcquisition(DigitalPersona.Devices.SampleFormat.Intermediate)
                .catch(err => {
                    document.getElementById("status").textContent = "Start failed: " + err.message;
                });
        });
    </script>
</head>
<body>
    <h2>DigitalPersona Fingerprint Test Page</h2>
    <p id="status">Loading...</p>
</body>
</html>
