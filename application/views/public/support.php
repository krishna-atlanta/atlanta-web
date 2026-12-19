<!DOCTYPE html>
<html lang="zxx">
    <head>
        <title></title>
        <?=link_tag('assets/css/support.css')?>
        <?php include("header.php")?>
        <!-- HERO -->

        <section class="hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h1>Technical Support & Customer Assistance</h1>
                        <p class="my-4">
                            Get expert help for telematics devices, IoT sensors, vehicle tracking systems, software
                            platforms and enterprise deployments.
                        </p>

                        <p><a href="#supportTicket" class="btn-gradient me-3"> Raise Support Ticket </a>

                        <a href="#" class="btn-outline-light"> Contact Team </a></p>
                    </div>

                    <div class="col-lg-6 text-center">
                        <img src="<?=base_url('assets/img/support.png')?>" class="img-fluid rounded-4 hero-img" />
                    </div>
                </div>
            </div>
        </section>

        <!-- SUPPORT CARDS -->

        <section class="py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-3 col-6">
                        <div class="support-card">
                            <div class="icon-box">⚙️</div>
                            <h5>Product Support</h5>
                            <p>Installation, setup guides and troubleshooting assistance.</p>
                        </div>
                    </div>

                    <div class="col-md-3 col-6">
                        <div class="support-card">
                            <div class="icon-box">🖥️</div>
                            <h5>Technical Assistance</h5>
                            <p>Firmware updates, integrations and API support.</p>
                        </div>
                    </div>

                    <div class="col-md-3 col-6">
                        <div class="support-card">
                            <div class="icon-box">🛡️</div>
                            <h5>Warranty & RMA</h5>
                            <p>Replacement requests and warranty processing.</p>
                        </div>
                    </div>

                    <div class="col-md-3 col-6">
                        <div class="support-card">
                            <div class="icon-box">📞</div>
                            <h5>Sales Inquiry</h5>
                            <p>Product consultation and quotation support.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="support-ticket-section py-5" id="supportTicket">
            <div class="container">
                <div class="row">

                    <!-- LEFT SIDEBAR -->
                    <div class="col-lg-3">
                        <div class="sticky-sidebar">

                            <!-- Contact Card -->
                            <div class="support-info-card mb-4">
                                <h4>Contact Us</h4>

                                <div class="support-item">
                                    <div class="c-icon"><i class="fas fa-envelope"></i></div>
                                    <div>
                                        <div class="c-label">Email</div>
                                        <div class="c-val"><a href="mailto:support@atlantasys.com">support@atlantasys.com</a></div>
                                    </div>
                                </div>

                                <div class="support-item">
                                    <div class="c-icon"><i class="fas fa-phone-alt"></i></div>
                                    <div>
                                        <div class="c-label">Phone</div>
                                        <div class="c-val"><a href="tel:+911149039798">+91 1149039798 / 799</a></div>
                                    </div>
                                </div>

                                <div class="support-item">
                                    <div class="c-icon"><i class="fas fa-map-marker-alt"></i></div>
                                    <div>
                                        <div class="c-label">Head Office</div>
                                        <div class="c-val">
                                            M-135, 2nd Floor,<br>
                                            Connaught Place,<br>
                                            New Delhi – 110001
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Business Hours -->
                            <div class="support-info-card mb-4">
                                <h4>Business Hours</h4>

                                <div class="h-row"><span class="day">Mon – Fri</span><span class="h-open">10AM – 7PM</span></div>
                                <div class="h-row"><span class="day">Saturday</span><span style="font-weight: 600; font-size: 12.5px">10AM – 4PM</span></div>
                                <div class="h-row"><span class="day">Sunday</span><span class="h-close">Closed</span></div>
                                <div class="h-note"><i class="fas fa-bolt" style="font-size: 11px; margin-right: 4px"></i>Critical issues addressed within 2 hours, always.</div>
                            </div>

                            <!-- Quick Tips -->
                            <div class="support-info-card">
                                <h4>Quick Tips</h4>

                                <div class="tip-row"><i class="fas fa-arrow-right"></i>Attach a screenshot for faster resolution</div>
                                <div class="tip-row"><i class="fas fa-arrow-right"></i>Include your device or order ID</div>
                                <div class="tip-row"><i class="fas fa-arrow-right"></i>Use "Critical" only when production is down</div>
                            </div>

                        </div>
                    </div>

                    <!-- RIGHT CONTENT -->
                    <div class="col-lg-9">
                        <div class="ticket-form-wrapper">

                            <div class="ticket-header">
                                <h2>
                                    Submit a Support Ticket
                                </h2>

                                <p class="subtitle">
                                    Fill in the details below and our technical support team
                                    will contact you shortly.
                                </p>

                                <p class="required-note">* Fields are mandatory</p>
                            </div>

                            <form id="supportForm" enctype="multipart/form-data">

                                <div class="row">

                                    <div class="col-md-6 mb-4">
                                        <label class="f-label">Full Name *</label>
                                        <input type="text" name="name" class="f-input">
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label class="f-label">Email Address *</label>
                                        <input type="email" name="email" class="f-input">
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label class="f-label">Phone Number *</label>
                                        <input type="text" name="phone" class="f-input">
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label class="f-label">Company Name</label>
                                        <input type="text" name="company" class="f-input">
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label class="f-label">Category *</label>

                                        <select class="f-input" name="category">
                                            <option>— Select Category —</option>
                                            <option>GPS Tracking</option>
                                            <option>MDVR</option>
                                            <option>ADAS</option>
                                            <option>DMS</option>
                                            <option>Fuel Monitoring</option>
                                            <option>EV Telematics</option>
                                            <option>IoT Sensors</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label class="f-label">Priority *</label>

                                        <select class="f-input" name="priority">
                                            <option>— Select Priority —</option>
                                            <option>Low</option>
                                            <option>Medium</option>
                                            <option>High</option>
                                            <option>Critical</option>
                                        </select>
                                    </div>

                                    <!-- <div class="col-md-6 mb-4">
                                        <label class="f-label">Device Serial Number</label>
                                        <input type="text" name="serial_number" class="f-input">
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label class="f-label">Firmware Version</label>
                                        <input type="text" name="firmware_version" class="f-input">
                                    </div> -->

                                    <div class="col-12 mb-4">
                                        <label class="f-label">Subject *</label>
                                        <input type="text" name="subject" class="f-input">
                                    </div>

                                    <div class="col-12 mb-4">
                                        <label class="f-label">Issue Description *</label>
                                        <textarea rows="8" name="issue_description" class="f-input" placeholder="Describe your issue in detail..."></textarea>
                                    </div>

                                    <div class="col-12 mb-4">
                                        <label class="f-label">Attachment<span style="text-transform: none; letter-spacing: 0; font-weight: 400">(optional · max 10 MB)</span></label>
                                        <div class="file-drop" id="fileDropZone">
                                            <input type="file" id="attachment" name="attachment" accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.txt,.zip"/>
                                            <i class="fas fa-paperclip"></i>
                                            <p>Drag &amp; drop file here, or <strong style="color: #0d6efd">browse</strong></p>
                                            <p style="font-size: 0.73rem; margin-top: 3px">PNG, JPG, PDF, DOC, ZIP</p>
                                            <div class="f-name" id="fileName"></div>
                                        </div>
                                    </div>

                                    <div class="col-12 mb-4">
                                        <div class="g-recaptcha" id="recaptcha_form_support"></div>
                                    </div>

                                    <div class="col-12 mb-4">

                                        <div class="check-row">
                                            <input type="checkbox" id="agree" name="agree" class="form-check-input">
                                            <span><label for="agree">I agree to AtlantaSys's <a href="https://atlantasys.com/privacy-policy" target="_blank">Privacy Policy</a> and consent to my information being used for support purposes.</label></span>
                                        </div>

                                    </div>

                                    <div class="col-12">

                                        <button type="submit" id="supportBtn" class="btn-gradient px-5">
                                            Submit Ticket
                                        </button>

                                    </div>

                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- PROCESS -->

        <section class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="section-title">Support Process</h2>
                </div>

                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="step">
                            <div class="step-number">1</div>
                            <h6>Submit Ticket</h6>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="step">
                            <div class="step-number">2</div>
                            <h6>Issue Analysis</h6>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="step">
                            <div class="step-number">3</div>
                            <h6>Remote Assistance</h6>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="step">
                            <div class="step-number">4</div>
                            <h6>Resolution</h6>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- COUNTERS -->

        <section class="py-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 counter">
                        <h2>10K+</h2>
                        <p>Devices Supported</p>
                    </div>

                    <div class="col-md-3 counter">
                        <h2>500+</h2>
                        <p>Enterprise Clients</p>
                    </div>

                    <div class="col-md-3 counter">
                        <h2>98%</h2>
                        <p>Resolution Rate</p>
                    </div>

                    <div class="col-md-3 counter">
                        <h2>24H</h2>
                        <p>Response Time</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->

        <section class="container" style="margin-bottom: 40px">
            <div class="cta text-center">
                <h2>Need Expert Assistance?</h2>

                <p class="my-4">
                    Our specialists are ready to help you deploy, manage and optimize your telematics and IoT solutions.
                </p>

                <a href="#supportTicket" class="btn-gradient me-3"> Raise Ticket </a>

                <a href="tel:+911149039798" class="btn-outline-light"> Talk To Expert </a>
            </div>
        </section>
        <?php include("footer.php")?>

        <script>
            $('#supportForm').on('submit', function(e){

                e.preventDefault();

                let captcha = grecaptcha.getResponse();

                if(captcha == '')
                {
                    toastr.error('Please verify captcha');
                    return false;
                }

                if(!$('#agree').is(':checked'))
                {
                    toastr.error('Please accept privacy policy');
                    return false;
                }

                $('#supportBtn').html(`
                    <span class="spinner-border spinner-border-sm me-2"></span>
                    Submitting...
                `);

                $('#supportBtn').prop('disabled', true);

                let formData = new FormData(this);

                $.ajax({

                    url: "<?= base_url('email_send/support_ticket'); ?>",

                    type: "POST",

                    data: formData,

                    processData:false,

                    contentType:false,

                    dataType:'json',

                    success:function(res){

                        if(res.status)
                        {

                            Swal.fire({
                                icon:'success',
                                title:'Ticket Submitted',
                                html:'Your Ticket ID is <b>'+res.ticket_id+'</b>'
                            });

                            $('#supportForm')[0].reset();

                            grecaptcha.reset();

                        }
                        else
                        {
                            toastr.error(res.message);
                        }

                    },

                    complete:function(){

                        $('#supportBtn')
                        .html('Submit Ticket')
                        .prop('disabled',false);

                    }

                });

            });
        </script>   