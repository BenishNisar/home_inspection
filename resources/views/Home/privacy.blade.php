@extends("Layout.layout")
@section("Content")

<section class="breadcrumb lg:py-20 sm:py-14 py-10 bg-surface">
    <div class="container text-center">
        <h2 class="heading2">Privacy Policy</h2>
        <p class="mt-3 text-variant1">
            Your privacy is important to us
        </p>
    </div>
</section>

<section class="privacy_policy lg:py-20 sm:py-14 py-10">
    <div class="container">
        <div class="max-w-[900px] mx-auto">

            <h3 class="heading3">Privacy Policy</h3>

            <p class="body2 mt-5 text-variant1">
                At Hadiman, we respect your privacy and are committed to protecting your personal information.
                This Privacy Policy explains how we collect, use, and protect the information you share with us
                through our website.
            </p>

            <div class="mt-8">
                <h4 class="heading4">Information We Collect</h4>
                <p class="body2 mt-3 text-variant1">
                    We may collect your name, email address, phone number, and other details when you contact us,
                    request an estimate, subscribe to our newsletter, or use our website forms.
                </p>
            </div>

            <div class="mt-8">
                <h4 class="heading4">How We Use Your Information</h4>
                <p class="body2 mt-3 text-variant1">
                    We use your information to respond to your inquiries, provide services, send updates,
                    improve our website, and communicate with you regarding your requests.
                </p>
            </div>

            <div class="mt-8">
                <h4 class="heading4">Information Protection</h4>
                <p class="body2 mt-3 text-variant1">
                    We take reasonable steps to keep your personal information safe and secure.
                    We do not sell, trade, or rent your personal information to others.
                </p>
            </div>

            <div class="mt-8">
                <h4 class="heading4">Cookies</h4>
                <p class="body2 mt-3 text-variant1">
                    Our website may use cookies to improve user experience and understand how visitors use our site.
                    You can disable cookies from your browser settings at any time.
                </p>
            </div>

            <div class="mt-8">
                <h4 class="heading4">Third Party Links</h4>
                <p class="body2 mt-3 text-variant1">
                    Our website may contain links to other websites. We are not responsible for the privacy practices
                    or content of those external websites.
                </p>
            </div>

            <div class="mt-8">
                <h4 class="heading4">Contact Us</h4>
                <p class="body2 mt-3 text-variant1">
                    If you have any questions about this Privacy Policy, you can contact us through our website
                    contact page or email us directly.
                </p>
            </div>

            <div class="mt-10 p-6 bg-surface">
                <p class="body2 text-variant1">
                    Last updated: {{ date('F d, Y') }}
                </p>
            </div>

        </div>
    </div>
</section>

@endsection
