@props(['config', 'settings', 'style' => ''])
<section id="contact" style="{{ $style }}">
    <div class="container">
        <x-ui.section-header :title="$config->title" :subtitle="$config->subtitle"/>
        <div class="row g-4">
            <div class="col-lg-5">
                <x-ui.card variant="minimal"><p>Email: {{ $settings['email'] ?? '' }}</p><p>Phone: {{ $settings['phone'] ?? '' }}</p><p>Location: {{ $settings['location'] ?? '' }}</p></x-ui.card>
            </div>
            <div class="col-lg-7">
                <form action="{{ route('contact') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6"><input class="form-control" name="name" placeholder="Name" required></div>
                        <div class="col-md-6"><input class="form-control" name="email" type="email" placeholder="Email" required></div>
                        <div class="col-12"><input class="form-control" name="subject" placeholder="Subject" required></div>
                        <div class="col-12"><textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea></div>
                        <div class="col-12"><x-ui.button variant="primary">Send Message</x-ui.button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
