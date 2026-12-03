@extends('layouts.app')
@section('title', 'Business Multi User')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Quarrypoint\'s Business Multi User is the local business record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Multi User</h3><p>Job title, Booked for, Due, Finished</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Multi User</h3><p>Account, Phone, City, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quarrypoint</h3><p>Money record, Payer, Issued, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Warsaw</h3><p>Person, Role title, Hourly rate, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Multi User</h3><p>Supplier, Item, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quarrypoint</h3><p>Entry, Happened, Location, File reference</p></div></a></div>
</div></section>
@endsection
