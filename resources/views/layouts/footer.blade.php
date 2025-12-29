<footer class="bg-gradient-to-b from-gray-50 to-white border-t border-gray-200 mt-20">
    <!-- Main Footer -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Brand & Description -->
<div class="space-y-4">
    <a href="{{ route('home') }}"
       class="flex items-center space-x-2 group inline-block">

        <!-- Icon -->
        <div class="w-10 h-10 rounded-xl flex items-center justify-center
                    transform group-hover:rotate-12
                    transition-transform duration-500 shadow-lg"
             style="background-color: #0893d7;">
            <span class="text-white font-bold text-lg">A</span>
        </div>

        <!-- Text -->
        <span class="text-2xl font-bold"
              style="color: #0893d7;">
            ArulShop
        </span>
    </a>

                <p class="text-gray-600 text-sm leading-relaxed max-w-xs">
                    Platform belanja digital terpercaya dengan pengalaman berbelanja yang aman dan mudah.
                </p>

                <!-- Social Media Minimal -->
                <div class="flex space-x-3 pt-4">
                    <a href="#" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-primary-500
                                      flex items-center justify-center text-gray-600 hover:text-white
                                      transition-all duration-300 group">
                        <i class='bx bxl-instagram text-sm group-hover:scale-110'></i>
                    </a>
                    <a href="#" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-blue-500
                                      flex items-center justify-center text-gray-600 hover:text-white
                                      transition-all duration-300 group">
                        <i class='bx bxl-twitter text-sm group-hover:scale-110'></i>
                    </a>
                    <a href="#" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-green-500
                                      flex items-center justify-center text-gray-600 hover:text-white
                                      transition-all duration-300 group">
                        <i class='bx bxl-whatsapp text-sm group-hover:scale-110'></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links Minimal -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Tautan Cepat</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('home') }}"
                           class="text-gray-600 hover:text-primary-600 flex items-center
                                  transition-all duration-200 group text-sm">
                            <i class='bx bx-chevron-right text-primary-500 mr-1
                                   transform group-hover:translate-x-1 transition-transform'></i>
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('products.index') }}"
                           class="text-gray-600 hover:text-primary-600 flex items-center
                                  transition-all duration-200 group text-sm">
                            <i class='bx bx-chevron-right text-primary-500 mr-1
                                   transform group-hover:translate-x-1 transition-transform'></i>
                            Semua Produk
                        </a>
                    </li>
                    <li>
                        <a href="#"
                           class="text-gray-600 hover:text-primary-600 flex items-center
                                  transition-all duration-200 group text-sm">
                            <i class='bx bx-chevron-right text-primary-500 mr-1
                                   transform group-hover:translate-x-1 transition-transform'></i>
                            Cara Belanja
                        </a>
                    </li>
                    <li>
                        <a href="#"
                           class="text-gray-600 hover:text-primary-600 flex items-center
                                  transition-all duration-200 group text-sm">
                            <i class='bx bx-chevron-right text-primary-500 mr-1
                                   transform group-hover:translate-x-1 transition-transform'></i>
                            Bantuan
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Minimal -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Hubungi Kami</h3>
                <ul class="space-y-3">
                    <li class="flex items-center text-gray-600 text-sm">
                        <i class='bx bx-envelope text-primary-500 mr-2'></i>
                        support@arulshop.com
                    </li>
                    <li class="flex items-center text-gray-600 text-sm">
                        <i class='bx bx-phone text-primary-500 mr-2'></i>
                        +62 812 3456 7890
                    </li>
                    <li class="flex items-center text-gray-600 text-sm">
                        <i class='bx bx-time text-primary-500 mr-2'></i>
                        09:00 - 18:00 WIB
                    </li>
                </ul>

                <!-- Newsletter Simple -->
                <div class="mt-6">
                    <p class="text-sm font-medium text-gray-800 mb-2">
                        Dapatkan info promo
                    </p>
                    <div class="relative">
                        <input type="email"
                               placeholder="Email Anda"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg
                                      focus:outline-none focus:ring-2 focus:ring-primary-500
                                      focus:border-transparent text-sm pr-12">
                        <button class="absolute right-2 top-1/2 transform -translate-y-1/2
                                      px-3 py-1 bg-primary-500 text-white text-xs rounded
                                      hover:bg-primary-600 transition-colors">
                            Gabung
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="bg-gray-50 border-t border-gray-200 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center space-y-3 md:space-y-0">
                <!-- Copyright -->
                <div class="text-gray-500 text-sm">
                    © <span id="currentYear"></span> ArulShop. Hak cipta dilindungi.
                </div>


            </div>
        </div>
    </div>
</footer>

<script>
    // Set current year
    document.getElementById('currentYear').textContent = new Date().getFullYear();
</script>
