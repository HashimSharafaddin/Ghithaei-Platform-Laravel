@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold font-heading text-gray-900 dark:text-gray-100 flex items-center gap-2">
                {!! \App\Helpers\MenuHelper::getIconSvg('tables') !!}
                {{ translate('content_import') }}
            </h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
                {{ translate('content_import_description') ?: 'Upload data for various content types using Excel templates.' }}
            </p>
        </div>
    </div>

    {{-- Error handling --}}
    @if ($errors->any())
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400" role="alert">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @php
        $cards = [
            [
                'type' => 'food_categories',
                'title' => translate('food_categories'),
                'description' => translate('import_description_food_categories') ?: 'Import food categories data.',
            ],
            [
                'type' => 'foods',
                'title' => translate('foods'),
                'description' => translate('import_description_foods') ?: 'Import multiple foods and their nutritional values.',
            ],
            [
                'type' => 'articles',
                'title' => translate('articles'),
                'description' => translate('import_description_articles') ?: 'Import educational articles focusing on specific conditions.',
            ],
            [
                'type' => 'tips',
                'title' => translate('tips'),
                'description' => translate('import_description_tips') ?: 'Import tailored tips and advice for patients.',
            ]
        ];
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        @foreach ($cards as $card)
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl p-6 shadow-sm">
                <div class="flex flex-col xl:flex-row justify-between items-start xl:items-center gap-4 mb-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 flex items-center gap-2">
                            {{ $card['title'] }}
                        </h2>
                        <p class="text-sm text-gray-500 mt-1 dark:text-gray-400">
                            {{ $card['description'] }}
                        </p>
                    </div>
                    <a href="{{ route('admin.content-import.template', ['type' => $card['type']]) }}"
                        class="btn-secondary whitespace-nowrap text-sm px-4 py-2 border rounded-md font-medium text-gray-600 bg-gray-50 hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-700">
                        {{ translate('download_template') ?: 'Download Template' }}
                    </a>
                </div>

                <form action="{{ route('admin.content-import.upload') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-4 items-end">
                    @csrf
                    <input type="hidden" name="type" value="{{ $card['type'] }}">

                    <div class="w-full">
                        <label class="block text-sm text-gray-700 dark:text-gray-300 font-medium mb-1" for="file_{{ $card['type'] }}">
                            {{ translate('upload_excel_file') ?: 'Upload Excel/CSV file' }}
                        </label>
                        <input type="file" name="file" id="file_{{ $card['type'] }}" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" required
                            class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none dark:bg-gray-800 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                    </div>

                    <button type="submit" class="btn-primary w-full sm:w-auto px-6 py-2.5 bg-brand-600 text-white rounded-lg hover:bg-brand-700 focus:ring-4 focus:ring-brand-200 font-medium">
                        {{ translate('submit') ?: 'Submit' }}
                    </button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
