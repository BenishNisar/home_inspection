
@extends("Layout.layout")
@section("Content")

   <!-- MAP -->
    <section class="section map h-[520px]">
        <h3 class="blind">Map</h3>
        <iframe class="w-full h-full" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d441.4680913356407!2d-87.62228106271256!3d41.89648109617101!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x880fd35495a09aed%3A0xb42b088078846442!2sADA%20Foundation!5e0!3m2!1svi!2s!4v1732091620619!5m2!1svi!2s" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>
    <!-- FORM CONTACT -->
    <section class="section form_contact sm:py-25 py-15">
        <div class="container flex items-center max-xl:flex-col gap-[9.5rem] gap-y-14">
            <div class="form_contact_content w-full">
                <span class="section_tag tag animate">Contact Us</span>
                <h3 class="section_tit mt-4 heading3 animate">Get in Touch with Us</h3>
                <p class="section_desc lg:mt-5 mt-3 body2 text-variant1 animate">Reach out today for expert guidance, service inquiries, or personalized solutions. We're here to support your project every step of the way!</p>
                <ul class="list_feature flex flex-col gap-3 mt-7 pt-7 border-t border-outline">
                    <li class="flex items-center gap-3 animate">
                        <span class="ph ph-map-pin text-2xl"></span>
                        <span>268 St, East Chicago, IN 46312, US</span>
                    </li>
                    <li class="flex items-center gap-3 animate">
                        <span class="ph ph-envelope text-2xl"></span>
                        <span>hi.avitex@gmail.com</span>
                    </li>
                    <li class="flex items-center gap-3 animate">
                        <span class="ph ph-phone-call text-2xl"></span>
                        <span>1-555-678-8888</span>
                    </li>
                </ul>
                <div class="btn_area animate">
                    <a href="https://maps.app.goo.gl/Z8zKdiKbpcEdV6MV8" class="inline-flex gap-1 mt-7 duration-300 hover:text-orange" target="_blank">
                        <strong class="txt-button underline underline-offset-4">Google map</strong>
                        <span class="ph-bold ph-arrow-right text-xl"></span>
                    </a>
                </div>
            </div>
            {{-- <div class="form_contact_form flex-shrink-0 relative xl:w-1/2 w-full sm:p-10 p-7 bg-surface animate animate_left" style="--i: 2">
                <h4 class="heading4">Get a Free Consultation</h4>
                <p class="mt-3 text-variant1">Use the form below to get in touch with the sales team</p>
                <form class="form grid sm:grid-cols-2 grid-cols-1 gap-5 w-full mt-6">
                    <div class="form_group w-full">
                        <input type="text" name="name" class="form_input w-full py-3 px-4 border border-outline bg-white" placeholder="Your Name (public) *" required>
                    </div>
                    <div class="form_group w-full">
                        <input type="email" name="email" class="form_input w-full py-3 px-4 border border-outline bg-white" placeholder="Your email (private) *" required>
                    </div>
                    <div class="form_group form_select col-span-full w-full">
                        <select name="services" class="w-full py-3 px-4 border border-outline bg-white" required>
                            <option selected disabled value>Choose Services</option>
                            <option value="HVAC Maintenance">HVAC Maintenance</option>
                            <option value="AC Installation">AC Installation</option>
                            <option value="Heating Repair">Heating Repair</option>
                            <option value="Emergency Repair">Emergency Repair</option>
                        </select>
                        <span class="ph ph-caret-down arrow_down text-xl"></span>
                    </div>
                    <div class="form_group sm:col-span-2 w-full">
                        <textarea name="message" class="form_input w-full py-3 px-4 border border-outline bg-white" rows="4" placeholder="Write your comment here *" required></textarea>
                    </div>
                    <div class="form_group mt-2 w-full">
                        <button type="submit" class="btn">Make An Appointment</button>
                    </div>
                </form>
            </div> --}}

