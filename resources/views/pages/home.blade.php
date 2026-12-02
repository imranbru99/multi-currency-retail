@extends('layouts.app')
@section('title', 'Stoneworks')
@section('meta_description', 'Paris is where Stoneworks put Multi Currency Retail. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Paris · Retail</p>
<h1>Multi Currency Retail</h1>
<p>Paris is where Stoneworks put Multi Currency Retail. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Stoneworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Stoneworks keeps</h2>
<p class="lede">These six books are the operating record for Multi Currency Retail. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Multi Currency Retail</h3><p>Counter, SKU, Aisle, Floor note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Multi Currency Retail</h3><p>Shopper, Loyalty code, Visits, Last visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Stoneworks</h3><p>Money record, Issued, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Person, Shift, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Multi Currency Retail</h3><p>Supplier, Supplier SKU, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Stoneworks</h3><p>Entry, Time, Witness, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Stoneworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@multi-currency-retail.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@multi-currency-retail.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
