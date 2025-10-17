<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Website</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .hero-pattern {
            background-color: #f8fafc;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%239C92AC' fill-opacity='0.1'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <!-- Navigation -->
    <nav class="bg-white shadow-md fixed w-full z-10">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <span class="text-xl font-bold text-indigo-600">MyPortfolio</span>
                </div>
                
                <div class="hidden md:flex space-x-8">
                    <a href="#home" class="text-gray-700 hover:text-indigo-600 font-medium">Home</a>
                    <a href="#about" class="text-gray-700 hover:text-indigo-600 font-medium">Tentang</a>
                    <a href="#portfolio" class="text-gray-700 hover:text-indigo-600 font-medium">Portfolio</a>
                    <a href="#contact" class="text-gray-700 hover:text-indigo-600 font-medium">Kontak</a>
                </div>
                
                <div class="md:hidden">
                    <button class="text-gray-700 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-pattern pt-24 pb-16 md:pt-32 md:pb-24">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0">
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Hai, Saya <span class="text-indigo-600">Web Developer</span></h1>
                    <p class="text-gray-600 text-lg mb-6">
                        Saya membuat website modern dan responsive dengan teknologi terbaru.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#portfolio" class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-indigo-700 transition duration-300">
                            Lihat Portfolio
                        </a>
                        <a href="#contact" class="border border-indigo-600 text-indigo-600 px-6 py-3 rounded-lg font-medium hover:bg-indigo-50 transition duration-300">
                            Hubungi Saya
                        </a>
                    </div>
                </div>
                
                <div class="md:w-1/2 flex justify-center">
                    <div class="w-64 h-64 bg-indigo-100 rounded-full flex items-center justify-center overflow-hidden">
                        <img 
                            src="https://placeholder-image-service.onrender.com/image/300x300?prompt=A%20professional%20web%20developer%20working%20on%20a%20laptop%20with%20code%20on%20the%20screen&id=1a2b3c4d-5e6f-7g8h-9i0j" 
                            alt="Web developer working on a laptop with code visible on screen" 
                            class="w-full h-full object-cover"
                        />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Tentang Saya</h2>
            
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <img 
                        src="https://placeholder-image-service.onrender.com/image/400x300?prompt=A%20person%20working%20at%20a%20desk%20with%20multiple%20monitors%20showing%20code%20and%20design%20tools&id=2b3c4d5e-6f7g-8h9i-0j1k" 
                        alt="Developer workspace with multiple monitors showing code and design applications" 
                        class="rounded-lg shadow-lg w-full"
                    />
                </div>
                
                <div>
                    <h3 class="text-2xl font-semibold text-gray-800 mb-4">Keahlian & Pengalaman</h3>
                    <p class="text-gray-600 mb-6">
                        Dengan pengalaman lebih dari 3 tahun di bidang web development, saya menguasai berbagai teknologi modern untuk membangun website yang responsive, cepat, dan user-friendly.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-indigo-600 mb-2">Frontend</h4>
                            <p class="text-sm text-gray-600">HTML, CSS, JavaScript, React, Tailwind</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-indigo-600 mb-2">Backend</h4>
                            <p class="text-sm text-gray-600">PHP, MySQL, Node.js, Laravel</p>
                        </div>
                    </div>
                    
                    <a href="#contact" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-indigo-700 transition duration-300">
                        Mari Bekerja Sama
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="py-16 bg-gray-50">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Portfolio Saya</h2>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Project 1 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden card-hover">
                    <img 
                        src="https://placeholder-image-service.onrender.com/image/400x250?prompt=A%20modern%20e-commerce%20website%20with%20product%20showcase%20and%20shopping%20cart&id=3c4d5e6f-7g8h-9i0j-1k2l" 
                        alt="Modern e-commerce website interface with product catalog and shopping features" 
                        class="w-full h-48 object-cover"
                    />
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">E-Commerce Website</h3>
                        <p class="text-gray-600 mb-4">Website toko online dengan fitur lengkap dan responsive design.</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded">PHP</span>
                            <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded">MySQL</span>
                            <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded">JavaScript</span>
                        </div>
                    </div>
                </div>
                
                <!-- Project 2 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden card-hover">
                    <img 
                        src="https://placeholder-image-service.onrender.com/image/400x250?prompt=A%20clean%20corporate%20website%20with%20professional%20design%20and%20company%20information&id=4d5e6f7g-8h9i-0j1k-2l3m" 
                        alt="Corporate business website with professional layout and company information sections" 
                        class="w-full h-48 object-cover"
                    />
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Company Profile</h3>
                        <p class="text-gray-600 mb-4">Website perusahaan dengan design profesional dan modern.</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded">HTML</span>
                            <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded">CSS</span>
                            <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded">JavaScript</span>
                        </div>
                    </div>
                </div>
                
                <!-- Project 3 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden card-hover">
                    <img 
                        src="https://placeholder-image-service.onrender.com/image/400x250?prompt=A%20blog%20platform%20with%20article%20cards%2C%20categories%2C%20and%20clean%20typography&id=5e6f7g8h-9i0j-1k2l-3m4n" 
                        " alt="Modern blog platform with article listings, categories, and clean reading experience" 
                        class="w-full h-48 object-cover"
                    />
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Blog Platform</h3>
                        <p class="text-gray-600 mb-4">Platform blog dengan CMS custom dan responsive design.</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded">PHP</span>
                            <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded">MySQL</span>
                            <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded">Bootstrap</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Hubungi Saya</h2>
            
            <div class="bg-gray-50 rounded-lg shadow-md p-8">
                <form action="" method="POST" class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" id="name" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" id="email" name="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        </div>
                    </div>
                    
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subjek</label>
                        <input type="text" id="subject" name="subject" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Pesan</label>
                        <textarea id="message" name="message" rows="5" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"></textarea>
                    </div>
                    
                    <button type="submit" class="w-full bg-indigo-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-indigo-700 transition duration-300">
                        Kirim Pesan
                    </button>
                </form>
                
                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $name = htmlspecialchars($_POST['name']);
                    $email = htmlspecialchars($_POST['email']);
                    $subject = htmlspecialchars($_POST['subject']);
                    $message = htmlspecialchars($_POST['message']);
                    
                    echo "<div class='mt-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg'>";
                    echo "<p class='font-semibold'>Terima kasih, $name!</p>";
                    echo "<p>Pesan Anda telah berhasil dikirim. Saya akan membalas ke email $email segera.</p>";
                    echo "</div>";
                }
                ?>
            </div>
            
            <div class="mt-12 grid md:grid-cols-3 gap-8 text-center">
                <div class="p-6 bg-gray-50 rounded-lg">
                    <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Email</h3>
                    <p class="text-gray-600">email@example.com</p>
                </div>
                
                <div class="p-6 bg-gray-50 rounded-lg">
                    <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Telepon</h3>
                    <p class="text-gray-600">+62 812 3456 7890</p>
                </div>
                
                <div class="p-6 bg-gray-50 rounded-lg">
                    <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Lokasi</h3>
                    <p class="text-gray-600">Jakarta, Indonesia</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <p>&copy; 2024 MyPortfolio. All rights reserved.</p>
            <div class="flex justify-center space-x-6 mt-4">
                <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                </a>
                <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm3 8h-1.35c-.538 0-.65.221-.65.778v1.222h2l-.209 2h-1.791v7h-3v-7h-2v-2h2v-2.308c0-1.769.931-2.692 3.029-2.692h1.971v3z"/></svg>
                </a>
                <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                </a>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling untuk navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>
