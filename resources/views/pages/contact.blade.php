@extends('layouts.app')
@section('title', 'Contact Pinlane')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (414) 555-0613, WhatsApp, or send a note — Milwaukee, WI crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (414) 555-0613</p>
                <p><strong>Email:</strong> hello@pinlanelanes.example</p>
                <p><strong>Address:</strong> 3200 West National Avenue, Milwaukee, WI 53215</p>
                <p><strong>Hours:</strong> Mon–Thu 11am–11pm · Fri–Sat 11am–1am · Sun 11am–9pm</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
