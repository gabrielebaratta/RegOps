    <form method="POST" action="{{ route('project.system.store', $project->id) }}">
        @csrf

        <!-- Software Safety Classification -->
        <div>
            <x-input-label for="software_safety_classification" :value="__('Software Safety Classification')" />
            <textarea id="software_safety_classification" class="block mt-1 w-full border-gray-300 rounded-md" name="software_safety_classification" rows="3" required>{{ old('software_safety_classification') }}</textarea>
            <x-input-error :messages="$errors->get('software_safety_classification')" class="mt-2" />
        </div>

        <!-- Measuring Function -->
        <div class="mt-4">
            <x-input-label for="measuring_function" :value="__('Measuring Function')" />
            <textarea id="measuring_function" class="block mt-1 w-full border-gray-300 rounded-md" name="measuring_function" rows="3" required>{{ old('measuring_function') }}</textarea>
            <x-input-error :messages="$errors->get('measuring_function')" class="mt-2" />
        </div>

        <!-- Combination with Other Products -->
        <div class="mt-4">
            <x-input-label for="combination_with_other_products" :value="__('Combination with Other Products')" />
            <textarea id="combination_with_other_products" class="block mt-1 w-full border-gray-300 rounded-md" name="combination_with_other_products" rows="3" required>{{ old('combination_with_other_products') }}</textarea>
            <x-input-error :messages="$errors->get('combination_with_other_products')" class="mt-2" />
        </div>

        <!-- Product Lifetime -->
        <div class="mt-4">
            <x-input-label for="product_lifetime" :value="__('Product Lifetime')" />
            <textarea id="product_lifetime" class="block mt-1 w-full border-gray-300 rounded-md" name="product_lifetime" rows="3" required>{{ old('product_lifetime') }}</textarea>
            <x-input-error :messages="$errors->get('product_lifetime')" class="mt-2" />
        </div>

        <!-- System Requirements -->
        <div class="mt-4">
            <x-input-label for="system_requirements" :value="__('System Requirements')" />
            <textarea id="system_requirements" class="block mt-1 w-full border-gray-300 rounded-md" name="system_requirements" rows="3" required>{{ old('system_requirements') }}</textarea>
            <x-input-error :messages="$errors->get('system_requirements')" class="mt-2" />
        </div>

        <!-- Linguaggi di Programmazione Usati -->
        <div class="mt-8">
            <h3 class="text-lg font-semibold mb-4">Programming Languages Used</h3>
            <div id="languages-container">
                <div class="flex space-x-4 mb-2">
                    <div class="w-1/4">
                        <x-input-label for="languages[0][name]" :value="__('Language Name')" />
                        <x-text-input id="languages[0][name]" name="languages[0][name]" class="block w-full" type="text" required />
                    </div>
                    <div class="w-1/2">
                        <x-input-label for="languages[0][description]" :value="__('Description')" />
                        <x-textarea id="languages[0][description]" name="languages[0][description]" class="block w-full" rows="2" required></x-textarea>
                    </div>
                    <div class="w-1/4">
                        <x-input-label for="languages[0][version]" :value="__('Version')" />
                        <x-text-input id="languages[0][version]" name="languages[0][version]" class="block w-full" type="text" required />
                    </div>
                </div>
            </div>
            <button type="button" id="add-language" class="mt-2 px-4 py-2 bg-blue-500 text-white rounded">Add Language</button>
        </div>

        <!-- Software di Sviluppo Utilizzati -->
        <div class="mt-8">
            <h3 class="text-lg font-semibold mb-4">Development Software Used</h3>
            <div id="software-container">
                <div class="flex space-x-4 mb-2">
                    <div class="w-1/4">
                        <x-input-label for="software[0][name]" :value="__('Software Name')" />
                        <x-text-input id="software[0][name]" name="software[0][name]" class="block w-full" type="text" required />
                    </div>
                    <div class="w-1/2">
                        <x-input-label for="software[0][description]" :value="__('Description')" />
                        <x-textarea id="software[0][description]" name="software[0][description]" class="block w-full" rows="2" required></x-textarea>
                    </div>
                    <div class="w-1/4">
                        <x-input-label for="software[0][version]" :value="__('Version')" />
                        <x-text-input id="software[0][version]" name="software[0][version]" class="block w-full" type="text" required />
                    </div>
                </div>
            </div>
            <button type="button" id="add-software" class="mt-2 px-4 py-2 bg-blue-500 text-white rounded">Add Software</button>
        </div>

        <!-- Avoid Common Software Defects -->
        <div class="mt-4">
            <x-input-label for="avoid_common_software_defects" :value="__('Avoid Common Software Defects')" />
            <textarea id="avoid_common_software_defects" class="block mt-1 w-full border-gray-300 rounded-md" name="avoid_common_software_defects" rows="3" required>{{ old('avoid_common_software_defects') }}</textarea>
            <x-input-error :messages="$errors->get('avoid_common_software_defects')" class="mt-2" />
        </div>

        <!-- Configuration Management and Version Control -->
        <div class="mt-4">
            <x-input-label for="configuration_management_and_version_control" :value="__('Configuration Management and Version Control')" />
            <textarea id="configuration_management_and_version_control" class="block mt-1 w-full border-gray-300 rounded-md" name="configuration_management_and_version_control" rows="3" required>{{ old('configuration_management_and_version_control') }}</textarea>
            <x-input-error :messages="$errors->get('configuration_management_and_version_control')" class="mt-2" />
        </div>

        <!-- Documentation Activities -->
        <div class="mt-4">
            <x-input-label for="documentation_activities" :value="__('Documentation Activities')" />
            <textarea id="documentation_activities" class="block mt-1 w-full border-gray-300 rounded-md" name="documentation_activities" rows="3" required>{{ old('documentation_activities') }}</textarea>
            <x-input-error :messages="$errors->get('documentation_activities')" class="mt-2" />
        </div>

        <!-- Implementation Verification Activities -->
        <div class="mt-4">
            <x-input-label for="implementation_verification_activities" :value="__('Implementation Verification Activities')" />
            <textarea id="implementation_verification_activities" class="block mt-1 w-full border-gray-300 rounded-md" name="implementation_verification_activities" rows="3" required>{{ old('implementation_verification_activities') }}</textarea>
            <x-input-error :messages="$errors->get('implementation_verification_activities')" class="mt-2" />
        </div>

        <!-- Software System Test Activities -->
        <div class="mt-4">
            <x-input-label for="software_system_test_activities" :value="__('Software System Test Activities')" />
            <textarea id="software_system_test_activities" class="block mt-1 w-full border-gray-300 rounded-md" name="software_system_test_activities" rows="3" required>{{ old('software_system_test_activities') }}</textarea>
            <x-input-error :messages="$errors->get('software_system_test_activities')" class="mt-2" />
        </div>

        <!-- Validation Activities -->
        <div class="mt-4">
            <x-input-label for="validation_activities" :value="__('Validation Activities')" />
            <textarea id="validation_activities" class="block mt-1 w-full border-gray-300 rounded-md" name="validation_activities" rows="3" required>{{ old('validation_activities') }}</textarea>
            <x-input-error :messages="$errors->get('validation_activities')" class="mt-2" />
        </div>

        <!-- Maintenance Activities -->
        <div class="mt-4">
            <x-input-label for="maintenance_activities" :value="__('Maintenance Activities')" />
            <textarea id="maintenance_activities" class="block mt-1 w-full border-gray-300 rounded-md" name="maintenance_activities" rows="3" required>{{ old('maintenance_activities') }}</textarea>
            <x-input-error :messages="$errors->get('maintenance_activities')" class="mt-2" />
        </div>

        <input type="hidden" name="projectId" id="projectId" value="{{$project->id}}">

        <!-- Submit Button -->
        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ms-4">
                {{ __('Save System') }}
            </x-primary-button>
        </div>
    </form>

    <!-- Script per aggiungere dinamicamente righe -->
    <script>
        let languageIndex = 1;
        let softwareIndex = 1;

        document.getElementById('add-language').addEventListener('click', function() {
            let container = document.getElementById('languages-container');
            let newRow = `
                <div class="flex space-x-4 mb-2">
                    <div class="w-1/4">
                        <x-input-label for="languages[\${languageIndex}][name]" :value="__('Language Name')" />
                        <x-text-input id="languages[\${languageIndex}][name]" name="languages[\${languageIndex}][name]" class="block w-full" type="text" required />
                    </div>
                    <div class="w-1/2">
                        <x-input-label for="languages[\${languageIndex}][description]" :value="__('Description')" />
                        <x-textarea id="languages[\${languageIndex}][description]" name="languages[\${languageIndex}][description]" class="block w-full" rows="2" required></x-textarea>
                    </div>
                    <div class="w-1/4">
                        <x-input-label for="languages[\${languageIndex}][version]" :value="__('Version')" />
                        <x-text-input id="languages[\${languageIndex}][version]" name="languages[\${languageIndex}][version]" class="block w-full" type="text" required />
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', newRow);
            languageIndex++;
        });

        document.getElementById('add-software').addEventListener('click', function() {
            let container = document.getElementById('software-container');
            let newRow = `
                <div class="flex space-x-4 mb-2">
                    <div class="w-1/4">
                        <x-input-label for="software[\${softwareIndex}][name]" :value="__('Software Name')" />
                        <x-text-input id="software[\${softwareIndex}][name]" name="software[\${softwareIndex}][name]" class="block w-full" type="text" required />
                    </div>
                    <div class="w-1/2">
                        <x-input-label for="software[\${softwareIndex}][description]" :value="__('Description')" />
                        <x-textarea id="software[\${softwareIndex}][description]" name="software[\${softwareIndex}][description]" class="block w-full" rows="2" required></x-textarea>
                    </div>
                    <div class="w-1/4">
                        <x-input-label for="software[\${softwareIndex}][version]" :value="__('Version')" />
                        <x-text-input id="software[\${softwareIndex}][version]" name="software[\${softwareIndex}][version]" class="block w-full" type="text" required />
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', newRow);
            softwareIndex++;
        });
    </script>

