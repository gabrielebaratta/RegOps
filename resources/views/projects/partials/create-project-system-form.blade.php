    <form method="POST" action="{{ route('project.system.store', [$project->id, $version->id]) }}">
        @csrf

        @php
            $latestSystem = $project->system()->latest()->first();
        @endphp

        <!-- Software Safety Classification -->
        <div>
            <x-input-label for="software_safety_classification" :value="__('Software Safety Classification')" />
            <textarea placeholder="The software safety classification for [enter device name] has been established as class [XXXX] per IEC 62304:2006/AMD1:2015 based on the decision-making process outlined in table 3 and in paragraph 4.3 of the norm. A malfunction of, or latent design flaw in the software device may lead to situations with unacceptable risks [for example: false-positive and false-negative diagnosis, resulting in unnecessary interventions or missed necessary interventions]. This excludes software safety class A. Serious injuries or death, however, can be ruled out because [XXXX]. Considering these risk control measures external to the software system, safety class C can be ruled out, resulting in class B." id="software_safety_classification" class="block mt-1 w-full border-gray-300 rounded-md" name="software_safety_classification" rows="3" required>{{ old('software_safety_classification', $latestSystem->software_safety_classification ?? 'The software safety classification for [enter device name] has been established as class [XXXX] per IEC 62304:2006/AMD1:2015 based on the decision-making process outlined in table 3 and in paragraph 4.3 of the norm. A malfunction of, or latent design flaw in the software device may lead to situations with unacceptable risks [for example: false-positive and false-negative diagnosis, resulting in unnecessary interventions or missed necessary interventions]. This excludes software safety class A. Serious injuries or death, however, can be ruled out because [XXXX]. Considering these risk control measures external to the software system, safety class C can be ruled out, resulting in class B.') }}</textarea>
            <x-input-error :messages="$errors->get('software_safety_classification')" class="mt-2" />
        </div>

        <!-- Measuring Function -->
        <div class="mt-4">
            <x-input-label for="measuring_function" :value="__('Measuring Function')" />
            <textarea placeholder="The [enter device name] does not include a measuring function, as described in EU Regulation 2017/45 and relevant regulatory guidance documents. The definition of MEDDEV 2.1-5 for measuring functions does not apply because [XXX]." id="measuring_function" class="block mt-1 w-full border-gray-300 rounded-md" name="measuring_function" rows="3" required>{{ old('measuring_function', $latestSystem->measuring_function ?? 'The [enter device name] does not include a measuring function, as described in EU Regulation 2017/45 and relevant regulatory guidance documents. The definition of MEDDEV 2.1-5 for measuring functions does not apply because [XXX].') }}</textarea>
            <x-input-error :messages="$errors->get('measuring_function')" class="mt-2" />
        </div>

        <!-- Combination with Other Products -->
        <div class="mt-4">
            <x-input-label for="combination_with_other_products" :value="__('Combination with Other Products')" />
            <textarea placeholder="To achieve its intended purpose, the [enter device name] is intended to be used in combination with [for example: MRI/CT scanners that produce imaging data]. Specifications for compatible equipment are described in the List of Software Requirements as well as in the Instructions for Use. Relevant verification and validation tests will be added to the documentation." id="combination_with_other_products" class="block mt-1 w-full border-gray-300 rounded-md" name="combination_with_other_products" rows="3" required>{{ old('combination_with_other_products', $latestSystem->combination_with_other_products ?? 'To achieve its intended purpose, the [enter device name] is intended to be used in combination with [for example: MRI/CT scanners that produce imaging data]. Specifications for compatible equipment are described in the List of Software Requirements as well as in the Instructions for Use. Relevant verification and validation tests will be added to the documentation.') }}</textarea>
            <x-input-error :messages="$errors->get('combination_with_other_products')" class="mt-2" />
        </div>

        <!-- Product Lifetime -->
        <div class="mt-4">
            <x-input-label for="product_lifetime" :value="__('Product Lifetime')" />
            <textarea placeholder="The software’s lifetime is established to be [for example: three years]. This is what is expected to be the maximum time until the implementation of a significant change, by which the manufacturer is able to react to the relevant changes to the software device environment, such as SOUP changes, cybersecurity innovations, or the evolving technological or medical state of the art." id="product_lifetime" class="block mt-1 w-full border-gray-300 rounded-md" name="product_lifetime" rows="3" required>{{ old('product_lifetime', $latestSystem->product_lifetime ?? 'The software’s lifetime is established to be [for example: three years]. This is what is expected to be the maximum time until the implementation of a significant change, by which the manufacturer is able to react to the relevant changes to the software device environment, such as SOUP changes, cybersecurity innovations, or the evolving technological or medical state of the art.') }}</textarea>
            <x-input-error :messages="$errors->get('product_lifetime')" class="mt-2" />
        </div>

        <!-- System Requirements -->
        <div class="mt-4">
            <x-input-label for="system_requirements" :value="__('System Requirements / Target Runtime')" />
            <textarea placeholder="Specify system requirements, e.g., the minimum specifications of the server / compute instance you’ll be running your software on. List your target runtime(s) with name and version." id="system_requirements" class="block mt-1 w-full border-gray-300 rounded-md" name="system_requirements" rows="3" required>{{ old('system_requirements', $latestSystem->system_requirements ?? '') }}</textarea>
            <x-input-error :messages="$errors->get('system_requirements')" class="mt-2" />
        </div>

        <!-- Avoid Common Software Defects -->
        <div class="mt-4">
            <x-input-label for="avoid_common_software_defects" :value="__('Avoid Common Software Defects')" />
            <textarea placeholder="Discuss how your selected programming technology may introduce risks and how you plan to avoid them. With modern, dynamically-typed languages, an obvious risk is that you encounter runtime exceptions. So you could argue that your test coverage is great and compensates for that. You could also link to your risk analysis here if you analyse those risks further." id="avoid_common_software_defects" class="block mt-1 w-full border-gray-300 rounded-md" name="avoid_common_software_defects" rows="3" required>{{ old('avoid_common_software_defects', $latestSystem->avoid_common_software_defects ?? '') }}</textarea>
            <x-input-error :messages="$errors->get('avoid_common_software_defects')" class="mt-2" />
        </div>

        <!-- Configuration Management and Version Control -->
        <div class="mt-4">
            <x-input-label for="configuration_management_and_version_control" :value="__('Configuration Management and Version Control')" />
            <textarea placeholder="Describe which version control software you’re using (probably git, like all human beings on this planet right now, except enterprise developers). Also describe your branching model, i.e., how your developers create branches during development, how you name them and how you merge them (pull requests? merge commits? squash before?). Your code review will be described in the next section.
    Importantly, describe which things (code, build files, etc.) are put in version control. Describe how you name versions and how you tag them. Your goal should be that you can retrieve an old version and build it. Why? Something with a newer version may go wrong (harm patients) and you may need to roll back." id="configuration_management_and_version_control" class="block mt-1 w-full border-gray-300 rounded-md" name="configuration_management_and_version_control" rows="3" required>{{ old('configuration_management_and_version_control', $latestSystem->configuration_management_and_version_control ?? '') }}</textarea>
            <x-input-error :messages="$errors->get('configuration_management_and_version_control')" class="mt-2" />
        </div>

        <!-- Documentation Activities -->
        <div class="mt-4">
            <x-input-label for="documentation_activities" :value="__('Documentation Activities')" />
            <textarea placeholder="Describe your policy on what should be documented while you develop software. Maybe you want to require your developers to document all methods which are private. Maybe you want to keep an up-to-date software architecture diagram in the repository, etc. Make sure to mention how traceability between Software Requirements and Tests is maintained." id="documentation_activities" class="block mt-1 w-full border-gray-300 rounded-md" name="documentation_activities" rows="3" required>{{ old('documentation_activities', $latestSystem->documentation_activities ?? '') }}</textarea>
            <x-input-error :messages="$errors->get('documentation_activities')" class="mt-2" />
        </div>

        <!-- Implementation Verification Activities -->
        <div class="mt-4">
            <x-input-label for="implementation_verification_activities" :value="__('Implementation Verification Activities')" />
            <textarea placeholder="Describe verification activities, e.g. code review." id="implementation_verification_activities" class="block mt-1 w-full border-gray-300 rounded-md" name="implementation_verification_activities" rows="3" required>{{ old('implementation_verification_activities', $latestSystem->implementation_verification_activities ?? '') }}</textarea>
            <x-input-error :messages="$errors->get('implementation_verification_activities')" class="mt-2" />
        </div>

        <!-- Software System Test Activities -->
        <div class="mt-4">
            <x-input-label for="software_system_test_activities" :value="__('Software System Test Activities')" />
            <textarea placeholder="Describe software system test activities. This could be continuous integration which is triggered by opening a pull request (e.g. Travis CI, Circle CI). Describe what is tested and how that automated system works." id="software_system_test_activities" class="block mt-1 w-full border-gray-300 rounded-md" name="software_system_test_activities" rows="3" required>{{ old('software_system_test_activities', $latestSystem->software_system_test_activities ?? '') }}</textarea>
            <x-input-error :messages="$errors->get('software_system_test_activities')" class="mt-2" />
        </div>

        <!-- Validation Activities -->
        <div class="mt-4">
            <x-input-label for="validation_activities" :value="__('Validation Activities')" />
            <textarea id="validation_activities" class="block mt-1 w-full border-gray-300 rounded-md" name="validation_activities" rows="3" required>{{ old('validation_activities', $latestSystem->validation_activities ?? '') }}</textarea>
            <x-input-error :messages="$errors->get('validation_activities')" class="mt-2" />
        </div>

        <!-- Maintenance Activities -->
        <div class="mt-4">
            <x-input-label for="maintenance_activities" :value="__('Maintenance Activities')" />
            <textarea placeholder="Describe how often you check SOUP issue trackers and how you document them." id="maintenance_activities" class="block mt-1 w-full border-gray-300 rounded-md" name="maintenance_activities" rows="3" required>{{ old('maintenance_activities', $latestSystem->maintenance_activities ?? '') }}</textarea>
            <x-input-error :messages="$errors->get('maintenance_activities')" class="mt-2" />
        </div>

        <input type="hidden" name="project_id" id="project_id" value="{{$project->id}}">
        <input type="hidden" name="version_id" id="version_id" value="{{is_null($version)? $project->version()->latest()->first()->id : $version->id}}">

        <!-- Submit Button -->
        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ms-4">
                {{ __('Save Project Information') }}
            </x-primary-button>
        </div>
    </form>



