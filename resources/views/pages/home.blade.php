@extends('layouts.app')
@section('title', 'Oakloft')
@section('meta_description', 'Multi Currency Salon is the operating desk Oakloft uses in Lagos for salon and wellness work: customers, stock, money, and the people on the salon.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lagos · Salon and wellness</p>
<h1>Multi Currency Salon</h1>
<p>Multi Currency Salon is the operating desk Oakloft uses in Lagos for salon and wellness work: customers, stock, money, and the people on the salon.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Oakloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Oakloft keeps</h2>
<p class="lede">These six books are the operating record for Multi Currency Salon. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Multi Currency Salon</h3><p>Service, Stylist, Retail added, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Multi Currency Salon</h3><p>Account, Contact, Opened, Amount</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Oakloft</h3><p>Payer, Net, Money state, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lagos</h3><p>Role title, Hired, Hours this week, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Multi Currency Salon</h3><p>Item, Next delivery, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Oakloft</h3><p>Witness, Minutes, Extra note, Happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Oakloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@multi-currency-salon.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@multi-currency-salon.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
