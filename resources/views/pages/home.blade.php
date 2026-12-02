@extends('layouts.app')
@section('title', 'Fabledesk')
@section('meta_description', 'Customer Segment Food at Fabledesk is how a Penang kitchen opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Penang · Restaurant</p>
<h1>Customer Segment Food</h1>
<p>Customer Segment Food at Fabledesk is how a Penang kitchen opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fabledesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fabledesk keeps</h2>
<p class="lede">These six books are the operating record for Customer Segment Food. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Customer Segment Food</h3><p>Ticket, Table, Covers, Window end</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Customer Segment Food</h3><p>Guest, Favourite dish, Usual covers, Account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fabledesk</h3><p>Money record, Net, Money state, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Penang</h3><p>Person, Hired, Hours this week, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Customer Segment Food</h3><p>Supplier, Next delivery, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fabledesk</h3><p>Entry, What happened, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fabledesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@customer-segment-food.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@customer-segment-food.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
