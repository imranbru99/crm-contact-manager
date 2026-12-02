@extends('layouts.app')

@section('title', 'Rolodex')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Medellin</p>
        <h1>Rolodex</h1>
        <p>Rolodex is a work contact: the company, the role, and the best way to reach them.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Contacts</a>
        </div>
        <ul><li><strong>Name</strong> — stored on each Contact Manager record.</li><li><strong>Company</strong> — stored on each Contact Manager record.</li><li><strong>Role</strong> — stored on each Contact Manager record.</li><li><strong>Best reach</strong> — stored on each Contact Manager record.</li></ul>
    </div>
</section>
@endsection
