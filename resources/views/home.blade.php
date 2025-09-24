@extends('layouts.app')


@section('title', 'Home')


@section('content')

 <div class="container mx-auto px-4 grid grid-cols-1 sm:grid-cols-2 gap-6 lg:gap-12 h-full items-center">
    
    <!-- section one title -->
    <div class="p-6 lg:p-12 sm:order-1">
        <div class="max-w-xl mx-auto lg:mx-0">
            
            <!-- Floating Image and Text -->
            <div class="relative flex flex-col lg:flex-row items-start mb-6">
                <img src="{{ Vite::asset('resources/assets/images/home_title_line.svg') }}" 
                     class="max-h-[30vw] h-full rtl:-scale-x-100" 
                     alt="Company Illustration">

                <div class="absolute left-[10%] sm:left-[17%] bottom-[55%] translate-y-[50%] text-left">
                    <div class="flex flex-col mb-1">
                        <h1 class="font-bold text-gray-800 dark:text-white uppercase text-[clamp(20px,2.4vw,44px)] leading-[normal]">
                            Welcome to the
                        </h1>

                        <h1 class="typewriter font-bold text-blue-600 dark:text-blue-400 uppercase text-[clamp(20px,3vw,46px)] leading-[normal]">
                            User Management
                        </h1>

                    </div>
                    <h2 class=" text-[clamp(11px,2vw,25px)] font-medium text-gray-800 dark:text-white">
                        Application
                    </h2>
                </div>
            </div>

            <!-- Description and Buttons -->
            <div class="space-y-6">
                <p class="text-base text-[clamp(11px,1vw,20px)] text-gray-700 dark:text-gray-300 leading-relaxed">
                   Efficiently manage user accounts, roles, and permissions with an intuitive interface. 
                   Features include user registration, profile management, advanced filtering, and real-time updates.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <!-- Get_Start Button -->
                    <a href="/users" class="px-6 py-3 flex gap-2 items-center rounded-lg bg-blue-600 text-white hover:bg-blue-500 transition text-center w-max">
                        <span>Get Started</span> <i class="fas fa-arrow-right translate-y-[1px]"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- section two (home_img) -->
    <div class="sm:order-2 flex justify-center items-center">
        <img src="{{ Vite::asset('resources/assets/images/home_img.svg') }}" 
             alt="Technology Solutions"  
             class="hidden sm:block w-full max-w-xs md:max-w-md lg:max-w-lg xl:max-w-2xl object-contain">
    </div>

 </div>

@endsection