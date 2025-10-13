<div id="confirmModal" class="fixed inset-0 flex items-center justify-center bg-gray-800 bg-opacity-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <p id="confirmModalText">{{ __('Are you sure you want to perform this action?') }}</p>
        <div class="mt-4 flex justify-end">
            <button type="button" onclick="confirmAction()"
                    class="inline-flex items-center px-4 py-2 bg-green-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-600 focus:outline-none focus:bg-green-700 focus:ring focus:ring-green-300">
                {{ __('Confirm') }}
            </button>
            <button type="button" onclick="closeConfirmModal()"
                    class="ml-2 inline-flex items-center px-4 py-2 bg-red-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-600 focus:outline-none focus:bg-red-700 focus:ring focus:ring-red-300">
                {{ __('Cancel') }}
            </button>
        </div>
    </div>
</div>
