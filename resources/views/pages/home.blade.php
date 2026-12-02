@extends('layouts.app')

@section('title', 'Projectstencil')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Osaka</p>
        <h1>Projectstencil</h1>
        <p>Projectstencil is a reusable project shape: the name, the steps, and the typical days.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Templates</a>
        </div>
        <ul><li><strong>Template</strong> — stored on each Project Templates record.</li><li><strong>Steps</strong> — stored on each Project Templates record.</li><li><strong>Typical days</strong> — stored on each Project Templates record.</li><li><strong>Active</strong> — stored on each Project Templates record.</li></ul>
    </div>
</section>
@endsection
