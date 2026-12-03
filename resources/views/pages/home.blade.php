@extends('layouts.app')
@section('title', 'Oakforge')
@section('meta_description', 'Open Oakforge when the site in Shanghai needs Construction Project Manager handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Shanghai · Construction</p>
<h1>Construction Project Manager</h1>
<p>Open Oakforge when the site in Shanghai needs Construction Project Manager handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Oakforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Oakforge keeps</h2>
<p class="lede">These six books are the operating record for Construction Project Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Construction Project Manager</h3><p>Job code, Client, Started, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Construction Project Manager</h3><p>Account, Contact, City, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Oakforge</h3><p>Payer, Due, Tax, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Shanghai</h3><p>Role title, Hourly rate, Active, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Construction Project Manager</h3><p>Item, Last cost, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Oakforge</h3><p>Location, Closed, Witness, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Oakforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@construction-project-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@construction-project-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
