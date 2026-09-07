@extends('layouts.app')

@section('title', 'Test - LocalSkill')

@section('content')

<section class="py-5">
    <div class="container">
        <div class="text-center py-5">

            <h1 class="display-4 fw-bold">
                LocalSkill
            </h1>

            <p class="lead text-secondary mt-3">
                Dari Skill Menjadi Peluang Ekonomi.
            </p>

            <a href="{{ url('/') }}" class="btn localskill-btn-primary mt-3">
                Kembali ke Beranda
            </a>

        </div>
    </div>
</section>

@endsection