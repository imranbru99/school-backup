@extends('layouts.app')
@section('title', 'Hearthroom')
@section('meta_description', 'Hearthroom in Paris: For education in Paris, Hearthroom uses School Backup instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Paris · Education</p>
<h1>School Backup</h1>
<p>Hearthroom in Paris: For education in Paris, Hearthroom uses School Backup instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Hearthroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Hearthroom keeps</h2>
<p class="lede">These six books are the operating record for School Backup. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>School Backup</h3><p>Learner code, Course, Session date, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · School Backup</h3><p>Learner, Guardian, Attendance, Active</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Hearthroom</h3><p>Reference, Currency, Money note, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Station, Review, Overtime ok, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · School Backup</h3><p>Supplier contact, Minimum order, Contract until, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Hearthroom</h3><p>Location, Follow up, Closed, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Hearthroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@school-backup.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@school-backup.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
