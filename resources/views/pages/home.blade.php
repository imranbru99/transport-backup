@extends('layouts.app')
@section('title', 'Ivoryline')
@section('meta_description', 'Open Ivoryline when the fleet in Dubai needs Transport Backup handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dubai · Transport</p>
<h1>Transport Backup</h1>
<p>Open Ivoryline when the fleet in Dubai needs Transport Backup handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Ivoryline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Ivoryline keeps</h2>
<p class="lede">These six books are the operating record for Transport Backup. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Transport Backup</h3><p>Unit, Plate, Delivered, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Transport Backup</h3><p>Account, Contact, Credit ok, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ivoryline</h3><p>Money record, Payer, Due, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dubai</h3><p>Person, Role title, Phone, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Transport Backup</h3><p>Supplier, Item, Lead days, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ivoryline</h3><p>Entry, Happened, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Ivoryline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@transport-backup.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@transport-backup.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
