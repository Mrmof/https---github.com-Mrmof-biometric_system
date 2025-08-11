<!DOCTYPE html>
<html>
<head>
  <title>Fingerprint Capture</title>
</head>
<body>
  <h1>Fingerprint Demo</h1>
  <button id="capture">Start Capture</button>
  <pre id="output"></pre>

  <!-- Required scripts -->
  <script src="{{ asset('js/scripts/es6-shim.js') }}"></script>
  <script src="{{ asset('js/scripts/fingerprint.sdk.min.js') }}"></script>
  <script src="{{ asset('js/scripts/websdk.client.bundle.min.js') }}"></script>
  <script src="{{ asset('js/lib/jquery.min.js')}}"></script>
    <script src="{{ asset('js/lib/bootstrap.min.js')}}"></script>

  <script>
    const output = document.getElementById("output");

    document.getElementById("capture").addEventListener("click", async () => {
      try {
        const reader = new Fingerprint.WebApi();

        reader.onSamplesAcquired = function (event) {
          const sample = event.samples;
          output.textContent = "Sample captured:\n" + sample;
          reader.stopAcquisition();
        };

        reader.onDeviceConnected = function (event) {
          console.log("Device connected:", event.deviceUid);
        };

        reader.onErrorOccurred = function (event) {
          console.error("Error occurred:", event.error);
        };

        await reader.startAcquisition(Fingerprint.SampleFormat.PngImage);
        output.textContent = "Waiting for fingerprint...";

      } catch (err) {
        output.textContent = "Error: " + err.message;
      }
    });
  </script>
</body>
</html>
