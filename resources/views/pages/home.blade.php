@extends('layouts.app')
@section('title', 'Quarrypoint')
@section('meta_description', 'Quarrypoint\'s Business Multi User is the local business record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Warsaw · Local business</p>
<h1>Business Multi User</h1>
<p>Quarrypoint\'s Business Multi User is the local business record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quarrypoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quarrypoint keeps</h2>
<p class="lede">These six books are the operating record for Business Multi User. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Multi User</h3><p>Job title, Booked for, Due, Finished</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Multi User</h3><p>Account, Phone, City, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quarrypoint</h3><p>Money record, Payer, Issued, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Warsaw</h3><p>Person, Role title, Hourly rate, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Multi User</h3><p>Supplier, Item, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quarrypoint</h3><p>Entry, Happened, Location, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quarrypoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-multi-user.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-multi-user.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
