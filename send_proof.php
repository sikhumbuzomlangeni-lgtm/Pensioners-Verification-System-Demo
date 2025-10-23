<?php
session_start();
include("connection.php");


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pensioner') {
  header("Location: login.php?error=Access denied");
  exit();
}

$national_id = $_SESSION['national_id'];
$name = $_SESSION['name'];


$stmt = $conn->prepare("SELECT submitted_at FROM proof_of_life WHERE national_id = ?");
$stmt->bind_param("s", $national_id);
$stmt->execute();
$result = $stmt->get_result();
$cooldown = false;

if ($row = $result->fetch_assoc()) {
  $last = strtotime($row['submitted_at']);
  if (time() - $last < 86400) {
    $cooldown = true;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Send Proof of Life</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .camera-box {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      text-align: center;
      width: 400px;
    }
    video, canvas, img {
      width: 300px;
      height: 225px;
      border: 1px solid #ccc;
      margin-bottom: 10px;
    }
    button, input[type="submit"] {
      padding: 10px 20px;
      margin: 5px;
      font-weight: bold;
      cursor: pointer;
      border: none;
      border-radius: 5px;
      background: #0ef;
      color: #000;
    }
    button:hover, input[type="submit"]:hover {
      background: #00c3ff;
    }
    .message {
      color: red;
      font-weight: bold;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <div class="camera-box">
    <h2>Proof of Life for <?= htmlspecialchars($name) ?></h2>

    <?php if ($cooldown): ?>
      <p class="message">You already submitted proof in the last 24 hours.</p>
    <?php else: ?>
      <video id="video" autoplay></video><br>
      <button onclick="capture()">Capture Selfie</button>
      <canvas id="canvas" width="300" height="225" style="display:none;"></canvas><br>
      <img id="preview" style="display:none;"><br>

      <form method="POST" action="send_proof_process.php">
        <input type="hidden" name="national_id" value="<?= htmlspecialchars($national_id) ?>">
        <input type="hidden" name="image_data" id="image_data">
        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">
        <input type="submit" value="Submit Proof">
      </form>
    <?php endif; ?>
  </div>

  <script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const imageDataInput = document.getElementById('image_data');
    const preview = document.getElementById('preview');

    navigator.mediaDevices.getUserMedia({ video: true })
      .then(stream => {
        video.srcObject = stream;
      })
      .catch(err => {
        alert("Camera access denied or unavailable.");
        console.error(err);
      });

    function capture() {
      canvas.style.display = 'block';
      const context = canvas.getContext('2d');
      context.drawImage(video, 0, 0, canvas.width, canvas.height);
      const imageData = canvas.toDataURL('image/png');
      imageDataInput.value = imageData;
      preview.src = imageData;
      preview.style.display = 'block';
    }

    
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(function(position) {
        document.getElementById('latitude').value = position.coords.latitude;
        document.getElementById('longitude').value = position.coords.longitude;
      });
    }
  </script>
</body>
</html>
