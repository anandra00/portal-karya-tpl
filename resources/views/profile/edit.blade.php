@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<x-page-header
    code="AKUN / PENGATURAN"
    title="Profil Saya"
    description="Kelola nama tampilan, kata sandi, dan keamanan akun portal TRPL."
/>

<section class="bg-paper dark:bg-night-canvas py-10 md:py-14 transition-colors duration-200">
    <div class="max-w-[960px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule rounded-[2px] p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule rounded-[2px] p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="bg-white dark:bg-night-surface border border-red-300 dark:border-red-900 rounded-[2px] p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</section>
@endsection
