
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Gemorskos</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="stylesheet" href="../style/header.css">
    <link rel="stylesheet" href="../style/contact.css">
    <link rel="stylesheet" href="../style/footer.css">
</head>

<body class="contact-page">
    <?php include '../includes/header.php'; ?>
    <main>
            <section class="contact-intro">
                <span class="subtitle">GET IN TOUCH</span>
                <h1>Contact us</h1>
                <p>Questions, tips or feedback? Reach the Gemorskos newsroom below.</p>
            </section>

        <section class="contact-content">
            <div class="contact-info">
                <h2>Newsroom details</h2>

                <div class="info-item">
                    <h3>ADDRESS</h3>
                    <p>Gemorskos Mediahuis<br>Mediaplein 1<br>7811 Emmen, Netherlands</p>
                </div>

                <div class="info-item">
                    <h3>EMAIL</h3>
                    <p>nieuws@gemorskos.local</p>
                </div>

                <div class="info-item">
                    <h3>PHONE</h3>
                    <p>+31 591 000 000</p>
                </div>

                <div class="info-item">
                    <h3>HOURS</h3>
                    <p>Monday to Friday, 09:00 to 18:00</p>
                </div>

                <p class="contact-note">Contact details are placeholders replace with the real ones.</p>
            </div>

            <div class="contact-form">
                <h2>Send us a message</h2>

                <form>
                    <div class="form-row">

                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" id="name" placeholder="Your name">
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" placeholder="you@example.com">
                        </div>

                    </div>

                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" placeholder="What is this about?">
                    </div>

                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" placeholder="Write your message..."></textarea>
                    </div>

                    <button type="button" class="send-btn">Send message</button>
                </form>
            </div>
        </section>
    </main>
    <?php include '../includes/footer.php'; ?>
</body>
</html>
