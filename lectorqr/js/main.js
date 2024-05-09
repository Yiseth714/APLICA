import QrScanner from "./qr-scanner.min.js";

const qrScanner = new QrScanner(
  document.getElementById("preview"),
  (result) => {
    qrScanner.stop();
    sendDataToBackend(result.data);
  },
  {
    highlightScanRegion: true,
    highlightCodeOutline: true,
  }
);

function sendDataToBackend(identification) {
  const formData = new FormData();
  formData.append("cod", identification);
  fetch("lol.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.text())
    .then((data) => {
      if (data === "mal") {
        alert("La persona con esta identificación no se encuentra registrada");
        location.reload()
        return
      }

      window.location.href = "resultado.php?id=" + identification;
    });
}
qrScanner.start();
