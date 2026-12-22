<?php
/**
 * Title: Contact: Tell us about the house
 * Slug: merrow/contact-enquiry
 * Categories: merrow
 */
?>
<!-- wp:html -->
<section class="section" aria-labelledby="enquiry-title">
      <div class="container contact-grid">
        <form class="dossier enquiry" aria-labelledby="enquiry-title" data-slapform-success="Received, and read by a principal before anyone else. We will reply within one working day, in confidence." action="{theme:if:slapform_form_id}https://api.slapform.com/{theme:config:slapform_form_id}{theme:endif}" method="POST" data-slapform>
<input class="slap-honey" type="text" name="slap_honey" tabindex="-1" autocomplete="off" aria-hidden="true">
          <div class="enquiry-head">
            <span class="plate">No. 00</span>
            <span class="status">In confidence</span>
          </div>
          <div class="dossier-body">
            <p class="dossier-place">A private enquiry</p>
            <h2 id="enquiry-title">Tell us about the house</h2>
            <p class="dossier-note">Nothing you write here is shared, listed or photographed until you say so.</p>
            <label for="enquiry-name">Your name</label>
            <input id="enquiry-name" name="name" type="text" autocomplete="name" required>
            <label for="enquiry-email">Your email</label>
            <input id="enquiry-email" name="email" type="email" autocomplete="email" required placeholder="you@example.com">
            <label for="enquiry-message">Your message</label>
            <textarea id="enquiry-message" name="message" rows="6" required placeholder="We are thinking of selling our house in Belle Haven next year and would like a quiet valuation first."></textarea>
            <button class="btn btn-primary" type="submit">Send in confidence</button>
            <p class="form-status" role="status"></p>
          </div>
        </form>

        <div class="contact-side">
          <p class="kicker">Two offices</p>
          <h2>Or come and see us</h2>
          <p class="muted">Both offices keep the same hours. Coffee is on Greenwich Avenue; the harbor view is on Church Lane.</p>
          <div class="offices">
            <div class="office"><h3>Greenwich</h3><p>214 Greenwich Avenue<br>Greenwich, CT 06830<br><a href="tel:+12035550148">(203) 555 0148</a></p></div>
            <div class="office"><h3>Westport</h3><p>9 Church Lane<br>Westport, CT 06880<br><a href="tel:+12035550172">(203) 555 0172</a></p></div>
          </div>
          <dl class="hours">
            <div><dt>Weekdays</dt><dd>8:30 am to 6 pm</dd></div>
            <div><dt>Saturday</dt><dd>10 am to 4 pm, viewings by appointment</dd></div>
            <div><dt>Sunday</dt><dd>Closed, except for open houses</dd></div>
            <div><dt>Email</dt><dd><a href="mailto:support@dreamrdesign.com">support@dreamrdesign.com</a></dd></div>
          </dl>
        </div>
      </div>
    </section>
<!-- /wp:html -->
