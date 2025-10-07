<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us | MysticBrush Studio</title>

  <link rel="stylesheet" href="style.css">
  <script src="script.js"></script>
</head>
<body>

  <?php
  // PHP Form Handling
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $name = $_POST['name'];
      $email = $_POST['email'];
      $phone = $_POST['phone'];
      $subject = $_POST['subject'];
      $message = $_POST['message'];

      // Simple confirmation (you can store data in file or DB if needed)
      echo "<div style='text-align:center; color:green; font-weight:bold;'>✅ Form Submitted Successfully!</div>";
      echo "<div style='text-align:center;'>
              <p><b>Name:</b> $name</p>
              <p><b>Email:</b> $email</p>
              <p><b>Phone:</b> $phone</p>
              <p><b>Subject:</b> $subject</p>
              <p><b>Message:</b> $message</p>
            </div><hr>";
  }
  ?>

  <!-- Header -->
  <table width="100%" cellpadding="10">
    <tr>
      <td align="center">
        <h1>📞 Contact MysticBrush Studio</h1>
        <p><em>We're here to help you unleash your inner artist</em></p>
      </td>
    </tr>
  </table>

  <!-- Navigation -->
  <table width="100%" cellpadding="10" border="1">
    <tr>
      <td align="center">
        <a href="index.html">Home</a> |
        <a href="about.html">About Us</a> |
        <a href="courses.html">Courses</a> |
        <a href="admission.html">Admission</a> |
        <a href="contact.php"><b>Contact</b></a>
      </td>
    </tr>
  </table>

  <br>

  <!-- Contact Form Section -->
  <h2 align="center">📬 Send Us a Message</h2>
  <form action="contact.php" method="post">
    <table align="center" cellpadding="8" border="0">
      <tr>
        <td>Your Name:</td>
        <td><input type="text" name="name" required></td>
      </tr>
      <tr>
        <td>Your Email:</td>
        <td><input type="email" name="email" required></td>
      </tr>
      <tr>
        <td>Phone Number:</td>
        <td><input type="tel" name="phone"></td>
      </tr>
      <tr>
        <td>Subject:</td>
        <td><input type="text" name="subject"></td>
      </tr>
      <tr>
        <td>Your Message:</td>
        <td><textarea name="message" rows="5" cols="40" required></textarea></td>
      </tr>
      <tr>
        <td></td>
        <td><button type="submit">📤 Submit</button></td>
      </tr>
    </table>
  </form>

  <br>

  <!-- Contact Details -->
  <h2 align="center">📍 Visit Our Studio</h2>
  <table align="center" cellpadding="8">
    <tr>
      <td>🏢 Address:</td>
      <td>MysticBrush Studio, Art Lane, Main Road, Creativity City, 002040</td>
    </tr>
    <tr>
      <td>📧 Email:</td>
      <td>contact@mysticbrushstudio.com</td>
    </tr>
    <tr>
      <td>📞 Phone:</td>
      <td>+91 98765 43210</td>
    </tr>
    <tr>
      <td>⏰ Hours:</td>
      <td>Mon–Fri, 10:00 AM – 7:00 PM</td>
    </tr>
  </table>

  <br>

  <!-- Map Placeholder -->
  <h3 align="center">🗺️ Studio Location Map</h3>
  <p align="center">(Embed Map Here — placeholder image)</p>
  <p align="center">
    <img src="loc1.jpg" alt="Map Placeholder" width="20%">
  </p>

  <br><hr><br>

  <!-- Footer -->
  <p align="center">
    Explore our <a href="gallery.html">Gallery</a> | Learn more <a href="about.html">About Us</a><br>
    &copy; 2025 MysticBrush Studio. All rights reserved.
  </p>

</body>
</html>
