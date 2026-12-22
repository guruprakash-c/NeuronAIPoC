<?php

declare(strict_types=1);

namespace App\Neuron;

use App\Neuron\Tools\GetTranscriptionTool;
use NeuronAI\Agent\Agent;
use NeuronAI\Agent\SystemPrompt;
use NeuronAI\Providers\AIProviderInterface;
use NeuronAI\Providers\Gemini\Gemini;
use NeuronAI\Tools\ProviderTool;
use NeuronAI\Tools\ToolInterface;
use NeuronAI\Tools\Toolkits\ToolkitInterface;

class TestAgent extends Agent
{
    protected function provider(): AIProviderInterface
    {
        // return an instance of Anthropic, OpenAI, Gemini, Ollama, etc...
        // https://docs.neuron-ai.dev/providers/ai-provider
        return new Gemini(
            key: env('GEMINI_API_KEY'),
            model: env('GEMINI_MODEL'), // gemini-3.8-flash | gemini-3.5-flash-lite
        );
    }

    protected function instructions(): string
    {
        return (string) new SystemPrompt(
            background: [
                'You are an AI Agent specialized in writing YouTube video summaries.',
            ],
            steps: [
                'Get the url of a YouTube video, or ask the user to provide one.',
                'Use the tools you have available to retrieve the transcription of the video.',
            ],
            output: [
                'Write a summary in a paragraph without using lists. Use just fluent text.',
                'After the summary add a list of three sentences as the three most important take away from the video.',
            ],
        );
    }

    /**
     * @return ToolInterface[]|ToolkitInterface[]
     */
    protected function tools(): array
    {
        return [
            GetTranscriptionTool::make(env('S_API_KEY')),
            // ProviderTool:make(type: 'web_search')->setOptions([...]), //Currently only OpenAIResponses, Gemini, and Anthropic support these tools. web_search, file_search, and others instead of relying on external services
        ];
    }

    /**
     * Attach middleware to nodes.
     */
    protected function middleware(): array
    {
        return [
            // ToolNode::class => [],
        ];
    }

    protected function resolveToolErrorHandler(): ?callable
    {
        return fn (Throwable $e, ToolInterface $tool): string => "Error: {$e->getMessage()}";
    }
}
