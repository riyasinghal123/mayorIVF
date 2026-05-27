<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Responsive Header</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body class="font-sans">

    <div class="bg-white border-b hidden lg:block">

        <div class="max-w-7xl mx-auto flex justify-between items-center py-3 px-6">

            <!-- LEFT -->
            <div class="flex items-center gap-3 text-gray-600 text-sm">

                <i class="fa-solid fa-location-dot text-green-500"></i>

                <p>
                    7501 Carlton Cuevas Rd, Gulfport, MS, 39503
                </p>

            </div>

            <!-- RIGHT -->
            <div class="flex items-center gap-8">

                <span class="text-gray-600 text-sm">
                    Mon - Sat 8.00 - 18.00
                </span>

                <!-- SOCIAL -->
                <div class="flex items-center gap-5">

                    <a href="#">
                        <i
                            class="fa-brands fa-facebook-f text-gray-400 hover:text-green-500 transition-all duration-300"></i>
                    </a>

                    <a href="#">
                        <i
                            class="fa-brands fa-twitter text-gray-400 hover:text-green-500 transition-all duration-300"></i>
                    </a>

                    <a href="#">
                        <i
                            class="fa-brands fa-linkedin-in text-gray-400 hover:text-green-500 transition-all duration-300"></i>
                    </a>

                </div>

            </div>

        </div>

    </div>

    <header class="bg-white hidden lg:block">

        <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-6">

            <!-- LOGO -->
            <div>

                <div>


                    <img src="<?php echo base_url(); ?>assets/images/logo.png" alt="" class="w-[120px]">

                </div>


            </div>

            <!-- RIGHT -->
            <div class="flex items-center gap-14">

                <!-- EMAIL -->
                <div class="flex gap-4">

                    <div class="text-green-500">

                        <i class="fa-regular fa-envelope text-3xl"></i>

                    </div>

                    <div>

                        <p class="text-green-500 text-sm">
                            Email us
                        </p>

                        <p class="font-bold text-gray-800">
                            info@optico.com
                        </p>

                    </div>

                </div>

                <!-- PHONE -->
                <div class="flex gap-4">

                    <div class="text-green-500">

                        <i class="fa-solid fa-headphones text-3xl"></i>

                    </div>

                    <div>

                        <p class="text-green-500 text-sm">
                            Call us now
                        </p>

                        <p class="font-bold text-gray-800">
                            123456789
                        </p>

                    </div>

                </div>

                <!-- BUTTON -->
                <button class="border border-green-500 px-7 py-3 rounded-md text-green-500 font-semibold

                    hover:bg-green-500
                    hover:text-white
                    hover:scale-105
                    hover:shadow-lg

                    transition-all duration-300 ease-in-out">

                    APPOINTMENT

                </button>

            </div>

        </div>

    </header>

    <nav class="bg-[#3d434d] hidden lg:block">

        <div class="max-w-7xl mx-auto flex items-center justify-between px-6">

            <!-- MENU -->
            <ul class="flex items-center gap-10 text-white font-semibold py-5">

                <!-- HOME -->
                <li>
                    <a href="#" class="hover:text-green-400 transition-all duration-300">
                        HOME
                    </a>
                </li>

                <!-- ABOUT -->
                <li>
                    <a href="#" class="hover:text-green-400 transition-all duration-300">
                        ABOUT
                    </a>
                </li>

                <!-- SERVICES -->
                <li class="relative group">

                    <a href="#" class="flex items-center gap-2 hover:text-green-400 transition-all duration-300">

                        SERVICES

                        <i class="fa-solid fa-angle-down text-xs"></i>

                    </a>

                    <!-- DROPDOWN -->
                    <div class="absolute top-full left-0 mt-4 w-72 bg-white rounded-lg shadow-xl

                        opacity-0 invisible translate-y-5

                        group-hover:opacity-100
                        group-hover:visible
                        group-hover:translate-y-0

                        transition-all duration-500 z-50">

                        <ul class="py-3 text-gray-700">

                            <li>
                                <a href="#"
                                    class="block px-6 py-3 hover:bg-green-50 hover:text-green-500 transition-all duration-300">
                                    Eye Care Services
                                </a>
                            </li>

                            <li>
                                <a href="#"
                                    class="block px-6 py-3 hover:bg-green-50 hover:text-green-500 transition-all duration-300">
                                    Fertility Services
                                </a>
                            </li>

                            <li>
                                <a href="#"
                                    class="block px-6 py-3 hover:bg-green-50 hover:text-green-500 transition-all duration-300">
                                    Retina Checkup
                                </a>
                            </li>

                        </ul>

                    </div>

                </li>

                <!-- DOCTORS -->
                <li>
                    <a href="#" class="hover:text-green-400 transition-all duration-300">
                        DOCTORS
                    </a>
                </li>

                <!-- BLOG -->
                <li>
                    <a href="#" class="hover:text-green-400 transition-all duration-300">
                        BLOG
                    </a>
                </li>

                <!-- CONTACT -->
                <li>
                    <a href="#" class="hover:text-green-400 transition-all duration-300">
                        CONTACT
                    </a>
                </li>

            </ul>

            <!-- SEARCH -->
            <div>

                <i
                    class="fa-solid fa-magnifying-glass text-white hover:text-green-400 cursor-pointer transition-all duration-300">
                </i>

            </div>

        </div>

    </nav>


    <header class="lg:hidden px-4 relative">

        <div class="bg-white shadow-sm">

            <!-- TOP -->
            <div class="flex items-center justify-between px-6 py-6">

                <!-- LOGO -->
                <div>


                    <img src="<?php echo base_url(); ?>assets/images/logo.png" alt="" class="w-[120px]">

                </div>

                <!-- RIGHT -->
                <div class="flex items-center gap-6">

                    <!-- SEARCH -->
                    <i class="fa-solid fa-magnifying-glass

                        text-lg sm:text-xl md:text-2xl

                        text-gray-700

                        hover:text-green-500

                        cursor-pointer

                        transition-all duration-300">
                    </i>

                    <!-- MENU BUTTON -->
                    <button id="menuBtn">

                        <i class="fa-solid fa-bars

                            text-2xl sm:text-3xl md:text-4xl

                            text-black

                            hover:text-green-500

                            transition-all duration-300">
                        </i>

                    </button>

                </div>

            </div>

        </div>


        <div id="mobileMenu" class="absolute left-4 right-4 top-full mt-2 bg-white shadow-xl rounded-lg overflow-hidden

            max-h-0 opacity-0 invisible

            transition-all duration-500 ease-in-out z-50">

            <ul class="text-gray-700 font-semibold">

                <!-- HOME -->
                <li>
                    <a href="#"
                        class="block px-6 py-4 border-b hover:bg-green-50 hover:text-green-500 transition-all duration-300">
                        HOME
                    </a>
                </li>

                <!-- ABOUT -->
                <li>
                    <a href="#"
                        class="block px-6 py-4 border-b hover:bg-green-50 hover:text-green-500 transition-all duration-300">
                        ABOUT CLINIC
                    </a>
                </li>

                <!-- SERVICES -->
                <li>

                    <!-- BUTTON -->
                    <button id="serviceBtn"
                        class="w-full flex items-center justify-between px-6 py-4 border-b hover:bg-green-50 hover:text-green-500 transition-all duration-300">

                        SERVICES

                        <i id="serviceIcon" class="fa-solid fa-angle-down transition-all duration-300">
                        </i>

                    </button>

                    <!-- DROPDOWN -->
                    <div id="serviceDropdown"
                        class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out bg-gray-50">

                        <a href="#" class="block px-10 py-4 border-b hover:text-green-500 transition-all duration-300">
                            Eye Care Services
                        </a>

                        <a href="#" class="block px-10 py-4 border-b hover:text-green-500 transition-all duration-300">
                            Fertility Services
                        </a>

                        <a href="#" class="block px-10 py-4 hover:text-green-500 transition-all duration-300">
                            Retina Checkup
                        </a>

                    </div>

                </li>

                <!-- DOCTORS -->
                <li>
                    <a href="#"
                        class="block px-6 py-4 border-b hover:bg-green-50 hover:text-green-500 transition-all duration-300">
                        DOCTORS
                    </a>
                </li>

                <!-- GALLERY -->
                <li>
                    <a href="#"
                        class="block px-6 py-4 border-b hover:bg-green-50 hover:text-green-500 transition-all duration-300">
                        GALLERY
                    </a>
                </li>

                <!-- BLOG -->
                <li>
                    <a href="#"
                        class="block px-6 py-4 border-b hover:bg-green-50 hover:text-green-500 transition-all duration-300">
                        BLOG
                    </a>
                </li>

                <!-- CONTACT -->
                <li>
                    <a href="#"
                        class="block px-6 py-4 hover:bg-green-50 hover:text-green-500 transition-all duration-300">
                        CONTACT
                    </a>
                </li>

            </ul>

        </div>

    </header>


    <script>

        // MOBILE MENU
        const menuBtn = document.getElementById("menuBtn");
        const mobileMenu = document.getElementById("mobileMenu");

        let isMenuOpen = false;

        menuBtn.addEventListener("click", () => {

            if (!isMenuOpen) {

                mobileMenu.classList.remove(
                    "max-h-0",
                    "opacity-0",
                    "invisible"
                );

                mobileMenu.classList.add(
                    "max-h-[1000px]",
                    "opacity-100",
                    "visible"
                );

                isMenuOpen = true;

            } else {

                mobileMenu.classList.remove(
                    "max-h-[1000px]",
                    "opacity-100",
                    "visible"
                );

                mobileMenu.classList.add(
                    "max-h-0",
                    "opacity-0",
                    "invisible"
                );

                isMenuOpen = false;

            }

        });

        // SERVICES DROPDOWN
        const serviceBtn = document.getElementById("serviceBtn");
        const serviceDropdown = document.getElementById("serviceDropdown");
        const serviceIcon = document.getElementById("serviceIcon");

        let isServiceOpen = false;

        serviceBtn.addEventListener("click", () => {

            if (!isServiceOpen) {

                serviceDropdown.classList.remove("max-h-0");

                serviceDropdown.classList.add("max-h-[300px]");

                serviceIcon.classList.add("rotate-180");

                isServiceOpen = true;

            } else {

                serviceDropdown.classList.remove("max-h-[300px]");

                serviceDropdown.classList.add("max-h-0");

                serviceIcon.classList.remove("rotate-180");

                isServiceOpen = false;

            }

        });

    </script>

</body>

</html>