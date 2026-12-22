<?php

declare(strict_types=1);

namespace App\Neuron\Tools;

use GuzzleHttp\Client;
use NeuronAI\Tools\PropertyType;
use NeuronAI\Tools\Tool;
use NeuronAI\Tools\ToolProperty;
use NeuronAI\Tools\TrackByInputs;

class GetTranscriptionTool extends Tool
{
    use TrackByInputs;

    protected Client $client;

    protected string $name = 'GetTranscriptionTool';

    protected ?string $description = 'Describe the purpose of the tool';

    public function __construct(protected string $key)
    {

        $this->client = new Client([
            'base_uri' => 'https://api.supadata.ai/v1/youtube/',
            'headers' => [
                'x-api-key' => $this->key,
            ],
        ]);
    }

    /**
     * Properties are the input arguments of the __invoke method.
     */
    protected function properties(): array
    {
        return [
            new ToolProperty(
                name: 'video_url',
                type: PropertyType::STRING,
                description: 'URL of the YouTube video.',
                required: true,
            ),
        ];
    }

    /**
     * Implementing the tool logic
     */
    public function __invoke(string $video_url): string
    {
        $response = $this->client->get('transcript', [
            'query' => [
                'url' => $video_url,
                'text' => 'true',
            ],
        ]);

        return $response->getBody()->getContents();
    }

    // tool runs are tracked by the tool name
    public function getRunKey(): string
    {
        return $this->getName().':'.hash('sha1', json_encode($this->getInputs()));
    }
}
