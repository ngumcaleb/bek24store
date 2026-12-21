@extends('layouts.shop')

@section('title', 'Contact us — BEK24Store')

@section('content')
<div class="contact-page">
    <section class="contact-hero" aria-labelledby="contact-title">
        <div class="contact-copy">
            <span class="contact-eyebrow"><span></span> HERE WHEN YOU NEED US</span>
            <h1 id="contact-title">A good choice starts with <em>a conversation.</em></h1>
            <p>Need help comparing products or checking availability? Send us a message and we’ll help you find the right fit.</p>
            <div class="contact-actions">
                <a class="contact-whatsapp-button" href="https://wa.me/{{ config('shop.whatsapp_number') }}?text={{ urlencode('Hello BEK24Store, I have a question.') }}" target="_blank" rel="noopener">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                    <span>Chat with us on WhatsApp</span>
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a class="contact-browse-link" href="{{ route('shop.home') }}#collection">Browse products <span aria-hidden="true">→</span></a>
            </div>
            <div class="contact-promise"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Personal help from our team</div>
        </div>

        <aside class="contact-help-card" aria-label="Ways we can help">
            <div class="contact-help-icon"><i class="fa-regular fa-comments" aria-hidden="true"></i></div>
            <span class="contact-help-label">HOW CAN WE HELP?</span>
            <h2>Ask us about</h2>
            <ul>
                <li><i class="fa-solid fa-check" aria-hidden="true"></i> Product details and features</li>
                <li><i class="fa-solid fa-check" aria-hidden="true"></i> Availability and current prices</li>
                <li><i class="fa-solid fa-check" aria-hidden="true"></i> Finding the right product for you</li>
            </ul>
            <div class="contact-help-foot"><span class="contact-online-dot"></span> We’re one message away</div>
        </aside>
    </section>
</div>
@endsection
