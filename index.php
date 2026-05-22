<?php
// Define salon details dynamically
$salon_name = "Cuts'n'Shades";
$salon_tagline = "Bridal Salon & Hair Spa";
$phone = "03323953973";
$address = "Plot 148, Block 3, Sharfabad, Bihar Muslim Coop Housing Society Near, Bahadurabad, Karachi, Pakistan";
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $salon_name . " | " . $salon_tagline; ?></title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-stone-50 text-stone-800 antialiased">

    <!-- Top Bar -->
    <div class="bg-amber-950 text-amber-100 text-xs py-2 px-4 text-center tracking-wide">
        <i class="fa-solid fa-phone mr-2"></i> Book your appointment: <a href="tel:<?php echo $phone; ?>" class="underline font-semibold"><?php echo $phone; ?></a>
    </div>

    <!-- Navigation -->
    <nav class="sticky top-0 bg-white/90 backdrop-blur-md shadow-sm z-50 transition-all">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="#" class="text-center">
                <span class="block text-2xl font-serif font-bold tracking-wider text-amber-900"><?php echo $salon_name; ?></span>
                <span class="block text-[10px] tracking-[0.25em] uppercase text-stone-500"><?php echo $salon_tagline; ?></span>
            </a>
            <div class="hidden md:flex space-x-8 text-sm font-medium tracking-wide text-stone-600">
                <a href="#about" class="hover:text-amber-700 transition">About</a>
                <a href="#services" class="hover:text-amber-700 transition">Services</a>
                <a href="#gallery" class="hover:text-amber-700 transition">Gallery</a>
                <a href="#contact" class="hover:text-amber-700 transition">Contact</a>
            </div>
            <a href="https://wa.me/<?php echo str_replace(' ', '', $phone); ?>" target="_blank" class="bg-amber-800 text-white px-5 py-2 rounded-full text-xs uppercase tracking-wider font-semibold hover:bg-amber-900 transition shadow-md">
                Book Now
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative h-[85vh] flex items-center justify-center bg-cover bg-center" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=1600&q=80');">
        <div class="text-center text-white px-4 max-w-3xl">
            <span class="text-amber-300 uppercase tracking-[0.3em] text-xs font-semibold mb-3 block">Welcome to Luxury Pampering</span>
            <h1 class="text-4xl md:text-6xl font-serif mb-6 leading-tight">Reveal Your Most Radiant Self</h1>
            <p class="text-lg mb-8 font-light text-stone-200">Karachi's premier destination for exquisite bridal transformations and rejuvenating hair therapies.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#services" class="bg-white text-stone-900 px-8 py-3 rounded-full font-medium hover:bg-amber-100 transition shadow-lg">Our Services</a>
                <a href="#contact" class="border-2 border-white text-white px-8 py-3 rounded-full font-medium hover:bg-white hover:text-stone-900 transition">Find Us</a>
            </div>
        </div>
    </header>

    <!-- About Section -->
    <section id="about" class="py-20 max-w-6xl mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <span class="text-amber-800 uppercase tracking-widest text-xs font-semibold block">The Salon Experience</span>
                <h2 class="text-3xl md:text-4xl font-serif text-stone-900">Crafting Confidence, One Detail at a Time</h2>
                <p class="text-stone-600 leading-relaxed">At <strong><?php echo $salon_name; ?></strong>, we believe your hair and bridal look are extensions of your inner elegance. Nestled in the heart of Bahadurabad, our salon offers a sanctuary where classic artistry meets modern trends.</p>
                <p class="text-stone-600 leading-relaxed">Whether you are a bride preparing for your big day or someone looking for a transformative hair spa treatment, our expert stylists use premium products and precision techniques to deliver flawless results.</p>
                <div class="pt-4 border-t border-stone-200 grid grid-cols-2 gap-4 text-center">
                    <div>
                        <span class="block text-3xl font-serif text-amber-800 font-bold">100%</span>
                        <span class="text-xs text-stone-500 uppercase tracking-wider">Premium Products</span>
                    </div>
                    <div>
                        <span class="block text-3xl font-serif text-amber-800 font-bold">Certified</span>
                        <span class="text-xs text-stone-500 uppercase tracking-wider">Bridal Experts</span>
                    </div>
                </div>
            </div>
            <div class="relative grid grid-cols-2 gap-4">
                <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=600&q=80" alt="Makeup Artistry" class="rounded-lg shadow-md mt-8">
                <img src="https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&w=600&q=80" alt="Hair Spa" class="rounded-lg shadow-md">
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="bg-stone-100 py-20">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center max-w-xl mx-auto mb-16">
                <span class="text-amber-800 uppercase tracking-widest text-xs font-semibold block mb-2">Our Menu</span>
                <h2 class="text-3xl md:text-4xl font-serif text-stone-900">Signature Services</h2>
                <div class="w-16 h-0.5 bg-amber-800 mx-auto mt-4"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">
                    <img src="https://images.unsplash.com/photo-1596178060671-7a80dc8059ea?auto=format&fit=crop&w=600&q=80" alt="Bridal Makeup" class="w-full h-56 object-cover">
                    <div class="p-6">
                        <h3 class="font-serif text-xl text-stone-900 mb-2">Bridal Makeovers</h3>
                        <p class="text-stone-600 text-sm leading-relaxed mb-4">Customized bridal luxury packages including traditional, HD, and airbrush makeup tailored to match your dream look.</p>
                    </div>
                </div>
                <!-- Service 2 -->
                <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">
                    <img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=600&q=80" alt="Hair Spa" class="w-full h-56 object-cover">
                    <div class="p-6">
                        <h3 class="font-serif text-xl text-stone-900 mb-2">Advanced Hair Spas</h3>
                        <p class="text-stone-600 text-sm leading-relaxed mb-4">Revitalize damaged hair with deep-conditioning treatments, keratin therapies, and customized scalp scaling.</p>
                    </div>
                </div>
                <!-- Service 3 -->
                <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">
                    <img src="https://images.unsplash.com/photo-1620331311520-246422fd82f9?auto=format&fit=crop&w=600&q=80" alt="Hair Cuts & Color" class="w-full h-56 object-cover">
                    <div class="p-6">
                        <h3 class="font-serif text-xl text-stone-900 mb-2">Cuts & Shades</h3>
                        <p class="text-stone-600 text-sm leading-relaxed mb-4">From precision cuts to bespoke global colors, highlights, and balayage that complement your face structure.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="py-20 max-w-6xl mx-auto px-4">
        <div class="text-center max-w-xl mx-auto mb-16">
            <span class="text-amber-800 uppercase tracking-widest text-xs font-semibold block mb-2">Our Portfolio</span>
            <h2 class="text-3xl md:text-4xl font-serif text-stone-900">Glimpses of Perfection</h2>
            <div class="w-16 h-0.5 bg-amber-800 mx-auto mt-4"></div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <img src="https://images.unsplash.com/photo-1512496015851-a90fb38ba796?auto=format&fit=crop&w=400&q=80" alt="Gallery Image 1" class="rounded-lg object-cover h-64 w-full hover:scale-105 transition duration-300 shadow">
            <img src="https://images.unsplash.com/photo-1605497746444-ac9da5848ea7?auto=format&fit=crop&w=400&q=80" alt="Gallery Image 2" class="rounded-lg object-cover h-64 w-full hover:scale-105 transition duration-300 shadow">
            <img src="https://images.unsplash.com/photo-1595476108010-b4d1f102b1b1?auto=format&fit=crop&w=400&q=80" alt="Gallery Image 3" class="rounded-lg object-cover h-64 w-full hover:scale-105 transition duration-300 shadow">
            <img src="https://images.unsplash.com/photo-1519699047748-de8e457a634e?auto=format&fit=crop&w=400&q=80" alt="Gallery Image 4" class="rounded-lg object-cover h-64 w-full hover:scale-105 transition duration-300 shadow">
        </div>
    </section>

    <!-- Contact & Map Section -->
    <section id="contact" class="bg-stone-900 text-white py-20">
        <div class="max-w-6xl mx-auto px-4 grid md:grid-cols-2 gap-12">
            <div class="space-y-6">
                <span class="text-amber-400 uppercase tracking-widest text-xs font-semibold block">Get In Touch</span>
                <h2 class="text-3xl md:text-4xl font-serif">Visit the Sanctuary</h2>
                <p class="text-stone-400 font-light">We recommend scheduling your appointments in advance, especially for bridal bookings, to ensure we allocate dedicated styling masters to you.</p>
                
                <div class="space-y-4 pt-4">
                    <div class="flex items-start space-x-4">
                        <div class="text-amber-400 mt-1"><i class="fa-solid fa-location-dot text-xl"></i></div>
                        <div>
                            <h4 class="font-semibold text-stone-200">Address</h4>
                            <p class="text-sm text-stone-400 mt-1"><?php echo $address; ?></p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="text-amber-400 mt-1"><i class="fa-solid fa-phone text-xl"></i></div>
                        <div>
                            <h4 class="font-semibold text-stone-200">Call / WhatsApp</h4>
                            <p class="text-sm text-stone-400 mt-1"><a href="tel:<?php echo $phone; ?>" class="hover:text-amber-300 transition"><?php echo $phone; ?></a></p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="text-amber-400 mt-1"><i class="fa-solid fa-clock text-xl"></i></div>
                        <div>
                            <h4 class="font-semibold text-stone-200">Timings</h4>
                            <p class="text-sm text-stone-400 mt-1">Tuesday – Sunday: 11:00 AM – 8:00 PM<br><span class="text-red-400 text-xs">(Monday Closed)</span></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Map Container -->
            <div class="w-full h-80 md:h-full min-h-[300px] bg-stone-800 rounded-xl overflow-hidden shadow-lg border border-stone-700">
                <!-- Embed Google Map targeting Sharfabad/Bahadurabad area -->
                <iframe 
                    class="w-full h-full filter invert contrast-125 saturate-50" 
                    src="https://www.google.com/maps/embed?pb=!11m18!1m12!1m3!1d3619.336496417743!2d67.0632512!3d24.8864706!2m3!1f0!2f0!3f0!3m2!1i1020!1i715!4m6!3m5!1s0x3eb33eed9714eb61:0x41ffcae2d935b0d0!8m2!3d24.8864706!4d67.0632512!16s%2Fg%2F11csb4r_3n?entry=ttu" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black text-stone-500 py-6 text-center text-xs border-t border-stone-800">
        <p>&copy; <?php echo date('Y'); ?> <?php echo $salon_name; ?> <?php echo $salon_tagline; ?>. All Rights Reserved.</p>
    </footer>

</body>
</html>
