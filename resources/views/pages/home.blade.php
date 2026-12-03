@extends('layouts.app')
@section('title', 'Yarrowtable')
@section('meta_description', 'In Busan, Yarrowtable runs Real Estate Business Panel as the daily book of the portfolio, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Busan · Real estate</p>
<h1>Real Estate Business Panel</h1>
<p>In Busan, Yarrowtable runs Real Estate Business Panel as the daily book of the portfolio, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Yarrowtable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Yarrowtable keeps</h2>
<p class="lede">These six books are the operating record for Real Estate Business Panel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Real Estate Business Panel</h3><p>Property, Address, Agent, Condition</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Real Estate Business Panel</h3><p>Account, Contact, Credit ok, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Yarrowtable</h3><p>Currency, Late fee, Money note, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Busan</h3><p>Person, Role title, Shift, Hourly rate</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Real Estate Business Panel</h3><p>Supplier, Item, Supplier SKU, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Yarrowtable</h3><p>Entry, Happened, Time, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Yarrowtable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@real-estate-business-panel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@real-estate-business-panel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
