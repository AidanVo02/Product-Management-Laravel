<?php

namespace App\Ai\Agents;

use App\Ai\Tools\GetProductDetails;
use App\Ai\Tools\ListCategories;
use App\Ai\Tools\SearchProducts;
use Illuminate\Support\Stringable;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Promptable;

class SupportBot implements Agent, Conversational, HasTools
{
    use Promptable;

    public function provider(): string
    {
        return config('ai.default', 'gemini');
    }

    public function model(): string
    {
        return config('ai.providers.gemini.model', 'gemini-3.5-flash');
    }

    public function instructions(): Stringable|string
    {
        return 'You are a helpful customer support assistant. Keep replies short, clear, and friendly.';
    }

    public function messages(): iterable
    {
        return [];
    }

    public function tools(): iterable
    {
        return [
            new SearchProducts(),
            new ListCategories(),
            new GetProductDetails(),
        ];
    }
}