<form id="contactForm" action="{{ route('Home.contact.store') }}" method="POST" class="form grid sm:grid-cols-2 grid-cols-1 gap-5 w-full mt-6">
    @csrf

    <div class="form_group w-full">
        <input type="text" name="name" class="form_input w-full py-3 px-4 border border-outline bg-white" placeholder="Your Name (public) *" required>
        <small class="text-red-600 error-name"></small>
    </div>

    <div class="form_group w-full">
        <input type="email" name="email" class="form_input w-full py-3 px-4 border border-outline bg-white" placeholder="Your email (private) *" required>
        <small class="text-red-600 error-email"></small>
    </div>

    <div class="form_group form_select col-span-full w-full">
        <select name="services" class="w-full py-3 px-4 border border-outline bg-white" required>
            <option selected disabled value="">Choose Services</option>
            <option value="HVAC Maintenance">HVAC Maintenance</option>
            <option value="AC Installation">AC Installation</option>
            <option value="Heating Repair">Heating Repair</option>
            <option value="Emergency Repair">Emergency Repair</option>
        </select>
        <span class="ph ph-caret-down arrow_down text-xl"></span>
        <small class="text-red-600 error-services"></small>
    </div>

    <div class="form_group sm:col-span-2 w-full">
        <textarea name="message" class="form_input w-full py-3 px-4 border border-outline bg-white" rows="4" placeholder="Write your comment here *" required></textarea>
        <small class="text-red-600 error-message"></small>
    </div>

    <div class="form_group mt-2 w-full">
        <button type="submit" class="btn" id="contactBtn">Make An Appointment</button>
    </div>
</form>
        </div>
    </section>


   <div id="thankYouModal" style="display:none; position:fixed; inset:0; z-index:9999; align-items:center; justify-content:center; background:rgba(0,0,0,0.6); padding:16px;">
    <div style="background:#fff; max-width:420px; width:100%; padding:32px; text-align:center; box-shadow:0 20px 60px rgba(0,0,0,0.25); position:relative;">
        <button type="button" id="closeThankYouModal" style="position:absolute; top:14px; right:18px; font-size:28px; background:none; border:0; cursor:pointer;">&times;</button>

        <div style="width:64px; height:64px; margin:0 auto 20px; border-radius:50%; display:flex; align-items:center; justify-content:center; background:#dcfce7; color:#15803d; font-size:32px;">
            ✓
        </div>

        <h3 class="heading4">Thank You!</h3>

        <p class="mt-3 text-variant1">
            Your message has been submitted successfully. Our team will contact you soon.
        </p>

        <button type="button" id="modalOkBtn" class="btn mt-6">
            Okay
        </button>
    </div>
</div>



</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function () {

    $('#contactForm').on('submit', function (e) {
        e.preventDefault();

        $('.text-red-600').text('');
        $('#contactBtn').text('Submitting...').prop('disabled', true);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),

            success: function (response) {
                $('#contactForm')[0].reset();

                $('#thankYouModal').css('display', 'flex');

                $('#contactBtn').text('Make An Appointment').prop('disabled', false);
            },

            error: function (xhr) {
                $('#contactBtn').text('Make An Appointment').prop('disabled', false);

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;

                    if (errors.name) {
                        $('.error-name').text(errors.name[0]);
                    }

                    if (errors.email) {
                        $('.error-email').text(errors.email[0]);
                    }

                    if (errors.services) {
                        $('.error-services').text(errors.services[0]);
                    }

                    if (errors.message) {
                        $('.error-message').text(errors.message[0]);
                    }
                } else {
                    alert('Something went wrong. Please try again.');
                }
            }
        });
    });

    $('#closeThankYouModal, #modalOkBtn').on('click', function () {
        $('#thankYouModal').hide();
    });

    $('#thankYouModal').on('click', function (e) {
        if (e.target.id === 'thankYouModal') {
            $('#thankYouModal').hide();
        }
    });

});
</script>
@endsection
