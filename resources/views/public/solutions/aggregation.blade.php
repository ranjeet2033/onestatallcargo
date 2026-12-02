@extends('layouts.public')
@section('title', 'Unified eCommerce Shipping & Logistics Platform | OneStall Cargo')
@section('meta_description', 'Manage B2C parcel shipping, B2B bulk cargo, international freight, and hyperlocal delivery across 29,000+ PIN codes from a single OneStall Cargo dashboard.')

@section('content')
<section class="bg-gradient-to-r from-blue-50/40 via-white to-blue-50/40 py-14">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-5xl font-extrabold text-brand-navy mb-4">
            Unified <span class="text-brand-red">eCommerce Shipping</span> &amp; Logistics Platform
        </h1>
        <p class="text-base md:text-lg text-gray-700 mb-8 font-medium">
            OneStall Cargo powers B2C eCommerce deliveries, B2B heavy cargo, international air freight, and hyperlocal shipping across 29,000+ PIN codes in India.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('solutions.b2c') }}" class="px-8 py-3.5 rounded-full bg-brand-red text-white font-bold text-sm hover:bg-brand-redHover transition">
                Explore B2C Shipping
            </a>
            <a href="{{ route('pricing') }}" class="px-8 py-3.5 rounded-full border-2 border-brand-navy text-brand-navy font-bold text-sm hover:bg-brand-navy hover:text-white transition">
                Calculate Rates
            </a>
        </div>
    </div>
</section>
@endsection
