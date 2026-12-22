<?php

namespace App\Console\Commands;

use App\Neuron\TestAgent;
use Illuminate\Console\Command;
use NeuronAI\Chat\Messages\ContentBlocks\TextContent;
use NeuronAI\Chat\Messages\UserMessage;
use NeuronAI\Tools\ToolInterface;

class Agent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:agent';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $message = new UserMessage(content: 'Hi');
        $message->addContent(
            new TextContent('I am Jeff Mattson, How I can help you today?')
        );
        $message->addContent(
            new TextContent('How I can help you today?')
        );

        $message->addContent(
            new TextContent('What about this video: https://www.youtube.com/watch?v=RijUCPIVOSU')
        );
        $threadId = uniqid();
        $response = TestAgent::make()
            ->setThreadId('.$threadId.')
            ->toolMaxRuns(3)
            ->chat($message);
        // ->toolErrorHandler(
        //     fn (Throwable $e, ToolInterface $tool): string => "Error: {$e->getMessage()}"
        // );

        // Access the list of steps during the execution
        /*foreach ($response->getSteps() as $message) {
            echo '- '.$message::class."\n";
        }

        // Access the tool runs map
        foreach ($response->getToolRuns() as $toolName => $runs) {
            echo "- The tool {$toolName} was used {$runs} times\n";
        }

        // get the array of text content blocks
        $blocks = $message->getTextBlocks();
        echo json_encode($blocks);*/

        // The final answer
        echo $response->getMessage()->getContent();
    }
}
