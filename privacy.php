<?php include('header.php'); ?>

<section class="terms pt-5">
    <div class="container aos-init aos-animate" data-aos="fade-down" data-aos-duration="1000">
        <h2 class="text-center color-black;  margin-top: 43px;">Privacy Policy</h2>
        <div class="row align-items-center">
            <div class="col-md-12 aos-init aos-animate" data-aos="zoom-in-down" data-aos-duration="1000">
                <h2>1. Introduction</h2>
                <p>At HORECA SOLUTIONS LLC, we are committed to safeguarding your privacy and ensuring that your personal data is handled securely and responsibly. This Privacy Policy explains how we collect, use, store, and share your information when interacting with us via our websites, SMS, and email communication services. We adhere to applicable regulations, including 10DLC TCR in the US and Canada.</p>
                <h2>2. Information We Collect </h2>
                <p>Personal Information: When you sign up for our services, subscribe to communications, or interact with us, we may collect personal details such as your name, email address, phone number, and other contact information. <br>
                    Usage Information: We may also collect data regarding your usage of our website and services, such as your IP address, browser type, device information, and other details related to your interactions with our website and communications.
                </p>
                <h2>3. How We Use Your Information</h2>
                <p>Communication: We use your personal details to send you updates, notifications, promotional offers, and other relevant information through SMS and email, based on your preferences.
                    <br>
                    Service Delivery: Your information helps us manage your account, provide customer support, and ensure smooth service delivery.
                    <br>
                    Improvement: We analyze usage data to enhance our website, services, and communications, allowing us to better tailor our offerings to your needs.
                    <br>
                    Legal Compliance: We use your information to comply with legal obligations, including adhering to 10DLC TCR regulations and other relevant laws.
                </p>
                <h2>4. Sharing Your Information</h2>
                <p>Service Providers: We may share your personal data with third-party service providers who assist in delivering our services. These providers are required to protect your information and use it only for the specified purposes.
                    <br>
                    Legal Requirements: We may disclose your information if required by law, such as in response to a subpoena, court order, or other legal process, or to protect our rights and assets.
                </p>
                <h2>5. Opt-In and Opt-Out</h2>
                <p>Opt-In: By providing your contact details and confirming your subscription, you opt in to receive SMS and email communications from us, including promotional content, service updates, and other relevant messages.</p>
                <h2>6. Data Security</h2>
                <p>We implement appropriate security measures to protect your personal information from unauthorized access, disclosure, alteration, and destruction. These measures include encryption, secure servers, and regular security evaluations.</p>
                <h2>7. Data Retention</h2>
                <p>We retain your personal information only as long as necessary to fulfill the purposes outlined in this policy, unless a longer retention period is required or permitted by law.</p>
                <h2>8. Your Rights</h2>
                <p>You have the right to access, correct, or delete your personal information. You may also request 
                    to limit or stop processing your data, subject to certain exceptions. To exercise these rights, 
                    please contact us at 
                    <a style="color:black;" href="mailto:info@horecasolutionsllc.com">
                        info@horecasolutionsllc.com
                    </a></p>
                <h2>9. Changes to This Policy</h2>
                <p>We may update this Privacy Policy periodically to reflect changes in our practices or legal requirements. Any changes will be posted on our website, and we encourage you to review this policy regularly.</p>
                <h2>10. Consumer Data Safety Measures</h2>
                <p>We respect your privacy and do not share your name or contact details with third parties. The information you provide is used solely to understand your needs and improve our services. We follow the highest standards set by PCI and consumer data protection.

                    <br>
                Our company does not authorize any employee to collect sensitive information, such as credit card details. If you share such information, it is at your own risk, and HORECA SOLUTIONS LLC will not be liable for any misuse.

                    <br>
                 Any work you order may be forwarded to our global production or service centers for quality delivery. However, these centers are also bound by confidentiality agreements to protect your data.

                </p>
                <h2>11. Pseudonym Policy</h2>
                <p>We use pseudonyms to help reduce confusion for our customers when assigned a new account manager. This allows you to remain in contact with a single point of contact and ensures consistency. Additionally, the use of pseudonyms helps present a unified culture, given the diverse backgrounds of our staff.
                </p>
                <h2>12. Contact Us</h2>
                <p>If you have any questions or concerns regarding this Privacy Policy or our data practices, 
                    please contact us at 
                    <a style="color:black;" href="mailto:info@horecasolutionsllc.com">
                        info@horecasolutionsllc.com
                    </a> </p>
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