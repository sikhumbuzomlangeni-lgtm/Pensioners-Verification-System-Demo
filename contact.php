<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Support – Proof of Life System</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f0f4f8;
      color: #333;
    }
    .header {
      background-color: #004466;
      color: #fff;
      padding: 30px 20px;
      text-align: center;
    }
    .header h1 {
      margin: 0;
      font-size: 26px;
    }
    .container {
      max-width: 700px;
      margin: 40px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
      color: #004466;
      margin-bottom: 20px;
    }
    form input[type="text"],
    form input[type="email"],
    form textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 16px;
    }
    form textarea {
      resize: vertical;
      height: 120px;
    }
    form input[type="submit"] {
      width: 100%;
      padding: 12px;
      background-color: #0077b6;
      color: #fff;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    form input[type="submit"]:hover {
      background-color: #005f8a;
    }
    .contact-info {
      margin-top: 30px;
      background-color: #e6f2ff;
      padding: 20px;
      border-left: 5px solid #0077b6;
      border-radius: 5px;
    }
    .footer {
      text-align: center;
      margin-top: 40px;
      font-size: 0.9em;
      color: #777;
    }
  </style>
</head>
<body>

  <div class="header">
    <h1>Contact Support</h1>
  </div>

  <div class="container">
    <h2>Need Assistance?</h2>
    <p>If you're experiencing issues with the Proof of Life Verification System, please fill out the form below and our support team will get back to you as soon as possible.</p>

    <form method="POST" action="send_support_request.php">
      <input type="text" name="name" placeholder="Your Full Name" required>
      <input type="email" name="email" placeholder="Your Email Address" required>
      <input type="text" name="subject" placeholder="Subject" required>
      <textarea name="message" placeholder="Describe your issue or question..." required></textarea>
      <input type="submit" value="Submit Request">
    </form>

    <div class="contact-info">
      <p><strong>📞 MOPADO Office Helpdesk</strong></p>
      <p>Phone: +268 2505 7033</p>
      <p>Email: support@mopado.co.sz</p>
      <p>Office Hours: Monday to Friday, 8:00 AM – 4:30 PM</p>
    </div>

    <div class="footer">
      &copy; <?= date("Y") ?> MOPADO Verification System – Eswatini
    </div>
  </div>

</body>
</html>
