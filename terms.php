<?php include('header.php'); ?>
<!-- Header -->
<header class="ex-header">
    <div class="container">
        <div class="row">
            <div class="col-xl-10 offset-xl-1">
                <h1>Terms and Conditions- Horeca Solutions LLC</h1>
            </div> <!-- end of col -->
        </div> <!-- end of row -->
    </div> <!-- end of container -->
</header> <!-- end of ex-header -->
<!-- end of header -->

<section class="terms">
    <div class="container aos-init aos-animate" data-aos="fade-down" data-aos-duration="1000">
        <h2 class="text-center">Terms &amp; Conditions</h2>
        <div class="row align-items-center">
            <div class="col-md-12 aos-init aos-animate" data-aos="zoom-in-down" data-aos-duration="1000">
                <h2>1. Overview</h2>
                <p class="font-weight-normal">
               By subscribing to our SMS and email communication services, you agree to receive text messages and emails from HORECA SOLUTIONS LLC. These communications may include updates, promotional offers, notifications, and other information about our services. Your participation in these programs is subject to the following Terms & Conditions, in accordance with 10DLC TCR regulations for the US and Canada.
                </p>
                <h2>2. Opt-In Process</h2>
                <p>SMS Subscription: When you enter your mobile number on our website, you may receive a confirmation text requesting your consent to subscribe to our SMS service. By responding to the confirmation message with the designated keyword (e.g., “YES”), you agree to receive SMS messages from HORECA SOLUTIONS LLC.

                    <br>
                 Email Subscription: By providing your email address and selecting the option to receive communications, you consent to receiving emails about our services, promotions, and updates.

                </p>
                <h2>3. Message Frequency</h2>
                <p>SMS: The frequency of SMS messages may vary depending on your communication needs with our team. We send messages as needed to provide timely updates and respond to your inquiries.

                    <br>
              Email: Emails will be sent periodically and may vary in frequency based on the type of communication and your preferences.

                </p>
                <h2>4. Opt-Out Process</h2>
                <p>
                 SMS Opt-Out: You can stop receiving SMS messages from us at any time by replying “STOP” to any of our messages. After processing your opt-out request, you will receive a confirmation, and you will no longer receive SMS messages from us.

                    <br>
                Email Opt-Out: To unsubscribe from our email communications, simply click the "unsubscribe" link at the bottom of any email we send. Alternatively, you can contact us directly at info@horecasolutionsllc.com to request removal from our email list.

                </p>
                <h2>5. Cost</h2>
                <p>SMS: Message and data rates may apply according to your mobile carrier plan. Please check with your carrier for more details.

 <br>
    Email: No charges will apply for receiving email communications.
                </p>
                <h2>6. Privacy Policy</h2>
                <p>We take your privacy seriously. Please refer to our Privacy Policy for detailed information about how we collect, use, and protect your personal data.
                </p>
                <h2>7. Support</h2>
                <p>If you have any questions or need assistance with our SMS or email services, 
                    feel free to contact our support team at  
                    <a style="color:black;" href="mailto:info@horecasolutionsllc.com">
                        info@horecasolutionsllc.com
                    </a> 
                   or reach us at
                    <a style="color:black;" href="tel:+1 000 00000 000">
                        +1 000 00000 000
                    </a>.</p>
                <h2>8. Modifications</h2>
                <p>We reserve the right to update or modify these Terms & Conditions at any time. Any changes will take effect immediately upon posting to our website. Your continued use of our SMS and email services after any modifications indicates your acceptance of the new terms.</p>
                <h2>9. Compliance</h2>
                <p>We comply with the guidelines and regulations set forth by the 10DLC TCR (The Campaign Registry) and adhere to all relevant laws and regulations for SMS and email marketing in the US and Canada.
                </p>
            </div>
        </div>
    </div>
</section>



<style>
    /* Button Style */
    .open-modal-btn {
        background: #1c4a68;
        color: #fff;
        padding: 12px 22px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
    }

    /* Backdrop */
    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        pointer-events: none;
        transition: 0.3s ease;
        z-index: 99999;
    }

    .modal-backdrop.show {
        opacity: 1;
        pointer-events: auto;
    }

    /* Modal Box */
    .modal-box {
        background: #fff;
        width: 100%;
        max-width: 480px;
        border-radius: 14px;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.18);
        overflow: hidden;
        transform: translateY(-20px);
        opacity: 0;
        transition: 0.3s ease;
    }

    .modal-backdrop.show .modal-box {
        transform: translateY(0);
        opacity: 1;
    }

    .modal-head {
        padding: 16px 20px;
        background: #1c4a68;
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-head h3 {
        margin: 0;
        font-size: 18px;
    }

    .modal-close {
        background: none;
        border: none;
        font-size: 22px;
        color: #fff;
        cursor: pointer;
    }

    .modal-body {
        padding: 20px;
    }

    .input,
    .textarea {
        width: 100%;
        padding: 11px 14px;
        border-radius: 10px;
        border: 1px solid #dcdcdc;
        background: #f7f7f7;
        margin-bottom: 12px;
        font-size: 15px;
    }
</style>


<?php include('footer.php'); ?>