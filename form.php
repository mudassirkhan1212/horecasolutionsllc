    <form id="contactformin" action="./sendmail.php" method="post">

        <input type="hidden" value="/" name="page_url">

        <div class="form-group">

            <input type="text" class="form-control-input" name="name" id="name" placeholder="Full Name" required="">

        </div>

        <div class="form-group">

            <input type="email" class="form-control-input" name="Email" id="email" placeholder="E-Mail Address" required="">

        </div>

        <div class="form-group">

            <input type="number" class="form-control-input" name="Number" id="phone" placeholder="Phone No." required="">

        </div>

        <div class="form-group">

            <input type="text" class="form-control-input" name="Message" rows="6" id="message" placeholder="Your Message" required="">

            <input type="text" style="display: none;" name="hunnypot">

        </div>
        <div class="form-group">
            <div class="d-flex align-items-start">
                <input type="checkbox" id="smsConsent" name="smsConsent" required="" style="margin-top: 4px; margin-right: 10px;">
                <label for="smsConsent" class="m-0 p-0" style="font-size:15px; color:#000;">
                    I agree to receive text message communications regarding my inquiry. You can opt-out anytime by replying STOP or
                    get help by replying HELP. Message frequency may vary. Standard message and data rates may apply.
                    Review our
                    <a href="sms-privacy-policy.php" target="_blank" rel="noopener noreferrer" style="font-size:15px; color:#ea1a23;">
                        privacy policy </a>
                    for details on how your information is used.
                </label>
            </div>
        </div>


        <div class="form-group">

            <button type="submit" value="Submit" class="form-control-submit-button">Submit</button>

        </div>

    </form>