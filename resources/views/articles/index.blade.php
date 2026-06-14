@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Articles" />

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="max-w-full overflow-x-auto custom-scrollbar">
            <table class="w-full min-w-[1100px]">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-800">
                        <th class="px-5 py-3 text-left sm:px-6">Title</th>
                        <th class="px-5 py-3 text-left sm:px-6">Author</th>
                        <th class="px-5 py-3 text-left sm:px-6">Body</th>
                        <th class="px-5 py-3 text-left sm:px-6">Created At</th>
                        <th class="px-5 py-3 text-left sm:px-6">Tags</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($articles as $article)
                        <tr class="border-b border-gray-100 align-top dark:border-gray-800">
                            <td class="px-5 py-4 sm:px-6">
                                <p class="font-medium text-gray-800 dark:text-white/90">{{ $article->title }}</p>
                            </td>
                            <td class="px-5 py-4 sm:px-6 text-sm text-gray-600 dark:text-gray-300">
                                {{ $article->user?->name ?? 'Unknown user' }}
                            </td>
                            <td class="px-5 py-4 sm:px-6 text-sm text-gray-500 dark:text-gray-400">
                                {{ \Illuminate\Support\Str::limit($article->body, 140) }}
                            </td>
                            <td class="px-5 py-4 sm:px-6 text-sm text-gray-500 dark:text-gray-400">
                                {{ $article->created_at?->format('Y-m-d H:i') }}
                            </td>
                            <td class="px-5 py-4 sm:px-6">
                                <div class="flex flex-wrap gap-2">
                                    @forelse ($article->tags as $tag)
                                        <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                                            {{ $tag->tag }}
                                        </span>
                                    @empty
                                        <span class="text-sm text-gray-400 dark:text-gray-500">No tags</span>
                                    @endforelse
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-500 dark:text-gray-400">No articles found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($articles->hasPages())
        <div class="mt-6">
            {{ $articles->links() }}
        </div>
    @endif
@endsection
