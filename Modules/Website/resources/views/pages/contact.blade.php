@php($old = old('need', 'Software'))
<x-website::layouts.app title="Contact" active="contact" description="Tell Wassabii about your software or studio project.">
<section class="start" id="start" style="padding-top:clamp(128px,15vw,190px)">
  <div class="wrap">
    <div class="contact-grid">
      <div class="r">
        <p class="eyebrow">Start a project</p>
        <h1 class="h2" style="margin:18px 0 22px">Tell us what you're making.</h1>
        <p class="lede">Share a few lines about the project. We will come back with the right people and one brief — usually within one working day.</p>
        <dl class="cinfo">
          <div><dt>Email</dt><dd><a href="mailto:{{ config('core.brand.email') }}">{{ config('core.brand.email') }}</a></dd></div>
          <div><dt>Phone</dt><dd>{{ config('core.brand.phone') }}</dd></div>
          <div><dt>Studio</dt><dd>{!! nl2br(e(config('core.brand.address'))) !!}</dd></div>
          <div><dt>Clients</dt><dd><a href="{{ route('login') }}">Sign in to your dashboard</a></dd></div>
        </dl>
      </div>
      <div class="r">
        @if(session('sent'))
          <div class="sent" role="status">
            <p class="eyebrow" style="color:var(--sage)">Brief received</p>
            <h3>Thank you — we have your brief.</h3>
            <p>We just sent a confirmation to your inbox. Someone from the team will reply shortly.</p>
            <div class="acts"><a class="btn" style="border-color:#fff;color:#fff" href="{{ route('website.projects') }}">See our work</a><a class="link" href="{{ route('website.contact') }}" style="color:#fff">Send another</a></div>
          </div>
        @else
        <div class="card">
          <form class="form" id="brief" method="POST" action="{{ route('website.contact.store') }}" novalidate @if(old('need')) data-has-old @endif>
            @csrf
            <div class="row2">
              <div class="fld @error('name') bad @enderror" id="w-name"><label for="f-name">Your name</label><input id="f-name" name="name" value="{{ old('name') }}" autocomplete="name" required>@error('name')<span class="err">{{ $message }}</span>@enderror</div>
              <div class="fld @error('email') bad @enderror" id="w-email"><label for="f-email">Work email</label><input id="f-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<span class="err">{{ $message }}</span>@enderror</div>
            </div>
            <fieldset class="seg">
              <legend>What do you need?</legend>
              <div>
                <input type="radio" name="need" id="n-web" value="Software" @checked($old === 'Software')><label for="n-web">Software</label>
                <input type="radio" name="need" id="n-studio" value="Studio" @checked($old === 'Studio')><label for="n-studio">Studio</label>
                <input type="radio" name="need" id="n-both" value="Software and Studio" @checked($old === 'Software and Studio')><label for="n-both">Both</label>
              </div>
            </fieldset>
            <div class="fld @error('details') bad @enderror"><label for="f-details">Project details</label><textarea id="f-details" name="details" placeholder="What you are making, who it is for, and when you need it." required>{{ old('details') }}</textarea>@error('details')<span class="err">{{ $message }}</span>@enderror</div>
            <div class="hp" aria-hidden="true"><label>Leave this empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            <button class="btn primary" id="magnet" type="submit">Send my brief</button>
          </form>
        </div>
        @endif
      </div>
    </div>
  </div>
</section>
</x-website::layouts.app>
