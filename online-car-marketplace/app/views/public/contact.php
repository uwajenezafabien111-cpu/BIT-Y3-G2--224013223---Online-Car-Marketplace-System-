<section class="section">
    <h1>Contact Us</h1>
    <p class="lead">We'd love to hear from you. Fill in the form below.</p>

    <form class="form-card" method="POST" action="#" onsubmit="return validateContact(event)">
        <div class="form-group">
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" required>
            <small class="error" data-for="name"></small>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
            <small class="error" data-for="email"></small>
        </div>
        <div class="form-group">
            <label for="msg">Message</label>
            <textarea id="msg" name="msg" rows="5" required></textarea>
            <small class="error" data-for="msg"></small>
        </div>
        <button type="submit" class="btn-primary">Send Message</button>
        <p class="muted small">This demo form does not actually send email.</p>
    </form>
</section>