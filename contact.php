<?php
session_start();
include "conn.php"; 

$message = "";



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('⚠️ Please login first to send a message.'); window.location.href='login.php';</script>";
        exit;
    }
    $user_id = $_SESSION['user_id']; 
    $name    = htmlspecialchars(trim($_POST['name']));
    $email   = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $msg     = htmlspecialchars(trim($_POST['message']));

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($msg)) {
        $sql = "INSERT INTO contact (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("issss", $user_id, $name, $email, $subject, $msg);
            if ($stmt->execute()) {
                echo "<script>alert('✅ Message sent successfully!');</script>";
            } else {
                echo "<script>alert('❌ Error while sending message. Please try again.');</script>";
            }
            $stmt->close();
        } else {
            echo "<script>alert('⚠️ Database error. Please try later.');</script>";
        }
    } else {
        echo "<script>alert('⚠️ All fields are required.');</script>";
    }
}
?>




<?php include 'header.php'; ?>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Contact Us</h1>
            <p>Get in touch with us for any questions or support</p>
        </div>
    </section>

    <section class="contact-section">
        <div class="container">
            <div class="contact-content">
                <div class="contact-info">
                    <h2>Get In Touch</h2>
                    <p>Have questions about EventSphere or need support with your account? Reach out to our team and we'll get back to you as soon as possible.</p>

                    <div class="contact-details">
                        <div class="contact-item">
                            <div class="icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="details">
                                <h3>Address</h3>
                                <p>123 College Avenue, Campus Town<br>State, ZIP Code</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="details">
                                <h3>Phone</h3>
                                <p>+1 (555) 123-4567</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="details">
                                <h3>Email</h3>
                                <p>info@eventsphere.edu</p>
                            </div>
                        </div>
                    </div>

                    <div class="social-links">
                        <a href="https://www.facebook.com/?_rdr"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://x.com/"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a>
                        <a href="https://pk.linkedin.com/"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>


                <form method="POST" action="">
                    <div class="form-group mb-3">
                        <label for="name">Your Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="email">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="subject">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="message">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>


        </div>

        <div class="map-section">
            <h2>Find Us Here</h2>
            <div class="map-container">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.6950239832124!2d67.06268877461636!3d24.981962877870084!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb340e584b891c3%3A0x29b2cbc198ba2dbd!2sAptech%20Computer%20Education%20North%20Karachi%20Center!5e0!3m2!1sen!2s!4v1694425893480!5m2!1sen!2s"
                    width="100%"
                    height="400"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>

        </div>
    </section>
</main>

<?php include 'footer.php'; ?>