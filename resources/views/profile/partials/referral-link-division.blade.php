<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Referral Link') }}
        </h2>
    </header>
    <div>
        <div class="flex items-center">
            <span class="shrink-0 z-10 inline-flex items-center py-2.5 px-4 text-sm font-medium text-center text-gray-900 bg-gray-100 border border-gray-300 rounded-s-lg dark:bg-gray-600 dark:text-white dark:border-gray-600">{{ __('URL') }}</span>
            <div class="relative w-full">
                <input id="website-url" type="text" aria-describedby="helper-text-explanation" class="bg-gray-50 border border-gray-300 text-gray-500 dark:text-gray-400 text-sm border-s-0 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500" value="{{ route('register', ['ref' => auth()->user()->affiliate_id]) }}" readonly disabled />
            </div>
        </div>
    </div>
</section>
