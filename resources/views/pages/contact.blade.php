@extends('layouts.app')
@section('title', 'Contact Cadencerail')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (512) 555-0244, WhatsApp, or send a note — Austin, TX crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (512) 555-0244</p>
                <p><strong>Email:</strong> hello@cadencerail.example</p>
                <p><strong>Address:</strong> 2200 S Lamar Blvd, Suite 90, Austin, TX 78704</p>
                <p><strong>Hours:</strong> Mon–Fri 5:30am–8pm · Sat–Sun 7am–2pm</p>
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
