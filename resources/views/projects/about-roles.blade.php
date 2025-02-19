<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-10">
            {{ __('About Roles') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Rettangolo 1 -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg transform transition-transform duration-300 hover:scale-105 hover:border-black border-2">
                    <h2 class="text-xl font-bold mb-4">Software Engineer</h2>
                    <p class="text-gray-700">Designs, develops, and maintains software applications, ensuring their functionality, security, and efficiency.</p>
                </div>
                <!-- Rettangolo 2 -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg transform transition-transform duration-300 hover:scale-105 hover:border-black border-2">
                    <h2 class="text-xl font-bold mb-4">System Architect</h2>
                    <p class="text-gray-700">Designs and oversees the architecture of software systems, ensuring scalability, security, and alignment with technical requirements.</p>
                </div>
                <!-- Rettangolo 3 -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg transform transition-transform duration-300 hover:scale-105 hover:border-black border-2">
                    <h2 class="text-xl font-bold mb-4">Regulatory Affairs Specialist</h2>
                    <p class="text-gray-700">Ensures compliance with medical device regulations, managing submissions and certifications for product approval.</p>
                </div>
                <!-- Rettangolo 4 -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg transform transition-transform duration-300 hover:scale-105 hover:border-black border-2">
                    <h2 class="text-xl font-bold mb-4">Quality Assurance (QA) Engineer</h2>
                    <p class="text-gray-700">Develops and executes tests to ensure software meets the highest standards of quality, functionality, and safety.</p>
                </div>
                <!-- Rettangolo 5 -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg transform transition-transform duration-300 hover:scale-105 hover:border-black border-2">
                    <h2 class="text-xl font-bold mb-4">Risk Manager</h2>
                    <p class="text-gray-700">Identifies, assesses, and mitigates potential risks related to product development and usage, ensuring safety and regulatory compliance.</p>
                </div>
                <!-- Rettangolo 6 -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg transform transition-transform duration-300 hover:scale-105 hover:border-black border-2">
                    <h2 class="text-xl font-bold mb-4">Product Manager</h2>
                    <p class="text-gray-700">Leads product development, defines product strategy, prioritizes features, and ensures the product aligns with market needs and regulatory requirements.</p>
                </div>
                <!-- Rettangolo 7 -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg transform transition-transform duration-300 hover:scale-105 hover:border-black border-2">
                    <h2 class="text-xl font-bold mb-4">Clinical Validation Specialist</h2>
                    <p class="text-gray-700">Validates the clinical performance and safety of software products, ensuring their effectiveness through real-world data and trials.</p>
                </div>
                <!-- Rettangolo 8 -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg transform transition-transform duration-300 hover:scale-105 hover:border-black border-2">
                    <h2 class="text-xl font-bold mb-4">Cybersecurity Specialist</h2>
                    <p class="text-gray-700">Protects the software from cyber threats, ensuring data integrity, privacy, and compliance with security regulations such as HIPAA or GDPR.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
